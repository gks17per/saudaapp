<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Party;
use App\Models\PrimaryTmtBill;
use App\Models\PrimaryTmtDo;
use App\Models\PrimaryTmtOrder;
use App\Models\PrimaryTmtSale;
use App\Models\PtmtDoExtra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrimaryTmtController extends Controller
{

// Convert all string values to lowercase and trim -----------------
    private function processData($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }


//-------------------------- Index -----------------------------//
    public function primary_tmt_index(Request $request)
    {
        $query = PrimaryTmtOrder::query()
            ->where('status', 1)
            ->orderBy('order_date');

        if ($partyId = $request->input('party_id')) {
            $query->where('party_id', $partyId)
                ->whereBetween('order_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('order_date');
        }

        $primarySaleBooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(30);

        $parties = Party::whereHas('primaryTmtOrders', function ($query) {
            $query->where('status', 1);
        })->get(['id', 'name', 'state']);

        return view('primary_tmt.index', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties
        ]);
    }


//-------------------------- Other -----------------------------//

    public function party()
    {
        $parties = Party::orderBy('name')->latest()->get();
        return view('primary_tmt.other.party', compact('parties'));
    }

    public function primary_tmt_completed(Request $request)
    {
        $query = PrimaryTmtOrder::query()
            ->where('status', 2)
            ->orderBy('order_date');

        if ($partyId = $request->input('party_id')) {
            $query->where('party_id', $partyId)
                ->whereBetween('order_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('order_date');
        }

        $primarySaleBooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(30);

        $parties = Party::whereHas('primaryTmtOrders', function ($query) {
            $query->where('status', 2);
        })->pluck('name', 'id');

        return view('primary_tmt.other.completed', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties
        ]);
    }

    public function primary_tmt_deactivated(Request $request)
    {
        $query = PrimaryTmtOrder::query()
            ->where('status', 0)
            ->orderBy('order_date');

        if ($partyId = $request->input('party_id')) {
            $query->where('party_id', $partyId)
                ->whereBetween('order_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('order_date');
        }

        $primarySaleBooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(30);

        $parties = Party::whereHas('primaryTmtOrders', function ($query) {
            $query->where('status', 0);
        })->pluck('name', 'id');

        return view('primary_tmt.other.deactivated', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties
        ]);
    }


//-------------------------- Other Ends-----------------------------//
//-------------------------- Order Starts -----------------------------//


    public function order_create($party_id = null)
    {
        $party = $party_id ? Party::find($party_id) : null;

        // Eager load the plant relationship, select necessary fields, and order by brand name
        $brands = Brand::with('plant:id,plant_name') // Eager load the plant relationship
            ->select('id', 'name', 'plant_id') // Select necessary fields from the Brand model
            ->orderBy('name', 'asc') // Order by brand name in ascending order
            ->get()
            ->mapWithKeys(function ($brand) {
                // Combine brand name and plant name
                return [
                    $brand->id => $brand->name . ' (' . $brand->plant->plant_name . ')'
                ];
            });

        return view('primary_tmt.order.order_create', compact('party', 'brands'));
    }

    public function order_store(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'party_id' => 'required|exists:parties,id',
            'order_date' => 'required|date',
            'basic_rate' => 'required|numeric',
            'brand_type' => 'string|required',
            'material_type' => 'required|in:straight,bend', // Allow only 'straight' or 'bend'
            'order_by' => 'string|required',
            'size_6_32mm' => 'numeric',
            'size_6mm' => 'numeric', // Changed to nullable and corrected the key
            'size_8mm' => 'numeric',
            'size_10mm' => 'numeric',
            'size_12mm' => 'numeric',
            'size_16mm' => 'numeric',
            'size_20mm' => 'numeric',
            'size_25mm' => 'numeric',
            'size_28mm' => 'numeric',
            'size_32mm' => 'numeric',
        ]);


        $validatedData['status'] = 1;
        $validatedData['created_by'] = Auth::id();

        $totalSizes = (
            ($validatedData['size_6_32mm'] ?? 0) + ($validatedData['size_6mm'] ?? 0) + ($validatedData['size_8mm'] ?? 0) + ($validatedData['size_10mm'] ?? 0) + ($validatedData['size_12mm'] ?? 0) + ($validatedData['size_16mm'] ?? 0) + ($validatedData['size_20mm'] ?? 0) + ($validatedData['size_25mm'] ?? 0) + ($validatedData['size_28mm'] ?? 0) + ($validatedData['size_32mm'] ?? 0)
        );

            // Throw validation error if all are zero
        if ($totalSizes <= 0) {
            return back()
                ->withInput()
                ->withErrors(['size_total' => 'At least one size value must be greater than 0.']);
        }

        $processedData = $this->processData($validatedData);
        PrimaryTmtOrder::create($processedData);

        // Set the message with the party name
        $message = "TMT Order created successfully!";
        // Redirect with the message and type
        return redirect()->route('primary_tmt.index')->with('message', $message)->with('type', 'success');
    }

    public function order_edit(PrimaryTmtOrder $PrimaryTmtOrder)
    {
        $party = $PrimaryTmtOrder->party;
        // Eager load the plant relationship, select necessary fields, and order by brand name
        $brands = Brand::with('plant:id,plant_name') // Eager load the plant relationship
            ->select('id', 'name', 'plant_id') // Select necessary fields from the Brand model
            ->orderBy('name', 'asc') // Order by brand name in ascending order
            ->get()
            ->mapWithKeys(function ($brand) {
                // Combine brand name and plant name
                return [
                    $brand->id => $brand->name . ' (' . $brand->plant->plant_name . ')'
                ];
            });
        return view('primary_tmt.order.order_edit', compact('PrimaryTmtOrder', 'party', 'brands'));
    }


    public function order_update(Request $request, PrimaryTmtOrder $PrimaryTmtOrder)
    {
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'party_id' => 'required|exists:parties,id',
            'order_date' => 'required|date',
            'basic_rate' => 'required|numeric',
            'brand_type' => 'string|required',
            'material_type' => 'required|in:straight,bend', // Allow only 'straight' or 'bend'
            'order_by' => 'string|required',
            'size_6_32mm' => 'numeric',
            'size_6mm' => 'numeric', // Changed to nullable and corrected the key
            'size_8mm' => 'numeric',
            'size_10mm' => 'numeric',
            'size_12mm' => 'numeric',
            'size_16mm' => 'numeric',
            'size_20mm' => 'numeric',
            'size_25mm' => 'numeric',
            'size_28mm' => 'numeric',
            'size_32mm' => 'numeric',
        ]);

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        // Calculate total of all size fields
        $totalSizes = (
            ($validatedData['size_6mm'] ?? 0) + ($validatedData['size_8mm'] ?? 0) + ($validatedData['size_10mm'] ?? 0) + ($validatedData['size_12mm'] ?? 0) + ($validatedData['size_16mm'] ?? 0) + ($validatedData['size_20mm'] ?? 0) + ($validatedData['size_25mm'] ?? 0) + ($validatedData['size_28mm'] ?? 0) + ($validatedData['size_32mm'] ?? 0)
        );

        $allTotalSizes =($validatedData['size_6_32mm'] ?? 0) + $totalSizes;

            // Throw validation error if all are zero
        if ($allTotalSizes <= 0) {
            return back()
                ->withInput()
                ->withErrors(['size_total' => 'At least one size value must be greater than 0.']);
        }


        $processedData = $this->processData($validatedData);
        $PrimaryTmtOrder->update($processedData);

        // Set the message with the party name
        $message = "Order updated successfully!";
        // Redirect with the message and type
        return redirect()->route('primary_tmt.index')->with('message', $message)->with('type', 'success');
    }

    public function toggleStatus(PrimaryTmtOrder $primaryTmtOrder, $status)
    {

        if (!$primaryTmtOrder) {
            return redirect()->back()->with('error', 'Sale Book not found');
        }

        // Validate the status input
        if (!in_array($status, [0, 1, 2])) {
            return redirect()->back()->with('error', 'Invalid status provided');
        }

        // Update the status
        $primaryTmtOrder->status = $status;
        $primaryTmtOrder->save();

        // Prepare success messages based on status
        switch ($status) {
            case 0:
                $message = 'TMT Order '.strtoupper($primaryTmtOrder->party->name).' deactivated successfully!';
                break;
            case 1:
                $message = 'TMT Order '.strtoupper($primaryTmtOrder->party->name).' activated successfully!';
                break;
            case 2:
                $message = 'TMT Order '.strtoupper($primaryTmtOrder->party->name).' marked as complete successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }

    public function order_destroy(PrimaryTmtOrder $PrimaryTmtOrder)
    {
        $PrimaryTmtOrder->delete();
        return redirect()->back()->with('success', 'TMT Order deleted successfully!');
    }

//-------------------------- Order Ends -----------------------------//
//-------------------------- Sale Order Starts -----------------------------//

    public function primary_tmt_sale_index()
    {
        $fromDate = Carbon::now()->subDays(14)->toDateString();

        $sales = PrimaryTmtSale::with([
            'party:id,name'                     // only fetch id and name from party
        ])
        ->whereDate('dispatch_date', '>=', $fromDate)
        ->orderBy('dispatch_date', 'desc')
        ->paginate(30);

        return view('primary_tmt.sale.sale_index', [
            'sales' => $sales,
        ]);
    }


    public function create_sale($PrimaryTmtOrder_id = null)
    {
        $doNumber = "";
        ///$PrimaryTmtOrder = $PrimaryTmtOrder_id ? PrimaryTmtOrder::with(['party' => function($query) {
        //    $query->select('id', 'name', 'address', 'gst');
        //}])->find($PrimaryTmtOrder_id) : null;

        $PrimaryTmtOrder = $PrimaryTmtOrder_id
        ? PrimaryTmtOrder::with([
            'party:id,name,address,gst',
            'sales'   // <-- add this
        ])->find($PrimaryTmtOrder_id)
        : null;

        //dd($PrimaryTmtOrder);
        return view('primary_tmt.sale.create_sale', compact('PrimaryTmtOrder', 'doNumber'));
    }


    public function sale_store(Request $request)
    {
        $validatedData = $request->validate([
            // Sale validation
            'ptmt_order_id' => 'required|exists:primary_tmt_orders,id',
            'party_id' => 'required|exists:parties,id',
            'dispatch_date' => 'required|date',
            'basic_extra' => 'required|numeric',

            'size_6mm' => 'numeric|nullable',
            'size_8mm' => 'numeric|nullable',
            'size_10mm' => 'numeric|nullable',
            'size_12mm' => 'numeric|nullable',
            'size_16mm' => 'numeric|nullable',
            'size_20mm' => 'numeric|nullable',
            'size_25mm' => 'numeric|nullable',
            'size_28mm' => 'numeric|nullable',
            'size_32mm' => 'numeric|nullable',

            // DO validation
            'do_number' => 'nullable|string|max:50',
            'do_date' => 'required|date',
            'billing_via' => 'required|string',
            'consignee_name' => 'required|string|max:255',
            'consignee_gst' => 'required|string|max:20',
            'consignee_address' => 'required|string|max:255',
            'payment_term' => 'required|string|max:50',
            'vehicle_detail' => 'required|string|max:100',
            'freight' => 'nullable|numeric',
            'loading' => 'nullable|numeric',
            'insurance' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',

            // Gauge + Remarks validation
            'gauge_6mm' => 'numeric|nullable',
            'gauge_8mm' => 'numeric|nullable',
            'gauge_10mm' => 'numeric|nullable',
            'gauge_12mm' => 'numeric|nullable',
            'gauge_16mm' => 'numeric|nullable',
            'gauge_20mm' => 'numeric|nullable',
            'gauge_25mm' => 'numeric|nullable',
            'gauge_28mm' => 'numeric|nullable',
            'gauge_32mm' => 'numeric|nullable',

            'remark_6mm' => 'nullable|string|max:255',
            'remark_8mm' => 'nullable|string|max:255',
            'remark_10mm' => 'nullable|string|max:255',
            'remark_12mm' => 'nullable|string|max:255',
            'remark_16mm' => 'nullable|string|max:255',
            'remark_20mm' => 'nullable|string|max:255',
            'remark_25mm' => 'nullable|string|max:255',
            'remark_28mm' => 'nullable|string|max:255',
            'remark_32mm' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            // Create Sale
            $sale = PrimaryTmtSale::create([
                'ptmt_order_id' => $validatedData['ptmt_order_id'],
                'party_id' => $validatedData['party_id'],
                'dispatch_date' => $validatedData['dispatch_date'],
                'basic_extra' => $validatedData['basic_extra'] ?? 0,
                'size_6mm' => $validatedData['size_6mm'] ?? 0,
                'size_8mm' => $validatedData['size_8mm'] ?? 0,
                'size_10mm' => $validatedData['size_10mm'] ?? 0,
                'size_12mm' => $validatedData['size_12mm'] ?? 0,
                'size_16mm' => $validatedData['size_16mm'] ?? 0,
                'size_20mm' => $validatedData['size_20mm'] ?? 0,
                'size_25mm' => $validatedData['size_25mm'] ?? 0,
                'size_28mm' => $validatedData['size_28mm'] ?? 0,
                'size_32mm' => $validatedData['size_32mm'] ?? 0,
                'created_by' => auth()->id(),
            ]);

            // Create DO
            $do = PrimaryTmtDo::create([
                'ptmt_sale_id' => $sale->id,
                'party_id' => $validatedData['party_id'],
                'do_number' => $validatedData['do_number'] ?? null,
                'do_date' => $validatedData['do_date'],
                'billing_via' => $validatedData['billing_via'],
                'consignee_name' => $validatedData['consignee_name'],
                'consignee_gst' => $validatedData['consignee_gst'],
                'consignee_address' => $validatedData['consignee_address'],
                'payment_term' => $validatedData['payment_term'],
                'vehicle_detail' => $validatedData['vehicle_detail'],
                'freight' => $validatedData['freight'] ?? 0,
                'loading' => $validatedData['loading'] ?? 0,
                'insurance' => $validatedData['insurance'] ?? 0,
                'status' => $validatedData['status'] ?? 'pending',
                'created_by' => auth()->id(),
            ]);

            // Create Extra
            PtmtDoExtra::create([
                'ptmt_do_id' => $do->id,
                'gauge_6mm' => $validatedData['gauge_6mm'] ?? 0,
                'gauge_8mm' => $validatedData['gauge_8mm'] ?? 0,
                'gauge_10mm' => $validatedData['gauge_10mm'] ?? 0,
                'gauge_12mm' => $validatedData['gauge_12mm'] ?? 0,
                'gauge_16mm' => $validatedData['gauge_16mm'] ?? 0,
                'gauge_20mm' => $validatedData['gauge_20mm'] ?? 0,
                'gauge_25mm' => $validatedData['gauge_25mm'] ?? 0,
                'gauge_28mm' => $validatedData['gauge_28mm'] ?? 0,
                'gauge_32mm' => $validatedData['gauge_32mm'] ?? 0,
                'remark_6mm' => $validatedData['remark_6mm'] ?? null,
                'remark_8mm' => $validatedData['remark_8mm'] ?? null,
                'remark_10mm' => $validatedData['remark_10mm'] ?? null,
                'remark_12mm' => $validatedData['remark_12mm'] ?? null,
                'remark_16mm' => $validatedData['remark_16mm'] ?? null,
                'remark_20mm' => $validatedData['remark_20mm'] ?? null,
                'remark_25mm' => $validatedData['remark_25mm'] ?? null,
                'remark_28mm' => $validatedData['remark_28mm'] ?? null,
                'remark_32mm' => $validatedData['remark_32mm'] ?? null,
            ]);

            DB::commit();

            return redirect()
                ->route('primary_tmt.index')
                ->with('message', 'TMT Sale and DO created successfully!')
                ->with('type', 'success');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }


    public function sale_edit($id)
    {
        $sale = PrimaryTmtSale::with([
            'order.party:id,name,address,gst',
            'order.sales',     // so blade can calculate leftover just like create
            'do.extra',        // to load gauge + remark
        ])->findOrFail($id);

        $PrimaryTmtOrder = $sale->order;

        return view('primary_tmt.sale.edit_sale', compact('sale', 'PrimaryTmtOrder'));
    }

    public function sale_update(Request $request, $id)
    {
        $validatedData = $request->validate([
            // Sale validation
            'ptmt_order_id' => 'required|exists:primary_tmt_orders,id',
            'party_id' => 'required|exists:parties,id',
            'dispatch_date' => 'required|date',
            'basic_extra' => 'required|numeric',
            'basic_extra' => 'required|numeric',

            'size_6mm' => 'numeric|nullable',
            'size_8mm' => 'numeric|nullable',
            'size_10mm' => 'numeric|nullable',
            'size_12mm' => 'numeric|nullable',
            'size_16mm' => 'numeric|nullable',
            'size_20mm' => 'numeric|nullable',
            'size_25mm' => 'numeric|nullable',
            'size_28mm' => 'numeric|nullable',
            'size_32mm' => 'numeric|nullable',

            // DO validation
            'do_number' => 'nullable|string|max:50',
            'do_date' => 'required|date',
            'billing_via' => 'required|string',
            'consignee_name' => 'required|string|max:255',
            'consignee_gst' => 'required|string|max:20',
            'consignee_address' => 'required|string|max:255',
            'payment_term' => 'required|string|max:50',
            'vehicle_detail' => 'required|string|max:100',
            'freight' => 'nullable|numeric',
            'loading' => 'nullable|numeric',
            'insurance' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',

            // Gauge + Remarks
            'gauge_6mm' => 'numeric|nullable',
            'gauge_8mm' => 'numeric|nullable',
            'gauge_10mm' => 'numeric|nullable',
            'gauge_12mm' => 'numeric|nullable',
            'gauge_16mm' => 'numeric|nullable',
            'gauge_20mm' => 'numeric|nullable',
            'gauge_25mm' => 'numeric|nullable',
            'gauge_28mm' => 'numeric|nullable',
            'gauge_32mm' => 'numeric|nullable',

            'remark_6mm' => 'nullable|string|max:255',
            'remark_8mm' => 'nullable|string|max:255',
            'remark_10mm' => 'nullable|string|max:255',
            'remark_12mm' => 'nullable|string|max:255',
            'remark_16mm' => 'nullable|string|max:255',
            'remark_20mm' => 'nullable|string|max:255',
            'remark_25mm' => 'nullable|string|max:255',
            'remark_28mm' => 'nullable|string|max:255',
            'remark_32mm' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            // Fetch existing sale
            $sale = PrimaryTmtSale::findOrFail($id);

            // Update Sale
            $sale->update([
                'ptmt_order_id' => $validatedData['ptmt_order_id'],
                'party_id' => $validatedData['party_id'],
                'dispatch_date' => $validatedData['dispatch_date'],
                'basic_extra' => $validatedData['basic_extra'] ?? 0,
                'size_6mm' => $validatedData['size_6mm'] ?? 0,
                'size_8mm' => $validatedData['size_8mm'] ?? 0,
                'size_10mm' => $validatedData['size_10mm'] ?? 0,
                'size_12mm' => $validatedData['size_12mm'] ?? 0,
                'size_16mm' => $validatedData['size_16mm'] ?? 0,
                'size_20mm' => $validatedData['size_20mm'] ?? 0,
                'size_25mm' => $validatedData['size_25mm'] ?? 0,
                'size_28mm' => $validatedData['size_28mm'] ?? 0,
                'size_32mm' => $validatedData['size_32mm'] ?? 0,
            ]);

            // Update DO (linked by ptmt_sale_id)
            $do = $sale->do; // using relationship

            $do->update([
                'party_id' => $validatedData['party_id'],
                'do_number' => $validatedData['do_number'],
                'do_date' => $validatedData['do_date'],
                'billing_via' => $validatedData['billing_via'],
                'consignee_name' => $validatedData['consignee_name'],
                'consignee_gst' => $validatedData['consignee_gst'],
                'consignee_address' => $validatedData['consignee_address'],
                'payment_term' => $validatedData['payment_term'],
                'vehicle_detail' => $validatedData['vehicle_detail'],
                'freight' => $validatedData['freight'] ?? 0,
                'loading' => $validatedData['loading'] ?? 0,
                'insurance' => $validatedData['insurance'] ?? 0,
                'status' => $validatedData['status'] ?? 'pending',
            ]);

            // Update extra table
            $extra = $do->extra; // relationship

            $extra->update([
                'gauge_6mm' => $validatedData['gauge_6mm'] ?? 0,
                'gauge_8mm' => $validatedData['gauge_8mm'] ?? 0,
                'gauge_10mm' => $validatedData['gauge_10mm'] ?? 0,
                'gauge_12mm' => $validatedData['gauge_12mm'] ?? 0,
                'gauge_16mm' => $validatedData['gauge_16mm'] ?? 0,
                'gauge_20mm' => $validatedData['gauge_20mm'] ?? 0,
                'gauge_25mm' => $validatedData['gauge_25mm'] ?? 0,
                'gauge_28mm' => $validatedData['gauge_28mm'] ?? 0,
                'gauge_32mm' => $validatedData['gauge_32mm'] ?? 0,

                'remark_6mm' => $validatedData['remark_6mm'] ?? null,
                'remark_8mm' => $validatedData['remark_8mm'] ?? null,
                'remark_10mm' => $validatedData['remark_10mm'] ?? null,
                'remark_12mm' => $validatedData['remark_12mm'] ?? null,
                'remark_16mm' => $validatedData['remark_16mm'] ?? null,
                'remark_20mm' => $validatedData['remark_20mm'] ?? null,
                'remark_25mm' => $validatedData['remark_25mm'] ?? null,
                'remark_28mm' => $validatedData['remark_28mm'] ?? null,
                'remark_32mm' => $validatedData['remark_32mm'] ?? null,
            ]);

            DB::commit();

            return redirect()
                ->route('primary_tmt.index')
                ->with('message', 'TMT Sale updated successfully!')
                ->with('type', 'success');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors([
                'error' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }

    public function sale_destroy($id)
    {
        DB::beginTransaction();

        try {
            // Fetch the sale
            $sale = PrimaryTmtSale::findOrFail($id);

            // Delete related extra
            if ($sale->do && $sale->do->extra) {
                $sale->do->extra->delete();
            }

            // Delete related DO
            if ($sale->do) {
                $sale->do->delete();
            }

            // Delete related bill
            if ($sale->bill) {
                $sale->bill->delete();
            }

            // Finally delete the sale itself
            $sale->delete();

            DB::commit();

            return redirect()
                ->route('primary_tmt.index')
                ->with('message', 'Sale and all related records deleted successfully!')
                ->with('type', 'success');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

//-------------------------- Sale Order Ends-----------------------------//
//-------------------------- Billing Starts-----------------------------//

    public function primary_tmt_bill_index()
    {
        $fromDate = Carbon::now()->subDays(14)->toDateString();

        $bills = PrimaryTmtBill::with([
            'sale:id,party_id',       // only sale id + party_id
            'sale.party:id,name'
        ])
        ->whereDate('invoice_date', '>=', $fromDate)
        ->orderBy('invoice_date', 'desc')
        ->paginate(30);

        return view('primary_tmt.bill.bill_index', [
            'bills' => $bills,
        ]);
    }

    public function create_bill($sale_id = null)
    {
        // Check if sale id exists
        $exists = PrimaryTmtSale::where('id', $sale_id)->exists();

        // If not found → you can redirect OR send flag to view
        if (!$exists) {
            return redirect()->back()->with('error', 'Sale not found!');
        }

        // Send only the ID to the view
        return view('primary_tmt.bill.bill_create', compact('sale_id'));
    }

    public function sale_bill_left()
    {
        $fromDate = Carbon::now()->subDays(14)->toDateString();

        $sales = PrimaryTmtSale::with([
            'party:id,name'   // fetch only party id + name
        ])
        ->where('has_bill', 0)                      // ❗ only sales without bill
        ->whereDate('dispatch_date', '>=', $fromDate)
        ->orderBy('dispatch_date', 'desc')
        ->paginate(30);

        return view('primary_tmt.bill.sale_bill_left', [
            'sales' => $sales,
        ]);
    }

    public function store_bill(Request $request)
    {
        // Validate input
        $validatedData = $request->validate([
            'sale_id'        => 'required|exists:primary_tmt_sales,id',
            'invoice_date'   => 'required|date',
            'invoice_number' => 'required|string',
            'purchase_amount'=> 'required|numeric',
            'sale_amount'    => 'required|numeric',
        ]);

        // Add created_by
        $validatedData['created_by'] = Auth::id();

        // Fetch sale to check duplicates or update flags
        $sale = PrimaryTmtSale::findOrFail($validatedData['sale_id']);

        // Check if bill already exists for this sale
        if ($sale->bill) {
            return back()
                ->withInput()
                ->withErrors(['already_exists' => 'Bill already created for this sale.']);
        }

        // Prepare data to insert into bill table
        $billData = [
            'ptmt_sale_id'   => $validatedData['sale_id'],
            'invoice_date'   => $validatedData['invoice_date'],
            'invoice_number' => $validatedData['invoice_number'],
            'purchase_amount'=> $validatedData['purchase_amount'],
            'sale_amount'    => $validatedData['sale_amount'],
            'payment_amount' => 0,                     // default
            'payment_date'   => null,                  // default
            'order_by'       => $sale->party->party_name ?? 'Unknown',
            'created_by'     => $validatedData['created_by'],
        ];

        // Create Bill
        PrimaryTmtBill::create($billData);

        // Update has_bill flag in sale
        $sale->update(['has_bill' => 1]);

        // Redirect with success
        return redirect()
            ->route('primary_tmt.bill_index')
            ->with('message', 'Bill created successfully!')
            ->with('type', 'success');
    }

    public function edit_bill($bill_id)
    {
        $bill = PrimaryTmtBill::findOrFail($bill_id);
        return view('primary_tmt.bill.bill_edit', compact('bill'));
    }

    public function update_bill(Request $request, $bill_id)
    {
        // Validate input
        $validatedData = $request->validate([
            'invoice_date'   => 'required|date',
            'invoice_number' => 'required|string',
            'purchase_amount'=> 'required|numeric',
            'sale_amount'    => 'required|numeric',
        ]);

        // Fetch bill
        $bill = PrimaryTmtBill::findOrFail($bill_id);

        // Update bill
        $bill->update($validatedData);

        // Redirect with success
        return redirect()
            ->route('primary_tmt.bill_index')
            ->with('message', 'Bill updated successfully!')
            ->with('type', 'success');
    }

    public function bill_destroy(PrimaryTmtBill $PrimaryTmtBill)
    {
        // get the sale linked to this bill
        $sale = $PrimaryTmtBill->sale;

        // delete the bill
        $PrimaryTmtBill->delete();

        // update sale has_bill back to 0
        if ($sale) {
            $sale->update(['has_bill' => 0]);
        }

        return redirect()->back()->with('success', 'TMT Bill deleted successfully!');
    }


//-------------------------- Billing  Ends-----------------------------//
//------------------------------- DO Starts ------------------------------------//

    public function primary_tmt_do_index()
    {
        $fromDate = Carbon::now()->subDays(14)->toDateString();

        $dos = PrimaryTmtDo::with([
            'sale:id,total_qty',   // only fetch id, ptmt_sale_id, and total_qty from sale
            'party:id,name'                     // only fetch id and name from party
        ])
        ->whereDate('do_date', '>=', $fromDate)
        ->orderBy('do_date', 'desc')
        ->paginate(30);

        return view('primary_tmt.do.do_index', [
            'dos' => $dos,
        ]);
    }


    public function viewdo($sale_id)
    {
        // load sale + do + do extra together
        $viewdo = PrimaryTmtSale::with([
            'do.extra',
            'party',
            'order'
        ])->findOrFail($sale_id);

        return view('primary_tmt.do.viewdo', compact('viewdo'));
    }

//------------------------------- DO Ends ------------------------------------//

}
