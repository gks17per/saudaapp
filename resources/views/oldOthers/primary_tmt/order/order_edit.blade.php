@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h4 class="mt-4">Edit Primary TMT Order</h4>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Primary TMT Order/Edit</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Edit Primary TMT Order
      </div>
      <div class="card-body">
         <form action="{{ route('primary_tmt.order.update', $PrimaryTmtOrder->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                     <!-- Party Name -->
                     <input type="hidden" id="party_id" name="party_id" value="{{ $PrimaryTmtOrder->party_id }}">

                    <!-- TMT Brand -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="brand_id" class="form-label">TMT Brand <span style="color: red">*</span></label>
                            <select class="form-select buyer_list" id="brand_id" name="brand_id" required>
                                <option value="">Select Brand</option>
                                @foreach ($brands as $id => $name)
                                    <option value="{{ $id }}" {{ $PrimaryTmtOrder->brand_id == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                            <input type="date" class="form-control" id="order_date" type="date" name="order_date" placeholder="Order Date" value="{{ \Carbon\Carbon::parse($PrimaryTmtOrder->order_date)->format('Y-m-d') }}" required>
                            @error('order_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Basic Rate -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="basic_rate" class="form-label">Basic Rate <span style="color: red">*</span></label>
                            <input class="form-control" id="basic_rate" type="text" name="basic_rate" placeholder="Basic Rate" value="{{ $PrimaryTmtOrder->basic_rate }}" required>
                            @error('basic_rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Brand Type -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Brand Type<span style="color: red">*</span></label>
                            <select class="form-select" id="brand_type" name="brand_type" required>
                                <option value="">Select Brand Type</option>
                                <option value="sail" {{ $PrimaryTmtOrder->brand_type == 'sail' ? 'selected' : '' }}>Sail</option>
                                <option value="neotmt" {{ $PrimaryTmtOrder->brand_type == 'neotmt' ? 'selected' : '' }}>NeoTmt</option>
                            </select>
                            @error('brand_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <!-- Material Type -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="loading" class="form-label">Material Type<span style="color: red">*</span></label>
                            <select class="form-select" id="material_type" name="material_type" required>
                                <option>Select Material Type</option>
                                <option value="straight" {{ $PrimaryTmtOrder->material_type == 'straight' ? 'selected' : '' }}>Straight</option>
                                <option value="bend" {{ $PrimaryTmtOrder->material_type == 'bend' ? 'selected' : '' }}>Bend</option>
                            </select>
                            @error('material_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                     <!-- Order By -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <label for="order_by" class="form-label">Order By <span
                                        style="color: red">*</span></label>
                                <input class="form-control" id="order_by" type="text" name="order_by"
                                    placeholder="Enter Order By" value="{{ $PrimaryTmtOrder->order_by }}" required />
                                @error('order_by')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    <!---- Sections ----->
                    <!-- Heading-->
                    <div class="col-md-12">
                        <div class="input-group-sm mb-3">
                            <hr>
                            <h5>Section Wise Qty.</h5>
                            <small>Leave blank if not applicable</small>
                        </div>
                    </div>
                    <!-- 6-32mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_6_32mm" class="form-label">6-32mm</label>
                            <input class="form-control size-input" id="size_6_32mm" type="text" name="size_6_32mm" placeholder="6-32mm" value="{{ $PrimaryTmtOrder->size_6_32mm ?? 0 }}">
                            @error('size_6_32mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 6mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_6mm" class="form-label">6mm</label>
                            <input class="form-control size-input" id="size_6mm" type="text" name="size_6mm" placeholder="6mm" value="{{ $PrimaryTmtOrder->size_6mm ?? 0 }}">
                            @error('size_6mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 8mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="8mm" class="form-label">8mm</label>
                            <input class="form-control size-input" id="size_8mm" type="text" name="size_8mm" placeholder="8mm" value="{{ $PrimaryTmtOrder->size_8mm ?? 0  }}">
                            @error('size_8mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 10mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_10mm" class="form-label">10mm</label>
                            <input class="form-control size-input" id="size_10mm" type="text" name="size_10mm" placeholder="10mm" value="{{ $PrimaryTmtOrder->size_10mm ?? 0 }}">
                            @error('size_10mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 12mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_12mm" class="form-label">12mm</label>
                            <input class="form-control size-input" id="size_12mm" type="text" name="size_12mm" placeholder="12mm" value="{{ $PrimaryTmtOrder->size_12mm ?? 0  }}">
                            @error('size_12mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 16mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_16mm" class="form-label">16mm</label>
                            <input class="form-control size-input" id="size_16mm" type="text" name="size_16mm" placeholder="16mm" value="{{ $PrimaryTmtOrder->size_16mm ?? 0  }}">
                            @error('size_16mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 20mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_20mm" class="form-label">20mm</label>
                            <input class="form-control size-input" id="size_20mm" type="text" name="size_20mm" placeholder="20mm" value="{{ $PrimaryTmtOrder->size_20mm ?? 0  }}">
                            @error('size_20mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 25mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="25mm" class="form-label">25mm</label>
                            <input class="form-control size-input" id="size_25mm" type="text" name="size_25mm" placeholder="25mm" value="{{ $PrimaryTmtOrder->size_25mm ?? 0  }}">
                            @error('size_25mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 28mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_28mm" class="form-label">28mm</label>
                            <input class="form-control size-input" id="size_28mm" type="text" name="size_28mm" placeholder="28mm" value="{{ $PrimaryTmtOrder->size_28mm  ?? 0 }}">
                            @error('size_28mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- 32mm -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <label for="size_32mm" class="form-label">32mm</label>
                            <input class="form-control size-input" id="size_32mm" type="text" name="size_32mm" placeholder="0" value="{{ $PrimaryTmtOrder->size_32mm ?? 0 }}">
                            @error('size_32mm')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Update Sales</button>
               </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('primary_tmt.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
   jQuery('.buyer_list').chosen();
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sizeInputs = document.querySelectorAll('.size-input');
        const qtyBookedInput = document.getElementById('qty_booked');

        sizeInputs.forEach(input => {
            input.addEventListener('input', updateQtyBooked);
        });

        function updateQtyBooked() {
            let total = 0;

            sizeInputs.forEach(input => {
                const value = parseFloat(input.value) || 0; // Convert to number, default to 0 if NaN
                total += value;
            });

            qtyBookedInput.value = total; // Update qty_booked field
        }
    });
</script>


<script>
        document.addEventListener("DOMContentLoaded", function() {
            const sizeInputs = document.querySelectorAll(".size-input");

            sizeInputs.forEach(input => {
                input.addEventListener("blur", function() {
                    if (this.value.trim() === "") {
                        this.value = 0;
                    }
                });
            });
        });
    </script>



@endsection
