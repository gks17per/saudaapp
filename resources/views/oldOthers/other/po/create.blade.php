@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h3 class="mt-4">Create Po</h3>
   <ol class="breadcrumb mb-3">
      <li class="breadcrumb-item active">Dashboard/Po/Create</li>
   </ol>

   <div class="pb-2" style="font-size:13px;">
        <span style="color: rgb(0, 77, 219);"> Product Lists :  </span>
        <a href="{{ route('sikap.index') }}" target="_blank" style="color: rgb(60, 60, 60);">Sika</a> /
        <a href="{{ route('bpd.index') }}" target="_blank" style="color: rgb(60, 60, 60);">BPD</a> /
        <a href="{{ route('finolex.index') }}" target="_blank" style="color: rgb(60, 60, 60);">Finolex</a>
    </div>

   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Generate Po
         <!--<a role="button" class="btn btn-primary btn-sm float-end" target="_blank" href="{{ route('sikap.index')}}">View Products</a>-->
      </div>
      <div class="card-body">
         <form action="{{ route('po.store') }}" method="POST">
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
                            <input type="text" class="form-control" id="po_number" name="po_number" placeholder="Enter Po Number" value="{{ $poNumber }}" required>
                            @error('po_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <!-- Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="date" class="form-label">Select Date</label>-->
                            <input type="date" class="form-control" id="date" name="date" placeholder="Date" value="{{ old('date', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
                            @error('date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>



                    <!-- Brand Type -->
                    <div class="col-md-2">
                        <div class="mb-3 input-group-sm">
                            <select class="form-select" id="brand_type" name="brand_type" required>
                                <option value="">Select Brand Type</option>
                                @foreach(['Sika','Bpd','Finolex','Limewash','Other'] as $brand_type)
                                    <option value="{{ $brand_type }}" {{ old('brand_type') == $brand_type ? 'selected' : '' }}>{{ $brand_type }}</option>
                                @endforeach
                            </select>
                            @error('brand_type')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- T&C Payment -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!--<label for="loading" class="form-label">Loading</label>-->
                            <select class="form-select" id="ptype" name="ptype" required>
                                <option value="">Payment Type</option>
                                @foreach(['advanced', '7 days', '15-20 days', '30 days'] as $ptype)
                                    <option value="{{ $ptype }}" {{ $ptype == 'None' ? 'selected' : (old('ptype') == $ptype ? 'selected' : '') }}>{{ $ptype }}</option>
                                @endforeach
                            </select>
                            @error('ptype')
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

                    <!-- Bill T0 -->
                    <div class="col-md-4">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="buyer_id" class="form-label">Select Buyer</label> -->
                            <select class="form-select buyer_list" id="poto_id" name="poto_id" required>
                                <option value="">Select Bill To</option>
                                @foreach ($parties as $party)
                                <option value="{{ $party->id }}" {{ old('poto_id') == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
                                @endforeach
                            </select>
                            @error('poto_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Buyer -->
                    <div class="col-md-4">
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
                    <div class="col-md-4">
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
                <div class="pb-3 text-secondary" id="optional_fields_label" style="cursor: pointer;">
                    <strong> <small>Optional Field </small></strong>
                    <small class="text-success" id="arrow-right" style="font-size:12px;"> (Open)</small>
                    <small class="text-danger" id="arrow-down" style="font-size:12px;display: none;">(Close)</small>
                </div>
                <div id="optional_fields" style="display: none;">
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

                    <!-- Special Remark -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="remark" type="text" name="remark" placeholder="Special Remark" value="{{ old('remark') }}">
                            @error('remark')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- T&C Dilivery -->
                    <div class="col-md-2">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="delivery_tc" type="text" name="delivery_tc" placeholder="Delivery (T&C)" value="{{ old('delivery_tc') }}">
                            @error('delivery_tc')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Dilivery Address -->
                    <div class="col-md-4">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="delivery_address" type="text" name="delivery_address" placeholder="Delivery Address" value="{{ old('delivery_address') }}">
                            @error('delivery_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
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
                                @foreach(['bucket','bag','barrel','box','drum','fit','metter','nos','pcs','square'] as $unit)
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
                  <button type="submit" class="btn btn-primary">Generate PO</button>
               </div>
               <div class="d-grid col-md-6 mt-2 mb-0">
                  <a href="{{ route('po.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
                            @foreach(['bucket','bag','barrel','box','drum','fit','metter','nos','pcs','square'] as $unit)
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
<script>
    document.getElementById('optional_fields_label').addEventListener('click', function() {
        var optionalFields = document.getElementById('optional_fields');
        var arrowRight = document.getElementById('arrow-right');
        var arrowDown = document.getElementById('arrow-down');
        if (optionalFields.style.display === 'none') {
            optionalFields.style.display = 'block';
            arrowRight.style.display = 'none';
            arrowDown.style.display = 'inline';
        } else {
            optionalFields.style.display = 'none';
            arrowRight.style.display = 'inline';
            arrowDown.style.display = 'none';
        }
    });

</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const brandSelect = document.getElementById('brand_type');
        const doInput = document.getElementById('po_number');

        brandSelect.addEventListener('change', function() {
            let selectedBrand = this.value.trim();
            if (!selectedBrand) return; // if nothing selected, do nothing

            let currentValue = doInput.value;
            // Split the DO number by '/'
            let parts = currentValue.split('/');

            // If it follows pattern like AR/SIKA/251148755
            if (parts.length === 3) {
                parts[1] = selectedBrand.toUpperCase(); // replace middle part
                doInput.value = parts.join('/');
            } else {
                // fallback if the format isn’t standard
                doInput.value = `AR/${selectedBrand.toUpperCase()}/`;
            }
        });
    });
</script>

@endsection
