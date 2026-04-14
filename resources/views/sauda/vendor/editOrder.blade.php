@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Edit Vendor Order</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/VendorOrder/Edit</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Edit Vendor Order
      </div>
      <div class="card-body">
         <form action="{{ route('vendorOrder.update', $TmtVendorOrder->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="plant_id" name="plant_id" value="{{ $TmtVendorOrder->plant_id }}">
                     <!-- Brand -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="brand_id" class="form-label">Brand <span style="color: red">*</span></label>
                            <select class="form-select buyer_list" id="brand_id" name="brand_id" required>
                                <option value="">Select Brand</option>
                                @foreach ($brands as $id => $name)
                                    <option value="{{ $id }}" {{ $TmtVendorOrder->brand_id == $id ? 'selected' : '' }}>{{ ucwords($name) }}</option>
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
                            <label for="date" class="form-label">Order Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="purchase_date" type="date" name="purchase_date" placeholder="Purchase Date" value="{{ $TmtVendorOrder->purchase_date }}" required>
                            @error('purchase_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Basic Rate -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="basic_rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="basic_rate" type="text" name="basic_rate" placeholder="Basic Rate" value="{{ $TmtVendorOrder->basic_rate }}" required>
                            @error('basic_rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Qty Booked -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ $TmtVendorOrder->qty_booked ?? '' }}" required>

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

                                @foreach(collect(config('formdata.divisions'))->sort() as $key => $division)
                                    <option value="{{ $key }}"
                                        {{ old('division', $TmtVendorOrder->division) == $key ? 'selected' : '' }}>
                                        {{ ucwords($division) }}
                                    </option>
                                @endforeach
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
                                <option value="straight" {{ $TmtVendorOrder->material_type == 'straight' ? 'selected' : '' }}>Straight</option>
                                <option value="bend" {{ $TmtVendorOrder->material_type == 'bend' ? 'selected' : '' }}>Bend</option>
                                <option value="other" {{ $TmtVendorOrder->material_type == 'other' ? 'selected' : '' }}>Other</option>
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
                  <a href="{{ route('vendorOrder.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
