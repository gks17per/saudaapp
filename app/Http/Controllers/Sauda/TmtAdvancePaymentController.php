<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Sauda\DispatchOrder;
use App\Models\Sauda\TmtAdvancePayment;
use App\Models\Sauda\TmtDispatchBillDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TmtAdvancePaymentController extends Controller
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

    public function index()
    {
        $division = 10; // Rungta

        /*
        |--------------------------------------------------------------------------
        | Purchase Bills
        |--------------------------------------------------------------------------
        */

        // 🔹 Last 15 records (for display)
        $purchaseBills = TmtDispatchBillDetail::with('dispatchOrder.partyOrder.party')
            ->whereHas('dispatchOrder.partyOrder', function ($q) use ($division) {
                $q->where('division', $division);
            })
            ->latest('invoice_date')
            ->limit(20)
            ->get();

        // 🔹 Total from ALL records (not limited)
        $totalPurchase = TmtDispatchBillDetail::whereHas('dispatchOrder.partyOrder', function ($q) use ($division) {
                $q->where('division', $division);
            })
            ->sum('purchase_bill_amount');


        /*
        |--------------------------------------------------------------------------
        | Advance Payments
        |--------------------------------------------------------------------------
        */

        // 🔹 Last 15 records (for display)
        $advancePayments = TmtAdvancePayment::where('division', $division)
            ->latest('payment_date')
            ->limit(20)
            ->get();

        // 🔹 Total from ALL records (not limited)
        $totalAdvance = TmtAdvancePayment::where('division', $division)
            ->sum('amount');


        return view('sauda.payment_track.index', compact(
            'purchaseBills',
            'advancePayments',
            'totalPurchase',
            'totalAdvance'
        ));
    }



    public function advancePayment()
    {
        $division = 10; // Rungta
        $fromDate = Carbon::now()->subDays(365); // Last 1 year

        $advancePayments = TmtAdvancePayment::where('division', $division)
            ->where('payment_date', '>=', $fromDate)
            ->orderBy('payment_date', 'desc')
            ->get();

        $totalAdvance = $advancePayments->sum('amount');


        return view('sauda.payment_track.advancePayments', compact(
            'advancePayments',
            'totalAdvance'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'division'     => 'required|integer',
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0',
        ]);

        // Process the validated data to ensure consistency
        $validated = $this->processData($validated);

        $validated['user_id'] = auth()->id();

        TmtAdvancePayment::create($validated);

        return back()->with('success', 'Advance payment added successfully!');
    }


    public function update(Request $request, $id)
    {
        $payment = TmtAdvancePayment::findOrFail($id);

        $validated = $request->validate([
            'division'     => 'required|integer',
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0',
        ]);

        // Process the validated data to ensure consistency
        $validated = $this->processData($validated);

        $payment->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Advance payment updated successfully!');
    }


    public function destroy($id)
    {
        $payment = TmtAdvancePayment::findOrFail($id);
        $payment->delete();

        return back()->with('success', 'Advance payment deleted successfully!');
    }


    //Old index method for last 30 days - not used now


    public function indexold()
    {
        $advancePayments = TmtAdvancePayment::latest()->get();

        return view('sauda.bill.Payments.index', compact('advancePayments'));
    }

    public function index2()
    {
        $division = 10; // Rungta
        $fromDate = Carbon::now()->subDays(30);
        $billFromDate = Carbon::now()->subDays(15);

        /*
        |--------------------------------------------------------------------------
        | Purchase Bills (Rungta - Last 30 Days)
        |--------------------------------------------------------------------------
        */

        $purchaseBills = TmtDispatchBillDetail::with('dispatchOrder.partyOrder.party')
                        ->whereHas('dispatchOrder.partyOrder', function ($q) use ($division) {
                            $q->where('division', $division);
                        })
                        ->where('invoice_date', '>=', $billFromDate)
                        ->orderBy('invoice_date', 'desc')
                        ->get();

        $totalPurchase = $purchaseBills->sum('purchase_bill_amount');


        /*
        |--------------------------------------------------------------------------
        | Advance Payments (Rungta - Last 30 Days)
        |--------------------------------------------------------------------------
        */

        $advancePayments = TmtAdvancePayment::where('division', $division)
            ->where('payment_date', '>=', $fromDate)
            ->orderBy('payment_date', 'desc')
            ->get();

        $totalAdvance = $advancePayments->sum('amount');


        return view('sauda.payment_track.index', compact(
            'purchaseBills',
            'advancePayments',
            'totalPurchase',
            'totalAdvance'
        ));
    }

}
