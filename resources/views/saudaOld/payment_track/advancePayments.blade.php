<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Advance Payments</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Advance Payments ({{ $advancePayments->count() }}) <br> <small class="text-danger">At present Advance Payments page is for Runngta Division Only</small></li></li>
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

        <div class="row g-3 mb-4">
            <!-- Total Advance -->
            <div class="col-xl-4 col-md-6">
                <div class="card border-2 rounded-3 h-100" style="border-color:#343434; background-color:#ffffff;">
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
        </div>






        <!-- Advance Payments Table -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Advance Payments List - <small class="text-muted">Last 365 Days</small>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm float-end">
                   Back
                </a>
                <button type="button" class="btn btn-primary btn-sm float-end me-2" data-bs-toggle="modal"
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
                                    <th style="width:20%">Created At</th>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Advance Payments Found</h4>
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
