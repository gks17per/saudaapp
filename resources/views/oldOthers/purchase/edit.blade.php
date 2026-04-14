@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Edit Purchase for Plant</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Purchase Book/Edit</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Edit Purchase for Party
      </div>
      <div class="card-body">
         <form action="{{ route('purchase.update', $purchase->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="plant_id" name="plant_id" value="{{ $purchase->plant_id }}">
                     <!-- Brand -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="brand_id" class="form-label">Brand <span style="color: red">*</span></label>
                            <select class="form-select buyer_list" id="brand_id" name="brand_id" required>
                                <option value="">Select Brand</option>
                                @foreach ($brands as $id => $name)
                                    <option value="{{ $id }}" {{ $purchase->brand_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('brand_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="date" class="form-label">Purchase Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="purchase_date" type="date" name="purchase_date" placeholder="Purchase Date" value="{{ $purchase->purchase_date }}" required>
                            @error('purchase_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Basic Rate -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="rate" type="text" name="rate" placeholder="Basic Rate" value="{{ $purchase->rate }}" required>
                            @error('rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Qty Booked
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ $purchase->qty_booked }}" required>
                            @error('qty_booked')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>-->

                    <!-- Qty Booked -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ $purchase->qty_booked ?? '' }}" min="1" step="1" required>

                            <!-- Server-side error -->
                            @error('qty_booked')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Client-side error (initially hidden) -->
                            <span id="qty_booked_error" class="text-danger" style="display: none; font-size:13px;"></span>
                        </div>
                    </div>
                    <!-- Division Name -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Division</label>
                            <select class="form-select" id="division" name="division" required>
                               <option value="">Select Division</option>
                                <option value="0" {{ $purchase->division == 0 ? 'selected' : '' }}>Raipur</option>
                                <option value="1" {{ $purchase->division == 1 ? 'selected' : '' }}>Raigarh</option>
                                <option value="2" {{ $purchase->division == 2 ? 'selected' : '' }}>Lodha</option>
                                <option value="3" {{ $purchase->division == 3 ? 'selected' : '' }}>Other</option>
                                <option value="4" {{ $purchase->division == 4 ? 'selected' : '' }}>GE</option>
                                <option value="5" {{ $purchase->division == 5 ? 'selected' : '' }}>GK</option>
                                <option value="6" {{ $purchase->division == 6 ? 'selected' : '' }}>Bw/Nails</option>
                                <option value="7" {{ $purchase->division == 7 ? 'selected' : '' }}>Profile Sheets</option>
                                <option value="8" {{ $purchase->division == 8 ? 'selected' : '' }}>Non-Trade Cement</option>
                                <option value="9" {{ $purchase->division == 9 ? 'selected' : '' }}>Rungta</option>
                                <option value="10" {{ $purchase->division == 10 ? 'selected' : '' }}>Putty</option>
                                <option value="11" {{ $purchase->division == 11 ? 'selected' : '' }}>Smc</option>
                            </select>
                            @error('division')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Material Type -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Material Type</label>
                            <select class="form-select" id="material_type" name="material_type" required>
                                <option value="">Select Material Type</option>
                                <option value="straight" {{ $purchase->material_type == 'straight' ? 'selected' : '' }}>Straight</option>
                                <option value="bend" {{ $purchase->material_type == 'bend' ? 'selected' : '' }}>Bend</option>
                                <option value="other" {{ $purchase->material_type == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('material_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                    <!-- end of product list -->
            <div class="row mb-3">
               <!--<div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Update Purchase</button>
               </div> -->
               <div class="d-grid col-md-6 mt-2 mb-0">
                    <button type="submit" id="update_purchase_btn" class="btn btn-primary">Update Purchase</button>
                </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('salebook.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
   jQuery('.buyer_list').chosen();

   document.addEventListener('DOMContentLoaded', function() {
        const qtyInput = document.getElementById('qty_booked');
        const submitBtn = document.getElementById('update_purchase_btn');
        const errorSpan = document.getElementById('qty_booked_error');
        // Function to validate and update button/error
        function validateQty() {
            const value = qtyInput.value.trim();
            let numValue = parseFloat(value); // Parse as float to handle decimals if needed
            // Check if value is empty, non-numeric, or less than 1
            if (value === '' || isNaN(numValue) || numValue < 1) {
                submitBtn.disabled = true;
                submitBtn.classList.add('disabled'); // Optional: Add Bootstrap disabled styling
                errorSpan.textContent = 'You can not enter 0 as value please contact admin to delete.';
                errorSpan.style.display = 'block';
            } else {
                submitBtn.disabled = false;
                submitBtn.classList.remove('disabled'); // Remove disabled styling
                errorSpan.style.display = 'none';
            }
        }
        // Listen for input changes (real-time validation)
        qtyInput.addEventListener('input', validateQty);
        // Initial validation on page load (in case of pre-filled value)
        validateQty();
    });
</script>

@endsection
