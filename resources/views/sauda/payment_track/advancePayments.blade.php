@extends('layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <div class="d-flex align-items-center">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm me-3 shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-1">Advance Payment History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item active small text-muted">
                                Records: <strong>{{ $advancePayments->count() }}</strong>
                                <span class="ms-2 badge bg-danger-soft text-danger fw-normal border border-danger border-opacity-10">
                                    Runngta Division Only
                                </span>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <i class="fa-solid fa-plus me-1"></i> Add Payment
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

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm border-start border-dark border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-2">Cumulative Advance Payment</div>
                    <h3 class="fw-bold mb-0 text-dark">₹ {{ number_format($totalAdvance, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>Payment Logs
                <small class="text-muted fw-normal ms-2">(Last 365 Days)</small>
            </h6>
        </div>
        <div class="card-body p-0">
            @if ($advancePayments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase fw-bold text-muted">
                            <tr>
                                <th class="ps-4" style="width:5%">#</th>
                                <th style="width:20%">Division</th>
                                <th style="width:20%">Payment Date</th>
                                <th style="width:20%">Amount</th>
                                <th style="width:20%">Added By</th>
                                <th class="pe-4 text-end" style="width:15%">Created At</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach ($advancePayments as $payment)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fw-normal">
                                            {{ $payment->division_name }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold">
                                        <i class="fa-regular fa-calendar-check me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                                    </td>
                                    <td class="fw-bold text-dark">₹ {{ number_format($payment->amount, 2) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm-text me-2">{{ substr($payment->user->username ?? 'U', 0, 1) }}</div>
                                            {{ ucwords($payment->user->username ?? '-') }}
                                        </div>
                                    </td>
                                    <td class="pe-4 text-end text-muted">
                                        {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-folder-open fa-3x text-light mb-3"></i>
                    <h5 class="text-muted">No Advance Payments Found</h5>
                </div>
            @endif
        </div>
    </div>
</div>

@include('sauda.payment_track.models.advance_payment')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            let ac = document.getElementById("alert-container");
            if(ac) ac.style.opacity = '0';
            setTimeout(() => { if(ac) ac.style.display = "none"; }, 500);
        }, 3000);
    });
</script>

<style>
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .avatar-sm-text {
        width: 24px;
        height: 24px;
        background: #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: bold;
        color: #6c757d;
    }
</style>
@endsection
