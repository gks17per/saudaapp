@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">Edit Po</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Po/Edit</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i> Edit Po
        </div>
        <div class="card-body">
            <form action="{{ route('po.update', $dispatch->id) }}" method="POST">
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
                                <input type="text" class="form-control" id="po_number" name="po_number" placeholder="Enter Po Number" value="{{ old('po_number', $dispatch->po_number) }}" required>
                                @error('po_number')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <!-- Date -->
                        <div class="col-md-3">
                            <div class="input-group-sm mb-3">
                                <input type="date" class="form-control" id="date" name="date" placeholder="Date" value="{{ old('date', $dispatch->date) }}" required>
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
                                    @foreach(['sika','bpd','finolex','limewash','other'] as $brand_type)
                                        <option value="{{ $brand_type }}" {{ old('brand_type', $dispatch->brand_type) == $brand_type ? 'selected' : '' }}>{{ $brand_type }}</option>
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
                                        <option value="{{ $ptype }}" {{ old('ptype', $dispatch->ptype) == $ptype? 'selected' : '' }}>{{ $ptype }}</option>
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
                                    @foreach(['odl', 'dpl', 'none'] as $type)
                                        <option value="{{ $type }}" {{ old('type', $dispatch->type) == $type? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Bill To -->
                        <div class="col-md-4">
                            <div class="input-group-sm mb-3">
                                <select class="form-select buyer_list" id="poto_id" name="poto_id" required>
                                    <option value="">Select Bill To</option>
                                    @foreach ($parties as $party)
                                    <option value="{{ $party->id }}" {{ old('poto_id', $dispatch->poto_id) == $party->id ? 'selected' : '' }}>{{ $party->name }}({{ $party->state }})</option>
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
                        <div class="col-md-4">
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
                    </div>

                    <hr class="dashed">

                    <!-- Optional Columns -->
                    <div class="pb-3 text-secondary">
                        <strong> <small>Optional Field </small></strong>
                    </div>
                    <div class="row mb-2">
                        <!-- Order Book By -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="order_book_by" type="text" name="order_book_by" placeholder="Order Book By" value="{{ old('order_book_by', $dispatch->order_book_by) }}">
                                @error('order_book_by')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <!-- Contact Person Number -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="contact_person_number" type="text" name="contact_person_number" placeholder="Contact Person Number" value="{{ old('contact_person_number', $dispatch->contact_person_number) }}">
                                @error('contact_person_number')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Special Remark -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <!-- <label for="delivery_address" class="form-label">Delivery Address</label> -->
                                <input class="form-control" id="remark" type="text" name="remark" placeholder="Special Remark" value="{{ old('remark', $dispatch->remark) }}">
                                @error('remark')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- T&C Dilivery -->
                        <div class="col-md-2">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="delivery_tc" type="text" name="delivery_tc" placeholder="Delivery (T&C)" value="{{ old('delivery_tc', $dispatch->delivery_tc) }}">
                                @error('delivery_tc')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <!-- Delivery Address -->
                        <div class="col-md-4">
                            <div class="input-group-sm mb-3">
                                <input class="form-control" id="delivery_address" type="text" name="delivery_address" placeholder="Delivery Address" value="{{ old('delivery_address', $dispatch->delivery_address) }}">
                                @error('delivery_address')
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
                                <div class="col-md-2"> <label for="item">Item</label></div>
                                <div class="col-md-2"> <label for="qty">Qty</label></div>
                                <div class="col-md-2"> <label for="gauge">Unit</label></div>
                                <div class="col-md-2"> <label for="gauge">Rate</label></div>
                                <div class="col-md-2"> <label for="remove" class="d-block">Action</label></div>
                            </div>
                            @foreach($dispatch->products as $index => $product)
                            <div class="row mb-3" id="product-row-{{ $index }}">
                                <div class="col-md-2">
                                    <div class="input-group-sm">
                                        <input class="form-control" id="item_{{ $index }}" type="text" name="item[]" placeholder="Item" value="{{ old('qty.' . $index, $product->item) }}" required/>
                                        @error('item.' . $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group-sm">
                                        <input class="form-control" id="qty_{{ $index }}" type="text" name="qty[]" value="{{ old('qty.' . $index, $product->qty) }}" required/>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group-sm">
                                        <!--<label for="loading" class="form-label">Loading</label>-->
                                        <select class="form-select" id="unit_{{ $index }}" name="unit[]">
                                            <option value="">Select Unit</option>
                                            @foreach(['bucket','bag','barrel','box','drum','fit','metter','nos','pcs','square'] as $unit)
                                                <option value="{{ $unit }}" {{ old('unit.'. $index, $product->unit) == $unit? 'selected' : '' }}>{{ $unit }}</option>
                                            @endforeach
                                        </select>
                                        @error('unit.'. $index)
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group-sm">
                                        <input class="form-control" id="rate_{{ $index }}" type="text" name="rate[]" value="{{ old('rate.' . $index, $product->rate) }}" required/>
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
                           <button type="submit" class="btn btn-primary">Update Po</button>
                        </div>
                        <div class="d-grid col-md-6 mt-2 mb-0">
                           <a href="{{ route('po.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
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
            <div class="col-md-2">
                <div class="input-group-sm">
                    <input class="form-control" id="item_{{ $index }}" type="text" name="item[]" placeholder="Item" value="{{ old('qty.' . $index) }}" required/>
                    @error('item.' . $index)
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="col-md-2">
                <div class="input-group-sm">
                    <input class="form-control" id="qty_{{ $index }}" type="text" name="qty[]" value="{{ old('qty.' . $index) }}" required/>
                </div>
            </div>
            <div class="col-md-2">
                <div class="input-group-sm">
                    <!--<label for="loading" class="form-label">Loading</label>-->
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
            <div class="col-md-2">
                <div class="input-group-sm">
                    <input class="form-control" id="rate_{{ $index }}" type="text" name="rate[]" value="{{ old('rate.' . $index) }}" required/>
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const brandSelect = document.getElementById('brand_type');
        const doInput = document.getElementById('do_number');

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
