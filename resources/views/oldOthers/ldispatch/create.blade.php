@extends('layouts.master')
@section('content')
<div class="container-fluid px-4">
   <h2 class="mt-4">Create Local TMT Dispatch Bill</h2>
   <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Dashboard/Local TMT Dispatch/Create</li>
   </ol>
   <div class="card mb-4">
      <div class="card-header">
         <i class="fas fa-table me-1"></i>
         Generate Local Dispatch Bill
      </div>
      <div class="card-body">
         <form action="{{ route('ldispatch.store') }}" method="POST">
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
                            <input type="text" class="form-control" id="do_number" name="do_number" placeholder="Enter Do Number" value="{{ $doNumber }}" required readonly>
                            @error('do_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="date" class="form-label">Select Date</label>
                            <input type="date" class="form-control" id="date" type="date" name="date" placeholder="Date" value="{{ old('date') }}" required>-->
                            <input type="date" class="form-control" id="date" name="date" placeholder="Date" value="{{ old('date', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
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
                    <!-- Basic Rate -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="basic_rate" class="form-label">Basic Rate</label> -->
                            <input class="form-control" id="basic_rate" type="text" name="basic_rate" placeholder="Enter Basic Rate" value="{{ old('basic_rate') }}" required/>
                            @error('basic_rate')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Brand -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="basic_rate" class="form-label">Basic Rate</label> -->
                            <input class="form-control" id="brand" type="text" name="brand" placeholder="Enter Brand" value="{{ old('brand') }}" required/>
                            @error('brand')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="loading" class="form-label">Loading</label>
                            <select class="form-select" id="loading" name="loading" required>
                                <option value="">Select Loading</option>
                                @foreach(['0', '265', '275', '281','345','365', '375', '381'] as $loading)
                                    <option value="{{ $loading }}" {{ old('loading') == $loading? 'selected' : '' }}>{{ $loading }}</option>
                                @endforeach
                            </select>-->

                            <select class="form-select" id="loading" name="loading">
                                <option value="">Select Loading</option>

                                @foreach(config('formdata.tmt_loading') as $loading)
                                    <option value="{{ $loading }}"
                                        {{ old('loading') == $loading ? 'selected' : '' }}>
                                        {{ $loading }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loading')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="loading" class="form-label">Loading</label>-->
                            <select class="form-select" id="insurance" name="insurance" required>
                                <option value="">Select Insurance</option>
                                @foreach(config('formdata.tmt_insurance') as $insurance)
                                    <option value="{{ $insurance }}" {{ old('insurance') == $insurance? 'selected' : '' }}>{{ $insurance }}</option>
                                @endforeach
                            </select>
                            @error('insurance')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Order Book By -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!--<label for="order_book_by" class="form-label">Sales Executive</label>-->
                            <input class="form-control" id="order_book_by" type="text" name="order_book_by" placeholder="Order Book By" value="{{ old('order_book_by') }}" required>
                            @error('order_book_by')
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

                    <!-- Purchase Order No -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="loading_from" class="form-label">Purchase Order No</label> -->
                            <input class="form-control" id="purchase_order_no" type="text" name="purchase_order_no" placeholder="Purchase Order No" value="{{ old('purchase_order_no') }}">
                            @error('purchase_order_no')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Document Date -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="date" class="form-label">Document Date</label> -->
                            <input class="form-control" id="document_date" type="date" name="document_date" placeholder="Purchase Order Date" value="{{ old('date') }}">
                            @error('document_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Contact Person -->
                    <div class="col-md-3">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="contact_person_number" class="form-label">Contact Person Number</label> -->
                            <input class="form-control" id="contact_person_number" type="text" name="contact_person_number" placeholder="Enter Contact Person Number" value="{{ old('contact_person_number') }}"/>
                            @error('contact_person_number')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Dilivery Address -->
                    <div class="col-md-12">
                        <div class="input-group-sm mb-3">
                            <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                            <input class="form-control" id="delivery_address" type="text" name="delivery_address" placeholder="Enter Delivery Address" value="{{ old('delivery_address') }}">
                            @error('delivery_address')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                </div>
                <hr class="dashed">
                <div class="pb-3 text-success">
                    <strong> <small>Product Field </small> </strong> <span style="font-size: 12px;color: #434343d6;">(Quantity in MT)</span>
                </div>
                <!-- Brand Product -->
                @foreach(old('item', ['']) as $index => $item)
                <div class="row mb-3">
                    <div class="col-md-4 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="loading" class="form-label">Loading</label>-->
                            <select class="form-select" id="item_{{ $index }}" name="item[]">
                                <option value="">Select Item</option>
                                @foreach(config('formdata.tmt_products') as $item)
                                    <option value="{{ $item }}" {{ old('item.'. $index) == $item? 'selected' : '' }}>{{ $item }}</option>
                                @endforeach
                            </select>
                            @error('item.'. $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                            <input class="form-control" id="ubasic_{{ $index }}" type="text" name="ubasic[]" placeholder="Different Basic" value="{{ old('ubasic.' . $index) }}"/>
                            @error('ubasic.' . $index)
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
                            <select class="form-select" id="gauge_{{ $index }}" name="gauge[]">
                                <option value="">Select Gauge</option>
                                @foreach(config('formdata.tmt_gauge') as $gauge)
                                    <option value="{{ $gauge }}" {{ old('gauge.'. $index) == $gauge? 'selected' : '' }}>{{ $gauge }}</option>
                                @endforeach
                            </select>
                            @error('gauge.'. $index)
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2">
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
                  <a href="{{ route('ldispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
                <div class="col-md-4 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="loading" class="form-label">Loading</label>-->
                        <select class="form-select" id="item_{{ $index }}" name="item[]">
                            <option value="">Select Item</option>
                            <!-- @foreach(['TMT Rebar 6MM','TMT Rebar 8MM', 'TMT Rebar 10MM', 'TMT Rebar 12MM', 'TMT Rebar 16MM', 'TMT Rebar 20MM', 'TMT Rebar 25MM', 'TMT Rebar 32MM'] as $item)
                                <option value="{{ $item }}" {{ old('item.'. $index) == $item? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach -->
                            @foreach(config('formdata.tmt_products') as $item)
                                <option value="{{ $item }}" {{ old('item.'. $index) == $item? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                        @error('item.'. $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-2 pt-1">
                    <div class="input-group-sm mb-3">
                        <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                        <input class="form-control" id="ubasic_{{ $index }}" type="text" name="ubasic[]" placeholder="Different Basic" value="{{ old('ubasic.' . $index) }}"/>
                        @error('ubasic.' . $index)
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
                        <select class="form-select" id="gauge_{{ $index }}" name="gauge[]">
                            <option value="">Select Gauge</option>
                            @foreach(['6500', '5500', '5000', '2500', '2000', '1500', '500', '0'] as $gauge)
                                <option value="{{ $gauge }}" {{ old('gauge.' . $index) == $gauge ? 'selected' : '' }}>{{ $gauge }}</option>
                            @endforeach
                        </select>
                        @error('gauge.' . $index)
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                 <div class="col-md-2">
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

@endsection
