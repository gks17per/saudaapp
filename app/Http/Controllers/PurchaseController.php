<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\Purchase;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{

//-------------------------------------------------------------------------------------------------------
// Purchase Sauda Entry -  Index,Edit,Update, Delete
//-------------------------------------------------------------------------------------------------------

   public function index(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })

            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        $plants = Plant::whereHas('purchases')->pluck('plant_name', 'id');

        return view('purchase.index', compact('purchases', 'plants'));
    }

//-----------------------------------------------

    public function toggleStatus(purchase $purchase, $status)
    {
        // Validate the status input
        if (!in_array($status, [0, 1, 2])) {
            return redirect()->back()->with('error', 'Invalid status provided');
        }

        // Update the status
        $purchase->status = $status;
        $purchase->save();

        // Prepare success messages based on status
        switch ($status) {
            case 0:
                $message = 'Purchase Order '.strtoupper($purchase->plant->name).' deactivated successfully!';
                break;
            case 1:
                $message = 'Purchase Order '.strtoupper($purchase->plant->name).' activated successfully!';
                break;
            case 2:
                $message = 'Purchase Order '.strtoupper($purchase->plant->name).' marked as complete successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }


    public function toggleStatusold(purchase $purchase)
    {
        $status = $purchase->status == 1? 0 : 1;
        $purchase->status = $status;
        $purchase->save();
        $message = $status == 1? 'Purchase Order '.strtoupper($purchase->plant->name).' activated successfully!' : 'Purchase Order '.strtoupper($purchase->plant->name).' deactivated successfully!';
        return redirect()->back()->with('success', $message);
    }



//-----------------------------------------------

    public function create($plant_id = null)
    {
        $plant = $plant_id ? Plant::find($plant_id) : null;
        $brands = $plant ? $plant->brands()->select('id', 'name')->get()->pluck('name', 'id') : null;
        return view('purchase.create', compact('plant', 'brands'));
    }

//-----------------------------------------------

    // Convert all string values to lowercase and trim
    private function processData($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }

//-----------------------------------------------

    public function store(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'plant_id' => 'required|exists:plants,id',
            'purchase_date' => 'required|date',
            'rate' => 'required|numeric',
            'qty_booked' => 'required|numeric',
            'division' => 'required|numeric',
            'material_type' => 'required|string',
        ]);

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        $processedData = $this->processData($validatedData);

        $purchase = purchase::create($processedData);

        // Get the party name
        $plantName = Plant::find($request->plant_id)->name;
        // Set the message with the party name
        $message = "Purchase order for {$plantName} created successfully!";
        // Redirect with the message and type
        return redirect()->route('plant.index')->with('message', $message)->with('type', 'success');
    }

//-----------------------------------------------

    public function edit(purchase $purchase)
    {
        $plant = $purchase->plant;
        $brands = $plant ? $plant->brands()->select('id', 'name')->get()->pluck('name', 'id') : null;
        return view('purchase.edit', compact('purchase', 'plant', 'brands'));
    }

//-----------------------------------------------

    public function update(Request $request, purchase $purchase)
    {
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'plant_id' => 'required|exists:plants,id',
            'purchase_date' => 'required|date',
            'rate' => 'required|numeric',
            'qty_booked' => 'required|numeric|min:1',
            'division' => 'required|numeric',
            'material_type' => 'required|string',
        ]);

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        $processedData = $this->processData($validatedData);
        $purchase->update($processedData);

        // Get the party name
        $plantName = Plant::find($request->plant_id)->name;
        // Set the message with the party name
        $message = "Purchase order for {$plantName} updated successfully!";
        // Redirect with the message and type
        return redirect()->route('salebook.index')->with('message', $message)->with('type', 'success');
    }

//-----------------------------------------------

    public function destroy(purchase $purchase)
    {
        $purchase->delete();
        //return redirect()->route('purchase.index')->with('message', 'Purchase Order deleted successfully!')->with('type', 'success');
        return redirect()->back()->with('success', 'Purchase Order deleted successfully!');
    }



//-------------------------------------------------------------------------------------------------------
// Division wise Index, Deactivated and Completed
//-------------------------------------------------------------------------------------------------------

//--  Raipur - 0 --
//--  Raigarh - 1 --
//--  Lodha - 2 --
//--  Other - 3 --
//--  Gyanesh - 4 --
//--  GK - 5 --
//--  Group - 6 --
//--  Psheet - 7 --
//--  NTCement - 8 --
//--  Rungta - 9 --



//----------------------------------------------- Raipur - 0 -----------------------------------------------

    public function raipur_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 0)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 0)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.raipur.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function raipur_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 0)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 0)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.raipur.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function raipur_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 0)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 0)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.raipur.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Raigarh - 1 -----------------------------------------------

    public function raigarh_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 1)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 1)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.raigarh.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function raigarh_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 1)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 1)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.raigarh.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function raigarh_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 1)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 1)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.raigarh.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

//----------------------------------------------- Lodha - 2 -----------------------------------------------

    public function lodha_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 2)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 2)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.lodha.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function lodha_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 2)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 2)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.lodha.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function lodha_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 2)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 2)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.lodha.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }



//----------------------------------------------- Other - 3 -----------------------------------------------

    public function other_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 3)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 3)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.other.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function other_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 3)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 3)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.other.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function other_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 3)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 3)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.other.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Gyanesh - 4 -----------------------------------------------

    public function gyanesh_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 4)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 4)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.gyanesh.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function gyanesh_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 4)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 4)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.gyanesh.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function gyanesh_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 4)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 4)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.gyanesh.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

