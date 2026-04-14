@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Create Purchase for Plant</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Purchase Book/Create</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Generate Purchase for Party
      </div>
      <div class="card-body">
         <form action="{{ route('purchase.store') }}" method="POST">
            @csrf
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="plant_id" name="plant_id" value="{{ $plant->id }}">
                     <!-- Brand -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="brand_id" class="form-label">Brand <span style="color: red">*</span></label>
                            <select class="form-select buyer_list" id="brand_id" name="brand_id" required>
                                <option value="">Select Brand</option>
                                @foreach ($brands as $id => $name)
                                    <option value="{{ $id }}" {{ old('brand_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                            <input type="date" class="form-control" id="purchase_date" type="date" name="purchase_date" placeholder="Purchase Date" value="{{ old('purchase_date') }}" required>
                            @error('purchase_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Basic Rate -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="rate" type="text" name="rate" placeholder="Basic Rate" value="{{ old('rate') }}" required>
                            @error('rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Qty Booked -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ old('qty_booked') }}" required>
                            @error('qty_booked')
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
                                <option value="0">Raipur</option>
                                <option value="1">Raigarh</option>
                                <option value="2">Lodha</option>
                                <option value="3">Other</option>
                                <option value="4">GE</option>
                                <option value="5">GK</option>
                                <option value="6">Bw/Nails</option>
                                <option value="7">Profile Sheets</option>
                                <option value="8">Non-Trade Cement</option>
                                <option value="9">Rungta</option>
                                <option value="10">Putty</option>
                                <option value="11">Smc</option>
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
                                <option value="straight">Straight</option>
                                <option value="bend">Bend</option>
                                <option value="other">Other</option>
                            </select>
                            @error('material_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                    <!-- end of product list -->
            <div class="row mb-3">
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Generate Purchase</button>
               </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('plant.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
