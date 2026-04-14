@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Create Dispatch Order</h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Create DispatchOrder</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Create DO & Dispatch Order
            </div>

            @if (session('success') || session('message'))
                <div class="alert alert-{{ session('type') ?? 'success' }} m-3" role="alert" id="alert-message">
                    {{ session('message') ?? session('success') }}
                </div>
            @elseif($errors->any())
                <div class="alert alert-danger m-3" role="alert" id="alert-errors">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif
            <div class="card-body">
                <form action="{{ route('dispatchOrder.store') }}" method="POST">
                    @csrf
                    <div class="add_item">
                        <!-- Required Columns -->
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>
                        <div class="row mb-3">
                            <!-- Party Name -->
                            <input type="hidden" id="party_order_id" name="party_order_id"
                                value="{{ $TmtPartyOrder->id }}">
                            <input type="hidden" id="division"
                                value="{{ config('formdata.divisions')[$TmtPartyOrder->division] ?? '' }}">

                            <!-- Billing Via Name -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="loading" class="form-label">Billing Via</label>
                                    <select class="form-select" id="billing_via" name="billing_via" required>
                                        <option value="">Select Billing Via</option>

                                        @foreach (config('formdata.tmt_billingVia') as $key => $billing_via)
                                            <option value="{{ $key }}"
                                                {{ old('billing_via') == $key ? 'selected' : '' }}>
                                                {{ $billing_via }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('billing_via')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- DO Number -->
                            <div class="col-md-3">
                                <div class="mb-3 input-group-sm">
                                    <label for="do_number" class="form-label">Enter Do Number</label>
                                    <input type="text" class="form-control" id="do_number" name="do_number"
                                        placeholder="Enter Do Number" value="{{ $doNumber }}" readonly required>
                                    @error('do_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!--DO Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="do_date" class="form-label">Do Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="do_date" name="do_date"
                                        placeholder="Do Date" value="{{ old('do_date', date('Y-m-d')) }}" required>
                                    @error('do_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>



                            <!-- Dispatch Sale Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="dispatch_date" class="form-label">Dispatch Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="dispatch_date" name="dispatch_date"
                                        placeholder="Dispatch Date" value="{{ old('dispatch_date', date('Y-m-d')) }}"
                                        required>
                                    @error('dispatch_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Qty Booked -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="qty_booked" class="form-label">Total Quantity <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="qty_booked" type="text" name="qty_booked"
                                        placeholder="Enter Total Quantity" value="{{ old('qty_booked', '0') }}" readonly />
                                    @error('qty_booked')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- TMT Brand -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="plant_brand" class="form-label">TMT Brand <span
                                            style="color: red">*</span></label>
                                    <select class="form-select buyer_list" id="plant_brand" name="plant_brand" required>
                                        <option value="">Select Brand</option>
                                        @foreach ($brands as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ old('plant_brand') == $id ? 'selected' : '' }}>{{ ucwords($name) }}</option>
                                        @endforeach
                                    </select>
                                    @error('plant_brand')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sale Extra -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="sale_plus" class="form-label">Sale Plus <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="sale_plus" type="text" name="sale_plus"
                                        placeholder="Enter Sale Extra" value="{{ old('sale_plus', '0') }}" required />
                                    @error('sale_plus')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Freight -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="payment_term" class="form-label">Freight <span
                                            style="color: red">*</span></label>
                                    <select class="form-select" id="freight" name="freight" required>
                                        <option value="" disabled {{ old('freight') ? '' : 'selected' }}>Select
                                            Freight</option>
                                        <option value="for" {{ old('freight') == 'for' ? 'selected' : '' }}>For
                                        </option>
                                        <option value="ex" {{ old('freight') == 'ex' ? 'selected' : '' }}>Ex</option>
                                    </select>
                                    @error('freight')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Loading -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="loading" class="form-label">Loading <span
                                            style="color: red">*</span></label>
                                    <!-- <input class="form-control" id="loading" type="text" name="loading"
                                        placeholder="Enter Loading" value="{{ old('loading', '0') }}" required /> -->
                                    <select class="form-select" id="loading" name="loading">
                                        <option value="">Select Loading</option>

                                        @foreach(collect(config('formdata.tmt_loading'))->sort() as $loading)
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


                            <!-- Insurance -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="insurance" class="form-label">Insurance <span
                                            style="color: red">*</span></label>
                                    <select class="form-select" id="insurance" name="insurance" required>
                                        <option value="">Select Insurance</option>
                                        @foreach(collect(config('formdata.tmt_insurance'))->sort() as $insurance)
                                            <option value="{{ $insurance }}" {{ old('insurance') == $insurance? 'selected' : '' }}>{{ $insurance }}</option>
                                        @endforeach
                                    </select>
                                    @error('insurance')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Payment Terms -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="payment_term" class="form-label">Payment Terms <span
                                            style="color: red">*</span></label>
                                    <select class="form-select" id="payment_term" name="payment_term" required
                                        onchange="toggleOtherPaymentTerms()">
                                        <option value="invoice" {{ old('payment_term') == 'invoice' ? 'selected' : '' }}>
                                            Invoice</option>
                                        <option value="advanced"
                                            {{ old('payment_term') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                        <option value="5-7 days"
                                            {{ old('payment_term') == '5-7 days' ? 'selected' : '' }}>5-7 Days</option>
                                        <option value="15 days" {{ old('payment_term') == '15 days' ? 'selected' : '' }}>
                                            15 Days</option>
                                        <option value="30 days" {{ old('payment_term') == '30 days' ? 'selected' : '' }}>
                                            30 Days</option>
                                        <option value="45 days" {{ old('payment_term') == '45 days' ? 'selected' : '' }}>
                                            45 Days</option>
                                        <option value="60 days" {{ old('payment_term') == '60 days' ? 'selected' : '' }}>
                                            60 Days</option>
                                        <option value="other" {{ old('payment_term') == 'other' ? 'selected' : '' }}>
                                            Other</option>
                                    </select>
                                    @error('payment_term')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>




                            <!-- Vehical Details -->

                            <div class="col-md-4" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="vehicle_detail" class="form-label">Vehicle Details <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="vehicle_detail" type="text" name="vehicle_detail"
                                        placeholder="Enter Vehicle Detail" value="{{ old('vehicle_detail', 'na') }}"
                                        required />
                                    @error('vehicle_detail')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <!-------------------------- Consignee Details ------------------------------------>
                            <!-- Consignee Name -->

                            <div class="col-md-4" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_name" class="form-label">Consignee Name <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_name" type="text" name="consignee_name"
                                        placeholder="Enter Consignee Name"
                                        value="{{ $TmtPartyOrder->party->name ?? '' }}" required />
                                    @error('consignee_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <!-- Consignee Gst -->
                            <div class="col-md-4" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_gst" class="form-label">Consignee Gst <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_gst" type="text" name="consignee_gst"
                                        placeholder="Enter Consignee Gst" value="{{ $TmtPartyOrder->party->gst ?? '' }}"
                                        required />
                                    @error('consignee_gst')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Consignee Address -->
                            <div class="col-md-12" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_address" class="form-label">Consignee Address <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_address" type="text"
                                        name="consignee_address" placeholder="Enter Consignee Address"
                                        value="{{ $TmtPartyOrder->party->address ?? '' }}" required />
                                    @error('consignee_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>





                            <!---- Sections ----->
                            <!-- Heading-->

                            <div class="text-success">
                                <hr>
                                <strong> <small>Products Details</small> </strong>
                            </div>
                            <div class="mb-1 text-dark">
                                <strong>Status:</strong>
                                <small>Available Qty : <strong class="text-success">{{ $availableQty }}</strong></small> |
                                <small>Allowed Qty : <strong id="allowed_qty" class="text-danger">{{ $allowedQty }}</strong></small> |
                                <small>Current Input Qty : <strong id="qty_booked_text">0.000</strong></small> |
                                <small>Remaining Qty : <strong id="remaining_qty">{{ $allowedQty }}</strong></small>
                            </div>
                            <div id="qty_error" class="text-danger fw-bold mt-1" style="display:none; font-size: 14px;"></div>

                            <div class="section-items-wrapper mt-2">
                                @foreach (old('item', ['']) as $index => $item)
                                    <div class="row mb-1">
                                        <div class="col-md-4 pt-1">
                                            <div class="input-group-sm mb-3">
                                                <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                                                <input class="form-control" id="item_{{ $index }}" type="text"
                                                    name="item[]" placeholder="Items"
                                                    value="{{ old('item.' . $index) }}" required />
                                                @error('item.' . $index)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2 pt-1">
                                            <div class="input-group-sm mb-3">
                                                <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                                                <input class="form-control qty" id="qty_{{ $index }}"
                                                    type="text" name="qty[]" placeholder="Quantity"
                                                    value="{{ old('qty.' . $index) }}" required />
                                                @error('qty.' . $index)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2 pt-1">
                                            <div class="input-group-sm mb-3">
                                                <!--<label for="gauge" class="form-label">Gauge</label>-->
                                                <select class="form-select" id="unit_{{ $index }}" name="unit[]"
                                                    required>
                                                    <option value="">Select Unit</option>
                                                    @foreach (config('formdata.product_units', []) as $unit)
                                                        <option value="{{ $unit }}"
                                                            {{ old('unit.' . $index) == $unit ? 'selected' : '' }}>
                                                            {{ ucfirst($unit) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('unit.' . $index)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2 pt-1">
                                            <div class="input-group-sm mb-3">
                                                <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                                                <input class="form-control" id="gauge_{{ $index }}"
                                                    type="text" name="gauge[]" placeholder="Gauge"
                                                    value="{{ old('gauge.' . $index) }}" required />
                                                @error('gauge.' . $index)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="row">
                                                <div class="d-inline-flex">
                                                    <span class="btn text-success addeventmore"><i
                                                            class="fa-solid fa-circle-plus"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <!-- end of product list -->
                        <div class="row m-auto">
                            <!-- Create Button
                            <div id="normal-submit" class="col-md-6 mt-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    Create Dispatch Order
                                </button>
                            </div> -->
                            @if($availableQty <= 0)
                                <button class="btn btn-danger col-md-6 mt-2" disabled>
                                    Qty Not Available
                                </button>
                            @else
                                <!-- <button class="btn btn-primary col-md-6 mt-2" type="submit">
                                    Create Dispatch Order
                                </button> -->
                                <button type="submit" id="createDispatchBtn" class="btn btn-primary col-md-6 mt-2">
                                    Create Dispatch Order
                                </button>
                            @endif
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('party_order.index') }}" class="btn btn-dark btn-block"
                                    role="button">Back</a>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>

    <div style="display:none">
        <div class="whole_extra_item_add" id="whole_extra_item_add">
            <div class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                <div class="row mb-1">
                    <div class="col-md-4 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                            <input class="form-control" id="item_{{ $index }}" type="text" name="item[]"
                                placeholder="Items" value="{{ old('item.' . $index) }}" required />
                            @error('item.' . $index)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                            <input class="form-control qty" id="qty_{{ $index }}" type="text" name="qty[]"
                                placeholder="Quantity" value="{{ old('qty.' . $index) }}" required />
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
                                @foreach (config('formdata.product_units', []) as $unit)
                                    <option value="{{ $unit }}"
                                        {{ old('unit.' . $index) == $unit ? 'selected' : '' }}>
                                        {{ ucfirst($unit) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit.' . $index)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 pt-1">
                        <div class="input-group-sm mb-3">
                            <!--<label for="qty" class="form-label">QTY(Mt.)</label>-->
                            <input class="form-control" id="gauge_{{ $index }}" type="text" name="gauge[]"
                                placeholder="Gauge" value="{{ old('gauge.' . $index) }}" required />
                            @error('gauge.' . $index)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="row">
                            <div class="d-inline-flex">
                                <span class="btn text-success addeventmore"><i class="fa-solid fa-circle-plus"></i></span>
                                <span class="btn text-danger removeeventmore"><i
                                        class="fa-solid fa-circle-minus"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        jQuery('.buyer_list').chosen();

        // -------------------------------------------
        // Generate DO Number based on Division and Financial Year
        document.addEventListener("DOMContentLoaded", function() {
            const brandSelect = document.getElementById('division');
            const doInput = document.getElementById('do_number');

            // Keep date+random fixed even if division changes
            const dateRandom = getDateWithRandom();

            function getDateWithRandom() {
                const now = new Date();

                const day = String(now.getDate()).padStart(2, '0');
                const month = String(now.getMonth() + 1).padStart(2, '0');

                const randomNum = Math.floor(Math.random() * 90) + 10; // 2-digit random

                return `${day}${month}${randomNum}`; // ✅ NO year
            }

            function getFinancialYear() {
                const now = new Date();
                const year = now.getFullYear();
                const month = now.getMonth() + 1;
                let startYear, endYear;

                if (month >= 4) {
                    startYear = year % 100;
                    endYear = (year + 1) % 100;
                } else {
                    startYear = (year - 1) % 100;
                    endYear = year % 100;
                }

                return `${startYear}-${endYear}`;
            }

            function generateDONumber(brand) {
                const fy = getFinancialYear();
                return `ar/${brand.toLowerCase().trim()}/${fy}/${dateRandom}`;
            }

            // If division already exists
            if (brandSelect.value.trim()) {
                doInput.value = generateDONumber(brandSelect.value);
            }
        });

        //---------------------------------------------

        $(document).ready(function() {
            let allowedQty = {{ $allowedQty }};

            function calculateTotalQty() {

                let total = 0;

                $('.section-items-wrapper .qty').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        total += value;
                    }
                });

                total = Math.round(total * 1000) / 1000;

                $('#qty_booked').val(total.toFixed(3));
                $('#qty_booked_text').text(total.toFixed(3));

                // Remaining Qty
                let remaining = allowedQty - total;
                remaining = Math.round(remaining * 1000) / 1000;

                $('#remaining_qty').text(remaining.toFixed(3));

                if (total > allowedQty) {

                    $('#qty_booked_text').removeClass('text-success').addClass('text-danger');
                    $('#remaining_qty').removeClass('text-dark').addClass('text-danger');

                    let message = 'Total Qty exceeded the allowed qty (' + allowedQty + ')';
                    $('#qty_error').text(message).show();

                    $('#createDispatchBtn')
                        .prop('disabled', true)
                        .text(message)
                        .removeClass('btn-primary')
                        .addClass('btn-danger');

                } else {

                    $('#qty_booked_text').removeClass('text-danger').addClass('text-success');
                    $('#remaining_qty').removeClass('text-danger').addClass('text-dark');

                    $('#qty_error').hide();

                    $('#createDispatchBtn')
                        .prop('disabled', false)
                        .text('Create Dispatch Order')
                        .removeClass('btn-danger')
                        .addClass('btn-primary');;
                }
            }

            // When qty value changes
            $(document).on('input', '.section-items-wrapper .qty', function() {
                calculateTotalQty();
            });

            // After adding new row
            $(document).on('click', '.addeventmore', function() {
                setTimeout(() => {
                    calculateTotalQty();
                }, 100);
            });

            // After removing a row
            $(document).on('click', '.removeeventmore', function() {
                setTimeout(() => {
                    calculateTotalQty();
                }, 100);
            });

            // On page load (old values)
            calculateTotalQty();

        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            $(document).on("click", ".addeventmore", function() {
                var whole_extra_item_add = $('#whole_extra_item_add').html();

                // ✅ append ONLY inside section wrapper
                $('.section-items-wrapper').append(whole_extra_item_add);
            });

            $(document).on("click", ".removeeventmore", function() {
                $(this).closest(".delete_whole_extra_item_add").remove();
            });

        });
    </script>

@endsection
