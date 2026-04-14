@extends('layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-indian-rupee-sign me-2 text-primary"></i>Payment Overview
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active small text-muted">
                        Dashboard / Payments
                        <span class="ms-2 badge bg-danger-soft text-danger fw-normal border border-danger border-opacity-10">
                            Runngta Division Only
                        </span>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="fa-solid fa-plus me-1"></i> Add Advance Payment
            </button>
        </div>
    </div>

    @if (session('success') || session('message') || $errors->any())
        <div id="alert-container">
            @if (session('success') || session('message'))
                <div class="alert alert-{{ session('type') ?? 'success' }} border-0 shadow-sm alert-dismissible fade show">
                    {{ session('message') ?? session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @elseif($errors->any())
                <div class="alert alert-danger border-0 shadow-sm">
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif
        </div>
    @endif

    @php
        $balance = $totalAdvance - $totalPurchase;
        $thirtyPercent = $totalAdvance * 0.3;

        // Dynamic Class logic for Balance Card
        $balanceStatus = 'success';
        if ($balance < 0) $balanceStatus = 'danger';
        elseif ($balance < $thirtyPercent) $balanceStatus = 'warning';
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Total Advance</div>
                    <h3 class="fw-bold mb-0 text-primary">₹ {{ number_format($totalAdvance, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Total Bills</div>
                    <h3 class="fw-bold mb-0 text-info">₹ {{ number_format($totalPurchase, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 border-start border-{{ $balanceStatus }} border-4 bg-{{ $balanceStatus }} bg-opacity-10">
                <div class="card-body">
                    <div class="text-{{ $balanceStatus }} small fw-bold text-uppercase mb-2">Current Balance</div>
                    <h3 class="fw-bold mb-0 text-{{ $balanceStatus }}">₹ {{ number_format($balance, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Recent Advance Payments</h6>
                    <span class="badge bg-light text-dark border fw-normal">Last 20 Records</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small text-uppercase fw-bold text-muted">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Date</th>
                                    <th>Division</th>
                                    <th>Amount</th>
                                    <th>Added By</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach ($advancePayments as $payment)
                                    @php
                                        $canModify = \Carbon\Carbon::parse($payment->created_at)->addDays(2)->isFuture();
                                    @endphp
                                    <tr>
                                        <td class="ps-4">{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">{{ $payment->division_name }}</span></td>
                                        <td class="fw-bold">₹ {{ number_format($payment->amount, 2) }}</td>
                                        <td class="text-muted">{{ ucwords($payment->user->username ?? '-') }}</td>
                                        <td class="text-center">
                                            @if ($canModify)
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end shadow border-0">
                                                        <div class="px-3 py-2 small text-muted border-bottom mb-1" style="font-size: 10px;">
                                                            Editable until: {{ \Carbon\Carbon::parse($payment->created_at)->addDays(2)->format('d M') }}
                                                        </div>
                                                        <button class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#editPaymentModal{{ $payment->id }}">
                                                            <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                        </button>
                                                        <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Delete this payment?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="dropdown-item py-2 text-danger">
                                                                <i class="fas fa-trash me-2"></i> Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <i class="fa-solid fa-lock text-muted" data-bs-toggle="tooltip" title="Locked (2 days passed)"></i>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 border-top">
                        <a href="{{ route('payments.advancePayment') }}" class="small fw-bold text-decoration-none text-primary">View All Advance Payments →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0 border-top border-danger border-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-danger"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Recent Bill Payments</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small text-uppercase fw-bold text-muted">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Invoice Date</th>
                                    <th>Party Name</th>
                                    <th>Invoice No</th>
                                    <th class="pe-4 text-end">Bill Amount</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach ($purchaseBills as $billpayment)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($billpayment->invoice_date)->format('d M Y') }}</td>
                                        <td class="fw-bold">{{ ucwords($billpayment->dispatchOrder->partyOrder->party->name ?? '-') }}</td>
                                        <td><code class="text-dark">{{ $billpayment->invoice_number ?? '-' }}</code></td>
                                        <td class="pe-4 text-end fw-bold text-danger">₹ {{ number_format($billpayment->purchase_bill_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('sauda.payment_track.models.advance_payment')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            let ac = document.getElementById("alert-container");
            if(ac) ac.style.display = "none";
        }, 3000);
    });
</script>
@endsection
