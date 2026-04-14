<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\sbillno;
use App\Models\SikaDispatch;
use App\Models\SikaDispatchProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SikaDispatchController extends Controller
{
    public function index()
    {
        $dispatches = SikaDispatch::whereDate('created_at', '>=', now()->subDays(35))
        ->latest()
        ->paginate(30);
        return view('sikadispatch.index', compact('dispatches'));
    }

    public function statusView($status)
    {
        $allowedStatuses = ['sika', 'bpd', 'finolex','limewash','other'];
        if (!in_array($status, $allowedStatuses)) {
            return redirect()->route('sikadispatch.index');
        }
        $dispatches = SikaDispatch::where('brand_type', $status)
        ->whereDate('created_at', '>=', now()->subDays(35))
        ->latest()
        ->paginate(30);
        return view('sikadispatch.statusview', compact('dispatches', 'status'));
    }


    public function viewdo($dispatch)
    {

        if (empty($dispatch)) {
            return redirect()->route('sikadispatch.index');
        }

        $dispatch = SikaDispatch::find($dispatch);

        if (!$dispatch) {
            return redirect()->route('sikadispatch.index');
        }

        return view('sikadispatch.viewdo', compact('dispatch'));
    }

    public function printdo($dispatch)
    {
        // Fetch the dispatch record from the database
        $dispatch = SikaDispatch::findOrFail($dispatch);

        // Check if a bill exists for the dispatch
        $billExists = sbillno::where('do_number_id', $dispatch->id)->exists();

        // Pass the $dispatch and $billExists data to the view
        return view('sikadispatch.printdo', compact('dispatch', 'billExists'));
    }

    public function approve(Request $request, $id)
    {
        $dispatch = SikaDispatch::find($id);
        $dispatch->status = 'approved';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('sikadispatch.index')->with('success', 'Dispatch approved successfully');
    }

    public function close(Request $request, $id)
    {
        $dispatch = SikaDispatch::find($id);
        $dispatch->status = 'closed';
        $dispatch->description = null;
        $dispatch->save();
        return redirect()->route('sikadispatch.index')->with('success', 'Dispatch closed successfully');
    }

    public function cancel(Request $request, $id)
    {
        $dispatch = SikaDispatch::find($id);
        $dispatch->status = 'canceled';
        $dispatch->description = $request->input('cancel_reason'); // Add this line
        $dispatch->save();
        return redirect()->route('sikadispatch.index')->with('success', 'Dispatch canceled successfully');
    }

    public function addBill(Request $request, SikaDispatch $dispatch)
    {
        $input = $this->sanitizeInput($request->all());
        $request->validate([
            'bill_date' => 'required|date',
            'billno' => 'required|string|unique:pbillnos,billno',
            'amount' => 'required|numeric',
            'received_amount' => 'numeric',
        ]);

        $sbillno = new sbillno();
        $sbillno->bill_date = $input['bill_date'];
        $sbillno->billno = $input['billno'];
        $sbillno->amount = $input['amount'];
        $sbillno->received_amount = $input['received_amount'];
        $sbillno->do_number_id = $dispatch->id;
        $sbillno->created_by = Auth::id();

        if ($sbillno->save()) {
            return redirect()->route('sikadispatch.printdo', $dispatch)->with('success', 'Bill added successfully!');
        } else {
            return redirect()->route('sikadispatch.printdo', $dispatch)->with('error', 'Failed to add bill!');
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

        $sbillno = sbillno::findOrFail($id);

        $sbillno->update([
            'bill_date' => $input['bill_date'],
            'billno' => $input['billno'],
            'amount' => $input['amount'],
            'received_amount' => $input['received_amount'],
        ]);
        $dispatch = $sbillno->do_number_id;
        return redirect()->route('sikadispatch.printdo', $dispatch)->with('success', 'Bill updated successfully!');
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
        $doNumber = "AR/SIKA/{$year}{$month}{$randomNumber}";
        return view('sikadispatch.create', compact('parties','doNumber'));
    }


    public function store(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'do_number' => 'required|string|unique:dispatches',
            'brand_type' => 'required|string',
            'date' => 'required|date',
            'order_book_by' => 'nullable|string',
            'buyer_id' => 'required|exists:parties,id',
            'consignee_id' => 'required|exists:parties,id',
            'delivery_address' => 'nullable|string',
            'delivery_tc' => 'nullable|string',
            'ptype' => 'nullable|string',
            'contact_person_number' => 'nullable|string|digits:10|',
            'remark' => 'nullable|string',
            'type' => 'nullable|string',
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'unit.*' => 'required|string',
            'rate.*' => 'required|numeric',
        ], [
            'item.*.required' => 'The item field is required.',
            'qty.*.required' => 'The quantity field is required.',
            'qty.*.numeric' => 'The quantity must be a number.',
            'rate.*.required' => 'The gauge field is required.',
            'rate.*.numeric' => 'The gauge must be a number.',
            'unit.*.required' => 'The loading field is required.',
        ]);

        //dd($validatedData);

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
            $dispatch = new SikaDispatch();
            $dispatch->do_number = $processedData['do_number'];
            $dispatch->brand_type = $processedData['brand_type'];
            $dispatch->date = $processedData['date'];
            $dispatch->buyer_id = $processedData['buyer_id'];
            $dispatch->order_book_by = $processedData['order_book_by'];
            $dispatch->consignee_id = $processedData['consignee_id'];
            $dispatch->delivery_address = $processedData['delivery_address'];
            $dispatch->contact_person_number = $processedData['contact_person_number'];
            $dispatch->remark = $processedData['remark'];
            $dispatch->delivery_tc = $processedData['delivery_tc'];
            $dispatch->ptype = $processedData['ptype'];
            $dispatch->type = $processedData['type'];
            $dispatch->created_by = Auth::id();
            $dispatch->save();

            foreach ($processedData['item'] as $index => $item) {
                SikaDispatchProduct::create([
                    'sika_dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'qty' => $processedData['qty'][$index],
                    'unit' => $processedData['unit'][$index],
                    'rate' => $processedData['rate'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('sikadispatch.index')->with('message', 'Dispatch Bill created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating edit Dispatch Bill: '. $e->getMessage());
            return redirect()->route('sikadispatch.index')->with('error', 'Error creating Dispatch Bill! Please Try Again');
        }
    }

    public function edit($id)
    {
        $dispatch = SikaDispatch::with('products')->findOrFail($id);
        $parties = Party::orderBy('name', 'asc')->get();
        return view('sikadispatch.edit', compact('dispatch', 'parties'));
    }

    public function update(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'do_number' => 'required|string|unique:dispatches,do_number,' . $id,
            'brand_type' => 'required|string',
            'date' => 'required|date',
            'order_book_by' => 'nullable|string',
            'buyer_id' => 'required|exists:parties,id',
            'consignee_id' => 'required|exists:parties,id',
            'delivery_address' => 'nullable|string',
            'delivery_tc' => 'nullable|string',
            'ptype' => 'nullable|string',
            'contact_person_number' => 'nullable|string|digits:10',
            'item.*' => 'required|string',
            'qty.*' => 'required|numeric',
            'unit.*' => 'required|string',
            'rate.*' => 'required|numeric',
        ], [
            'item.*.required' => 'The item field is required.',
            'qty.*.required' => 'The quantity field is required.',
            'qty.*.numeric' => 'The quantity must be a number.',
            'rate.*.required' => 'The gauge field is required.',
            'rate.*.numeric' => 'The gauge must be a number.',
            'unit.*.required' => 'The loading field is required.',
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
            $dispatch = SikaDispatch::findOrFail($id);
            $dispatch->update([
                'do_number' => $processedData['do_number'],
                'brand_type' => $processedData['brand_type'],
                'date' => $processedData['date'],
                'buyer_id' => $processedData['buyer_id'],
                'order_book_by' => $processedData['order_book_by'],
                'consignee_id' => $processedData['consignee_id'],
                'delivery_tc' => $processedData['delivery_tc'],
                'ptype' => $processedData['ptype'],
                'delivery_address' => $processedData['delivery_address'],
                'contact_person_number' => $processedData['contact_person_number'],
                'status' => 'open',
                'description' => null,
            ]);

            // Remove old products
            SikaDispatchProduct::where('sika_dispatch_id', $dispatch->id)->delete();

            // Add new products
            foreach ($processedData['item'] as $index => $item) {
                SikaDispatchProduct::create([
                    'sika_dispatch_id' => $dispatch->id,
                    'item' => $item,
                    'qty' => $processedData['qty'][$index],
                    'unit' => $processedData['unit'][$index],
                    'rate' => $processedData['rate'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('sikadispatch.index')->with('message', 'Dispatch Bill updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating edit Dispatch Bill: '. $e->getMessage());
            return redirect()->route('sikadispatch.index')->with('error', 'Error updating Dispatch Bill! Please Try Again');
        }
    }


    //---------------------------- For PO
    public function po_index()
    {
        return view('sikapo.index');
    }
}
