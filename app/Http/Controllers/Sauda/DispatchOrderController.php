<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Party;
use App\Models\Sauda\DispatchOrder;
use App\Models\Sauda\TmtDispatchDoDetail;
use App\Models\Sauda\TmtDispatchSectionDetail;
use App\Models\Sauda\TmtPartyOrder;
use App\Models\Sauda\TmtVendorOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DispatchOrderController extends Controller
{

    //To process the input data by converting strings to lowercase and trimming whitespace
    private function processData(array $data)
    {
        foreach ($data as $key => $value) {

            // Handle normal strings
            if (is_string($value)) {
                $data[$key] = strtolower(trim($value));
            }

            // Handle array inputs like item[], unit[]
            if (is_array($value)) {
                $data[$key] = array_map(function ($v) {
                    return is_string($v) ? strtolower(trim($v)) : $v;
                }, $value);
            }
        }

        return $data;
    }

    //To Select the Purchase for Sale Order
    public function selectpurchase(DispatchOrder $dispatchOrder)
    {
        $dispatchOrder->load('doDetail');

        $dispatchOrder_id = $dispatchOrder->id;

        $brandId = $dispatchOrder->doDetail?->plant_brand;

        $vendorOrders = TmtVendorOrder::where('status', 1)
            ->where('brand_id', $brandId)
            ->orderBy('purchase_date', 'asc')
            ->get();

        return view('sauda.dispatch.selectPurchase', compact('dispatchOrder_id', 'vendorOrders'));
    }


    //To Change the Purchase for Sale Order
    public function changeVendor(DispatchOrder $dispatchOrder)
    {
        $vendorOrders = TmtVendorOrder::select('*')
            ->where('status', 1) // Add this line to filter by status
            ->orderBy('purchase_date', 'asc')
            ->get();

        return view('sauda.dispatch.changePurchase', compact('dispatchOrder', 'vendorOrders'));
    }


    public function updateVendor(DispatchOrder $dispatchOrder, TmtVendorOrder $vendorOrder)
    {
        if ($vendorOrder->status != 1) {
            return back()->with([
                'message' => 'Selected Vendor Order is not active.',
                'type' => 'danger'
            ]);
        }

        if ($dispatchOrder->vendor_order_id == $vendorOrder->id) {
            return back()->with([
                'message' => 'This vendor is already assigned.',
                'type' => 'info'
            ]);
        }

        $dispatchQty = $dispatchOrder->qty_booked;

        $usedQty = DispatchOrder::where('vendor_order_id', $vendorOrder->id)
                    ->sum('qty_booked');

        $remainingQty = $vendorOrder->qty_booked - $usedQty;

        if ($remainingQty < $dispatchQty) {
            return back()->with([
                'message' => 'Vendor does not have enough remaining quantity.',
                'type' => 'danger'
            ]);
        }

        $dispatchOrder->update([
            'vendor_order_id' => $vendorOrder->id,
            'vendorChanged' => 1,
        ]);

        return redirect()
            ->route('vendorOrder.index')
            ->with([
                'message' => 'Vendor Order changed successfully.',
                'type' => 'success'
            ]);
    }



    //Sales Order Form with Do and all imp fields
    public function dispatchOrderFormOld(TmtPartyOrder $partyOrder)
    {
        $doNumber = "";

        $brands = Brand::with('plant:id,plant_name')
            ->select('id', 'name', 'plant_id')
            ->orderBy('name', 'asc')
            ->get()
            ->mapWithKeys(function ($brand) {
                return [
                    $brand->id => $brand->name . ' (' . optional($brand->plant)->plant_name . ')'
                ];
            });

        $partyOrder->load('party:id,name,address,gst');

        return view('sauda.dispatch.createDispatchOrder', [
            'TmtPartyOrder'  => $partyOrder,
            'doNumber'       => $doNumber,
            'brands'         => $brands,
        ]);
    }


    public function dispatchOrderForm(TmtPartyOrder $partyOrder)
    {

        // total dispatched qty
        $dispatchedQty = TmtDispatchSectionDetail::whereRelation(
                'dispatchOrder',
                'party_order_id',
                $partyOrder->id
            )->sum('qty');

        // available qty
        $availableQty = $partyOrder->qty_booked - $dispatchedQty;

        // stop if negative
        if ($availableQty <= 0) {
            return redirect()
                ->back()
                ->with('error', 'Dispatch quantity exceeded. Qty not available.');
        }

        // allowed qty
        $allowedQty = $availableQty + 0.5; // adding 0.5 MT tolerance
        $doNumber = "";

        $partyOrder->load('party:id,name,address,gst');

        $brands = Brand::with('plant:id,plant_name')
            ->select('id', 'name', 'plant_id')
            ->orderBy('name', 'asc')
            ->get()
            ->mapWithKeys(function ($brand) {
                return [
                    $brand->id => $brand->name . ' (' . optional($brand->plant)->plant_name . ')'
                ];
            });

        return view('sauda.dispatch.createDispatchOrder', [
            'TmtPartyOrder' => $partyOrder,
            'doNumber'      => $doNumber,
            'brands'        => $brands,
            'availableQty'  => $availableQty,
            'allowedQty'    => $allowedQty,
        ]);
    }

    public function dispatch_store(Request $request)
    {
        // 1️⃣ Validate
        $validatedData = $request->validate([
            'party_order_id' => 'required|exists:tmt_party_orders,id',
            'plant_brand' => 'required|exists:brands,id',
            'dispatch_date' => 'required|date',
            'qty_booked' => 'required|numeric',
            'sale_plus' => 'required|numeric',

            // DO validation
            'do_number' => 'nullable|string|max:50',
            'do_date' => 'required|date',
            'billing_via' => 'required|string',
            'consignee_name' => 'required|string|max:255',
            'consignee_gst' => 'required|string|max:20',
            'consignee_address' => 'required|string|max:255',
            'payment_term' => 'required|string|max:50',
            'vehicle_detail' => 'required|string|max:255',
            'freight' => 'required|string|max:50',
            'loading' => 'nullable|numeric',
            'insurance' => 'nullable|numeric',

            // Section validation
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'unit.*' => 'required|string',
            'gauge.*' => 'required|numeric',
        ]);

        // 2️⃣ Normalize (trim + lowercase)
        $validatedData = $this->processData($validatedData);

        DB::beginTransaction();

        try {
            // 3️⃣ Create Dispatch Order
            $sale = DispatchOrder::create([
                'party_order_id' => $validatedData['party_order_id'],
                'dispatch_date' => $validatedData['dispatch_date'],
                'qty_booked' => 0, // will update after sections
                'billing_via' => $validatedData['billing_via'],
                'freight' => $validatedData['freight'],
                'sale_plus' => $validatedData['sale_plus'] ?? 0,
                'user_id' => auth()->id(),
            ]);

            // 4️⃣ Create DO Details
            TmtDispatchDoDetail::create([
                'dispatch_order_id' => $sale->id,
                'do_number' => $validatedData['do_number'] ?? null,
                'do_date' => $validatedData['do_date'],
                'plant_brand' => $validatedData['plant_brand'],
                'consignee_name' => $validatedData['consignee_name'],
                'consignee_gst' => $validatedData['consignee_gst'],
                'consignee_address' => $validatedData['consignee_address'],
                'payment_terms' => $validatedData['payment_term'],
                'vehicle_details' => $validatedData['vehicle_detail'],
                'loading' => $validatedData['loading'] ?? 0,
                'insurance' => $validatedData['insurance'] ?? 0,
            ]);

            // 5️⃣ Create Section Details
            $totalQty = 0;

            foreach ($validatedData['item'] as $index => $section) {
                $qty = (float) $validatedData['qty'][$index];

                TmtDispatchSectionDetail::create([
                    'dispatch_order_id' => $sale->id,
                    'section' => $section,
                    'qty' => $qty,
                    'unit' => $validatedData['unit'][$index],
                    'gauge' => $validatedData['gauge'][$index],
                ]);

                $totalQty += $qty;
            }

            // 6️⃣ Update total quantity (server truth)
            $sale->update([
                'qty_booked' => round($totalQty, 3),
            ]);

            DB::commit();

            return redirect()
                ->route('party_order.index')
                ->with('message', 'Dispatch order, DO & sections created successfully!')
                ->with('type', 'success');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }


    public function dispatch_editOld($id)
    {
        $DispatchOrder = DispatchOrder::with([
            'doDetail',
            'sectionDetails',
        ])->findOrFail($id);


        $plant_brands = Brand::with('plant:id,plant_name')
            ->select('id', 'name', 'plant_id')
            ->orderBy('name', 'asc')
            ->get()
            ->mapWithKeys(function ($brand) {
                return [
                    $brand->id => $brand->name . ' (' . optional($brand->plant)->plant_name . ')'
                ];
            });

        //dd($DispatchOrder);

        return view('sauda.dispatch.editDispatchOrder', compact('DispatchOrder', 'plant_brands'));
    }


    public function dispatch_edit($id)
    {
        $DispatchOrder = DispatchOrder::with([
            'doDetail',
            'sectionDetails',
            'partyOrder'
        ])->findOrFail($id);

        // total dispatched qty except current dispatch order
        $dispatchedQty = TmtDispatchSectionDetail::whereRelation(
                'dispatchOrder',
                'party_order_id',
                $DispatchOrder->party_order_id
            )
            ->whereHas('dispatchOrder', function ($q) use ($DispatchOrder) {
                $q->where('id', '!=', $DispatchOrder->id);
            })
            ->sum('qty');

        // available qty
        $availableQty = $DispatchOrder->partyOrder->qty_booked - $dispatchedQty;

        // stop if no qty available
        if ($availableQty <= 0) {
            return redirect()
                ->back()
                ->with('error', 'Dispatch quantity exceeded. Qty not available.');
        }

        // allowed qty with tolerance
        $allowedQty = $availableQty + 0.5;

        $plant_brands = Brand::with('plant:id,plant_name')
            ->select('id', 'name', 'plant_id')
            ->orderBy('name', 'asc')
            ->get()
            ->mapWithKeys(function ($brand) {
                return [
                    $brand->id => $brand->name . ' (' . optional($brand->plant)->plant_name . ')'
                ];
            });

        return view('sauda.dispatch.editDispatchOrder', [
            'DispatchOrder' => $DispatchOrder,
            'plant_brands'  => $plant_brands,
            'availableQty'  => $availableQty,
            'allowedQty'    => $allowedQty,
        ]);
    }

    public function dispatch_update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'dispatch_date' => 'required|date',
            'qty_booked' => 'required|numeric',
            'plant_brand' => 'required|exists:brands,id',
            'sale_plus' => 'required|numeric',

             // DO validation
            'do_date' => 'required|date',
            'billing_via' => 'required|string',
            'consignee_name' => 'required|string|max:255',
            'consignee_gst' => 'required|string|max:20',
            'consignee_address' => 'required|string|max:255',
            'payment_term' => 'required|string|max:50',
            'vehicle_detail' => 'required|string|max:255',
            'freight' => 'required|string|max:50',
            'loading' => 'nullable|numeric',
            'insurance' => 'nullable|numeric',

            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'unit.*' => 'required|string',
            'gauge.*' => 'required|numeric',
        ]);

        $validatedData = $this->processData($validatedData);

        DB::beginTransaction();

        try {
            /** ---------------- Sale ---------------- */
            $sale = DispatchOrder::findOrFail($id);

            $sale->update([
                'dispatch_date' => $validatedData['dispatch_date'],
                'qty_booked' => 0, // recalculated later
                'billing_via' => $validatedData['billing_via'],
                'freight' => $validatedData['freight'],
                'sale_plus' => $validatedData['sale_plus'] ?? 0,
            ]);

            /** ---------------- DO ---------------- */
            $do = $sale->doDetail;

            $do->update([
                'do_date' => $validatedData['do_date'],
                'plant_brand' => $validatedData['plant_brand'],
                'consignee_name' => $validatedData['consignee_name'],
                'consignee_gst' => $validatedData['consignee_gst'],
                'consignee_address' => $validatedData['consignee_address'],
                'payment_terms' => $validatedData['payment_term'],
                'vehicle_details' => $validatedData['vehicle_detail'],
                'loading' => $validatedData['loading'] ?? 0,
                'insurance' => $validatedData['insurance'] ?? 0,
            ]);

            /** ---------------- Sections ---------------- */

            // 🔥 STEP 1: delete old sections
            $sale->sectionDetails()->delete();

            // 🔥 STEP 2: insert fresh rows
            $totalQty = 0;

            foreach ($validatedData['item'] as $index => $item) {
                $qty = (float) $validatedData['qty'][$index];

                $sale->sectionDetails()->create([
                    'section' => $item,
                    'qty' => $qty,
                    'unit' => $validatedData['unit'][$index],
                    'gauge' => $validatedData['gauge'][$index],
                ]);

                $totalQty += $qty;
            }

            /** ---------------- Final Qty ---------------- */
            $sale->update([
                'qty_booked' => round($totalQty, 3),
            ]);

            DB::commit();

            return redirect()
                ->route('party_order.index')
                ->with('message', 'Dispatch Order & Do updated successfully!')
                ->with('type', 'success');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function dispatchOrder_destroy($id)
    {
        DB::beginTransaction();

        try {
            $dispatch = DispatchOrder::findOrFail($id);

            $dispatch->delete();

            DB::commit();

            return redirect()
                ->route('party_order.index')
                ->with('message', 'Dispatch Order deleted successfully!')
                ->with('type', 'success');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    public function viewdoOld($dispatchOrder_id)
    {
        // load dispatch order + do + section together
        $dispatchOrder = DispatchOrder::with([
            'doDetail.brand:id,name',
            'sectionDetails',
        ])->findOrFail($dispatchOrder_id);

        return view('sauda.dispatch.do.viewdo', compact('dispatchOrder'));
    }

    public function viewdo($dispatchOrder_id)
    {
        // load dispatch order + do + section together
        $dispatchOrder = DispatchOrder::with([
            'doDetail.brand:id,name',
            'sectionDetails',
        ])->findOrFail($dispatchOrder_id);

        // get particular party (example id = 1)
        $ubsparty = Party::select('id','name','gst','address')->findOrFail(4);

        return view('sauda.dispatch.do.viewdo', compact('dispatchOrder','ubsparty'));
    }



}
