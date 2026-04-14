@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Edit Primary TMT Sale </h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Primary TMT Sale/Edit</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Edit Sale & Dispatch Order
            </div>

            @if (session('message'))
                <div class="alert alert-{{ session('type') ?? 'success' }} m-3" role="alert">
                    {{ session('message') }}
                </div>
            @elseif($errors->any())
                <div class="alert alert-danger m-3" role="alert">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <div class="card-body">
                <form action="{{ route('primary_tmt.sale_update', $sale->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="add_item">
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>

                        <!-- Hidden fields -->
                        <input type="hidden" name="ptmt_order_id" value="{{ $sale->ptmt_order_id }}">
                        <input type="hidden" name="party_id" value="{{ $sale->party_id }}">

                        <div class="row mb-3">
                            <!-- Dispatch Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="dispatch_date" class="form-label">Dispatch Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="dispatch_date" name="dispatch_date"
                                        value="{{ old('dispatch_date', \Carbon\Carbon::parse($sale->order_date)->format('Y-m-d')) }}"
                                        required>
                                </div>
                            </div>

                            <!-- DO Number -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="do_number" class="form-label">Do Number</label>
                                    <input type="text" class="form-control" id="do_number" name="do_number"
                                        value="{{ old('do_number', $sale->do->do_number ?? '') }}" readonly>
                                </div>
                            </div>

                            <!-- DO Date -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="do_date" class="form-label">Do Date <span
                                            style="color: red">*</span></label>
                                    <input type="date" class="form-control" id="do_date" name="do_date"
                                        value="{{ old('do_date', \Carbon\Carbon::parse($sale->order_date)->format('Y-m-d')) }}"
                                        required>
                                </div>
                            </div>


                            <!-- Basic Rate -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="basic_extra" class="form-label">Basic Extra <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="basic_extra" type="text" name="basic_extra"
                                        placeholder="Enter Basic Extra"
                                        value="{{ old('basic_extra', $sale->basic_extra ?? '0') }}" required />
                                    @error('basic_extra')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <!-- Billing Via -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="billing_via" class="form-label">Billing Via <span
                                            style="color: red">*</span></label>
                                    <input type="text" class="form-control" id="billing_via" name="billing_via"
                                        value="{{ old('billing_via', $sale->do->billing_via ?? '') }}" required>
                                </div>
                            </div>

                            <!-- Freight, Loading, Insurance -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="freight" class="form-label">Freight</label>
                                    <input type="text" class="form-control" id="freight" name="freight"
                                        value="{{ old('freight', $sale->do->freight ?? 0) }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="loading" class="form-label">Loading</label>
                                    <input type="text" class="form-control" id="loading" name="loading"
                                        value="{{ old('loading', $sale->do->loading ?? 0) }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="insurance" class="form-label">Insurance</label>
                                    <input type="text" class="form-control" id="insurance" name="insurance"
                                        value="{{ old('insurance', $sale->do->insurance ?? 0) }}">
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




                            <!-- Vehicle Details -->

                            <div class="col-md-3" id="consignee_details_section">
                                <div class="input-group-sm mb-3">
                                    <label for="vehicle_detail" class="form-label">Vehicle Details <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="vehicle_detail" type="text" name="vehicle_detail"
                                        placeholder="Enter Vehicle Detail"
                                        value="{{ old('vehicle_detail', $sale->do->vehicle_detail ?? 'na') }}" required />
                                    @error('vehicle_detail')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- End Vehical Details -->

                            <!-- Consignee Details -->
                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_name" class="form-label">Consignee Name</label>
                                    <input type="text" class="form-control" name="consignee_name"
                                        value="{{ old('consignee_name', $sale->do->consignee_name ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_gst" class="form-label">Consignee GST</label>
                                    <input type="text" class="form-control" name="consignee_gst"
                                        value="{{ old('consignee_gst', $sale->do->consignee_gst ?? '') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="input-group-sm mb-3">
                                    <label for="consignee_address" class="form-label">Consignee Address</label>
                                    <input type="text" class="form-control" name="consignee_address"
                                        value="{{ old('consignee_address', $sale->do->consignee_address ?? '') }}">
                                </div>
                            </div>

                            <!---- Sizes & Gauges ---->
                            <div class="pb-3 text-success">
                                <hr>
                                <strong> <small>Section Wise Qty.</small> </strong>
                                <span style="font-size: 12px;color: #434343d6;">(Quantity in MT)</span><br>
                                <small>Leave blank if not applicable</small>
                            </div>

                            @php
                                $sizes = ['6mm', '8mm', '10mm', '12mm', '16mm', '20mm', '25mm', '28mm', '32mm'];
                            @endphp

                            <div class="row mb-3">

                                @foreach ($sizes as $size)
                                    @php
                                        $field = 'size_' . $size;
                                        $gField = 'gauge_' . $size;
                                        $rField = 'remark_' . $size;

                                        // sale quantity for this size
                                        $value = $sale->$field ?? 0;
                                        if ($value <= 0) {
                                            continue;
                                        }

                                        // total qty in order
                                        $orderQty = $PrimaryTmtOrder->$field ?? 0;

                                        // total sold
                                        $soldQty = $PrimaryTmtOrder->sales->sum($field);

                                        // leftover logic for EDIT:
                                        // leftover = order_qty - (total_sold - this_sale_value)
                                        $left = $orderQty - ($soldQty - $value);
                                    @endphp

                                    <div class="col-md-4 pt-1">

                                        <label class="form-label">
                                            {{ $size }}
                                            <span class="text-muted">(Left - {{ $left }})</span>
                                        </label>

                                        <div class="input-group mb-0">

                                            <!-- SIZE -->
                                            <input type="text" class="form-control" name="{{ $field }}"
                                                placeholder="0" value="{{ old($field, $value) }}"
                                                data-max-qty="{{ $left }}" min="0"
                                                max="{{ $left }}">

                                            <!-- GAUGE -->
                                            <input type="text" class="form-control" name="{{ $gField }}"
                                                placeholder="Gauge"
                                                value="{{ old($gField, $sale->do->extra->$gField ?? '') }}">

                                            <!-- REMARK -->
                                            <input type="text" class="form-control" name="{{ $rField }}"
                                                placeholder="Remark"
                                                value="{{ old($rField, $sale->do->extra->$rField ?? '') }}">

                                        </div>

                                        <!-- Error from Laravel validation -->
                                        @error($field)
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                        <!-- JS error (exceeds left quantity) -->
                                        <span class="text-danger qty-error" style="display:none;font-size:12px;">
                                            Entered quantity exceeds available stock!
                                        </span>

                                    </div>
                                @endforeach

                            </div>


                        </div>

                        <!-- Submit & Back -->
                        <div class="row mb-3">

                            <!-- Create Button -->
                            <div id="normal-submit" class="col-md-6 mt-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    Update Sale
                                </button>
                            </div>

                            <!-- Bypass Button -->
                            <div id="bypass-submit" class="col-md-6 mt-2" style="display:none;">
                                <button type="button" class="btn btn-danger w-100" id="bypass-btn">
                                    Bypass (<span id="error-count">0</span>)
                                </button>
                            </div>
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('primary_tmt.index') }}" class="btn btn-dark btn-block">Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
// Quantity Validation
document.addEventListener('input', function(e) {
    if (!e.target.matches('input[name^="size_"]')) return;

    let input = e.target;
    let maxQty = Number(input.getAttribute('data-max-qty'));
    let value = Number(input.value || 0);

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

// Show/hide Create vs. Bypass buttons
function updateErrorState() {
    let errorSpans = document.querySelectorAll('.qty-error');
    let count = 0;

    errorSpans.forEach(err => {
        if (err.style.display === 'block') count++;
    });

    let normalSubmit   = document.getElementById('normal-submit');
    let bypassSubmit   = document.getElementById('bypass-submit');
    let errorCountText = document.getElementById('error-count');

    if (!normalSubmit || !bypassSubmit) return; // safety check

    if (count > 0) {
        normalSubmit.style.display = 'none';
        bypassSubmit.style.display = 'block';
        if (errorCountText) errorCountText.textContent = count;
    } else {
        normalSubmit.style.display = 'block';
        bypassSubmit.style.display = 'none';
    }
}

// Bypass Confirmation
document.addEventListener('click', function(e) {
    if (e.target.id !== 'bypass-btn') return;

    let count = Number(document.getElementById('error-count').textContent);

    if (confirm("You are bypassing " + count + " errors. Continue?")) {
        document.getElementById('normal-submit').style.display = 'block';
        document.getElementById('bypass-submit').style.display = 'none';
    }
});
</script>

@endsection
