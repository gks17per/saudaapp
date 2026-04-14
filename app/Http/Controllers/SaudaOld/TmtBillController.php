<?php

namespace App\Http\Controllers\Sauda;

use App\Http\Controllers\Controller;
use App\Models\Sauda\DispatchOrder;
use App\Models\Sauda\TmtDispatchBillDetail;
use App\Models\Sauda\TmtPartyOrder;
use App\Models\Sauda\TmtVendorOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TmtBillController extends Controller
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


    //Bill Creation, Update, Deletion, and Pending List methods


    // Show list of dispatch orders that are pending bill creation



    public function billPending()
    {
        $billPendings = DispatchOrder::with([
                'partyOrder:id,basic_rate,party_id',
                'partyOrder.party:id,name',
            ])
            ->whereNull('vendor_order_id')   // 👈 only dispatch orders without vendor
            ->where('has_bill', 0)
            ->orderBy(
                TmtPartyOrder::select('division')
                    ->whereColumn('tmt_party_orders.id', 'tmt_dispatch_orders.party_order_id')
            )
            ->orderBy('dispatch_date')
            ->paginate(150);

        return view('sauda.dispatch.bills.pending', compact('billPendings'));
    }



    public function billPendingOld()
    {
        $billPendings = DispatchOrder::with([
                //'partyOrder.party:id,name',
                //'vendorOrder.plant:id,plant_name'
                'partyOrder:id,basic_rate,party_id', // 👈 important
                'partyOrder.party:id,name',
                'vendorOrder:id,basic_rate,plant_id', // 👈 important
                'vendorOrder.plant:id,plant_name'
            ])
            ->where('has_bill', 0)
            ->orderBy(
                TmtPartyOrder::select('division')
                    ->whereColumn('tmt_party_orders.id', 'tmt_dispatch_orders.party_order_id')
            )
            ->orderBy('dispatch_date')
            ->paginate(150);

        return view('sauda.dispatch.bills.pending', compact('billPendings'));
    }



    // Create bill for a dispatch order
    public function createDispatchBillOld($dispatchOrder_id = null)
    {
        // Check if dispatch order id exists
        $exists = DispatchOrder::where('id', $dispatchOrder_id)->exists();

        // If not found → you can redirect OR send flag to view
        if (!$exists) {
            return redirect()->back()->with('error', 'Dispatch Order not found!');
        }

        // Send only the ID to the view
        return view('sauda.dispatch.bills.bill_create', compact('dispatchOrder_id'));
    }

    public function createDispatchBill(TmtVendorOrder $vendorOrder, DispatchOrder $dispatchOrder)
    {
        $venderOrder_id = $vendorOrder->id;
        $dispatchOrder_id = $dispatchOrder->id;

        // Send only the ID to the view
        return view('sauda.dispatch.bills.create', compact('dispatchOrder_id', 'venderOrder_id'));
    }

    // Store the new bill in the database
    public function storeDispatchBill(Request $request)
    {
        $validatedData = $request->validate([
            'dispatchOrder_id'   => 'required|exists:tmt_dispatch_orders,id',
            'vendorOrder_id'     => 'required|exists:tmt_vendor_orders,id',
            'purchase_plus'      => 'required|numeric',
            'invoice_date'       => 'required|date',
            'invoice_number'     => 'required|string',
            'including_above'    => 'required|boolean',
            'purchase_bill_amount'=> 'required|numeric',
            'sale_bill_amount'   => 'required|numeric',
        ]);

        // 2️⃣ Normalize (trim + lowercase)
        $validatedData = $this->processData($validatedData);

        $dispatch = DispatchOrder::with('partyOrder')->findOrFail($validatedData['dispatchOrder_id']);

        // Prevent duplicate bill
        if ($dispatch->billDetail) {
            return back()
                ->withInput()
                ->withErrors(['already_exists' => 'Bill already created for this dispatch.']);
        }


        // ✅ Update vendor order id
        $dispatch->update([
            'vendor_order_id' => $validatedData['vendorOrder_id'],
            'purchase_plus' => $validatedData['purchase_plus']
        ]);

        // Get division from party order
        $division = $dispatch->partyOrder->division ?? null;

        TmtDispatchBillDetail::create([
            'dispatch_order_id'   => $dispatch->id,
            'sale_bill_amount'    => $validatedData['sale_bill_amount'],
            'purchase_bill_amount'=> $validatedData['purchase_bill_amount'],
            'including_above'     => 0,
            'invoice_date'        => $validatedData['invoice_date'],
            'invoice_number'      => $validatedData['invoice_number'],
            'payment_date'        => null,
            'payment_amount'      => 0,
            'transport_payment'   => 0,
            'transport_bill_amount'=> 0,
            'transport_bill_paid' => 0,
            'bill_by'          => Auth::id(),
        ]);

        $dispatch->update(['has_bill' => 1]);

        return redirect()
            ->route('party_order.index')
            ->with('message', 'Bill created successfully!')
            ->with('type', 'success');
    }


    // Show edit form for a specific bill
    public function editDispatchBill($bill_id)
    {
        $bill = TmtDispatchBillDetail::with('dispatchOrder')->findOrFail($bill_id);
        return view('sauda.dispatch.bills.edit', compact('bill'));
    }

    public function updateDispatchBill(Request $request, $bill_id)
    {
        $validatedData = $request->validate([
            'purchase_plus'        => 'required|numeric',
            'invoice_date'         => 'required|date',
            'invoice_number'       => 'required|string',
            'including_above'      => 'required|boolean',
            'purchase_bill_amount' => 'required|numeric',
            'sale_bill_amount'     => 'required|numeric',
        ]);

        // Normalize
        $validatedData = $this->processData($validatedData);

        // Find bill
        $bill = TmtDispatchBillDetail::with('dispatchOrder')->findOrFail($bill_id);

        // Update bill
        $bill->update([
            'sale_bill_amount'      => $validatedData['sale_bill_amount'],
            'purchase_bill_amount'  => $validatedData['purchase_bill_amount'],
            'invoice_date'          => $validatedData['invoice_date'],
            'invoice_number'        => $validatedData['invoice_number'],
            'including_above'       => $validatedData['including_above'],
            'bill_by'               => Auth::id(),
        ]);

        // Update dispatch order purchase_plus
        $bill->dispatchOrder->update([
            'purchase_plus' => $validatedData['purchase_plus'],
            'has_bill'      => 1,
        ]);

        return redirect()
            ->route('party_order.index')
            ->with('message', 'Bill updated successfully!')
            ->with('type', 'success');
    }


    // Delete a bill and update the dispatch order's has_bill to 0
    public function destroyDispatchBillOld($bill_id)
    {
        $bill = TmtDispatchBillDetail::findOrFail($bill_id);
        $dispatchOrder = $bill->dispatchOrder;

        // Delete the bill
        $bill->delete();

        // Update the dispatch order's has_bill to 0
        if ($dispatchOrder) {
            $dispatchOrder->update(['has_bill' => 0]);
        }

        return redirect()->back()->with('success', 'Dispatch Bill deleted successfully!');
    }

    public function destroyDispatchBill($bill_id)
    {
        DB::transaction(function () use ($bill_id) {

            $bill = TmtDispatchBillDetail::with('dispatchOrder')->findOrFail($bill_id);

            $dispatchOrder = $bill->dispatchOrder;

            // Delete the bill
            $bill->delete();

            // Update dispatch order
            if ($dispatchOrder) {
                $dispatchOrder->update([
                    'has_bill' => 0,
                    'purchase_plus' => 0,
                    'vendor_order_id' => null
                ]);
            }
        });

        return redirect()->back()
            ->with('message', 'Dispatch Bill deleted successfully!')
            ->with('type', 'success');
    }


