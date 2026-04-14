<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Party;
use App\Models\PrimarySaleBook;
use App\Models\PrimarySauda;
use App\Models\SaleBook;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrimaryController extends Controller
{

    public function party()
    {
        $parties = Party::orderBy('name')->latest()->get();
        return view('primary.party', compact('parties'));
    }

    public function create($party_id = null)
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

        return view('primary.create', compact('party', 'brands'));
    }

    // Convert all string values to lowercase and trim
    private function processData($data){
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strtolower($value));
            }
        }
        return $data;
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'party_id' => 'required|exists:parties,id',
            'order_date' => 'required|date',
            'rate' => 'required|numeric',
            'qty_booked' => 'required|numeric',
            'material_type' => 'required|in:straight,bend', // Allow only 'straight' or 'bend'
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

        $processedData = $this->processData($validatedData);
        $PrimarySaleBook = PrimarySaleBook::create($processedData);

        // Get the party name
        $partyName = Party::find($request->party_id)->name;
        // Set the message with the party name
        $message = "Sale sauda for {$partyName} created successfully!";
        // Redirect with the message and type
        return redirect()->route('salebook.primary_index')->with('message', $message)->with('type', 'success');
    }

    public function edit(PrimarySaleBook $PrimarySaleBook)
    {
        $party = $PrimarySaleBook->party;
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
        return view('primary.edit', compact('PrimarySaleBook', 'party', 'brands'));
    }

    public function update(Request $request, PrimarySaleBook $PrimarySaleBook)
    {
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'party_id' => 'required|exists:parties,id',
            'order_date' => 'required|date',
            'rate' => 'required|numeric',
            'qty_booked' => 'required|numeric',
            'material_type' => 'required|in:straight,bend', // Allow only 'straight' or 'bend'
            'size_6mm' => 'nullable|numeric', // Changed to nullable and corrected the key
            'size_8mm' => 'nullable|numeric',
            'size_10mm' => 'nullable|numeric',
            'size_12mm' => 'nullable|numeric',
            'size_16mm' => 'nullable|numeric',
            'size_20mm' => 'nullable|numeric',
            'size_25mm' => 'nullable|numeric',
            'size_28mm' => 'nullable|numeric',
            'size_32mm' => 'nullable|numeric',
        ]);

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        $processedData = $this->processData($validatedData);
        $PrimarySaleBook->update($processedData);

        // Get the party name
        $partyName = Party::find($request->party_id)->name;
        // Set the message with the party name
        $message = "Purchase for {$partyName} updated successfully!";
        // Redirect with the message and type
        return redirect()->route('salebook.primary_index')->with('message', $message)->with('type', 'success');
    }



    // Create Sale for Primary Sale Book ----------------------

    public function createsale($PrimarySaleBook_id = null)
    {
        $PrimarySaleBook = $PrimarySaleBook_id ? PrimarySaleBook::find($PrimarySaleBook_id) : null;
        return view('primary.createsale', compact('PrimarySaleBook'));
    }


    public function createstore1(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'order_id' => 'required|exists:primary_sale_books,id',
            'dispatch_date' => 'required|date',
            'sale_bill' => 'required|numeric',
            'purchase_bill' => 'required|numeric',
            'invoice_number' => 'required|string|max:255',
            'payment_terms' => 'required|in:invoice,advanced,5-7 days',
            'qty_booked' => 'required|numeric',
            'size_6mm' => 'sometimes|numeric',
            'size_8mm' => 'sometimes|numeric',
            'size_10mm' => 'sometimes|numeric',
            'size_12mm' => 'sometimes|numeric',
            'size_16mm' => 'sometimes|numeric',
            'size_20mm' => 'sometimes|numeric',
            'size_25mm' => 'sometimes|numeric',
            'size_28mm' => 'sometimes|numeric',
            'size_32mm' => 'sometimes|numeric',
        ]);

        // Set default values to 0 for size fields if they are not provided
        $validatedData['size_6mm'] = $validatedData['size_6mm'] ?? 0;
        $validatedData['size_8mm'] = $validatedData['size_8mm'] ?? 0;
        $validatedData['size_10mm'] = $validatedData['size_10mm'] ?? 0;
        $validatedData['size_12mm'] = $validatedData['size_12mm'] ?? 0;
        $validatedData['size_16mm'] = $validatedData['size_16mm'] ?? 0;
        $validatedData['size_20mm'] = $validatedData['size_20mm'] ?? 0;
        $validatedData['size_25mm'] = $validatedData['size_25mm'] ?? 0;
        $validatedData['size_28mm'] = $validatedData['size_28mm'] ?? 0;
        $validatedData['size_32mm'] = $validatedData['size_32mm'] ?? 0;


        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        $processedData = $this->processData($validatedData);
        //dd($processedData);
        $PrimarySauda = PrimarySauda::create($processedData);

        // Set the message with the party name
        $message = "Sale created successfully!";
        // Redirect with the message and type
        return redirect()->route('salebook.primary_index')->with('message', $message)->with('type', 'success');
    }

    public function createstore2(Request $request)
    {
        $validatedData = $request->validate([
            'order_id' => 'required|exists:primary_sale_books,id',
            'dispatch_date' => 'required|date',
            'sale_bill' => 'required|numeric',
            'purchase_bill' => 'required|numeric',
            'invoice_number' => 'required|string|max:255',
            'payment_terms' => 'required|in:invoice,advanced,5-7 days',
            'qty_booked' => 'required|numeric',
            'size_6mm' => 'sometimes|numeric',
            'size_8mm' => 'sometimes|numeric',
            'size_10mm' => 'sometimes|numeric',
            'size_12mm' => 'sometimes|numeric',
            'size_16mm' => 'sometimes|numeric',
            'size_20mm' => 'sometimes|numeric',
            'size_25mm' => 'sometimes|numeric',
            'size_28mm' => 'sometimes|numeric',
            'size_32mm' => 'sometimes|numeric',
        ]);

        $saleBook = PrimarySaleBook::with('primarysauda')->find($request->order_id);

        $sizes = ['size_6mm', 'size_8mm', 'size_10mm', 'size_12mm', 'size_16mm',
                'size_20mm', 'size_25mm', 'size_28mm', 'size_32mm'];

        foreach ($sizes as $size) {
            $value = $validatedData[$size] ?? 0;
            $bookedTotal = $saleBook->primarysauda->sum($size);
            $availableQuantity = $saleBook->{$size} - $bookedTotal;

            if ($value > $availableQuantity) {
                return redirect()->back()
                    ->withErrors([$size => "The quantity for $size exceeds available stock ($availableQuantity)"])
                    ->withInput();
            }
        }

        foreach ($sizes as $size) {
            $validatedData[$size] = $validatedData[$size] ?? 0;
        }

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        PrimarySauda::create($validatedData);

        return redirect()->route('salebook.primary_index')
            ->with('message', 'Sale created successfully!')
            ->with('type', 'success');
    }


    public function createstore(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'order_id' => 'required|exists:primary_sale_books,id',
        'dispatch_date' => 'required|date',
        'sale_bill' => 'required|numeric',
        'purchase_bill' => 'required|numeric',
        'invoice_number' => 'required|string|max:255',
        'payment_terms' => 'required|in:invoice,advanced,5-7 days',
        'qty_booked' => 'required|numeric',
        'size_6mm' => 'sometimes|numeric',
        'size_8mm' => 'sometimes|numeric',
        'size_10mm' => 'sometimes|numeric',
        'size_12mm' => 'sometimes|numeric',
        'size_16mm' => 'sometimes|numeric',
        'size_20mm' => 'sometimes|numeric',
        'size_25mm' => 'sometimes|numeric',
        'size_28mm' => 'sometimes|numeric',
        'size_32mm' => 'sometimes|numeric',
    ]);

    // Get the sale book with loaded relationships
    $saleBook = PrimarySaleBook::with(['primarysauda' => function($q) {
        $q->select('order_id', 'size_6mm', 'size_8mm', 'size_10mm',
                  'size_12mm', 'size_16mm', 'size_20mm',
                  'size_25mm', 'size_28mm', 'size_32mm');
    }])->find($request->order_id);

    if (!$saleBook) {
        return redirect()->back()
            ->withErrors(['order_id' => 'Invalid order selected'])
            ->withInput();
    }

    // Define all size fields to check
    $sizes = [
        'size_6mm', 'size_8mm', 'size_10mm',
        'size_12mm', 'size_16mm', 'size_20mm',
        'size_25mm', 'size_28mm', 'size_32mm'
    ];

    // Validate available quantities for each size
    foreach ($sizes as $size) {
        $requestedQty = $validatedData[$size] ?? 0;
        $bookedQty = $saleBook->primarysauda->sum($size);
        $availableQty = $saleBook->{$size} - $bookedQty;

        if ($requestedQty > $availableQty) {
            $sizeName = str_replace('_', ' ', substr($size, 5)); // "6mm" instead of "size_6mm"
            return redirect()->back()
                ->withErrors([$size => "Requested $sizeName quantity ($requestedQty) exceeds available stock ($availableQty)"])
                ->withInput();
        }
    }

    // Set default values for sizes not provided
    foreach ($sizes as $size) {
        $validatedData[$size] = $validatedData[$size] ?? 0;
    }

    // Set system fields
    $validatedData['status'] = 1;
    $validatedData['user_id'] = Auth::id();

    // Create the new primary sauda record
    try {
        PrimarySauda::create($validatedData);

        return redirect()->route('salebook.primary_index')
            ->with('message', 'Sale record created successfully!')
            ->with('type', 'success');

    } catch (\Exception $e) {
        return redirect()->back()
            ->withErrors(['error' => 'Failed to create record: ' . $e->getMessage()])
            ->withInput();
    }
}





