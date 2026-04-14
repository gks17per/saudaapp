<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Party;
use Carbon\Carbon;
use App\Models\Purchase;
use App\Models\SaleBook;
use App\Models\SaleBookSauda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleBookController extends Controller
{

    public function index(Request $request)
    {
        $party_id = $request->input('party_id');
        return view('salebook.index');
    }

//-------------------------------------------------------------------------------------------------------
// Sale Sauda Entry -  Index,Edit,Update, Delete
//-------------------------------------------------------------------------------------------------------

    public function toggleStatusold(SaleBook $salebook)
    {
        $status = $salebook->status == 1? 0 : 1;
        $salebook->status = $status;
        $salebook->save();
        $message = $status == 1? 'Sale Book '.strtoupper($salebook->party->name).' activated successfully!' : 'Sale Book '.strtoupper($salebook->party->name).' deactivated successfully!';
        return redirect()->back()->with('success', $message);
    }

    public function toggleStatus(SaleBook $salebook, $status)
    {
        // Validate the status input
        if (!in_array($status, [0, 1, 2])) {
            return redirect()->back()->with('error', 'Invalid status provided');
        }

        // Update the status
        $salebook->status = $status;
        $salebook->save();

        // Prepare success messages based on status
        switch ($status) {
            case 0:
                $message = 'Sale Book '.strtoupper($salebook->party->name).' deactivated successfully!';
                break;
            case 1:
                $message = 'Sale Book '.strtoupper($salebook->party->name).' activated successfully!';
                break;
            case 2:
                $message = 'Sale Book '.strtoupper($salebook->party->name).' marked as complete successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }


    public function create($party_id = null)
    {
        $party = $party_id ? Party::find($party_id) : null;
        $brands = Brand::select('id', 'name')->get()->pluck('name', 'id');
        return view('salebook.create', compact('party', 'brands'));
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
        $saleBook = SaleBook::create($processedData);

        // Get the party name
        $partyName = Party::find($request->party_id)->name;
        // Set the message with the party name
        $message = "Sale sauda for {$partyName} created successfully!";
        // Redirect with the message and type
        return redirect()->route('party.index')->with('message', $message)->with('type', 'success');
    }

    //---------------------------------------

    public function edit(SaleBook $salebook)
    {
        $party = $salebook->party;
        $brands = Brand::select('id', 'name')->get()->pluck('name', 'id');
        return view('salebook.edit', compact('salebook', 'party', 'brands'));
    }

    //---------------------------------------

    public function update(Request $request, SaleBook $salebook)
    {
        $validatedData = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'party_id' => 'required|exists:parties,id',
            'order_date' => 'required|date',
            'rate' => 'required|numeric',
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
        $salebook->update($processedData);

        // Get the party name
        $partyName = Party::find($request->party_id)->name;
        // Set the message with the party name
        $message = "Sale sauda for {$partyName} updated successfully!";
        // Redirect with the message and type
        return redirect()->route('salebook.index')->with('message', $message)->with('type', 'success');
    }

    //---------------------------------------

    public function destroy(SaleBook $salebook)
    {
        $salebook->delete();
        //return redirect()->route('salebook.index')->with('message', 'Sale book deleted successfully!')->with('type', 'success');
        return redirect()->back()->with('success', 'Sale book deleted successfully!');
    }

    //---------------------------------------

    public function selectpurchase_old(SaleBook $sale_book_id)
    {
        //$purchases = purchase::orderBy('purchase_date', 'asc')->get();
        $purchases = Purchase::select('*')
        ->whereNotIn('id', function($query) {
            $query->select('purchase_id')
                ->from('sale_book_saudas')
                ->groupBy('purchase_id')
                ->havingRaw('SUM(qty_booked) >= qty_booked');
        })
        ->orderBy('purchase_date', 'asc')
        ->get();
        return view('salebook.spurchase', compact('sale_book_id', 'purchases'));
    }

    public function selectpurchase(SaleBook $sale_book_id)
    {
        $purchases = Purchase::select('*')
            ->where('status', 1) // Add this line to filter by status
            ->orderBy('purchase_date', 'asc')
            ->get();

        return view('salebook.spurchase', compact('sale_book_id', 'purchases'));
    }

    //---------------------------------------

    public function createsauda(Purchase $purchase_id, SaleBook $salebook_id)
    {
        return view('salebook.createsauda', compact('salebook_id', 'purchase_id'));
    }

    //---------------------------------------

    public function storesauda(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'sale_book_id' => 'required|exists:sale_books,id',
            'dispatch_date' => 'required|date',
            'sale_bill' => 'required|numeric',
            'purchase_bill' => 'required|numeric',
            'invoice_number' => 'required|string',
            'including_above' => 'required|boolean',
            'basic_plus' => 'required|numeric',
            'purchase_plus' => 'required|numeric',
            'payment_terms' => 'required|string', // added payment_terms validation
            'qty_booked' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($request) {
                        $saleBook = SaleBook::find($request->sale_book_id);
                        $purchase = Purchase::find($request->purchase_id);
                        $qtyLeftInSaleBook = ($saleBook->qty_booked - $saleBook->saleBookSaudas->sum('qty_booked')) + 0.550;
                        $qtyLeftInPurchaseBook = $purchase->qty_booked - $purchase->saleBookSaudas->sum('qty_booked');
                        $minQtyLeft = min($qtyLeftInSaleBook, $qtyLeftInPurchaseBook);

                        $output = "Value: $value\n";
                        $output .= "Min Qty Left: $minQtyLeft\n";
                        $output .= "Comparison Result: " . bccomp($value, $minQtyLeft, 2) . "\n";
                        // $fail($output); // Remove this line

                        if (bccomp(round($value, 2), round($minQtyLeft, 2), 2) > 0) {
                            $fail("The qty booked cannot be greater than the qty left in both sale book ({$qtyLeftInSaleBook} MT) and purchase book ({$qtyLeftInPurchaseBook} MT).");
                        }
                    },
                ],
        ]);

        if ($validatedData['payment_terms'] === 'other') {
            $validatedData['payment_terms'] = $request->input('other_payment_terms') ?? 'other';
        }

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();
        //$validatedData['payment_terms'] = $request->input('payment_terms'); // store the payment_terms value
        //dd($validatedData);
        $processedData = $this->processData($validatedData);
        //dd($processedData);
        $saleBookSauda = SaleBookSauda::create($processedData);
        // Set the message
        // Find the SaleBook instance

        $saleBook = SaleBook::find($request->sale_book_id);

        // Determine the redirect route based on division
        $redirectRoute = 'salebook.index'; // Default route
        switch ($saleBook->division) {
            case 0:
                $redirectRoute = 'salebook.raipur_index';
                break;
            case 1:
                $redirectRoute = 'salebook.raigarh_index';
                break;
            case 2:
                $redirectRoute = 'salebook.lodha_index';
                break;
            case 3:
                $redirectRoute = 'salebook.other_index';
                break;
            case 4:
                $redirectRoute = 'salebook.gyanesh_index';
                break;
            case 5:
                $redirectRoute = 'salebook.gk_index';
                break;
            case 6:
                $redirectRoute = 'salebook.group_index';
                break;
            case 7:
                $redirectRoute = 'salebook.psheet_index';
                break;
            case 8:
                $redirectRoute = 'salebook.ntcement_index';
                break;
            case 9:
                $redirectRoute = 'salebook.rungta_index';
                break;
        }// Redirect to the determined route with a success message
        return redirect()->route($redirectRoute)->with('message', 'Record created successfully!')->with('type', 'success');
    }

