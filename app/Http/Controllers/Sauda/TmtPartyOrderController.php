<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Party;
use App\Models\Sauda\TmtPartyOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TmtPartyOrderController extends Controller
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



    // Open Orders
        // 1 = Active/Open, 2 = Completed/Closed, 0 = Deactivated/Canceled

        // Get Dispatch Data for a specific party order in Ajax Modal
        public function getDispatchData($id)
        {
            $order = TmtPartyOrder::query()
                ->select('id', 'party_id', 'basic_rate', 'status') // only what is needed
                ->with([
                    'party:id,name',

                    'dispatchOrders' => function ($q) {
                        $q->select(
                                'id',
                                'party_order_id',
                                'vendor_order_id',
                                'dispatch_date',
                                'qty_booked',
                                'sale_plus',
                                'purchase_plus',
                                'has_bill',
                                'created_at'
                            )
                            ->with([
                                // Bill details (only required fields)
                                'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',

                                // Vendor basic info
                                'vendorOrder:id,plant_id,basic_rate',

                                // Plant name only
                                'vendorOrder.plant:id,plant_name',

                                // Party basic info
                                'partyOrder:id,basic_rate',
                            ])
                            ->orderBy('dispatch_date', 'asc');
                    }
                ])
                ->withSum('dispatchOrders as total_dispatch_qty', 'qty_booked') // total DO qty
                ->withSum([
                    'dispatchOrders as total_billed_qty' => function ($q) {
                        $q->where('has_bill', 1);
                    }
                ], 'qty_booked')
                ->findOrFail($id);

            return view('sauda.party.models.ajaxDispatchModel', compact('order'));
        }


        public function searchParties(Request $request)
        {
            $search = $request->input('q');

            $parties = Party::where('name', 'like', "%{$search}%")
                ->orderBy('name')
                ->limit(30)
                ->get(['id', 'name']);

            return response()->json($parties);
        }

    // Index to View all active orders
        //General Active Orders
            public function index()
            {
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->where('status', 1)
                    ->orderBy('order_date', 'desc')
                    ->limit(30)
                    ->get();

                return view('sauda.party.index', compact('orders'));
            }

        //Raipur Active Orders 1
        public function indexRaipur(Request $request)
        {
            $division = 1; // coming from blade
            $divisionName = config('formdata.divisions')[$division] ?? null;
            $orders = TmtPartyOrder::query()
                ->with([
                    'party:id,name,state',
                    'brand:id,name',
                    'user:id,username',
                ])
                ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                ->withSum([
                    'dispatchOrders as billed_dispatched_qty' => function ($q) {
                        $q->where('has_bill', 1);
                    }
                ], 'qty_booked')
                ->when($division, function ($q) use ($division) {
                    $q->where('division', $division);
                })
                ->where('status', 1)
                ->orderBy(
                    Party::select('name')
                        ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                )
                ->orderBy('order_date', 'asc')
                ->get();

            return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
        }

        // Raigarh Active Orders 2
            public function indexRaigarh()
            {
                $division = 2; // coming from blade
                $divisionName = config('formdata.divisions')[$division] ?? null;
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->when($division, function ($q) use ($division) {
                        $q->where('division', $division);
                    })
                    ->where('status', 1)
                    ->orderBy(
                        Party::select('name')
                            ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                    )
                    ->orderBy('order_date', 'asc')
                    ->get();

                return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
            }

        // Rungta Active Orders 10
            public function indexRungta()
            {
                $division = 10; // coming from blade
                $divisionName = config('formdata.divisions')[$division] ?? null;
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->when($division, function ($q) use ($division) {
                        $q->where('division', $division);
                    })
                    ->where('status', 1)
                    ->orderBy(
                        Party::select('name')
                            ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                    )
                    ->orderBy('order_date', 'asc')
                    ->get();

                return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
            }

        // Gyanesh Active Orders 5
            public function indexGe()
            {
                $division = 5; // coming from blade
                $divisionName = config('formdata.divisions')[$division] ?? null;
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->when($division, function ($q) use ($division) {
                        $q->where('division', $division);
                    })
                    ->where('status', 1)
                    ->orderBy(
                        Party::select('name')
                            ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                    )
                    ->orderBy('order_date', 'asc')
                    ->get();

                return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
            }

         // SMC Active Orders 12
            public function indexSmc()
            {
                $division = 12; // coming from blade
                $divisionName = config('formdata.divisions')[$division] ?? null;
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->when($division, function ($q) use ($division) {
                        $q->where('division', $division);
                    })
                    ->where('status', 1)
                    ->orderBy(
                        Party::select('name')
                            ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                    )
                    ->orderBy('order_date', 'asc')
                    ->get();

                return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
            }

         // Other Active Orders 4
            public function indexOther()
            {
                $division = 4; // coming from blade
                $divisionName = config('formdata.divisions')[$division] ?? null;
                $orders = TmtPartyOrder::query()
                    ->with([
                        'party:id,name,state',
                        'brand:id,name',
                        'user:id,username',
                    ])
                    ->withSum('dispatchOrders as total_dispatched_qty', 'qty_booked')
                    ->withSum([
                        'dispatchOrders as billed_dispatched_qty' => function ($q) {
                            $q->where('has_bill', 1);
                        }
                    ], 'qty_booked')
                    ->when($division, function ($q) use ($division) {
                        $q->where('division', $division);
                    })
                    ->where('status', 1)
                    ->orderBy(
                        Party::select('name')
                            ->whereColumn('parties.id', 'tmt_party_orders.party_id')
                    )
                    ->orderBy('order_date', 'asc')
                    ->get();

                return view('sauda.party.index', compact('orders', 'division', 'divisionName'));
            }