//---------------------------SaleBook Primary ----------------------------------------

    public function primary_salebook_index(Request $request)
    {
        $query = PrimarySaleBook::query()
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
            : $query->paginate(25);

        $parties = Party::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 1);
        })->pluck('name', 'id');

        return view('primary.index', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties
        ]);
    }


    public function primary_salebook_completed(Request $request)
    {
        $query = PrimarySaleBook::query()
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

        $PrimarySaleBooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(25);

        $parties = Party::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 2);
        })->pluck('name', 'id');

        return view('primary.completed', [
            'salebooks' => $PrimarySaleBooks,
            'parties' => $parties
        ]);
    }

    public function primary_salebook_deactivated(Request $request)
    {
        $query = PrimarySaleBook::query()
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

        $PrimarySaleBooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(25);

        $parties = Party::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 0);
        })->pluck('name', 'id');

        return view('primary.deactivated', [
            'salebooks' => $PrimarySaleBooks,
            'parties' => $parties
        ]);
    }


    public function primary_salebook_report(Request $request)
    {
        $query = PrimarySaleBook::query()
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


        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId)
                ->whereBetween('order_date', [
                    now()->subMonths(12),
                    now()
                ])
                ->orderByDesc('order_date');
        }

        //$primarySaleBooks = $request->has('party_id') || $request->has('brand_id')
        //    ? $query->get()
        //    : $query->paginate(25);

        $primarySaleBooks = $query->paginate(25);

        $parties = Party::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 1);
        })->pluck('name', 'id');

        $brands = Brand::with('plant')
                ->whereHas('primarySaleBooks', function ($query) {
                    $query->where('status', 1);
                })
                ->get()
                ->mapWithKeys(function ($brand) {
                    return [$brand->id => $brand->name . ' (' . $brand->plant->plant_name . ')'];
                });

        return view('primary.report', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties,
            'brands' => $brands
        ]);
    }


    public function primary_salebook_report2(Request $request)
    {
        $query = PrimarySaleBook::query()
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
            : $query->paginate(25);

        $parties = Party::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 1);
        })->pluck('name', 'id');

        $brands = Brand::whereHas('primarySaleBooks', function ($query) {
            $query->where('status', 1);
        })->pluck('name', 'id');

        return view('primary.report', [
            'salebooks' => $primarySaleBooks,
            'parties' => $parties,
            'brands' => $brands
        ]);
    }

