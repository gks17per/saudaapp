<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Payments</h2>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Dashboard/Payments -> <small class="text-danger">At present Payments page is for Runngta Division Only</small></li>
                </ol>
            </div>
            <div class="col-12 col-md-6">
                @if (session('success') || session('message'))
                    <div class="alert alert-{{ session('type') ?? 'success' }} m-3" role="alert" id="alert-message">
                        {{ session('message') ?? session('success') }}
                    </div>
                @elseif($errors->any())
                    <div class="alert alert-danger m-3" role="alert" id="alert-errors">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>


        @php
            $balance = $totalAdvance - $totalPurchase;
            $thirtyPercent = $totalAdvance * 0.3;

            if ($balance < 0) {
                $balanceBorder = '#dc3545'; // red
                $balanceBg = '#f8d7da'; // light red
            } elseif ($balance < $thirtyPercent) {
                $balanceBorder = '#ffc107'; // yellow
                $balanceBg = '#fff3cd'; // light yellow
            } else {
                $balanceBorder = '#198754'; // green
                $balanceBg = '#d1e7dd'; // light green
            }
        @endphp

        <div class="row g-3 mb-4">

            <!-- Total Advance -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-2 rounded-3 h-100" style="border-color:#0d6efd; background-color:#ffffff;">
                    <div class="card-body">
                        <small class="text-muted fw-semibold text-uppercase">
                            Total Advance Payment
                        </small>
                        <h4 class="fw-bold mt-2 mb-0">
                            ₹ {{ number_format($totalAdvance, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Total Bill -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-2 rounded-3 h-100" style="border-color:#0dcaf0; background-color:#ffffff;">
                    <div class="card-body">
                        <small class="text-muted fw-semibold text-uppercase">
                            Total Bill Payment
                        </small>
                        <h4 class="fw-bold mt-2 mb-0">
                            ₹ {{ number_format($totalPurchase, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Balance -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-4 rounded-3 h-100"
                    style="border-color: {{ $balanceBorder }}; background-color: {{ $balanceBg }};">
                    <div class="card-body">
                        <small class="text-muted fw-semibold text-uppercase">
                            Balance Amount
                        </small>
                        <h4 class="fw-bold mt-2 mb-0">
                            ₹ {{ number_format($balance, 2) }}
                        </h4>
                    </div>
                </div>
            </div>


        </div>






        <!-- Advance Payments Table -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Advance Payments List - <small class="text-muted">Last 20 Records</small>
                <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal"
                    data-bs-target="#addPaymentModal">
                    Add Payment
                </button>
            </div>
            <div class="card-body" style="padding-bottom: 2px;">
                @if ($advancePayments->count() > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th style="width:5%">No</th>
                                    <th style="width:20%">Division</th>
                                    <th style="width:20%">Payment Date</th>
                                    <th style="width:20%">Amount</th>
                                    <th style="width:20%">Added By</th>
                                    <th style="width:15%">Created At</th>
                                    <th style="width:15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($advancePayments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $payment->division_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                                        <td>₹ {{ number_format($payment->amount, 2) }}</td>
                                        <td>{{ ucwords($payment->user->username ?? '-') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y') }}</td>
                                        @php
                                            $lastActionDate = $payment->created_at;

                                            $canModify = \Carbon\Carbon::parse($lastActionDate)
                                                            ->addDays(2)
                                                            ->isFuture();
                                        @endphp


                                        <td>
                                            @if ($canModify)
                                                <div class="dropdown">
                                                    <button class="btn btn-sm text-primary" type="button"
                                                        data-bs-toggle="dropdown">
                                                        <i class="fa-solid fa-circle-chevron-down"></i>
                                                    </button>

                                                    <div class="dropdown-menu">
                                                        <div class="text-muted small mb-2 px-2" style="font-size: 11px;text-align: center;">
                                                             Can Edit/Delete till
                                                            <div class="fw-semibold text-dark">
                                                                {{ \Carbon\Carbon::parse($lastActionDate)->addDays(2)->format('d M Y') }}
                                                            </div>
                                                        </div>

                                                        <div class="dropdown-divider"></div>
                                                        <!-- Edit Button -->
                                                        <button class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#editPaymentModal{{ $payment->id }}">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>

                                                        <!-- Delete Form -->
                                                        <form action="{{ route('payments.destroy', $payment->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this payment?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-danger">
                                                    <i class="fa-regular fa-circle-xmark"></i> <!-- No Edit / Delete -->
                                                </span>
                                            @endif
                                        </td>

                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editPaymentModal{{ $payment->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('payments.update', $payment->id) }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Payment</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Division</label>
                                                            <select class="form-select" name="division" required>
                                                                <option value="">Select Division</option>

                                                                @foreach (config('formdata.divisions') as $key => $division)
                                                                    <option value="{{ $key }}"
                                                                        {{ $payment->division == $key ? 'selected' : '' }}>
                                                                        {{ $division }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>



                                                        <div class="mb-3">
                                                            <label>Payment Date</label>
                                                            <input type="date" name="payment_date" class="form-control"
                                                                value="{{ $payment->payment_date->format('Y-m-d') }}"
                                                                required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Amount</label>
                                                            <input type="number" step="0.01" name="amount"
                                                                class="form-control" value="{{ $payment->amount }}"
                                                                required>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">
                                                            Update
                                                        </button>
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Close
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                        <a href="{{ route('payments.advancePayment') }}" class="btn btn-link"
                            style="font-size: 0.8rem;margin-top: -20px;">View all Payments</a>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Advance Payments Found</h4>
                    </div>
                @endif

            </div>
        </div>


        <!-- Bill Payments Table -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Bill Payments List - <small class="text-muted">Last 20 Records</small>
            </div>
            <div class="card-body" style="padding-bottom: 2px;">
                @if ($purchaseBills->count() > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="bg-danger text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th style="width:5%">No</th>
                                    <th style="width:20%">Invoice Date</th>
                                    <th style="width:20%">Party Name</th>
                                    <th style="width:20%">Invoice Number</th>
                                    <th style="width:20%">Bill Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchaseBills as $billpayment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($billpayment->invoice_date)->format('d M Y') }}</td>
                                        <td>{{ ucwords($billpayment->dispatchOrder->partyOrder->party->name ?? '-') }}</td>
                                        <td>{{ ucwords($billpayment->invoice_number ?? '-') }}</td>
                                        <td>₹ {{ number_format($billpayment->purchase_bill_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Bill Payments Found</h4>
                    </div>
                @endif

            </div>
        </div>

        <!-- Advance Payment Modal -->
        <div class="modal fade" id="addPaymentModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('payments.store') }}">
                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title">Add Advance Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">Division</label>
                                <select class="form-select" name="division" required>
                                    <option value="">Select Division</option>

                                    @foreach (config('formdata.divisions') as $key => $division)
                                        <option value="{{ $key }}"
                                            {{ old('division') == $key ? 'selected' : '' }}>
                                            {{ $division }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Payment Date</label>
                                <input type="date" name="payment_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Amount</label>
                                <input type="number" step="0.01" name="amount" class="form-control" required>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">
                                Add Payment
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>



        <script>
            setTimeout(function() {
                document.getElementById("alert-message").style.display = "none";
                document.getElementById("alert-errors").style.display = "none";
            }, 1200);
        </script>

    @endsection
