<?php

namespace App\Http\Controllers;

use App\Models\FinolexDispatch;
use App\Models\FinolexDispatchProduct;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinolexDispatchController extends Controller
{

    private function sanitizeInput($input)
    {
        return array_map(function($value) {
            return trim(strtolower($value));
        }, $input);
    }


    public function index()
    {
        $dispatches = FinolexDispatch::whereDate('created_at', '>=', now()->subDays(35))
        ->latest()
        ->paginate(30);
        return view('finolexdispatch.index', compact('dispatches'));
    }

    public function create()
    {
        $parties = Party::orderBy('name', 'asc')->get();
        $year = date('y'); // Get the current year (2 digits)
        $month = date('n'); // Get the current month (1-12)

        $randomNumber = rand(10000, 99999); // Generate a random 5-digit number
        $doNumber = "AR/Finolex/{$year}{$month}{$randomNumber}";
        return view('finolexdispatch.create', compact('parties','doNumber'));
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
            'item.*' => 'required|integer|exists:finolex_products,id',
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
            $dispatch = new FinolexDispatch();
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
                FinolexDispatchProduct::create([
                    'finolex_dispatch_id' => $dispatch->id,
                    'item_id' => $item,
                    'qty' => $processedData['qty'][$index],
                    'unit' => $processedData['unit'][$index],
                    'rate' => $processedData['rate'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('finolexdispatch.index')->with('message', 'Dispatch Bill created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('finolexdispatch.index')->with('error', 'Error creating Dispatch Bill! Please Try Again');
        }
    }


    public function edit($id)
    {
        $dispatch = FinolexDispatch::with('dispatchProducts')->findOrFail($id);
        $parties = Party::orderBy('name', 'asc')->get();
        return view('finolexdispatch.edit', compact('dispatch', 'parties'));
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
            'item.*' => 'required|integer|exists:finolex_products,id',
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
            $dispatch = FinolexDispatch::findOrFail($id);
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
            FinolexDispatchProduct::where('finolex_dispatch_id', $dispatch->id)->delete();

            // Add new products
            foreach ($processedData['item'] as $index => $item) {
                FinolexDispatchProduct::create([
                    'finolex_dispatch_id' => $dispatch->id,
                    'item_id' => $item,
                    'qty' => $processedData['qty'][$index],
                    'unit' => $processedData['unit'][$index],
                    'rate' => $processedData['rate'][$index],
                ]);
            }

            DB::commit();
            return redirect()->route('finolexdispatch.index')->with('message', 'Dispatch Bill updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('finolexdispatch.index')->with('error', 'Error updating Dispatch Bill! Please Try Again');
        }
    }



    public function viewdo($dispatch)
    {
        if (empty($dispatch)) {
            return redirect()->route('finolexdispatch.index');
        }

        $dispatch = FinolexDispatch::find($dispatch);

        if (!$dispatch) {
            return redirect()->route('finolexdispatch.index');
        }

        return view('finolexdispatch.viewdo', compact('dispatch'));
    }
}
