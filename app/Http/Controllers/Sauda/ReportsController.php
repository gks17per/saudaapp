<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Party;
use App\Models\Plant;
use App\Models\Sauda\TmtPartyOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function partyOrderPending()
    {
        $states = Party::distinct()->pluck('state')->sort();

        if (!request('state') || !request('trade') || !request('division')) {
            return view('sauda.reports.pendings.saleOrderPending', [
                'states' => $states,
                'saleBooks' => collect()
            ]);
        }

        // Dispatch summary
        $dispatchSummary = DB::table('tmt_dispatch_orders')
            ->join('tmt_dispatch_section_details', 'tmt_dispatch_section_details.dispatch_order_id', '=', 'tmt_dispatch_orders.id')
            ->where('tmt_dispatch_orders.has_bill', 1)
            ->selectRaw('tmt_dispatch_orders.party_order_id, COALESCE(SUM(tmt_dispatch_section_details.qty),0) as dispatched_qty')
            ->groupBy('tmt_dispatch_orders.party_order_id');

        $query = TmtPartyOrder::query()
            ->with(['party','brand'])
            ->leftJoinSub($dispatchSummary, 'dispatch_summary', function ($join) {
                $join->on('dispatch_summary.party_order_id', '=', 'tmt_party_orders.id');
            })
            ->select(
                'tmt_party_orders.*',
                DB::raw('COALESCE(dispatch_summary.dispatched_qty,0) as dispatched_qty')
            )
            ->where('tmt_party_orders.status', 1);

        // STATE FILTER
        if (request('state') != 'all') {
            $query->whereHas('party', function ($q) {
                $q->where('state', request('state'));
            });
        }

        // TRADE FILTER
        if (request('trade') != 'all') {
            $query->where('tmt_party_orders.trade_type', request('trade') == 'ubs' ? 0 : 1);
        }

        // DIVISION FILTER
        if (request('division') != 'all') {
            $query->where('tmt_party_orders.division', request('division'));
        }

        // Pending condition
        $query->whereRaw('ROUND(tmt_party_orders.qty_booked - COALESCE(dispatch_summary.dispatched_qty,0),3) > 0.25');

        $saleBooks = $query
            ->orderBy('tmt_party_orders.order_date','asc')
            ->get();

        return view('sauda.reports.pendings.saleOrderPending', compact('states','saleBooks'));
    }


    public function vendorOrderPending()
    {
        $purchaseSummary = DB::table('tmt_vendor_orders')
            ->selectRaw('plant_id, SUM(qty_booked) as purchase_qty')
            ->where('status', 1)
            ->groupBy('plant_id');

        $dispatchSummary = DB::table('tmt_dispatch_orders')
            ->join('tmt_dispatch_section_details', 'tmt_dispatch_section_details.dispatch_order_id', '=', 'tmt_dispatch_orders.id')
            ->join('tmt_vendor_orders', 'tmt_vendor_orders.id', '=', 'tmt_dispatch_orders.vendor_order_id')
            ->where('tmt_vendor_orders.status', 1)
            ->selectRaw('tmt_vendor_orders.plant_id, SUM(tmt_dispatch_section_details.qty) as dispatched_qty')
            ->groupBy('tmt_vendor_orders.plant_id');

        $plants = Plant::query()
            ->leftJoinSub($purchaseSummary, 'purchase_summary', function ($join) {
                $join->on('plants.id', '=', 'purchase_summary.plant_id');
            })
            ->leftJoinSub($dispatchSummary, 'dispatch_summary', function ($join) {
                $join->on('plants.id', '=', 'dispatch_summary.plant_id');
            })
            ->select(
                'plants.id',
                'plants.city',
                'plants.plant_name',
                DB::raw('
                    (COALESCE(purchase_summary.purchase_qty,0) -
                    COALESCE(dispatch_summary.dispatched_qty,0)) as left_qty
                ')
            )
            ->whereRaw('COALESCE(purchase_summary.purchase_qty,0) > 0')
            ->having('left_qty', '>', 0.25)
            ->orderByDesc('left_qty')
            ->orderBy('plants.plant_name')
            ->get();

        return view('sauda.reports.pendings.vendorOrderPending', compact('plants'));
    }


    public function divisionWisePending(Request $request)
    {
        $divisionName = request('division');

        if (empty($divisionName)) {
            $results = [];
        } else {

            // get divisions from config
            $divisions = config('formdata.divisions');

            // convert division name to id
            $division = collect($divisions)
                ->map(fn($v) => strtolower($v))
                ->search(strtolower($divisionName));

            if ($division === false) {
                $division = 99;
            }

            $results = DB::select("
                WITH purchase_left AS (

                    SELECT brand_name, SUM(pending) AS purchase_left, 0 AS sale_left
                    FROM (
                        SELECT b.name AS brand_name,
                            (vo.qty_booked - COALESCE(SUM(dsd.qty),0)) AS pending
                        FROM tmt_vendor_orders vo
                        JOIN brands b ON vo.brand_id = b.id
                        LEFT JOIN tmt_dispatch_orders do ON do.vendor_order_id = vo.id AND do.has_bill = 1
                        LEFT JOIN tmt_dispatch_section_details dsd ON dsd.dispatch_order_id = do.id
                        WHERE vo.division = $division
                        AND vo.status = 1
                        GROUP BY vo.id,b.name,vo.qty_booked
                        HAVING pending > 0.25
                    ) x
                    GROUP BY brand_name
                ),

                sale_left AS (

                    SELECT brand_name, 0 AS purchase_left, SUM(pending) AS sale_left
                    FROM (
                        SELECT b.name AS brand_name,
                            (po.qty_booked - COALESCE(SUM(dsd.qty),0)) AS pending
                        FROM tmt_party_orders po
                        JOIN brands b ON po.brand_id = b.id
                        LEFT JOIN tmt_dispatch_orders do ON do.party_order_id = po.id AND do.has_bill = 1
                        LEFT JOIN tmt_dispatch_section_details dsd ON dsd.dispatch_order_id = do.id
                        WHERE po.division = $division
                        AND po.status = 1
                        GROUP BY po.id,b.name,po.qty_booked
                        HAVING pending > 0.25
                    ) x
                    GROUP BY brand_name
                )

                SELECT brand_name,
                    SUM(purchase_left) AS purchase_left,
                    SUM(sale_left) AS sale_left,
                    SUM(purchase_left) - SUM(sale_left) AS difference
                FROM (
                    SELECT * FROM purchase_left
                    UNION ALL
                    SELECT * FROM sale_left
                ) combined
                GROUP BY brand_name
                ORDER BY brand_name
            ");
        }


        $division_results = DB::select("
            SELECT
                d.division,
                COALESCE(p.purchase_left,0) AS purchase_left,
                COALESCE(s.sale_left,0) AS sale_left
            FROM (
                SELECT DISTINCT division FROM tmt_vendor_orders
                UNION
                SELECT DISTINCT division FROM tmt_party_orders
            ) d

            LEFT JOIN (
                SELECT division, SUM(pending) AS purchase_left
                FROM (
                    SELECT
                        vo.division,
                        (vo.qty_booked - COALESCE(SUM(dsd.qty),0)) AS pending
                    FROM tmt_vendor_orders vo
                    LEFT JOIN tmt_dispatch_orders do
                        ON do.vendor_order_id = vo.id AND do.has_bill = 1
                    LEFT JOIN tmt_dispatch_section_details dsd
                        ON dsd.dispatch_order_id = do.id
                    WHERE vo.status = 1
                    GROUP BY vo.id, vo.division, vo.qty_booked
                    HAVING pending > 0.25
                ) x
                GROUP BY division
            ) p ON d.division = p.division

            LEFT JOIN (
                SELECT division, SUM(pending) AS sale_left
                FROM (
                    SELECT
                        po.division,
                        (po.qty_booked - COALESCE(SUM(dsd.qty),0)) AS pending
                    FROM tmt_party_orders po
                    LEFT JOIN tmt_dispatch_orders do
                        ON do.party_order_id = po.id AND do.has_bill = 1
                    LEFT JOIN tmt_dispatch_section_details dsd
                        ON dsd.dispatch_order_id = do.id
                    WHERE po.status = 1
                    GROUP BY po.id, po.division, po.qty_booked
                    HAVING pending > 0.25
                ) x
                GROUP BY division
            ) s ON d.division = s.division

            ORDER BY d.division
        ");

        return view('sauda.reports.pendings.divisionWisePending', [
        'results' => $results,
        'divisionName' => $divisionName,
        'division_results' => $division_results
        ]);
    }




}
