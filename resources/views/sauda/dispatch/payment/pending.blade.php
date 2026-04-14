@extends('layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <div class="d-flex align-items-center">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm me-3 shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-1">Pending Bills</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item active small text-muted">
                                Dashboard / Total Pending: <strong>{{ $paymentPendings->count() }}</strong>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <span class="badge bg-warning-soft text-warning border border-warning border-opacity-10 px-3 py-2">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> Awaiting Settlement
            </span>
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

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fa-solid fa-file-invoice-dollar me-2"></i>Payment Pending List
            </h6>
        </div>
        <div class="card-body p-0">
            @if (count($paymentPendings) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light small text-uppercase fw-bold text-muted">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Bill Date</th>
                                <th>Party</th>
                                <th>Invoice</th>
                                <th>Qty</th>
                                <th>Sale Amount</th>
                                <th>Paid</th>
                                <th class="text-danger">Balance</th>
                                <th>Division</th>
                                <th class="pe-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach ($paymentPendings as $paymentPending)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                    <td class="text-nowrap">
                                        {{ \Carbon\Carbon::parse($paymentPending->invoice_date)->format('d M Y') }}
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 180px;"
                                             data-bs-toggle="tooltip" title="{{ ucwords($paymentPending->dispatchOrder->partyOrder->party->name) }}">
                                            {{ ucwords($paymentPending->dispatchOrder->partyOrder->party->name) }}
                                        </div>
                                        <small class="text-muted">{{ $paymentPending->dispatchOrder->partyOrder->booked_by }}</small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $paymentPending->invoice_number }}</span></td>
                                    <td>{{ number_format($paymentPending->dispatchOrder->qty_booked, 2) }}</td>
                                    <td class="fw-semibold">₹{{ number_format($paymentPending->sale_bill_amount, 2) }}</td>
                                    <td class="text-success">₹{{ number_format($paymentPending->payment_amount ?? 0, 2) }}</td>
                                    <td class="fw-bold text-danger">₹{{ number_format($paymentPending->balance, 2) }}</td>
                                    <td>
                                        <small class="badge bg-info-soft text-dark fw-normal">
                                            {{ config('formdata.divisions')[$paymentPending->dispatchOrder->partyOrder->division] ?? '-' }}
                                        </small>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <button class="btn btn-sm btn-outline-primary border-0"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPaymentModal{{ $paymentPending->id }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </td>
                                </tr>
                                @include('sauda.dispatch.payment.editPaymentModel')
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-clipboard-check fa-3x text-light mb-3"></i>
                    <h5 class="text-muted">No Pending Bills Found</h5>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.15); }
    .bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
    .table thead th { border-top: none; padding: 0.75rem 0.5rem; }
    .table tbody td { padding: 0.75rem 0.5rem; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Init Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Auto-hide Alerts
        setTimeout(() => {
            let ac = document.getElementById("alert-container");
            if(ac) {
                ac.style.transition = 'opacity 0.5s ease';
                ac.style.opacity = '0';
                setTimeout(() => ac.remove(), 500);
            }
        }, 3000);
    });
</script>
@endsection