//-------------- Ends ------------------
//-------------- Toggle Status ------------------
    public function toggleStatus(PrimarySaleBook $primarySaleBook, $status)
    {

        if (!$primarySaleBook) {
            return redirect()->back()->with('error', 'Sale Book not found');
        }

        // Validate the status input
        if (!in_array($status, [0, 1, 2])) {
            return redirect()->back()->with('error', 'Invalid status provided');
        }

        // Update the status
        $primarySaleBook->status = $status;
        $primarySaleBook->save();

        // Prepare success messages based on status
        switch ($status) {
            case 0:
                $message = 'Sale Book '.strtoupper($primarySaleBook->party->name).' deactivated successfully!';
                break;
            case 1:
                $message = 'Sale Book '.strtoupper($primarySaleBook->party->name).' activated successfully!';
                break;
            case 2:
                $message = 'Sale Book '.strtoupper($primarySaleBook->party->name).' marked as complete successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }


    public function destroy(PrimarySaleBook $primarySaleBook)
    {
        $primarySaleBook->delete();
        //return redirect()->route('salebook.index')->with('message', 'Sale book deleted successfully!')->with('type', 'success');
        return redirect()->back()->with('success', 'Salebook deleted successfully!');
    }


    public function destroyPrimarySauda(PrimarySauda $primarySauda)
    {
        $primarySauda->delete();
        return redirect()->back()->with('success', 'Primary Sauda deleted successfully!');
    }

}
