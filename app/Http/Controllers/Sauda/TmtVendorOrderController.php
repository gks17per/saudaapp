<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\Sauda\TmtVendorOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TmtVendorOrderController extends Controller
{

    // Convert all string values to lowercase and trim
        private function processData($data){
            foreach ($data as $key => $value) {
                if (is_string($value)) {
                    $data[$key] = trim(strtolower($value));
                }
            }
            return $data;
        }


    // 1 = Active/Open, 2 = Completed/Closed, 0 = Deactivated/Canceled
    // Old Index to View all active orders
        public function indexOLD()
        {
            $orders = TmtVendorOrder::query()
                ->join('plants', 'tmt_vendor_orders.plant_id', '=', 'plants.id')
                ->where('tmt_vendor_orders.status', 1)
                ->orderBy('plants.plant_name', 'asc')
                ->orderBy('tmt_vendor_orders.purchase_date', 'asc')
                ->select('tmt_vendor_orders.*')
                ->get();

            return view('sauda.vendor.index', compact('orders'));
        }

    // Index function to list all vendor orders
        public function index()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('status', 1)
                ->orderBy('purchase_date', 'asc')
                ->limit(30)
                ->get();

            return view('sauda.vendor.index', compact('orders'));
        }

        // Raipur Division Wise Active Orders
        public function raipurActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 1)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.raipurActiveOrders', compact('orders'));
        }

        // Raigarh Division Wise Active Orders
        public function raigarhActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 2)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.raigarhActiveOrders', compact('orders'));
        }

        // Rungta Division Wise Active Orders
        public function rungtaActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 10)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.rungtaActiveOrders', compact('orders'));
        }

        // Rungta Division Wise Active Orders
        public function geActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 5)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.geActiveOrders', compact('orders'));
        }

        public function smcActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 12)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.smcActiveOrders', compact('orders'));
        }

        public function otherActiveOrders()
        {
            $orders = TmtVendorOrder::with([
                    'plant:id,plant_name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'partyOrder.party:id,name'
                        ]);
                    }
                ])
                ->where('division', 4)
                ->where('status', 1)
                ->orderBy(
                    Plant::select('plant_name')
                        ->whereColumn('plants.id', 'tmt_vendor_orders.plant_id')
                )
                ->orderBy('purchase_date', 'asc')
                ->get();

            return view('sauda.vendor.divisionWise.otherActiveOrders', compact('orders'));
        }

    // Index to View all completed orders
        public function completedIndex()
        {
            $orders = TmtVendorOrder::query()
                ->join('plants', 'tmt_vendor_orders.plant_id', '=', 'plants.id')
                ->where('tmt_vendor_orders.status', 2)
                ->orderBy('plants.plant_name', 'asc')
                ->orderBy('tmt_vendor_orders.purchase_date', 'asc')
                ->select('tmt_vendor_orders.*')
                ->paginate(300);

            return view('sauda.vendor.indexCompleted', compact('orders'));
        }

    // Index to View all deactivated orders
        public function deactivatedIndex()
        {
            $orders = TmtVendorOrder::query()
                ->join('plants', 'tmt_vendor_orders.plant_id', '=', 'plants.id')
                ->where('tmt_vendor_orders.status', 0)
                ->orderBy('plants.plant_name', 'asc')
                ->orderBy('tmt_vendor_orders.purchase_date', 'asc')
                ->select('tmt_vendor_orders.*')
                ->paginate(300);

            return view('sauda.vendor.indexDeactivated', compact('orders'));
        }

    // Plant Wise Orders
        public function plantWiseOrder(Request $request)
        {
            $query = TmtVendorOrder::query()
                ->orderByDesc('purchase_date'); // Latest first

            if ($plantId = $request->input('plant_id')) {

                // If plant selected → last 12 months
                $query->where('plant_id', $plantId)
                    ->whereBetween('purchase_date', [
                        now()->subMonths(12),
                        now()
                    ]);

            } else {

                // If no plant selected → last 15 days
                $query->whereBetween('purchase_date', [
                    now()->subDays(15),
                    now()
                ]);
            }

            // No pagination
            $orders = $query->get();

            // All plants (no status filter)
            $plants = Plant::whereHas('vendorOrder') // Only plants with orders
                    ->orderBy('plant_name')
                    ->pluck('plant_name', 'id');


            return view('sauda.vendor.plantWiseOrder', compact('orders', 'plants'));
        }

    // Select Vendor function to show list of plants to select a vendor for creating order
        public function selectVendor($party_id = null)
        {

            $plants = Plant::with('brands')
                ->where('status', 1)
                ->orderBy('plant_name', 'asc')
                ->get();

            return view('sauda.vendor.selectVendor', compact('plants'));
        }

    // Create function to show form for new vendor order
        public function create($plant_id = null)
        {
            $plant = $plant_id ? Plant::find($plant_id) : null;
            $brands = $plant ? $plant->brands()->select('id', 'name')->get()->pluck('name', 'id') : null;
            return view('sauda.vendor.createOrder', compact('plant', 'brands'));
        }


    // Store function to save a new vendor order
        public function store(Request $request)
        {
            //dd($request->all());
            $validatedData = $request->validate([
                'brand_id' => 'required|exists:brands,id',
                'plant_id' => 'required|exists:plants,id',
                'purchase_date' => 'required|date',
                'basic_rate' => 'required|numeric',
                'qty_booked' => 'required|numeric',
                'division' => 'required|numeric',
                'material_type' => 'required|string',
            ]);

            $validatedData['status'] = 1;
            $validatedData['user_id'] = Auth::id();
            $processedData = $this->processData($validatedData);
            $purchase = TmtVendorOrder::create($processedData);
            $message = "Order created successfully!";
            return redirect()->route('vendorOrder.index')->with('message', $message)->with('type', 'success');
        }

    // Edit function to show form for editing a order
        public function edit(TmtVendorOrder $TmtVendorOrder)
        {
            $plant = $TmtVendorOrder->plant;
            $brands = $plant ? $plant->brands()->select('id', 'name')->get()->pluck('name', 'id') : null;
            return view('sauda.vendor.editOrder', compact('TmtVendorOrder', 'plant', 'brands'));
        }

    // Update function to update a order
        public function update(Request $request, TmtVendorOrder $TmtVendorOrder)
        {
            $validatedData = $request->validate([
                'brand_id' => 'required|exists:brands,id',
                'plant_id' => 'required|exists:plants,id',
                'purchase_date' => 'required|date',
                'basic_rate' => 'required|numeric',
                'qty_booked' => 'required|numeric|min:1',
                'division' => 'required|numeric',
                'material_type' => 'required|string',
            ]);

            $validatedData['status'] = 1;
            $validatedData['user_id'] = Auth::id();

            $processedData = $this->processData($validatedData);
            $TmtVendorOrder->update($processedData);

            $message = "Vendor Order updated successfully!";
            // Redirect with the message and type
            return redirect()->route('vendorOrder.index')->with('message', $message)->with('type', 'success');
        }


    // Delete function to delete a order
        public function destroy(TmtVendorOrder $TmtVendorOrder)
        {
            $TmtVendorOrder->delete();
            //return redirect()->route('salebook.index')->with('message', 'Sale book deleted successfully!')->with('type', 'success');
            return redirect()->back()->with('success', 'Order deleted successfully!');
        }


    // Toggle status function to activate, deactivate or complete an order
        public function toggleStatus(TmtVendorOrder $TmtVendorOrder, $status)
        {
            // Validate the status input
            if (!in_array($status, [0, 1, 2])) {
                return redirect()->back()->with('error', 'Invalid status provided');
            }

            // Update the status
            $TmtVendorOrder->status = $status;
            $TmtVendorOrder->save();

            // Prepare success messages based on status
            switch ($status) {
                case 0:
                    $message = 'Order marked as deactivated successfully!';
                    break;
                case 1:
                    $message = 'Order marked as activated successfully!';
                    break;
                case 2:
                    $message = 'Order marked as complete successfully!';
                    break;
            }

            return redirect()->back()->with('success', $message);
        }


}
