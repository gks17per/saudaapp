@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Create Sika Dispatch Bill</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Sika Dispatch/Create</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Generate Dispatch Bill
      </div>
      <div class="card-body">
         <form action="{{ route('sikadispatch.store') }}" method="POST">
            @csrf
            <div class="add_item">
                <!-- Required Columns -->
                <div class="pb-3 text-danger">
                    <strong> <small>Required Field </small></strong>
                </div>
                <div class="row mb-3">
                    <!-- DO Number -->
                    <div class="col-md-3">
                        <div class="mb-3 input-group-sm">
                            <!-- <label for="do_number" class="form-label">Enter Do Number</label> -->
                            <input type="text" class="form-control" id="do_number" name="do_number" placeholder="Enter Do Number" value="{{ $doNumber }}" required readonly>
                            @error('do_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="date" class="form-label">Select Date</label>-->
                            <input type="date" class="form-control" id="date" type="date" name="date" placeholder="Date" value="{{ old('date') }}" required>
                            @error('date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Buyer -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="buyer_id" class="form-label">Select Buyer</label> -->
                            <select class="form-select buyer_list" id="buyer_id" name="buyer_id" required>
                                <option value="">Select Buyer</option>
                                @foreach ($parties as $party)
                                <option value="{{ $party->id }}" {{ old('buyer_id') == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
                                @endforeach
                            </select>
                            @error('buyer_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Consignee -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="consignee_id" class="form-label">Select Consignee</label> -->
                            <select class="form-select consignee_list" id="consignee_id" name="consignee_id" required>
                                <option value="">Select Consignee</option>
                                @foreach ($parties as $party)
                                <option value="{{ $party->id }}" {{ old('consignee_id') == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
                                @endforeach
                            </select>
                            @error('consignee_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="dashed">
                <!-- Optional Columns -->
                <div class="pb-3 text-secondary">
                    <strong> <small>Other Field </small></strong>
                </div>
                <div class="row mb-3">
                    <!-- Order Book By -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!--<label for="order_book_by" class="form-label">Sales Executive</label>-->
                            <input class="form-control" id="order_book_by" type="text" name="order_book_by" placeholder="Order Book By" value="{{ old('order_book_by') }}">
                            @error('order_book_by')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Contact Person -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="contact_person_number" class="form-label">Contact Person Number</label> -->
                            <input class="form-control" id="contact_person_number" type="text" name="contact_person_number" placeholder="Contact Person No." value="{{ old('contact_person_number') }}"/>
                            @error('contact_person_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Dilivery Address -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="delivery_address" type="text" name="delivery_address" placeholder="Delivery Address" value="{{ old('delivery_address') }}">
                            @error('delivery_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Type -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!--<label for="loading" class="form-label">Loading</label>-->
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Select Type</option>
                                @foreach(['Odl', 'Dpl', 'None'] as $type)
                                    <option value="{{ $type }}" {{ $type == 'None' ? 'selected' : (old('type') == $type ? 'selected' : '') }}>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Special Remark -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="remark" type="text" name="remark" placeholder="Special Remark" value="{{ old('remark') }}">
                            @error('remark')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="dashed">
                <div class="pb-3 text-success">
                    <strong> <small>Product Field </small> </strong>
                </div>
                <!-- Brand Product -->
                @foreach(old('item', ['']) as $index => $item)
                <div class="row mb-3">
                    <div class="col-md-3 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="make" class="form-label">Make</label>-->
                            <input class="form-control" id="item_{{ $index }}" type="text" name="item[]" placeholder="Item" value="{{ old('item.' . $index) }}" required/>
                            @error('item.' . $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                            <input class="form-control" id="qty_{{ $index }}" type="text" name="qty[]" placeholder="Quantity" value="{{ old('qty.' . $index) }}" required/>
                            @error('qty.' . $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="gauge" class="form-label">Gauge</label>-->
                            <select class="form-select" id="unit_{{ $index }}" name="unit[]">
                                <option value="">Select Unit</option>
                                @foreach(['per', 'box', 'jar','barrel','bag'] as $unit)
                                    <option value="{{ $unit }}" {{ old('unit.'. $index) == $unit? 'selected' : '' }}>{{ $unit }}</option>
                                @endforeach
                            </select>
                            @error('unit.'. $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="make" class="form-label">Make</label>-->
                            <input class="form-control" id="brand_{{ $index }}" type="text" name="brand[]" placeholder="Brand" value="{{ old('brand.'. $index, 'Sika') }}" required readonly/>
                            @error('brand.'. $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="make" class="form-label">Make</label>-->
                            <input class="form-control" id="rate_{{ $index }}" type="text" name="rate[]" placeholder="Rate" value="{{ old('rate.' . $index) }}" required/>
                            @error('rate.' . $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="row">
                            <div class="d-inline-flex">
                                <span class="btn text-success addeventmore"><i class="fa-solid fa-circle-plus"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

                    <!-- end of product list -->
            <div class="row mb-3">
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <button type="submit" class="btn btn-primary">Generate DO</button>
               </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

<div style="display:none">
    <div class="whole_extra_item_add" id="whole_extra_item_add">
        <div class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
            <div class="row mb-3">
                <div class="col-md-3 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="make" class="form-label">Make</label>-->
                        <input class="form-control" id="item_{{ $index }}" type="text" name="item[]" placeholder="Item" value="{{ old('item.' . $index) }}" required/>
                        @error('item.' . $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                        <input class="form-control" id="qty_{{ $index }}" type="text" name="qty[]" placeholder="Quantity" value="{{ old('qty.' . $index) }}" required/>
                        @error('qty.' . $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="gauge" class="form-label">Gauge</label>-->
                        <select class="form-select" id="unit_{{ $index }}" name="unit[]">
                            <option value="">Select Unit</option>
                            @foreach(['per', 'box', 'jar','barrel','bag'] as $unit)
                                <option value="{{ $unit }}" {{ old('unit.'. $index) == $unit? 'selected' : '' }}>{{ $unit }}</option>
                            @endforeach
                        </select>
                        @error('unit.'. $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="make" class="form-label">Make</label>-->
                        <input class="form-control" id="brand_{{ $index }}" type="text" name="brand[]" placeholder="Brand" value="{{ old('brand.'. $index, 'Sika') }}" required/>
                        @error('brand.'. $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="make" class="form-label">Make</label>-->
                        <input class="form-control" id="rate_{{ $index }}" type="text" name="rate[]" placeholder="Rate" value="{{ old('rate.' . $index) }}" required/>
                        @error('rate.' . $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                 <div class="col-md-1">
                     <div class="row">
                         <div class="d-inline-flex">
                             <span class="btn text-success addeventmore"><i class="fa-solid fa-circle-plus"></i></span>
                             <span class="btn text-danger removeeventmore"><i class="fa-solid fa-circle-minus"></i></span>
                         </div>
                     </div>
                 </div>
            </div>
        </div>
    </div>
</div>

<script>
   jQuery('.buyer_list').chosen();
   jQuery('.consignee_list').chosen();
</script>
<script type="text/javascript">
    $(document).ready(function(){
        var counter = 0;
        $(document).on("click",".addeventmore",function(){
            var whole_extra_item_add = $('#whole_extra_item_add').html();
            $(this).closest(".add_item").append(whole_extra_item_add);
            counter++;
        });
        $(document).on("click",".removeeventmore",function(){
            $(this).closest(".delete_whole_extra_item_add").remove();
            counter-= 1;
        });
    });

</script>

@endsection
