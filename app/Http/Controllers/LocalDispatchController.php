<?php

namespace App\Http\Controllers;

use App\Models\Lbillno;
use App\Models\LocalDispatch;
use App\Models\LocalDispatchProduct;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LocalDispatchController extends Controller
{
    public function index()
    {
        $dispatches = LocalDispatch::with('products')
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->latest()
            ->paginate(10);
        $statusCounts = [
            'open' => LocalDispatch::where('status', 'open')->count(),
            'canceled' => LocalDispatch::where('status', 'canceled')->count(),
            'approved' => LocalDispatch::where('status', 'approved')->count(),
            'closed' => LocalDispatch::where('status', 'closed')->count(),
        ];
        return view('ldispatch.index', compact('dispatches', 'statusCounts'));
    }

    public function viewtextdo($dispatch, Request $request)
    {
        // Fetch the dispatch record from the database
        $dispatch = LocalDispatch::findOrFail($dispatch);

        // Get additional query parameters
        $billing = $request->query('billing');
        $pincode = $request->query('pincode');
        $vehicle = $request->query('vehicle');

        // Pass the data to the view
        return view('ldispatch.viewtextdo', compact('dispatch', 'billing', 'pincode', 'vehicle'));
    }


    public function statusView($status)
    {
        $dispatches = LocalDispatch::where('status', $status)->latest()->paginate(10);
        $statusCounts = [
            'open' => LocalDispatch::where('status', 'open')->count(),
            'canceled' => LocalDispatch::where('status', 'canceled')->count(),
            'approved' => LocalDispatch::where('status', 'approved')->count(),
            'closed' => LocalDispatch::where('status', 'closed')->count(),
        ];
        return view('ldispatch.statusview', compact('dispatches', 'status', 'statusCounts'));
    }

    public function viewdo($dispatch)
    {
        // Fetch the dispatch record from the database
        $dispatch = LocalDispatch::findOrFail($dispatch);

        // Pass the $dispatch data to the view
        return view('ldispatch.viewdo', compact('dispatch'));
    }

    public function printdo($dispatch)
    {
        // Fetch the dispatch record from the database
        $dispatch = LocalDispatch::findOrFail($dispatch);

        // Check if a bill exists for the dispatch
        $billExists = Lbillno::where('do_number_id', $dispatch->id)->exists();

        // Pass the $dispatch and $billExists data to the view
        return view('ldispatch.printdo', compact('dispatch', 'billExists'));
    }

    public function approve(Request $request, $id)
    {
        $dispatch = LocalDispatch::find($id);
        $dispatch->status = 'approved';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('ldispatch.index')->with('success', 'Dispatch approved successfully');
    }

    public function close(Request $request, $id)
    {
        $dispatch = LocalDispatch::find($id);
        $dispatch->status = 'closed';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('ldispatch.index')->with('success', 'Dispatch closed successfully');
    }

    public function cancel(Request $request, $id)
    {
        $dispatch = LocalDispatch::find($id);
        $dispatch->status = 'canceled';
        $dispatch->description = $request->input('cancel_reason'); // Add this line
        $dispatch->save();
        return redirect()->route('ldispatch.index')->with('success', 'Dispatch canceled successfully');
    }

    public function addBill(Request $request, LocalDispatch $dispatch)
    {
        $input = $this->sanitizeInput($request->all());
        $request->validate([
            'bill_date' => 'required|date',
            'billno' => 'required|string|unique:pbillnos,billno',
            'amount' => 'required|numeric',
            'received_amount' => 'numeric',
        ]);

        $Lbillno = new Lbillno();
        $Lbillno->bill_date = $input['bill_date'];
        $Lbillno->billno = $input['billno'];
        $Lbillno->amount = $input['amount'];
        $Lbillno->received_amount = $input['received_amount'];
        $Lbillno->do_number_id = $dispatch->id;
        $Lbillno->created_by = Auth::id();

        if ($Lbillno->save()) {
            return redirect()->route('ldispatch.printdo', $dispatch)->with('success', 'Bill added successfully!');
        } else {
            return redirect()->route('ldispatch.printdo', $dispatch)->with('error', 'Failed to add bill!');
        }
    }

    public function updateBill(Request $request, $id)
    {
        $input = $this->sanitizeInput($request->all());
        $request->validate([
            'bill_date' => 'required|date',
            'billno' => 'required|string|unique:pbillnos,billno,'. $id,
            'amount' => 'required|numeric',
            'received_amount' => 'numeric|lte:amount'
        ]);

        $Lbillno = Lbillno::findOrFail($id);

        $Lbillno->update([
            'bill_date' => $input['bill_date'],
            'billno' => $input['billno'],
            'amount' => $input['amount'],
            'received_amount' => $input['received_amount'],
        ]);
        $dispatch = $Lbillno->do_number_id;
        return redirect()->route('ldispatch.printdo', $dispatch)->with('success', 'Bill updated successfully!');
    }

    private function sanitizeInput($input)
    {
        return array_map(function($value) {
            return trim(strtolower($value));
        }, $input);
    }

    public function create()
    {
        $parties = Party::orderBy('name', 'asc')->get();
        $year = date('y'); // Get the current year (2 digits)
        $month = date('n'); // Get the current month (1-12)

        $randomNumber = rand(10000, 99999); // Generate a random 5-digit number
        $doNumber = "AR/TMT/{$year}{$month}{$randomNumber}";
        return view('ldispatch.create', compact('parties', 'doNumber'));
    }



    // Convert all string values to lowercase and trim
    private function processDatas($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'do_number' => 'required|string|unique:dispatches',
            'date' => 'required|date',
            'order_book_by' => 'nullable|string',
            'buyer_id' => 'required|exists:parties,id',
            'purchase_order_no' => 'nullable|string',
            'document_date' => 'nullable|date',
            'consignee_id' => 'required|exists:parties,id',
            'delivery_address' => 'nullable|string',
            'contact_person_number' => 'nullable|string|digits:10|',
            'basic_rate' => 'required|numeric',
            'loading' => 'required|numeric',
            'insurance' => 'required|numeric',
            'brand' => 'required|string',
            'item.*' => 'required|string',
            'ubasic.*' => 'nullable|numeric',
            'qty.*' => 'required|numeric',
            'gauge.*' => 'required|numeric',
        ], [
            'item.*.required' => 'The item field is required.',
            'qty.*.required' => 'The quantity field is required.',
            'qty.*.numeric' => 'The quantity must be a number.',
            'ubasic.*.numeric' => 'The Ubasic must be a number.',
            'gauge.*.required' => 'The gauge field is required.',
            'gauge.*.numeric' => 'The gauge must be a number.',
        ]);

        // Preprocess the data: trim and convert to lowercase
        $processedData = array_map(function($value) {
            if (is_array($value)) {
                return array_map(function($item) {
                    return is_string($item) ? trim(strtolower($item)) : $item;
                }, $value);
            }
            return is_string($value) ? trim(strtolower($value)) : $value;
        }, $validatedData);

        try {
            DB::beginTransaction();

            // Create a new dispatch
            $dispatch = new LocalDispatch();
            $dispatch->do_number = $processedData['do_number'];
            $dispatch->date = $processedData['date'];
            $dispatch->buyer_id = $processedData['buyer_id'];
            $dispatch->order_book_by = $processedData['order_book_by'];
            $dispatch->purchase_order_no = $processedData['purchase_order_no'];
            $dispatch->document_date = $processedData['document_date'];
            $dispatch->consignee_id = $processedData['consignee_id'];
            $dispatch->delivery_address = $processedData['delivery_address'];
            $dispatch->contact_person_number = $processedData['contact_person_number'];
            $dispatch->basic_rate = $processedData['basic_rate'];
            $dispatch->loading = $processedData['loading'];
            $dispatch->insurance = $processedData['insurance'];
            $dispatch->brand = $processedData['brand'];
            $dispatch->created_by = Auth::id();
            $dispatch->save();

            foreach ($processedData['item'] as $index => $item) {
                LocalDispatchProduct::create([
                    'local_dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'ubasic' => $processedData['ubasic'][$index] ?? 0,
                    'qty' => $processedData['qty'][$index],
                    'gauge' => $processedData['gauge'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('ldispatch.index')->with('message', 'Dispatch Bill created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            //Log::error('Error creating edit Dispatch Bill: '. $e->getMessage());
            return redirect()->route('ldispatch.index')->with('error', 'Error creating Dispatch Bill! Please Try Again');
        }
    }

    public function edit($id)
    {
        $dispatch = LocalDispatch::with('products')->findOrFail($id);
        $parties = Party::orderBy('name', 'asc')->get();
        return view('ldispatch.edit', compact('dispatch', 'parties'));
    }

    public function update(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'do_number' => 'required|string|unique:dispatches,do_number,' . $id,
            'date' => 'required|date',
            'order_book_by' => 'nullable|string',
            'buyer_id' => 'required|exists:parties,id',
            'purchase_order_no' => 'nullable|string',
            'document_date' => 'nullable|date',
            'consignee_id' => 'required|exists:parties,id',
            'delivery_address' => 'nullable|string',
            'contact_person_number' => 'nullable|string|digits:10',
            'basic_rate' => 'required|numeric',
            'loading' => 'required|numeric',
            'insurance' => 'required|numeric',
            'brand' => 'required|string',
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'gauge.*' => 'required|numeric',
            'ubasic.*' => 'nullable|numeric',
        ]);

        // Preprocess the data: trim and convert to lowercase
        $processedData = array_map(function ($value) {
            if (is_array($value)) {
                return array_map(function ($item) {
                    return is_string($item) ? trim(strtolower($item)) : $item;
                }, $value);
            }
            return is_string($value) ? trim(strtolower($value)) : $value;
        }, $validatedData);

        try {
            DB::beginTransaction();

            // Update the existing dispatch
            $dispatch = LocalDispatch::findOrFail($id);
            $dispatch->update([
                'do_number' => $processedData['do_number'],
                'date' => $processedData['date'],
                'buyer_id' => $processedData['buyer_id'],
                'order_book_by' => $processedData['order_book_by'],
                'purchase_order_no' => $processedData['purchase_order_no'],
                'document_date' => $processedData['document_date'],
                'consignee_id' => $processedData['consignee_id'],
                'delivery_address' => $processedData['delivery_address'],
                'contact_person_number' => $processedData['contact_person_number'],
                'basic_rate' => $processedData['basic_rate'],
                'loading' => $processedData['loading'],
                'insurance' => $processedData['insurance'],
                'brand' => $processedData['brand'],
                'status' => 'open',
                'description' => null,
            ]);

            // Remove old products
            LocalDispatchProduct::where('local_dispatch_id', $dispatch->id)->delete();

            // Add new products
            foreach ($processedData['item'] as $index => $item) {
                LocalDispatchProduct::create([
                    'local_dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'ubasic' => $processedData['ubasic'][$index] ?? 0,
                    'qty' => $processedData['qty'][$index],
                    'gauge' => $processedData['gauge'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('ldispatch.index')->with('message', 'Dispatch Bill updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            //Log::error('Error creating edit Dispatch Bill: '. $e->getMessage());
            return redirect()->route('ldispatch.index')->with('error', 'Error updating Dispatch Bill! Please Try Again');
        }
    }
        public function test()
    {
        $parties = Party::all();
        return view('ldispatch.test', compact('parties'));
    }
}
