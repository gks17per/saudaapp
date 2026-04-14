@extends('layouts.master')
@section('content')
    <div class="container-fluid px-4">
        <h5 class="mt-4">Create Purchase for : {{ ucwords($PrimarySaleBook->party->name) }}</h5>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Primary-Salesbook/Create</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Create Purchase for : {{ ucwords($PrimarySaleBook->party->name) }}({{ ucwords($PrimarySaleBook->id) }})
            </div>
            <div class="card-body">
                <form action="{{ route('salebook.primary.createsale.store') }}" method="POST">
                    @csrf
                    <div class="add_item">
                        <!-- Required Columns -->
                        <div class="pb-3 text-danger">
                            <strong> <small>Required Field </small></strong>
                        </div>
                        <div class="row mb-3">
                            <!-- Party Name -->
                            <input type="hidden" id="order_id" name="order_id" value="{{ $PrimarySaleBook->id }}">

                            <!-- Date -->
                            <div class="col-md-2">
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

                            <!-- Sale Bill -->
                            <div class="col-md-2">
                                <div class="input-group-sm mb-3">
                                    <label for="sale_bill" class="form-label">Sale Bill <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="sale_bill" type="text" name="sale_bill"
                                        placeholder="Sale Bill" value="{{ old('sale_bill') }}" required>
                                    @error('sale_bill')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Purchase Bill -->
                            <div class="col-md-2">
                                <div class="input-group-sm mb-3">
                                    <label for="purchase_bill" class="form-label">Purchase Bill <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="purchase_bill" type="text" name="purchase_bill"
                                        placeholder="Purchase Bill" value="{{ old('purchase_bill') }}" required>
                                    @error('purchase_bill')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Invoice Number -->
                            <div class="col-md-2">
                                <div class="input-group-sm mb-3">
                                    <label for="invoice_number" class="form-label">Invoice Number <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="invoice_number" type="text" name="invoice_number"
                                        placeholder="Invoice Number" value="{{ old('invoice_number') }}" required>
                                    @error('invoice_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Payment Terms -->
                            <div class="col-md-2">
                                <div class="input-group-sm mb-3">
                                    <label for="payment_terms" class="form-label">Payment Terms <span
                                            style="color: red">*</span></label>
                                    <select class="form-select" id="payment_terms" name="payment_terms" required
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
                                    @error('payment_terms')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- qty_booked -->
                            <div class="col-md-2">
                                <div class="input-group-sm mb-3">
                                    <label for="qty_booked" class="form-label">Qty Booked <span
                                            style="color: red">*</span></label>
                                    <input class="form-control" id="qty_booked" type="text" name="qty_booked"
                                        placeholder="Qty Booked" value="{{ old('qty_booked') }}" required readonly>
                                    @error('qty_booked')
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
                                <!-- 6mm -->
                            @if ($PrimarySaleBook->size_6mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_6mm - $PrimarySaleBook->primarysauda->sum('size_6mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_6mm" class="form-label">6mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_6mm" type="text" name="size_6mm" placeholder="6mm" value="{{ old('size_6mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_6mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 8mm -->
                            @if ($PrimarySaleBook->size_8mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_8mm - $PrimarySaleBook->primarysauda->sum('size_8mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_8mm" class="form-label">8mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_8mm" type="text" name="size_8mm" placeholder="8mm" value="{{ old('size_8mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_8mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 10mm -->
                            @if ($PrimarySaleBook->size_10mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_10mm - $PrimarySaleBook->primarysauda->sum('size_10mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_10mm" class="form-label">10mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_10mm" type="text" name="size_10mm" placeholder="10mm" value="{{ old('size_10mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_10mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 12mm -->
                            @if ($PrimarySaleBook->size_12mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_12mm - $PrimarySaleBook->primarysauda->sum('size_12mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_12mm" class="form-label">12mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_12mm" type="text" name="size_12mm" placeholder="12mm" value="{{ old('size_12mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_12mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 16mm -->
                            @if ($PrimarySaleBook->size_16mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_16mm - $PrimarySaleBook->primarysauda->sum('size_16mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_16mm" class="form-label">16mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_16mm" type="text" name="size_16mm" placeholder="16mm" value="{{ old('size_16mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_16mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 20mm -->
                            @if ($PrimarySaleBook->size_20mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_20mm - $PrimarySaleBook->primarysauda->sum('size_20mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_20mm" class="form-label">20mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_20mm" type="text" name="size_20mm" placeholder="20mm" value="{{ old('size_20mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_20mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 25mm -->
                            @if ($PrimarySaleBook->size_25mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_25mm - $PrimarySaleBook->primarysauda->sum('size_25mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_25mm" class="form-label">25mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_25mm" type="text" name="size_25mm" placeholder="25mm" value="{{ old('size_25mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_25mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 28mm -->
                            @if ($PrimarySaleBook->size_28mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_28mm - $PrimarySaleBook->primarysauda->sum('size_28mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_28mm" class="form-label">28mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_28mm" type="number" name="size_28mm" placeholder="28mm" value="{{ old('size_28mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_28mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                            <!-- 32mm -->
                            @if ($PrimarySaleBook->size_32mm > 0)
                                @php
                                    $left_qty = $PrimarySaleBook->size_32mm - $PrimarySaleBook->primarysauda->sum('size_32mm');
                                @endphp
                                <div class="col-md-2">
                                    <div class="input-group-sm mb-3">
                                        <label for="size_32mm" class="form-label">32mm <span class="text-muted">(Left - {{ $left_qty }})</span></label>
                                        <input class="form-control size-input" id="size_32mm" type="number" name="size_32mm" placeholder="32mm" value="{{ old('size_32mm', 0) }}" data-max-qty="{{ $left_qty }}" min="0" max="{{ $left_qty }}">
                                        @error('size_32mm')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span class="text-danger qty-error" style="display: none; font-size: 12px;">Entered quantity exceeds available stock!</span>
                                    </div>
                                </div>
                            @endif

                        </div>
                        <!-- end of product list -->
                        <div class="row mb-3">
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <button type="submit" class="btn btn-primary">Create</button>
                            </div>
                            <div class="d-grid col-md-6 mt-2 mb-0">
                                <a href="{{ route('salebook.primary_index') }}" class="btn btn-dark btn-block"
                                    role="button">Back</a>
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
        //To calculate total booked quantity
        document.addEventListener('DOMContentLoaded', function() {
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
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.size-input');

            inputs.forEach(input => {
                const errorSpan = input.nextElementSibling.nextElementSibling; // Get the corresponding error span

                input.addEventListener('input', function() {
                    const enteredValue = parseFloat(this.value) || 0;
                    const maxQty = parseFloat(this.dataset.maxQty);

                    if (enteredValue > maxQty) {
                        errorSpan.style.display = 'block';
                        this.setCustomValidity('Quantity exceeds available stock');
                    } else {
                        errorSpan.style.display = 'none';
                        this.setCustomValidity('');
                    }
                });

                // Also validate on form submission
                const form = input.closest('form');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        const enteredValue = parseFloat(input.value) || 0;
                        const maxQty = parseFloat(input.dataset.maxQty);

                        if (enteredValue > maxQty) {
                            e.preventDefault();
                            errorSpan.style.display = 'block';
                            input.focus();
                        }
                    });
                }
            });
        });
    </script>
@endsection
