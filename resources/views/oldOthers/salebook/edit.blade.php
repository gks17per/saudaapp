@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Edit Sale for Party</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Salesbook/Edit</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Edit Sales for Party
      </div>
      <div class="card-body">
         <form action="{{ route('salebook.update', $salebook->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="party_id" name="party_id" value="{{ $salebook->party_id }}">
                     <!-- Brand -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="brand_id" class="form-label">Brand <span style="color: red">*</span></label>
                            <select class="form-select buyer_list" id="brand_id" name="brand_id" required>
                                <option value="">Select Brand</option>
                                @foreach ($brands as $id => $name)
                                    <option value="{{ $id }}" {{ $salebook->brand_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('brand_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Date -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="date" class="form-label">Order Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="order_date" type="date" name="order_date" placeholder="Order Date" value="{{ $salebook->order_date }}" required>
                            @error('order_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Basic Rate -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="rate" type="text" name="rate" placeholder="Basic Rate" value="{{ $salebook->rate }}" required>
                            @error('rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Qty Booked -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ $salebook->qty_booked ?? '' }}" min="1" step="1" required>

                            <!-- Server-side error -->
                            @error('qty_booked')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            <!-- Client-side error (initially hidden) -->
                            <span id="qty_booked_error" class="text-danger" style="display: none; font-size:13px;"></span>
                        </div>
                    </div>
                    <!-- Material Type -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Material Type</label>
                            <select class="form-select" id="material_type" name="material_type" required>
                                <option value="">Select Material Type</option>
                                <option value="straight" {{ $salebook->material_type == 'straight' ? 'selected' : '' }}>Straight</option>
                                <option value="bend" {{ $salebook->material_type == 'bend' ? 'selected' : '' }}>Bend</option>
                                <option value="other" {{ $salebook->material_type == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('material_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Booked By -->
                    <!--<div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Booked By <span style="color: red">*</span></label>
                            <input class="form-control" id="booked_by" type="text" name="booked_by" placeholder="booked_by" value="{{ $salebook->booked_by }}" required>
                            @error('booked_by')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div> -->

                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="booked_by" class="form-label">Booked By  <span style="color: red">*</span></label>
                            <select class="form-select" id="booked_by" name="booked_by" required>
                                <option value="">Select Booked By</option>
                                @foreach(collect(config('formdata.bookedByName'))->sort() as $booked_by)
                                    <option value="{{ $booked_by }}" {{ old('booked_by', $salebook->booked_by) == $booked_by ? 'selected' : '' }}>
                                        {{ ucwords($booked_by) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('booked_by')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- TM Name -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">TM Name <span style="color: red">*</span></label>
                            <input class="form-control" id="tm_name" type="text" name="tm_name" placeholder="tm_name" value="{{ $salebook->tm_name }}" required>
                            @error('tm_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Division Name -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Division</label>
                            <select class="form-select" id="division" name="division" required>
                                <option value="">Select Division</option>

                                @foreach(collect(config('formdata.divisions'))->sort() as $key => $division)
                                    <option value="{{ $key }}"
                                        {{ old('division', $salebook->division) == $key ? 'selected' : '' }}>
                                        {{ ucwords($division) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('division')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Section Given -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="section" class="form-label">Section Given <span style="color: red">*</span></label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="section" id="yes" value="0" {{ $salebook->section == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="ubs">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="section" id="no" value="1" {{ $salebook->section == 1 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="non-ubs">No</label>
                            </div>
                            @error('section')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Trade Type  -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="section" class="form-label">Trade Type <span style="color: red">*</span></label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trade_type" id="ubs" value="0" {{ $salebook->trade_type == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="ubs">Ubs</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trade_type" id="non-ubs" value="1" {{ $salebook->trade_type == 1 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="non-ubs">Non-Ubs</label>
                            </div>
                            @error('trade_type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>
            <div class="row mb-3">
               <!--<div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Update Sales</button>
               </div> -->
               <div class="d-grid col-md-6 mt-2 mb-0">
                    <button type="submit" id="update_sales_btn" class="btn btn-primary">Update Sales</button>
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
        const submitBtn = document.getElementById('update_sales_btn');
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
