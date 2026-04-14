@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Create Dispatch Bill</h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/DispatchBill/Create </li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Create Dispatch Bill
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
                <form action="{{ route('dispatchBill.store') }}" method="POST">
                    @csrf
                    <div class="add_item">
                        <!-- Required Columns -->
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>
                        <div class="row mb-3">
                            <!-- Sale Id -->
                            <input type="hidden" id="dispatchOrder_id" name="dispatchOrder_id" value="{{ $dispatchOrder_id }}">
                            <input type="hidden" id="vendorOrder_id" name="vendorOrder_id" value="{{ $venderOrder_id }}">


                            <!-- Purchase Extra -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="purchase_plus" class="form-label">Purchase Plus <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="purchase_plus" type="text" name="purchase_plus"
                                        placeholder="Enter Purchase Extra" value="{{ old('purchase_plus', '0') }}"
                                        required />
                                    @error('purchase_plus')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Invoice Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="invoice_date" class="form-label">Invoice Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="invoice_date" name="invoice_date"
                                        placeholder="Invoice Date" value="{{ old('invoice_date', date('Y-m-d')) }}"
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
                                        placeholder="Invoice Number" value="{{ old('invoice_number', '') }}" required>
                                    @error('invoice_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Purchase Amount -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="purchase_amount" class="form-label">Purchase Amount <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="purchase_bill_amount" type="text" name="purchase_bill_amount"
                                        placeholder="Enter Purchase Bill Amount" value="{{ old('purchase_bill_amount', '') }}"
                                        required />
                                    @error('purchase_bill_amount')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sale Amount -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="sale_amount" class="form-label">Sale Amount <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="sale_bill_amount" type="text" name="sale_bill_amount"
                                        placeholder="Enter Sale Bill Amount" value="{{ old('sale_bill_amount', '') }}"
                                        required />
                                    @error('sale_bill_amount')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Including Above -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="payment_term" class="form-label">Including Above <span
                                            style="color: red">*</span></label>
                                    <select class="form-select" id="freight" name="including_above" required>
                                        <option value="0" {{ old('including_above') == '0' ? 'selected' : '' }}>No
                                        </option>
                                        <option value="1" {{ old('including_above') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                    @error('including_above')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <p class="text-danger"><small>Note: If selecting Including Above as "Yes", then make the purchase and sale bill amounts 0.</small></p>
                        <div class="row mb-3">
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <button type="submit" class="btn btn-primary">Add Bill</button>
                            </div>
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('party_order.index') }}" class="btn btn-dark btn-block"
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
