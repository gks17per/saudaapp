@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">Edit TMT Dispatch Bill</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/TMT Dispatch/Edit</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i> Edit TMT Dispatch Bill
        </div>
        <div class="card-body">
            <form action="{{ route('dispatch.update', $dispatch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="add_item">
                    <!-- Required Columns -->
                    <div class="pb-3 text-danger">
                        <strong> <small>Required Field </small></strong>
                    </div>
                    <div class="row mb-3">
                        <!-- DO Number -->
                        <div class="col-md-3">
                            <div class="mb-3 input-group-sm">
                                <input type="text" class="form-control" id="do_number" name="do_number" placeholder="Enter Do Number" value="{{ old('do_number', $dispatch->do_number) }}" required>
                                @error('do_number')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Date -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input type="date" class="form-control" id="date" name="date" placeholder="Date" value="{{ old('date', $dispatch->date) }}" required>
                                @error('date')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Buyer -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <select class="form-select buyer_list" id="buyer_id" name="buyer_id" required>
                                    <option value="">Select Buyer</option>
                                    @foreach ($parties as $party)
                                    <option value="{{ $party->id }}" {{ old('buyer_id', $dispatch->buyer_id) == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
                                    @endforeach
                                </select>
                                @error('buyer_id')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Consignee -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <select class="form-select consignee_list" id="consignee_id" name="consignee_id" required>
                                    <option value="">Select Consignee</option>
                                    @foreach ($parties as $party)
                                    <option value="{{ $party->id }}" {{ old('consignee_id', $dispatch->consignee_id) == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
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
                                <input class="form-control" id="basic_rate" type="text" name="basic_rate" placeholder="Enter Basic Rate" value="{{ old('basic_rate', $dispatch->basic_rate) }}" required/>
                                @error('basic_rate')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="input-group-sm">
                                <input class="form-control" id="brand" type="text" name="brand" value="{{ old('brand', $dispatch->brand) }}" required/>
                            </div>
                            @error('brand')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>


                        <!-- Billing Via -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <!-- <label for="basic_rate" class="form-label">Basic Rate</label> -->
                                <input class="form-control" id="billing_via" type="text" name="billing_via" placeholder="Billing Via" value=" {{ old('billing_via', $dispatch->billing_via) }}" required/>
                                @error('billing_via')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                         <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <!-- <label for="basic_rate" class="form-label">Basic Rate</label> -->
                                <input class="form-control" id="fright" type="text" name="fright" placeholder="Enter Fright" value="{{ old('fright', $dispatch->fright) }}" required/>
                                @error('fright')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>



                         <!-- Loading -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="loading" type="text" name="loading" placeholder="Enter Loading" value="{{ old('loading', $dispatch->loading) }}" required/>
                                @error('loading')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Insurance -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="insurance" type="text" name="insurance" placeholder="Enter Insurance" value="{{ old('insurance', $dispatch->insurance) }}" required/>
                                @error('insurance')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                    </div>

                    <hr class="dashed">

                    <!-- Optional Columns -->
                    <div class="pb-3 text-secondary">
                        <strong> <small>Optional Field </small></strong>
                    </div>
                    <div class="row mb-3">
                        <!-- Order Book By -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="order_book_by" type="text" name="order_book_by" placeholder="Order Book By" value="{{ old('order_book_by', $dispatch->order_book_by) }}">
                                @error('order_book_by')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Purchase Order No -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="purchase_order_no" type="text" name="purchase_order_no" placeholder="Purchase Order No" value="{{ old('purchase_order_no', $dispatch->purchase_order_no) }}">
                                @error('purchase_order_no')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Document Date -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="document_date" type="date" name="document_date" placeholder="Purchase Order Date" value="{{ old('document_date', $dispatch->document_date) }}">
                                @error('document_date')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Delivery Address -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="delivery_address" type="text" name="delivery_address" placeholder="Delivery Address" value="{{ old('delivery_address', $dispatch->delivery_address) }}">
                                @error('delivery_address')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Contact Person Number -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="contact_person_number" type="text" name="contact_person_number" placeholder="Contact Person Number" value="{{ old('contact_person_number', $dispatch->contact_person_number) }}">
                                @error('contact_person_number')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="dashed">

                    <!-- Add Product Section -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row mb-3">
                                <div class="col-md-3"> <label for="item">Item</label></div>
                                <div class="col-md-3"> <label for="remark">Remark</label></div>
                                <div class="col-md-2"> <label for="qty">Qty</label></div>
                                <div class="col-md-2"> <label for="gauge">Gauge</label></div>
                                <div class="col-md-2"> <label for="remove" class="d-block">Action</label></div>
                            </div>
                            @foreach($dispatch->products as $index => $product)
                            <div class="row mb-3" id="product-row-{{ $index }}">
                                <div class="col-md-3">
                                    <div class="input-group-sm mb-3">
                                        <select class="form-select" id="item_{{ $index }}" name="item[]">
                                            <option value="">Select Item</option>
                                            @foreach(['tmt rebar 6mm','tmt rebar 8mm', 'tmt rebar 10mm', 'tmt rebar 12mm', 'tmt rebar 16mm', 'tmt rebar 20mm', 'tmt rebar 25mm', 'tmt rebar 32mm'] as $item)
                                                <option value="{{ $item }}" {{ old('item.' . $index, $product->item) == $item ? 'selected' : '' }}>{{ $item }}</option>
                                            @endforeach
                                        </select>
                                        @error('item.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group-sm mb-3">
                                        <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                                        <input class="form-control" id="remark_{{ $index }}" type="text" name="remark[]" placeholder="Remark" value="{{old('remark.' . $index, $product->remark) }}" required/>
                                        @error('remark.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group-sm">
                                        <input class="form-control" id="qty" type="text" name="qty[]" value="{{ old('qty.' . $index, $product->qty) }}" required/>
                                    </div>
                                    @error('qty.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                                        <input class="form-control" id="gauge_{{ $index }}" type="text" name="gauge[]" placeholder="Gauge" value="{{old('gauge.' . $index, $product->gauge) }}" required/>
                                        @error('gauge.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger btn-sm removeProductRow" data-row-id="{{ $index }}">Remove</button>
                                </div>
                            </div>
                            @endforeach
                            <div id="newProductRow"></div>
                            <button type="button" class="btn btn-success btn-sm addProductRow">Add Product</button>
                        </div>
                    </div>

                    <hr class="dashed">

                    <!-- Submit Button -->
                    <div class="row mb-3">
                        <div class="d-grid col-md-6 mt-2 mb-0">
                           <button type="submit" class="btn btn-primary">Update Dispatch Bill</button>
                        </div>
                        <div class="d-grid col-md-6 mt-2 mb-0">
                           <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    jQuery('.buyer_list').chosen();
    jQuery('.consignee_list').chosen();
 </script>
<script>
$(document).ready(function() {
    let rowId = {{ $dispatch->products->count() }};

    $('.addProductRow').on('click', function() {
        const newRow = `
        <div class="row mb-3" id="product-row-${rowId}">
            <div class="col-md-3">
                <div class="input-group-sm mb-3">
                    <!--<label for="loading" class="form-label">Loading</label>-->
                    <select class="form-select" id="item_{{ $index }}" name="item[]">
                        <option value="">Select Item</option>
                        @foreach(['TMT Rebar 6MM','TMT Rebar 8MM', 'TMT Rebar 10MM', 'TMT Rebar 12MM', 'TMT Rebar 16MM', 'TMT Rebar 20MM', 'TMT Rebar 25MM', 'TMT Rebar 32MM'] as $item)
                            <option value="{{ $item }}" {{ old('item.'. $index) == $item? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                    @error('item.'. $index)
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="col-md-3">
                <div class="input-group-sm mb-3">
                    <input class="form-control" id="remark_{{ $index }}" type="text" name="remark[]" placeholder="Remark" value="{{ old('remark.' . $index) }}" required/>
                </div>
            </div>
            <div class="col-md-2">
                <div class="input-group-sm">
                    <input class="form-control" id="qty" type="text" name="qty[]" required/>
                </div>
            </div>
            <div class="col-md-2">
                <div class="input-group-sm mb-3">
                    <input class="form-control" id="gauge_{{ $index }}" type="text" name="gauge[]" placeholder="Gauge" value="{{ old('gauge.' . $index) }}" required/>
                </div>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm removeProductRow" data-row-id="${rowId}">Remove</button>
            </div>
        </div>`;
        $('#newProductRow').append(newRow);
        rowId++;
    });

    $(document).on('click', '.removeProductRow', function() {
        const rowId = $(this).data('row-id');
        $(`#product-row-${rowId}`).remove();
    });
});
</script>

@endsection
