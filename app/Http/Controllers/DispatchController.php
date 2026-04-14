<?php

namespace App\Http\Controllers;

use App\Models\Dispatch;
use App\Models\DispatchProduct;
use App\Models\Party;
use App\Models\Pbillno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DispatchController extends Controller

{

    // Convert all string values to lowercase and trim
    private function processDatas($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }


    public function index()
    {
        $dispatches = Dispatch::with('products')
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->latest()
            ->paginate(10);
        $statusCounts = [
            'open' => Dispatch::where('status', 'open')->count(),
            'canceled' => Dispatch::where('status', 'canceled')->count(),
            'approved' => Dispatch::where('status', 'approved')->count(),
            'closed' => Dispatch::where('status', 'closed')->count(),
        ];
        return view('dispatch.index', compact('dispatches', 'statusCounts'));
    }

    public function statusView($status)
    {
        $dispatches = Dispatch::where('status', $status)->latest()->paginate(10);
        $statusCounts = [
            'open' => Dispatch::where('status', 'open')->count(),
            'canceled' => Dispatch::where('status', 'canceled')->count(),
            'approved' => Dispatch::where('status', 'approved')->count(),
            'closed' => Dispatch::where('status', 'closed')->count(),
        ];
        return view('dispatch.statusview', compact('dispatches', 'status', 'statusCounts'));
    }

    public function viewdo($dispatch)
    {
        // Fetch the dispatch record from the database
        $dispatch = Dispatch::findOrFail($dispatch);

        // Pass the $dispatch data to the view
        return view('dispatch.viewdo', compact('dispatch'));
    }

    public function printdo($dispatch)
    {
        // Fetch the dispatch record from the database
        $dispatch = Dispatch::findOrFail($dispatch);

        // Check if a bill exists for the dispatch
        $billExists = Pbillno::where('do_number_id', $dispatch->id)->exists();

        // Pass the $dispatch and $billExists data to the view
        return view('dispatch.printdo', compact('dispatch', 'billExists'));
    }

    public function approve(Request $request, $id)
    {
        $dispatch = Dispatch::find($id);
        $dispatch->status = 'approved';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('dispatch.index')->with('success', 'Dispatch approved successfully');
    }

    public function close(Request $request, $id)
    {
        $dispatch = Dispatch::find($id);
        $dispatch->status = 'closed';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('dispatch.index')->with('success', 'Dispatch closed successfully');
    }

    public function cancel(Request $request, $id)
    {
        $dispatch = Dispatch::find($id);
        $dispatch->status = 'canceled';
        $dispatch->description = $request->input('cancel_reason'); // Add this line
        $dispatch->save();
        return redirect()->route('dispatch.index')->with('success', 'Dispatch canceled successfully');
    }

    public function addBill(Request $request, Dispatch $dispatch)
    {
        $input = $this->sanitizeInput($request->all());
        $request->validate([
            'bill_date' => 'required|date',
            'billno' => 'required|string|unique:pbillnos,billno',
            'amount' => 'required|numeric',
            'received_amount' => 'numeric',
        ]);

        $pbillno = new Pbillno();
        $pbillno->bill_date = $input['bill_date'];
        $pbillno->billno = $input['billno'];
        $pbillno->amount = $input['amount'];
        $pbillno->received_amount = $input['received_amount'];
        $pbillno->do_number_id = $dispatch->id;
        $pbillno->created_by = Auth::id();

        if ($pbillno->save()) {
            return redirect()->route('dispatch.printdo', $dispatch)->with('success', 'Bill added successfully!');
        } else {
            return redirect()->route('dispatch.printdo', $dispatch)->with('error', 'Failed to add bill!');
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

        $pbillno = Pbillno::findOrFail($id);

        $pbillno->update([
            'bill_date' => $input['bill_date'],
            'billno' => $input['billno'],
            'amount' => $input['amount'],
            'received_amount' => $input['received_amount'],
        ]);
        $dispatch = $pbillno->do_number_id;
        return redirect()->route('dispatch.printdo', $dispatch)->with('success', 'Bill updated successfully!');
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

        $randomNumber = rand(100, 999); // Generate a random 5-digit number
        $doNumber = "AR/PSTMT/{$year}{$month}{$randomNumber}";
        return view('dispatch.create', compact('parties', 'doNumber'));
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
            'billing_via' => 'required|string',
            'fright' => 'nullable|string',
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'gauge.*' => 'required|numeric',
            'remark.*' => 'required|string',
        ], [
            'item.*.required' => 'The item field is required.',
            'remark.*.required' => 'The remarks field is required.',
            'qty.*.required' => 'The quantity field is required.',
            'qty.*.numeric' => 'The quantity must be a number.',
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
            $dispatch = new Dispatch();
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
            $dispatch->billing_via = $processedData['billing_via']; // Newly added field
            $dispatch->fright = $processedData['fright']; // Newly added field
            $dispatch->created_by = Auth::id();
            $dispatch->save();

            foreach ($processedData['item'] as $index => $item) {
                DispatchProduct::create([
                    'dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'remark' => $processedData['remark'][$index],
                    'qty' => $processedData['qty'][$index],
                    'gauge' => $processedData['gauge'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('dispatch.index')->with('message', 'Dispatch Bill created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('dispatch.index')->with('error', 'Error creating Dispatch Bill! Please Try Again');
        }
    }

    public function edit($id)
    {
        $dispatch = Dispatch::with('products')->findOrFail($id);
        $parties = Party::orderBy('name', 'asc')->get();
        return view('dispatch.edit', compact('dispatch', 'parties'));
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
            'billing_via' => 'required|string',
            'fright' => 'nullable|string',
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'gauge.*' => 'required|numeric',
            'remark.*' => 'required|string',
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
            $dispatch = Dispatch::findOrFail($id);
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
                'billing_via' => $processedData['billing_via'], // Newly added field
                'fright' => $processedData['fright'], // Newly added field
                'status' => 'open',
                'description' => null,
            ]);

            // Remove old products
            DispatchProduct::where('dispatch_id', $dispatch->id)->delete();

            // Add new products
            foreach ($processedData['item'] as $index => $item) {
                DispatchProduct::create([
                    'dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'qty' => $processedData['qty'][$index],
                    'gauge' => $processedData['gauge'][$index],
                    'remark' => $processedData['remark'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('dispatch.index')->with('message', 'Dispatch Bill updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('dispatch.index')->with('error', 'Error updating Dispatch Bill! Please Try Again');
        }
    }
        public function test()
    {
        $parties = Party::all();
        return view('dispatch.test', compact('parties'));
    }
}
