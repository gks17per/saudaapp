@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Edit Primary TMT Sale Bill </h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Primary TMT Sale/Edit Bill </li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Edit Sale Bill
            </div>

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
            <div class="card-body">
                <form action="{{ route('primary_tmt.update_bill', $bill->id) }}" method="POST">
                @csrf
                @method('PUT')
                    <div class="add_item">
                        <!-- Required Columns -->
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>
                        <div class="row mb-3">

                            <!-- Invoice Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="invoice_date" class="form-label">Invoice Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="invoice_date" name="invoice_date"
                                        placeholder="Invoice Date" value="{{ old('invoice_date', \Carbon\Carbon::parse($bill->invoice_date)->format('Y-m-d')) }}"
                                        required>
                                    @error('invoice_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Invoice Number -->
                            <div class="col-md-3">
                                <div class="mb-3 input-group-sm">
                                    <label for="invoice_number" class="form-label">Invoice Number</label>
                                    <input type="text" class="form-control" id="invoice_number" name="invoice_number"
                                        placeholder="Invoice Number" value="{{ old('invoice_number', $bill->invoice_number ?? '') }}" required>
                                    @error('invoice_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Purchase Amount -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="purchase_amount" class="form-label">Purchase Bill <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="purchase_amount" type="text" name="purchase_amount"
                                        placeholder="Enter Purchase Bill " value="{{ old('purchase_amount', $bill->purchase_amount ?? '0') }}"
                                        required />
                                    @error('purchase_amount')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sale Amount -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="sale_amount" class="form-label">Sale Bill <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="sale_amount" type="text" name="sale_amount"
                                        placeholder="Enter Sale Bill " value="{{ old('sale_amount', $bill->sale_amount ?? '0') }}"
                                        required />
                                    @error('sale_amount')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <button type="submit" class="btn btn-primary">Create Bill</button>
                            </div>
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('primary_tmt.index') }}" class="btn btn-dark btn-block"
                                    role="button">Back</a>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        jQuery('.buyer_list').chosen();
    </script>
@endsection