//-------------------------------------------------------------------------------------------------------
// Sauda Book Index,Edit,Update, Delete
//-------------------------------------------------------------------------------------------------------

    public function sauda_book()
    {
        $salesaudas = SaleBookSauda::orderBy('dispatch_date', 'asc')->get();
        return view('salebook.sauda_book', compact('salesaudas'));
    }

    //---------------------------------------

    public function edit_sauda_book($id)
    {
        $salebook_sauda = SaleBookSauda::findOrFail($id);
        return view('salebook.edit_sauda', compact('salebook_sauda'));
    }

    //---------------------------------------

    public function update_sauda_book(Request $request, $id)
    {
        $saleBookSauda = SaleBookSauda::find($id);
        $saleBook = $saleBookSauda->saleBook;
        $purchase = $saleBookSauda->purchase;

        if (!$saleBookSauda) {
            // Handle the case where the instance is not found
            abort(404);
        }

        $validatedData = $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'sale_book_id' => 'required|exists:sale_books,id',
            'dispatch_date' => 'required|date',
            'sale_bill' => 'required|numeric',
            'purchase_bill' => 'required|numeric',
            'invoice_number' => 'required|string',
            'including_above' => 'required|boolean',
            'basic_plus' => 'required|numeric',
            'purchase_plus' => 'required|numeric',
            'payment_terms' => 'required|string', // added payment_terms validation
            'qty_booked' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) use ($saleBook, $purchase, $saleBookSauda) {
                        $qtyLeftInSaleBook = ($saleBook->qty_booked - $saleBook->saleBookSaudas->sum('qty_booked') + $saleBookSauda->qty_booked) + 0.550;
                        $qtyLeftInPurchaseBook = $purchase->qty_booked - $purchase->saleBookSaudas->sum('qty_booked') + $saleBookSauda->qty_booked;
                        $minQtyLeft = min($qtyLeftInSaleBook, $qtyLeftInPurchaseBook);

                        $output = "Value: $value\n";
                        $output .= "Min Qty Left: $minQtyLeft\n";
                        $output .= "Comparison Result: " . bccomp($value, $minQtyLeft, 2) . "\n";
                        // $fail($output); // Remove this line

                        if (bccomp(round($value, 2), round($minQtyLeft, 2), 2) > 0) {
                            $fail("The qty booked cannot be greater than the qty left in both sale book ({$qtyLeftInSaleBook} MT) and purchase book ({$qtyLeftInPurchaseBook} MT).");
                        }
                    },
                ],
            ]);

        if ($validatedData['payment_terms'] === 'other') {
            $validatedData['payment_terms'] = $request->input('other_payment_terms') ?? 'other';
        }

        $validatedData['status'] = 1;
        $validatedData['user_id'] = Auth::id();

        $processedData = $this->processData($validatedData);

        $saleBookSauda->purchase_id = $processedData['purchase_id'];
        $saleBookSauda->sale_book_id = $processedData['sale_book_id'];
        $saleBookSauda->dispatch_date = $processedData['dispatch_date'];
        $saleBookSauda->sale_bill = $processedData['sale_bill'];
        $saleBookSauda->purchase_bill = $processedData['purchase_bill'];
        $saleBookSauda->qty_booked = $processedData['qty_booked'];
        $saleBookSauda->invoice_number = $processedData['invoice_number'];
        $saleBookSauda->including_above = $processedData['including_above'];
        $saleBookSauda->basic_plus = $processedData['basic_plus'];
        $saleBookSauda->purchase_plus = $processedData['purchase_plus'];
        $saleBookSauda->payment_terms = $processedData['payment_terms']; // added payment_terms field
        $saleBookSauda->status = $validatedData['status'];
        $saleBookSauda->user_id = $validatedData['user_id'];

        $saleBookSauda->save();

         // Set the message
        // Find the SaleBook instance

        $saleBook = SaleBook::find($request->sale_book_id);

        // Determine the redirect route based on division
        $redirectRoute = 'salebook.index'; // Default route
        switch ($saleBook->division) {
            case 0:
                $redirectRoute = 'salebook.raipur_index';
                break;
            case 1:
                $redirectRoute = 'salebook.raigarh_index';
                break;
            case 2:
                $redirectRoute = 'salebook.lodha_index';
                break;
            case 3:
                $redirectRoute = 'salebook.other_index';
                break;
            case 4:
                $redirectRoute = 'salebook.gyanesh_index';
                break;
            case 5:
                $redirectRoute = 'salebook.gk_index';
                break;
            case 6:
                $redirectRoute = 'salebook.group_index';
                break;
            case 7:
                $redirectRoute = 'salebook.psheet_index';
                break;
            case 8:
                $redirectRoute = 'salebook.ntcement_index';
                break;
            case 9:
                $redirectRoute = 'salebook.rungta_index';
                break;
        }// Redirect to the determined route with a success message
        return redirect()->route($redirectRoute)->with('message', 'Record Updated successfully!')->with('type', 'success');
    }

    //---------------------------------------


    public function toggleStatusSaudaBook(Request $request, $sauda_book)
    {
        $salebook_sauda = SaleBookSauda::find($sauda_book);
        if ($salebook_sauda) {
            $salebook_sauda->status = $salebook_sauda->status ? 0 : 1;
            $salebook_sauda->save();
            $message = 'Sale Book Sauda status updated successfully!';
            //return redirect()->route('salebook.sauda_book')->with('success', 'Sale Book Sauda status updated successfully!');
            return redirect()->back()->with('success', $message);
        } else {
            //return redirect()->route('salebook.sauda_book')->with('error', 'Sale Book Sauda not found!');
            return redirect()->back()->with('error', 'Sale Book Sauda not found!');
        }
    }

    //---------------------------------------

    public function destroySaudaBook(SaleBookSauda $sauda_book)
    {
        $sauda_book->delete();
        //return redirect()->route('salebook.sauda_book')->with('message', 'Sale Sauda deleted successfully!')->with('type', 'success');
        return redirect()->back()->with('success', 'Sale Sauda deleted successfully!');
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

//----------------------------------------------- Old One -----------------------------------------------

    public function for_index(Request $request)
    {
        $party_id = $request->input('party_id');

        // Filter sale books based on the party_id query parameter
        if ($party_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $salebooks = SaleBook::where('party_id', $party_id)
                ->where('division', 0) // Add this line
                ->where('status', 1)
                ->whereBetween('order_date', [$startDate, $endDate]) // Filter for the last 12 months
                ->orderBy('order_date', 'desc') // Change order to descending
                ->get(); // Remove pagination
        } else {
            // Simplified query without the complex calculation
            $salebooks = SaleBook::where('division', 0) // Filter for division = 0
                ->where('status', 1) // Filter for status = 1
                ->orderBy('order_date', 'asc') // Order by order_date ascending
                ->paginate(250); // Keep pagination
        }

        // Get unique parties that have at least one associated SaleBook
        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 0)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.raipur.index', compact('salebooks', 'parties'));
    }

    public function for_deactivated(Request $request)
    {
        $party_id = $request->input('party_id');

        // Filter sale books based on the party_id query parameter
        if ($party_id) {
            $startDate = Carbon::now()->subMonths(12); // 12 months ago
            $endDate = Carbon::now(); // Current date
            $salebooks = SaleBook::where('party_id', $party_id)
                ->where('division', 0) // Add this line
                ->where('status', 0)
                ->whereBetween('order_date', [$startDate, $endDate]) // Filter for the last 12 months
                ->orderBy('order_date', 'desc') // Change order to descending
                ->get(); // Remove pagination
        } else {
            $salebooks = SaleBook::whereNotIn('id', function($query) {
                $query->select('sale_book_id')
                    ->from('sale_book_saudas')
                    ->groupBy('sale_book_id')
                    ->havingRaw('SUM(qty_booked) >= qty_booked');
            })
            ->where('division', 0) // Add this line
            ->where('status', 0)
            ->orderBy('order_date', 'asc')
            ->paginate(250);
        }

        // Get unique parties that have at least one associated SaleBook
        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 0)
            ->where('status', 0);
        })->pluck('name', 'id');
        return view('salebook.raipur.deactivated', compact('salebooks', 'parties'));
    }

    public function for_completed(Request $request)
    {
        $salebooks = SaleBook::where('division', 0) // Add this line
            ->where(function ($query) {
            $query->whereRaw('qty_booked - (SELECT SUM(qty_booked) FROM sale_book_saudas WHERE sale_book_saudas.sale_book_id = sale_books.id) <= 0');
        })->orderBy('order_date', 'asc')->paginate(250);

        return view('salebook.raipur.completed', compact('salebooks'));
    }

