@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Create Primary TMT Sale </h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Primary TMT Sale/Create</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Create Sale & Dispatch Order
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
                <form action="{{ route('primary_tmt.sale_store') }}" method="POST">
                    @csrf
                    <div class="add_item">
                        <!-- Required Columns -->
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>
                        <div class="row mb-3">
                            <!-- Party Name -->
                            <input type="hidden" id="ptmt_order_id" name="ptmt_order_id"
                                value="{{ $PrimaryTmtOrder->id }}">
                            <input type="hidden" id="party_id" name="party_id" value="{{ $PrimaryTmtOrder->party_id }}">

                            <!-- Sale Date -->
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

                            <!-- Basic Extra -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="basic_extra" class="form-label">Basic Extra <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="basic_extra" type="text" name="basic_extra"
                                        placeholder="Enter Basic Extra" value="{{ old('basic_extra', '0') }}" required />
                                    @error('basic_extra')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Brand -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="brand_type" class="form-label">Brand <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="brand_type" type="text" name="brand_type"
                                        placeholder="Enter Brand/Make" value="{{ $PrimaryTmtOrder->brand_type }}" readonly
                                        required />
                                    @error('brand_type')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Billing Via -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="billing_via" class="form-label">Billing Via <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="billing_via" type="text" name="billing_via"
                                        placeholder="Enter Billing Via" value="{{ old('billing_via') }}" required />
                                    @error('billing_via')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="freight" class="form-label">Freight <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="freight" type="text" name="freight"
                                        placeholder="Enter Freight" value="{{ old('freight', '0') }}" required />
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
                                    <input class="form-control" id="loading" type="text" name="loading"
                                        placeholder="Enter Loading" value="{{ old('loading', '0') }}" required />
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
                                    <input class="form-control" id="insurance" type="text" name="insurance"
                                        placeholder="Enter Insurance" value="{{ old('insurance', '0') }}" required />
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
                                        <option value="invoice">Invoice</option>
                                        <option value="advanced">Advanced</option>
                                        <option value="5-7 days">5-7 Days</option>
                                        <option value="15 days">15 Days</option>
                                        <option value="30 days">30 Days</option>
                                        <option value="45 days">45 Days</option>
                                        <option value="60 days">60 Days</option>
                                        <option value="other">Other</option>
                                    </select>
                                    @error('payment_term')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>




                            <!-- Vehical Details -->

                            <div class="col-md-3" id="consignee_details_section">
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

                            <div class="col-md-3" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_name" class="form-label">Consignee Name <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_name" type="text" name="consignee_name"
                                        placeholder="Enter Consignee Name"
                                        value="{{ $PrimaryTmtOrder->party->name ?? '' }}" required />
                                    @error('consignee_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <!-- Consignee Gst -->
                            <div class="col-md-3" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_gst" class="form-label">Consignee Gst <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_gst" type="text" name="consignee_gst"
                                        placeholder="Enter Consignee Gst"
                                        value="{{ $PrimaryTmtOrder->party->gst ?? '' }}" required />
                                    @error('consignee_gst')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Consignee Address -->
                            <div class="col-md-6" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_address" class="form-label">Consignee Address <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="consignee_address" type="text"
                                        name="consignee_address" placeholder="Enter Consignee Address"
                                        value="{{ $PrimaryTmtOrder->party->address ?? '' }}" required />
                                    @error('consignee_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>



                            <!---- Sections ----->
                            <!-- Heading-->

                            <div class="pb-3 text-success">
                                <hr>
                                <strong> <small>Section Wise Qty.</small> </strong> <span
                                    style="font-size: 12px;color: #434343d6;">(Quantity in MT)</span><br>
                                <small>Leave blank if not applicable</small>
                            </div>

                            <!-- @php
                                $left_qty = 1000;
                            @endphp -->

                            @php
                                $sizes = ['6mm', '8mm', '10mm', '12mm', '16mm', '20mm', '25mm', '28mm', '32mm'];
                            @endphp

                            @if ($PrimaryTmtOrder->size_6_32mm > 0)
                                <small>
                                    There is value in the 6-32 Size please edit it if required
                                    <a href="{{ route('primary_tmt.order.edit', $PrimaryTmtOrder->id) }}">Click Here</a>

                                </small>
                            @endif

                            <div class="row mb-3">

                                @foreach ($sizes as $size)
                                    @php
                                        $field = 'size_' . $size; // example: size_6mm
                                        $total = $PrimaryTmtOrder->$field ?? 0; // total qty in order
                                        $sold = $PrimaryTmtOrder->sales->sum($field);
                                        $left = $total - $sold;
                                    @endphp

                                    @if ($total > 0)
                                        <div class="col-md-4 pt-1">
                                            <label class="form-label">
                                                {{ $size }} <span class="text-muted">(Left -
                                                    {{ $left }})</span>
                                            </label>

                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="{{ $field }}"
                                                    placeholder="0" value="{{ $left <= 0 ? '' : old($field, 0) }}"
                                                    data-max-qty="{{ $left }}" min="0"
                                                    max="{{ $left }}" {{ $left <= 0 ? 'disabled' : '' }}>

                                                <input type="text" class="form-control"
                                                    name="gauge_{{ $size }}" placeholder="Gauge"
                                                    value="{{ $left <= 0 ? '' : old('gauge_' . $size) }}"
                                                    {{ $left <= 0 ? 'disabled' : '' }}>

                                                <input type="text" class="form-control"
                                                    name="remark_{{ $size }}" placeholder="Remark"
                                                    value="{{ $left <= 0 ? '' : old('remark_' . $size, 'na') }}"
                                                    {{ $left <= 0 ? 'disabled' : '' }}>

                                                @error($field)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <span class="text-danger qty-error"
                                                style="display: none; font-size: 12px;margin-top: -8px;margin-bottom: 8px;">
                                                Entered quantity exceeds available stock!
                                            </span>
                                        </div>
                                    @endif
                                @endforeach

                            </div>



                        </div>
                        <!-- end of product list -->
                        <div class="row mb-3">

                            <!-- Create Button -->
                            <div id="normal-submit" class="col-md-6 mt-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    Create
                                </button>
                            </div>

                            <!-- Bypass Button -->
                            <div id="bypass-submit" class="col-md-6 mt-2" style="display:none;">
                                <button type="button" class="btn btn-danger w-100" id="bypass-btn">
                                    Bypass (<span id="error-count">0</span>)
                                </button>
                            </div>

                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('primary_tmt.index') }}" class="btn btn-dark btn-block"
                                    role="button">Back</a>
                            </div>
                        </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        jQuery('.buyer_list').chosen();

        // -------------------------------------------
        // Generate DO Number based on Brand and Financial Year
        document.addEventListener("DOMContentLoaded", function() {
            const brandSelect = document.getElementById('brand_type');
            const doInput = document.getElementById('do_number');

            // Store the random number so it stays fixed even if brand changes
            const randomNum = Math.floor(Math.random() * 90) + 10; // two digits, e.g. 35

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
                const now = new Date();
                const month = String(now.getMonth() + 1).padStart(2, '0'); // e.g. 11 for November
                return `ar/${brand.toLowerCase().trim()}/${fy}/${month}${randomNum}`;
            }

            // When brand changes
            brandSelect.addEventListener('change', function() {
                const selectedBrand = this.value.trim();
                if (!selectedBrand) return;
                doInput.value = generateDONumber(selectedBrand);
            });

            // On page load, if brand already selected
            if (brandSelect.value.trim()) {
                doInput.value = generateDONumber(brandSelect.value);
            }
        });

        //----------------------------------------------

        // Quantity Validation
        document.addEventListener('input', function(e) {
            if (!e.target.matches('input[name^="size_"]')) return;

            let input = e.target;
            let maxQty = Number(input.getAttribute('data-max-qty'));
            let value = Number(input.value);

            let wrapper = input.closest('.col-md-4');
            let errorSpan = wrapper.querySelector('.qty-error');

            if (value > maxQty) {
                errorSpan.style.display = 'block';
                input.classList.add('is-invalid');
            } else {
                errorSpan.style.display = 'none';
                input.classList.remove('is-invalid');
            }

            updateErrorState();
        });

        function updateErrorState() {
            let errors = document.querySelectorAll('.qty-error');
            let count = 0;

            errors.forEach(err => {
                if (err.style.display === 'block') count++;
            });

            let normalSubmit = document.getElementById('normal-submit');
            let bypassSubmit = document.getElementById('bypass-submit');
            let errorCountLabel = document.getElementById('error-count');

            if (count > 0) {
                normalSubmit.style.display = 'none';
                bypassSubmit.style.display = 'block';
                errorCountLabel.textContent = count;
            } else {
                normalSubmit.style.display = 'block';
                bypassSubmit.style.display = 'none';
            }
        }

        // Bypass click
        document.addEventListener('click', function(e) {
            if (e.target.id !== 'bypass-btn') return;

            let count = Number(document.getElementById('error-count').textContent);

            let confirmBypass = confirm("You are bypassing " + count + " errors. Continue?");
            if (confirmBypass) {
                document.getElementById('normal-submit').style.display = 'block';
                document.getElementById('bypass-submit').style.display = 'none';
            }
        });
    </script>

@endsection