//----------------------------------------------- GK - 5 -----------------------------------------------

    public function gk_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 5)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 5)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.gk.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function gk_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 5)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 5)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.gk.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function gk_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 5)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 5)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.gk.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Group - 6 -----------------------------------------------

    public function group_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 6)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 6)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.group.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function group_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 6)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 6)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.group.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function group_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 6)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 6)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.group.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Psheet - 7 -----------------------------------------------

    public function psheet_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 7)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 7)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.psheet.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function psheet_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 7)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 7)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.psheet.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function psheet_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 7)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 7)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.psheet.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }



//----------------------------------------------- NTCement - 8 -----------------------------------------------

    public function ntCement_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 8)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 8)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.ntcement.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function ntCement_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 8)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 8)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.ntcement.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function ntCement_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 8)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 8)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.ntcement.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Rungta - 9 -----------------------------------------------

    public function rungta_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 9)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 9)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.rungta.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function rungta_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 9)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 9)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.rungta.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function rungta_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 9)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 9)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.rungta.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


//----------------------------------------------- Putty - 10 -----------------------------------------------

    public function putty_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 10)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 10)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.putty.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function putty_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 10)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 10)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.putty.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function putty_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 10)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 10)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.putty.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }


    //----------------------------------------------- SMC - 11 -----------------------------------------------

    public function smc_index(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 11)
            ->where('status', 1)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 11)
                ->where('status', 1);
        })->pluck('plant_name', 'id');

        return view('purchase.smc.index', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function smc_completed(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 11)
            ->where('status', 2)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 11)
                ->where('status', 2);
        })->pluck('plant_name', 'id');

        return view('purchase.smc.completed', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }

    //-----------

    public function smc_deactivated(Request $request)
    {
        $query = Purchase::query()
            ->where('division', 11)
            ->where('status', 0)
            ->orderBy('purchase_date');

        if ($plantId = $request->input('plant_id')) {
            $query->where('plant_id', $plantId)
                ->whereBetween('purchase_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('purchase_date');
        }

        $purchases = $request->has('plant_id')
            ? $query->get() // Get all results without pagination if plant_id is provided
            : $query->paginate(250); // Paginate results if plant_id is not provided

        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 11)
                ->where('status', 0);
        })->pluck('plant_name', 'id');

        return view('purchase.smc.deactivated', [
            'purchases' => $purchases,
            'plants' => $plants
        ]);
    }





//----------------------------------------------- Old One -----------------------------------------------

    public function raipur_index_old(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 0)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 0) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 0);
        })->pluck('plant_name', 'id');
        return view('purchase.raipur.index', compact('purchases', 'plants'));
    }


    //-------------------------------------------------------------------------------------------------------

    public function raigarh_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 1)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 1) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 1);
        })->pluck('plant_name', 'id');
        return view('purchase.raigarh.index', compact('purchases', 'plants'));
    }


    //-------------------------------------------------------------------------------------------------------

    public function lodha_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 2)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 2) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 2);
        })->pluck('plant_name', 'id');
        return view('purchase.lodha.index', compact('purchases', 'plants'));
    }

    //-------------------------------------------------------------------------------------------------------

    public function other_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 3)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 3) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 3);
        })->pluck('plant_name', 'id');
        return view('purchase.other.index', compact('purchases', 'plants'));
    }


    //-------------------------------------------------------------------------------------------------------

    public function gyanesh_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 4)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 4) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 4);
        })->pluck('plant_name', 'id');
        return view('purchase.gyanesh.index', compact('purchases', 'plants'));
    }


   //-------------------------------------------------------------------------------------------------------

    public function gk_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 5)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 5) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 5);
        })->pluck('plant_name', 'id');
        return view('purchase.gk.index', compact('purchases', 'plants'));
    }

   //-------------------------------------------------------------------------------------------------------

    public function group_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 6)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 6) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 6);
        })->pluck('plant_name', 'id');
        return view('purchase.group.index', compact('purchases', 'plants'));
    }


  //-------------------------------------------------------------------------------------------------------

    public function psheet_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 7)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 7) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
            //->get();
        }
        //$purchases = $purchases->paginate(10);
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 7);
        })->pluck('plant_name', 'id');
        return view('purchase.psheet.index', compact('purchases', 'plants'));
    }

  //-------------------------------------------------------------------------------------------------------

    public function ntcement_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 8)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 8) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 8);
        })->pluck('plant_name', 'id');
        return view('purchase.ntcement.index', compact('purchases', 'plants'));
    }

    //-------------------------------------------------------------------------------------------------------

    public function rungta_index1(Request $request)
    {
        $plant_id = $request->input('plant_id');

        // Filter sale books based on the party_id query parameter
        if ($plant_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $purchases = Purchase::where('plant_id', $plant_id)
                ->where('status', 1)
                ->where('division', 9)
                ->whereBetween('purchase_date', [$startDate, $endDate])
                ->orderBy('purchase_date', 'desc')
                ->get(); // Get all results without pagination
        } else {
            $purchases = Purchase::whereNotIn('id', function($query) {
                $query->select('purchase_id')
                    ->from('sale_book_saudas')
                    ->groupBy('purchase_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('status', 1)
            ->where('division', 9) // Add this line
            ->orderBy('purchase_date', 'asc')
            ->paginate(250);
        }
        // Get unique parties that have at least one associated SaleBook
        $plants = Plant::whereHas('purchases', function ($query) {
            $query->where('division', 9);
        })->pluck('plant_name', 'id');
        return view('purchase.rungta.index', compact('purchases', 'plants'));
    }

//-------------------------------------------------------------------------------------------------------



}