//----------------------------------------------- Raipur - 0 -----------------------------------------------

    public function raipur_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 0)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 0)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.raipur.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function raipur_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 0)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 0)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.raipur.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function raipur_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 0)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 0)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.raipur.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }


//----------------------------------------------- Raigarh - 1 -----------------------------------------------

    public function raigarh_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 1)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 1)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.raigarh.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function raigarh_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 1)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 1)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.raigarh.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function raigarh_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 1)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 1)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.raigarh.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

//----------------------------------------------- Lodha - 2 -----------------------------------------------

    public function lodha_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 2)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 2)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.lodha.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function lodha_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 2)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 2)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.lodha.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function lodha_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 2)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 2)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.lodha.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

//----------------------------------------------- Other - 3 -----------------------------------------------


    public function other_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 3)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 3)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.other.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function other_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 3)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 3)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.other.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function other_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 3)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 3)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.other.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

//----------------------------------------------- Gyanesh - 4 -----------------------------------------------


    public function gyanesh_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 4)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 4)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.gyanesh.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function gyanesh_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 4)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 4)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.gyanesh.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function gyanesh_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 4)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 4)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.gyanesh.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }


//----------------------------------------------- GK - 5 -----------------------------------------------

    public function gk_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 5)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 5)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.gk.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function gk_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 5)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 5)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.gk.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function gk_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 5)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 5)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.gk.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

