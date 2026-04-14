@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Create Sale for Party</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Salesbook/Create</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Generate Sales for Party
      </div>
      <div class="card-body">
         <form action="{{ route('salebook.store') }}" method="POST">
            @csrf
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="party_id" name="party_id" value="{{ $party->id }}">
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
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="date" class="form-label">Order Date <span style="color: red">*</span></label>
                            <input type="date" class="form-control" id="order_date" type="date" name="order_date" placeholder="Order Date" value="{{ old('order_date') }}" required>
                            @error('order_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Basic Rate -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="rate" type="text" name="rate" placeholder="Basic Rate" value="{{ old('rate') }}" required>
                            @error('rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Qty Booked -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="rate" class="form-label">Qty Booked <span style="color: red">*</span></label>
                            <input class="form-control" id="qty_booked" type="text" name="qty_booked" placeholder="Qty Booked" value="{{ old('qty_booked') }}" required>
                            @error('qty_booked')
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
                    <!-- Booked By -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <label for="booked_by" class="form-label">Booked By  <span style="color: red">*</span></label>
                            <select class="form-select" id="booked_by" name="booked_by" required>
                                <option value="">Select Booked By</option>
                                @foreach(collect(config('formdata.bookedByName'))->sort() as $booked_by)
                                    <option value="{{ $booked_by }}" {{ old('booked_by') == $booked_by ? 'selected' : '' }}>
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
                            <input class="form-control" id="tm_name" type="text" name="tm_name" placeholder="tm_name" value="{{ old('tm_name', 'na') }}" required>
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
                                        {{ old('division') == $key ? 'selected' : '' }}>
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
                                <input class="form-check-input" type="radio" name="section" id="yes" value="0" {{ old('section') == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="ubs">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="section" id="no" value="1" {{ old('section') == 1 ? 'checked' : '' }} required>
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
                                <input class="form-check-input" type="radio" name="trade_type" id="ubs" value="0" {{ old('section') == 0 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="ubs">Ubs</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="trade_type" id="non-ubs" value="1" {{ old('section') == 1 ? 'checked' : '' }} required>
                                <label class="form-check-label" for="non-ubs">Non-Ubs</label>
                            </div>
                            @error('trade_type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>
                    <!-- end of product list -->
            <div class="row mb-3">
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Generate Sales</button>
               </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('party.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