//Others Imp -----------------------------------------------------------------------------------------------------------

    // Completed Orders
        public function completedIndex()
        {
        $orders = TmtPartyOrder::with([
                    'party:id,name,state',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                            'vendorOrder.plant:id,plant_name',
                        ]);
                    }
                ])
                ->where('status', 2)
                ->orderBy('id', 'desc')   // latest records first
                ->limit(30)
                ->get();

            return view('sauda.party.indexCompleted', compact('orders'));
        }

    // Deactivated/Cancled Orders
        public function deactivatedIndex()
        {
            $orders = TmtPartyOrder::with([
                'party:id,name,state',
                'dispatchOrders' => function ($q) {
                    $q->with([
                        'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number',
                        'vendorOrder.plant:id,plant_name',
                    ]);
                }
            ])
            ->where('status', 0)
            ->orderBy('id', 'desc')   // latest records first
            ->limit(30)
            ->get();

            return view('sauda.party.indexDeactivated', compact('orders'));
        }



    // Party Wise Orders
        public function partyWiseOrder(Request $request)
        {
            $query = TmtPartyOrder::query()
                ->orderByDesc('order_date'); // Latest first

            if ($partyId = $request->input('party_id')) {

                // If party selected → last 12 months
                $query->where('party_id', $partyId)
                    ->whereBetween('order_date', [
                        now()->subMonths(12),
                        now()
                    ]);

            } else {

                // If no party selected → last 15 days
                $query->whereBetween('order_date', [
                    now()->subDays(15),
                    now()
                ]);
            }

            // No pagination
            $orders = $query->get();

            // All parties (no status filter)
            $parties = Party::whereHas('TmtPartyOrders')
                    ->orderBy('name')
                    ->pluck('name', 'id');


            return view('sauda.party.partyWiseOrder', compact('orders', 'parties'));
        }


    // Select Party
        public function selectParty($party_id = null)
        {
            $parties = Party::orderBy('name')->latest()->get();
            return view('sauda.party.selectParty', compact('parties'));
        }

    // Create Order
        public function createOld($party_id = null)
        {
            $party = $party_id ? Party::find($party_id) : null;

            $brands = Brand::with('plant:id,plant_name')
                ->select('id', 'name', 'plant_id')
                ->orderBy('name', 'asc')
                ->get()
                ->mapWithKeys(function ($brand) {
                    return [
                        $brand->id => $brand->name . ' (' . optional($brand->plant)->plant_name . ')'
                    ];
                });

            return view('sauda.party.createOrder', compact('party', 'brands'));
        }

        public function create($party_id = null)
        {
            $party = $party_id ? Party::find($party_id) : null;

            $brands = Brand::selectRaw('MIN(id) as id, name')
                    ->groupBy('name')
                    ->orderBy('name', 'asc')
                    ->pluck('name', 'id');

            return view('sauda.party.createOrder', compact('party', 'brands'));
        }

    // Store Order
        public function store(Request $request)
        {
            //dd($request->all());
            $validatedData = $request->validate([
                'brand_id' => 'required|exists:brands,id',
                'party_id' => 'required|exists:parties,id',
                'order_date' => 'required|date',
                'basic_rate' => 'required|numeric',
                'qty_booked' => 'required|numeric',
                'booked_by' => 'required|string',
                'tm_name' => 'required|string',
                'division' => 'required|numeric',
                'section' => 'required|boolean',
                'trade_type' => 'required|boolean',
                'material_type' => 'required|string',
            ]);

            $validatedData['status'] = 1;
            $validatedData['user_id'] = Auth::id();

            $processedData = $this->processData($validatedData);
            $TmtPartyOrder = TmtPartyOrder::create($processedData);

            // Get the party name
            $partyName = Party::find($request->party_id)->name;
            // Set the message with the party name
            $message = "Order for {$partyName} created successfully!";
            // Redirect with the message and type
            return redirect()->route('party_order.index')->with('message', $message)->with('type', 'success');
        }

    // Edit Order
        public function edit(TmtPartyOrder $TmtPartyOrder)
        {
            $party = $TmtPartyOrder->party;
            $brands = Brand::selectRaw('MIN(id) as id, name')
                ->groupBy('name')
                ->orderBy('name', 'asc')
                ->pluck('name', 'id');

            return view('sauda.party.editOrder', compact('TmtPartyOrder', 'party', 'brands'));
        }

    // Update Order
        public function update(Request $request, TmtPartyOrder $TmtPartyOrder)
        {
            $validatedData = $request->validate([
                'brand_id' => 'required|exists:brands,id',
                'party_id' => 'required|exists:parties,id',
                'order_date' => 'required|date',
                'basic_rate' => 'required|numeric',
                'qty_booked' => 'required|numeric|min:1',
                'booked_by' => 'required|string',
                'tm_name' => 'required|string',
                'division' => 'required|numeric',
                'section' => 'required|boolean',
                'trade_type' => 'required|boolean',
                'material_type' => 'required|string',
            ]);

            $validatedData['status'] = 1;
            $validatedData['user_id'] = Auth::id();

            $processedData = $this->processData($validatedData);
            $TmtPartyOrder->update($processedData);

            // Get the party name
            $partyName = Party::find($request->party_id)->name;
            // Set the message with the party name
            $message = "Order for {$partyName} updated successfully!";
            // Redirect with the message and type
            return redirect()->route('party_order.index')->with('message', $message)->with('type', 'success');
        }


    // Delete function to delete a order
        public function destroy(TmtPartyOrder $TmtPartyOrder)
        {
            $TmtPartyOrder->delete();
            //return redirect()->route('salebook.index')->with('message', 'Sale book deleted successfully!')->with('type', 'success');
            return redirect()->back()->with('success', 'Order deleted successfully!');
        }


    // Toggle function to update the status of the Order
        public function toggleStatus(TmtPartyOrder $TmtPartyOrder, $status)
        {
            // Validate the status input
            if (!in_array($status, [0, 1, 2])) {
                return redirect()->back()->with('error', 'Invalid status provided');
            }

            // Update the status
            $TmtPartyOrder->status = $status;
            $TmtPartyOrder->save();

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

    //Divison wise Index/Competed/Deactivated Orders
    // Raipur Orders


        // Completed Orders
        public function completedRaipur()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 1)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.raipur.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedRaipur()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 1)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.raipur.deactivated', compact('orders'));
        }

        // Completed Orders
        public function completedRaigarh()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 2)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.raigarh.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedRaigarh()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 2)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.raigarh.deactivated', compact('orders'));
        }

        // Completed Orders
        public function completedRungta()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 10)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.rungta.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedRungta()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 10)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.rungta.deactivated', compact('orders'));
        }

        // Completed Orders
        public function completedOther()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 4)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.other.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedOther()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 4)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.other.deactivated', compact('orders'));
        }

        // Completed Orders
        public function completedGe()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 5)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.ge.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedGe()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 5)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.ge.deactivated', compact('orders'));
        }

        // Completed Orders
        public function completedSmc()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 12)
                ->where('tmt_party_orders.status', 2)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.smc.completed', compact('orders'));
        }

        // Deactivated/Cancled Orders
        public function deactivatedSmc()
        {
            $orders = TmtPartyOrder::with([
                    'party',
                    'dispatchOrders' => function ($q) {
                        $q->with([
                            'billDetail:id,dispatch_order_id,sale_bill_amount,purchase_bill_amount,invoice_number'
                        ]);
                    }
                ])
                ->join('parties', 'tmt_party_orders.party_id', '=', 'parties.id')
                ->where('tmt_party_orders.division', 12)
                ->where('tmt_party_orders.status', 0)
                ->orderBy('parties.name', 'asc')
                ->orderBy('tmt_party_orders.order_date', 'asc')
                ->select('tmt_party_orders.*')
                ->paginate(300);

            return view('sauda.party.divisionWise.smc.deactivated', compact('orders'));
        }
}
