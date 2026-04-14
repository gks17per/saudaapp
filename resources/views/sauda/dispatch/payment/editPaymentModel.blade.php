<div class="modal fade" id="editPaymentModal{{ $paymentPending->id }}" tabindex="-1" aria-labelledby="editPaymentLabel{{ $paymentPending->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="editPaymentLabel{{ $paymentPending->id }}">
                    <i class="fa-solid fa-file-invoice-dollar me-2 text-primary"></i>Update Payment
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('dispatchBill.updatePayment', $paymentPending->id) }}">
                @csrf
                @method('PUT')

                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-2">Payment Action</label>
                        <div class="btn-group w-100 shadow-sm" role="group">
                            <input type="radio" class="btn-check" name="payment_action"
                                id="update{{ $paymentPending->id }}" value="update" checked>
                            <label class="btn btn-outline-primary py-2" for="update{{ $paymentPending->id }}">
                                <i class="fa-solid fa-eraser me-1"></i> Replace
                            </label>

                            <input type="radio" class="btn-check" name="payment_action"
                                id="add{{ $paymentPending->id }}" value="add">
                            <label class="btn btn-outline-success py-2" for="add{{ $paymentPending->id }}">
                                <i class="fa-solid fa-plus me-1"></i> Add Extra
                            </label>
                        </div>
                        <div class="form-text small mt-2">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            <strong>Replace:</strong> Overwrites total | <strong>Add:</strong> Sums with current
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-uppercase">Payment Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-calendar text-muted"></i></span>
                            <input type="date" name="payment_date" class="form-control"
                                value="{{ $paymentPending->payment_date ? $paymentPending->payment_date->format('Y-m-d') : date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="p-3 mb-4 rounded-3 border-0 bg-light">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Sale Bill Amount</span>
                            <span class="fw-bold text-dark">₹ {{ number_format($paymentPending->sale_bill_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Already Paid</span>
                            <span class="text-success fw-semibold">₹ {{ number_format($paymentPending->payment_amount, 2) }}</span>
                        </div>
                        <hr class="my-2 opacity-10">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold small text-uppercase">Current Balance</span>
                            <span class="text-danger fw-black h6 mb-0">
                                ₹ {{ number_format($paymentPending->sale_bill_amount - $paymentPending->payment_amount, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small text-uppercase">Enter Amount (₹)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white fw-bold text-primary">₹</span>
                            <input type="number" step="0.01" name="payment_amount" class="form-control fw-bold"
                                value="{{ $paymentPending->sale_bill_amount - $paymentPending->payment_amount }}"
                                placeholder="0.00" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fa-solid fa-check-double me-1"></i> Confirm Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