//Bill Creation, Update, Deletion, and Pending List methods

    // Show list of dispatch orders that are pending bill creation
    public function paymentPending()
    {
        $paymentPendings = TmtDispatchBillDetail::with([
                'dispatchOrder:id,party_order_id,qty_booked', // 🔥 FIXED
                'dispatchOrder.partyOrder:id,id,division,trade_type,booked_by,party_id',
                'dispatchOrder.partyOrder.party:id,name'
            ])
            ->whereRaw('sale_bill_amount - COALESCE(payment_amount,0) > 0')
            ->orderBy('invoice_date')
            ->paginate(150);

        return view('sauda.dispatch.payment.pending', compact('paymentPendings'));
    }

    // Payment Update and Deletion methods
    public function updatePayment0(Request $request, $id)
    {
        $payment = TmtDispatchBillDetail::findOrFail($id);

        $validated = $request->validate([
            'payment_date'   => 'required|date',
            'payment_amount' => 'required|numeric|min:0',
        ]);

        // Prevent overpayment
        if ($validated['payment_amount'] > $payment->sale_bill_amount) {
            return back()->withErrors([
                'payment_amount' => 'Payment amount cannot exceed Sale Bill Amount.'
            ]);
        }

        $payment->update([
            'payment_date'   => $validated['payment_date'],
            'payment_amount' => $validated['payment_amount'],
            'payment_by'     => auth()->id(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Payment updated successfully!');
    }

    public function updatePayment(Request $request, $id)
    {
        $payment = TmtDispatchBillDetail::findOrFail($id);

        $validated = $request->validate([
            'payment_date'   => 'required|date',
            'payment_amount' => 'required|numeric|min:0',
            'payment_action' => 'required|in:update,add',
        ]);

        $saleBillAmount = $payment->sale_bill_amount;
        $currentPaid    = $payment->payment_amount;

        if ($validated['payment_action'] === 'add') {

            $newAmount = $currentPaid + $validated['payment_amount'];

            if ($newAmount > $saleBillAmount) {
                return back()->with('error', 'Payment exceeds bill amount!');
            }

            $payment->payment_amount = $newAmount;

        } else { // UPDATE

            if ($validated['payment_amount'] > $saleBillAmount) {
                return back()->with('error', 'Payment exceeds bill amount!');
            }

            $payment->payment_amount = $validated['payment_amount'];
        }

        $payment->payment_date = $validated['payment_date'];

        $payment->save();

        return redirect()
            ->back()
            ->with('success', 'Payment updated successfully!');
    }


}
