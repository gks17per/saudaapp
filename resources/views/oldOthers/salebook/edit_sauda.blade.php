@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
   <div class="row">
    <div class="col-12 col-md-6">
        <h2 class="mt-4">Edit Sale Book Sauda</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Sale Book Sauda/Edit</li>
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
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Edit Sale Book Sauda
      </div>
      <div class="card-body">
         <form action="{{ route('salebook.update_sauda_book', $salebook_sauda->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Purchase ID (Hidden) -->
                     <input type="hidden" id="purchase_id" name="purchase_id" value="{{ $salebook_sauda->purchase_id }}">
                     <!-- Sale Book ID (Hidden) -->
                     <input type="hidden" id="sale_book_id" name="sale_book_id" value="{{ $salebook_sauda->sale_book_id }}">
                     <!-- Dispatch Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="dispatch_date" class="form-label">Dispatch Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="dispatch_date" type="date" name="dispatch_date" placeholder="Dispatch Date" value="{{ old('dispatch_date', $salebook_sauda->dispatch_date) }}" required>
                            @error('dispatch_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Qty Booked -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="qty_booked" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ old('qty_booked', $salebook_sauda->qty_booked) }}" required>
                            @error('qty_booked')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Other Basic Plus-->
                    <div class="col-md-3" id="basic_plus">
                        <div class="input-group-sm mb-3">
                            <label for="basic_plus" class="form-label">Enter Basic Plus</label>
                            <input class="form-control" type="text" id="basic_plus" name="basic_plus" placeholder="Enter Basic Plus" value="{{ old('basic_plus', $salebook_sauda->basic_plus) }}" required>
                            @error('basic_plus')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Other Purchase Plus-->
                    <div class="col-md-3" id="purchase_plus">
                        <div class="input-group-sm mb-3">
                            <label for="purchase_plus" class="form-label">Enter Purchase Plus</label>
                            <input class="form-control" type="text" id="purchase_plus" name="purchase_plus" placeholder="Enter Purchase Plus" value="{{ old('purchase_plus', $salebook_sauda->purchase_plus) }}" required>
                            @error('purchase_plus')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <!-- Sale Bill -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="sale_bill" class="form-label">Sale Bill <span style="color: red">*</span></label>
                            <input class="form-control" id="sale_bill" type="text" name="sale_bill" placeholder="Sale Bill" value="{{ old('sale_bill', $salebook_sauda->sale_bill) }}" required>
                            @error('sale_bill')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Purchase Bill -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="purchase_bill" class="form-label">Purchase Bill <span style="color: red">*</span></label>
                            <input class="form-control" id="purchase_bill" type="text" name="purchase_bill" placeholder="Purchase Bill" value="{{ old('purchase_bill', $salebook_sauda->purchase_bill) }}" required>
                            @error('purchase_bill')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                     <!-- Including Above -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="including_above" class="form-label">Including Above <span style="color: red">*</span></label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="including_above" id="including_above_yes" value="1" {{ old('including_above', $salebook_sauda->including_above) == 1 ? 'checked' : '' }} onclick="fillValues()">
                                <label class="form-check-label" for="including_above_yes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="including_above" id="including_above_no" value="0" {{ old('including_above', $salebook_sauda->including_above) == 0 ? 'checked' : '' }} required onclick="fillValues()">
                                <label class="form-check-label" for="including_above_no">No</label>
                            </div>
                            @error('including_above')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Invoice Number -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="invoice_number" class="form-label">Invoice Number <span style="color: red">*</span></label>
                            <input class="form-control" id="invoice_number" type="text" name="invoice_number" placeholder="Invoice Number" value="{{ old('invoice_number', $salebook_sauda->invoice_number) }}" required>
                            @error('invoice_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Terms -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="payment_terms" class="form-label">Payment Terms <span style="color: red">*</span></label>
                            <select class="form-select" id="payment_terms" name="payment_terms" required onchange="toggleOtherPaymentTerms()">
                                <option value="">Select Payment Terms</option>
                                <option value="advanced">Advanced</option>
                                <option value="invoice">Invoice</option>
                                <option value="5-7 days">5-7 Days</option>
                                <option value="other">Other</option>
                            </select>
                            @error('payment_terms')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Other Payment Terms-->
                    <div class="col-md-3" id="other-payment-terms-container" style="display: none;">
                        <div class="input-group-sm mb-3">
                            <label for="other_payment_terms" class="form-label">Enter condition</label>
                            <input class="form-control" type="text" id="other_payment_terms" name="other_payment_terms" placeholder="Enter condition" value="{{ old('other_payment_terms', $salebook_sauda->other_payment_terms) }}">
                            @error('other_payment_terms')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- end of product list -->
            <div class="row mb-3">
                <div class="d-grid col-md-6 mt-2 mb-0">
                   <button type="submit" class="btn btn-primary">Update Sale Book Sauda</button>
                </div>
                <div class="d-grid col-md-6 mt-2 mb-0">
                    <a href="{{ redirect()->back()->getTargetUrl() }}" class="btn btn-dark btn-block" role="button">Back</a>
                </div>
             </div>
          </form>
       </div>
    </div>
 </div>
 <script>
    function fillValues() {
        if (document.getElementById("including_above_yes").checked) {
            document.getElementById("sale_bill").value = 0;
            document.getElementById("purchase_bill").value = 0;
        } else {
            document.getElementById("sale_bill").value = "";
            document.getElementById("purchase_bill").value = "";
        }
    }
</script>

<script>
    function toggleOtherPaymentTerms() {
        var paymentTerms = document.getElementById("payment_terms").value;
        var otherPaymentTermsContainer = document.getElementById("other-payment-terms-container");

        if (paymentTerms === "other") {
            otherPaymentTermsContainer.style.display = "block";
        } else {
            otherPaymentTermsContainer.style.display = "none";
        }
    }
</script>
 @endsection