//----------------------------------------------- Group - 6 -----------------------------------------------


    public function group_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 6)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 6)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.group.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function group_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 6)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 6)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.group.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function group_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 6)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 6)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.group.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }



//----------------------------------------------- Psheet - 7 -----------------------------------------------

    public function psheet_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 7)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 7)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.psheet.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function psheet_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 7)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 7)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.psheet.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function psheet_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 7)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 7)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.psheet.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }



//----------------------------------------------- NTCement - 8 -----------------------------------------------

    public function ntcement_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 8)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 8)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.ntcement.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function ntcement_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 8)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 8)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.ntcement.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }
    //-----------

    public function ntcement_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 8)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 8)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.ntcement.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

//----------------------------------------------- Rungta - 9 -----------------------------------------------


    public function rungta_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 9)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 9)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.rungta.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function rungta_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 9)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 9)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.rungta.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function rungta_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 9)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 9)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.rungta.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }


    //----------------------------------------------- Putty - 10 -----------------------------------------------


    public function putty_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 10)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 10)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.putty.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function putty_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 10)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 10)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.putty.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function putty_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 10)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 10)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.putty.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }


//----------------------------------------------- SMC - 11 -----------------------------------------------


    public function smc_index(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 11)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 11)
                ->where('status', 1);
        })->pluck('name', 'id');

        return view('salebook.smc.index', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function smc_deactivated(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 11)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 11)
                ->where('status', 0);
        })->pluck('name', 'id');

        return view('salebook.smc.deactivated', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }

    //-----------

    public function smc_completed(Request $request)
    {
        $query = SaleBook::query()
            ->where('division', 11)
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

        $salebooks = $request->has('party_id')
            ? $query->get()
            : $query->paginate(250);

        $parties = Party::whereHas('saleBooks', function ($query) {
            $query->where('division', 11)
                ->where('status', 2);
        })->pluck('name', 'id');

        return view('salebook.smc.completed', [
            'salebooks' => $salebooks,
            'parties' => $parties
        ]);
    }




//-------------------------------------------------------------------------------------------------------




//-------------------------------------------------------------------------------------------------------
    public function completed(Request $request)
    {
        $salebooks = SaleBook::where(function ($query) {
            $query->whereRaw('qty_booked - (SELECT SUM(qty_booked) FROM sale_book_saudas WHERE sale_book_saudas.sale_book_id = sale_books.id) <= 0');
        })->orderBy('order_date', 'asc')->paginate(250);

        return view('salebook.completed', compact('salebooks'));
    }

}
