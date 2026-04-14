<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="addPaymentModalLabel">
                    <i class="fa-solid fa-file-invoice-dollar me-2 text-primary"></i>Add Advance Payment
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-uppercase">Division <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-layer-group text-muted"></i></span>
                                <select class="form-select @error('division') is-invalid @enderror" name="division" required>
                                    <option value="" selected disabled>Select Division</option>
                                    @foreach (config('formdata.divisions') as $key => $division)
                                        <option value="{{ $key }}" {{ old('division') == $key ? 'selected' : '' }}>
                                            {{ $division }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('division')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-uppercase">Payment Date <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-calendar-day text-muted"></i></span>
                                <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>
                            @error('payment_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-uppercase">Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white fw-bold text-primary">₹</span>
                                <input type="number" step="0.01" name="amount" class="form-control fw-bold @error('amount') is-invalid @enderror"
                                    placeholder="0.00" required>
                            </div>
                            @error('amount')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fa-solid fa-paper-plane me-1"></i> Add Payment
                    </button>
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
