<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Pending Bills</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Pending Bills ({{ $paymentPendings->count() }})</li>
                </ol>
            </div>
            <div class="col-12 col-md-6">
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
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Payment Pending Lists
                <a href="{{ url()->previous() }}" class="btn btn-dark float-end me-2">Back</a>
                <!--<button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button> -->
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($paymentPendings) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Bill Date</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Invoice</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">SaleBill Amount</th>
                                    <th scope="col" class="small-text text-center" style="">Payment Amount</th>
                                    <th scope="col" class="small-text text-center" style="">Balance</th>
                                    <th scope="col" class="small-text text-center" style="">Booked By</th>
                                    <th scope="col" class="small-text text-center" style="">Trade Type</th>
                                    <th scope="col" class="small-text text-center" style="">Division</th>
                                    <th scope="col" class="small-text text-center" style="">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($paymentPendings as $paymentPending)
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }} </th>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($paymentPending->invoice_date)->format('d-M-Y') }}</td>
                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($paymentPending->dispatchOrder->partyOrder->party->name) }}">
                                                {{ strlen(ucwords($paymentPending->dispatchOrder->partyOrder->party->name)) > 20 ? substr(ucwords($paymentPending->dispatchOrder->partyOrder->party->name), 0, 20) . '...' : ucwords($paymentPending->dispatchOrder->partyOrder->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ ucwords($paymentPending->invoice_number) }}</td>
                                        <td class="text-center">{{ number_format($paymentPending->dispatchOrder->qty_booked, 3) }}</td>
                                        <td class="text-center">{{ number_format($paymentPending->sale_bill_amount, 2) }}</td>
                                        <td class="text-center">{{ number_format($paymentPending->payment_amount ?? 0, 2) }}</td>
                                        <td class="text-center">{{ number_format($paymentPending->balance, 2) }}</td>
                                        <td class="text-center">{{ $paymentPending->dispatchOrder->partyOrder->booked_by }}</td>
                                        <td class="text-center">{{ ucwords($paymentPending->dispatchOrder->partyOrder->trade_type ? 'N-Ubs' : 'Ubs') }}</td>
                                        <td class="text-center">{{ ucwords(config('formdata.divisions')[$paymentPending->dispatchOrder->partyOrder->division] ?? '-') }}</td>
                                        <td class="text-center">

                                            <button class="dropdown-item text-primary" data-bs-toggle="modal"
                                                data-bs-target="#editPaymentModal{{ $paymentPending->id }}" title="Edit Payment">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editPaymentModal{{ $paymentPending->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('dispatchBill.updatePayment', $paymentPending->id) }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Payment</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>



                                                    <div class="modal-body">
                                                        <div class="mb-4">
                                                            <label class="form-label fw-bold d-block mb-2">Payment Action</label>

                                                            <div class="btn-group w-100" role="group">
                                                                <input type="radio" class="btn-check"
                                                                    name="payment_action"
                                                                    id="update{{ $paymentPending->id }}"
                                                                    value="update" checked>

                                                                <label class="btn btn-outline-primary"
                                                                    for="update{{ $paymentPending->id }}">
                                                                    Update
                                                                </label>

                                                                <input type="radio" class="btn-check"
                                                                    name="payment_action"
                                                                    id="add{{ $paymentPending->id }}"
                                                                    value="add">

                                                                <label class="btn btn-outline-success"
                                                                    for="add{{ $paymentPending->id }}">
                                                                    Add
                                                                </label>
                                                            </div>

                                                            <small class="text-muted d-block mt-2">
                                                                Update = Replace existing amount | Add = Increase current payment
                                                            </small>
                                                        </div>
                                                        <!-- Payment Date -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Payment Date</label>
                                                            <input type="date"
                                                                name="payment_date"
                                                                class="form-control"
                                                                value="{{ $paymentPending->payment_date?->format('Y-m-d') }}"
                                                                required>
                                                        </div>

                                                        <!-- Bill Info Box -->
                                                        <div class="p-3 mb-3 rounded bg-light border">
                                                            <div class="d-flex justify-content-between">
                                                                <span class="fw-semibold">Sale Bill Amount</span>
                                                                <span class="text-primary fw-bold">
                                                                    ₹ {{ number_format($paymentPending->sale_bill_amount, 2) }}
                                                                </span>
                                                            </div>

                                                            <div class="d-flex justify-content-between mt-1">
                                                                <span>Already Paid</span>
                                                                <span class="text-success">
                                                                    ₹ {{ number_format($paymentPending->payment_amount, 2) }}
                                                                </span>
                                                            </div>

                                                            <div class="d-flex justify-content-between mt-1">
                                                                <span>Balance</span>
                                                                <span class="text-danger fw-bold">
                                                                    ₹ {{ number_format($paymentPending->sale_bill_amount - $paymentPending->payment_amount, 2) }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Amount Input -->
                                                        <div class="mb-3">
                                                            <label class="form-label">Enter Amount</label>
                                                            <input type="number"
                                                                step="0.01"
                                                                name="payment_amount"
                                                                class="form-control"
                                                                value="{{ $paymentPending->sale_bill_amount - $paymentPending->payment_amount }}"
                                                                required>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">
                                                            Update
                                                        </button>
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Close
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>

    <script>
        setTimeout(function() {
            document.getElementById("alert-message").style.display = "none";
            document.getElementById("alert-errors").style.display = "none";
        }, 1200);
    </script>

    <script>
        $('tr[data-toggle="collapse"]').find('td:nth-child(2)').on('click', function() {
            var $this = $(this);
            var $target = $($this.parent().data('target'));
            var $caret = $this.find('th').find('.toggle-caret');

            $target.collapse('toggle');
            $caret.toggleClass('fa-caret-down fa-caret-right');
        });

        $(document).ready(function() {
            $('#toggle-all').click(function() {
                var $this = $(this);
                var $targets = $('tr[data-toggle="collapse"]');

                if ($this.text() === 'Expand All') {
                    $targets.each(function() {
                        var $target = $($(this).data('target'));
                        $target.collapse('show');
                        $(this).find('th').find('.toggle-caret').addClass('fa-caret-down')
                            .removeClass('fa-caret-right');
                    });
                    $this.text('Collapse All');
                } else {
                    $targets.each(function() {
                        var $target = $($(this).data('target'));
                        $target.collapse('hide');
                        $(this).find('th').find('.toggle-caret').addClass('fa-caret-right')
                            .removeClass('fa-caret-down');
                    });
                    $this.text('Expand All');
                }
            });
        });
    </script>

    <script>
        function confirmDelete(id) {
            if (confirm(`Are you sure you want to delete Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatus(id, action, status) {
            if (confirm(`Are you sure you want to ${action} Order #${id}?`)) {
                const form = document.getElementById('toggle-status-form-' + id);
                // Update the form action with the correct status
                form.action = form.action.replace('__STATUS__', status);
                form.submit();
            }
        }


        function confirmDeleteSauda(id) {
            if (confirm(`Are you sure you want to delete Dispatch Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatusSauda(id, action) {
            if (confirm(`Are you sure you want to ${action} Dispatch Order #${id}?`)) {
                document.getElementById('toggle-status-form-' + id).submit();
            }
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#search-btn').click(function() {
                var partyId = $('#party_id').val();
                window.location.href = "{{ route('salebook.index') }}" + "?party_id=" + partyId;
            });
        });
    </script>

    <script>
        jQuery('.buyer_list').chosen();
    </script>


    <script>
        $(document).ready(function() {
            $('#search-btnsd').on('click', function() {
                $('#search-form').toggle();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#search-input').on('keyup', function() {
                var searchQuery = $(this).val().toLowerCase();
                $('#party option').each(function() {
                    var optionText = $(this).text().toLowerCase();
                    if (optionText.indexOf(searchQuery) === -1) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                });
            });
        });
    </script>
@endsection
