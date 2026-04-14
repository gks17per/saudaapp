<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Deactivated Order - Raipur</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Party Deactivated Orders ({{ $orders->count() }})</li>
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
        <div class="btn-group btn-group-sm pb-2" role="group" aria-label="Basic outlined example">
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-sm btn-outline-primary mb-3 ps-3 pe-3 dropdown-toggle" data-bs-toggle="dropdown">
                    Division Wise
                </button>

                <ul class="dropdown-menu">
                    @foreach(config('projectLinks.partyWiseDeactivatedOrders') as $name => $route)
                        <li>
                            <a class="dropdown-item" href="{{ route($route) }}">
                                {{ $name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('party_order.index') }}" class="btn btn-sm btn-secondary mb-3 ps-3 pe-3">Back</a>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                    Deactivated Order Book
                <button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button>
                <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btnsd">
                    Search
                </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($orders) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Brand</th>
                                    <th scope="col" class="small-text text-center" style="">Type</th>
                                    <th scope="col" class="small-text text-center" style="">Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Lifted</th>
                                    <th scope="col" class="small-text text-center" style="">Left</th>
                                    <th scope="col" class="small-text text-center" style="">Booked By</th>
                                    <th scope="col" class="small-text text-center" style="">TM Name</th>
                                    <th scope="col" class="small-text text-center" style="">Section</th>
                                    <th scope="col" class="small-text text-center" style="">Trade Type</th>
                                    <th scope="col" class="small-text text-center" style="">State</th>
                                    <th scope="col" class="small-text text-center" style="">Division</th>
                                    <th scope="col" class="small-text text-center" style="">User</th>
                                    <th scope="col" class="small-text text-center" style="">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr data-toggle="collapse" data-target="#child-{{ $order->id }}" aria-expanded="false" aria-controls="{{ $order->plant_name }}">
                                        <th scope="row"> {{ $loop->iteration }}
                                        </th>
                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($order->party->name) }}">
                                                {{ strlen(ucwords($order->party->name)) > 20 ? substr(ucwords($order->party->name), 0, 20) . '...' : ucwords($order->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-start">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                                        <td class="text-start">{{ ucwords($order->brand->name) }}</td>
                                        <td class="text-center">{{ ucwords($order->material_type) }}</td>
                                        <td class="text-center">{{ number_format(($order->basic_rate),2) }}</td>
                                        <td class="text-center">{{ number_format(($order->qty_booked),3) }}</td>
                                        <td class="text-center fw-bold text-success">
                                            @php
                                                $doQtyLeft =
                                                    $order->qty_booked - $order->dispatchOrders->sum('qty_booked');
                                                $qtyLeft =
                                                    $order->qty_booked -
                                                    $order->dispatchOrders->where('has_bill', 1)->sum('qty_booked');
                                            @endphp
                                            <span style="{{ $qtyLeft < 1 ? 'color:red;' : '' }}">
                                                {{ number_format($qtyLeft, 3) }}
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold text-secondary">
                                            <span style="{{ $doQtyLeft < 1 ? 'color:red;' : '' }}">
                                                {{ number_format($doQtyLeft, 3) }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ ucwords($order->booked_by) }}</td>
                                        <td class="text-center">{{ ucwords($order->tm_name) }}</td>
                                        <td class="text-center">{{ ucwords($order->section ? 'Yes' : 'No') }}</td>
                                        <td class="text-center">{{ ucwords($order->trade_type ? 'N-Ubs' : 'Ubs') }}</td>
                                        <td class="text-center">{{ strlen(ucwords($order->party->state)) > 3 ? substr(ucwords($order->party->state), 0, 3) . '...' : ucwords($order->party->state) }}</td>
                                        <td class="text-center">
                                            {{ config('formdata.divisions')[$order->division] ?? '-' }}
                                        </td>
                                        <td class="text-center">{{ ucwords($order->user->username) }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;"> Created At : {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }} </h6>
                                                    <h6 style="font-size: 9px; text-align: center;">
                                                        {{ $order->status == 1 ? 'Active' : ($order->status == 2 ? 'Completed' : 'Deactive') }}
                                                    </h6>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <a class="dropdown-item" href="{{ route('party_order.edit', $order->id) }}" title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>

                                                   @if (in_array(Auth::id(), config('authorized.admin_ids')))
                                                        <a class="dropdown-item" href="#"
                                                            title="{{ $order->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $order->id }}, '{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $order->status == 1 ? 0 : 1 }});">
                                                            <i class="fas {{ $order->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                            <span style="{{ $order->status == 1 ? 'color:red' : 'color:green' }}">{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                                        </a>
                                                    @endif
                                                        <form id="toggle-status-form-{{ $order->id }}"
                                                            action="{{ route('party_order.toggle-status', ['TmtPartyOrder' => $order->id, 'status' => '__STATUS__']) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                    <li><hr class="dropdown-divider"></li>
                                                    @if(in_array(Auth::id(), config('authorized.deletePartyOrder_ids')))
                                                        <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $order->id }});">
                                                            <i class="fas fa-trash text-danger"></i> Delete
                                                        </a>
                                                        <form id="delete-form-{{ $order->id }}" action="{{ route('party_order.destroy', $order->id) }}" method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    @else
                                                        <span class="dropdown-item text-muted" style="cursor: not-allowed;font-size:.8rem;">Delete Unauthorised</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="child-{{ $order->id }}" class="collapse">
                                        <td colspan="17" style="background: #fdfdfd;">
                                            <table class="table table-sm table-bordered mx-auto mt-2" style="width: 95%;">
                                                <thead>
                                                    <tr class="bg-danger text-white" style="font-size: 0.9rem;">
                                                        <th scope="col" class="text-center small-text">S No</th>
                                                        <th scope="col" class="text-center small-text">Dispatch Date</th>
                                                        <th scope="col" class="text-center small-text">Qty</th>
                                                        <th scope="col" class="text-center small-text">Plant</th>
                                                        <th scope="col" class="text-center small-text">Rate</th>
                                                        <th scope="col" class="text-center small-text">Updated Rate</th>
                                                        <th scope="col" class="text-center small-text">Sale Bill</th>
                                                        <!-- Only to show to admins and the users allowed to see sale bill
                                                            <th scope="col" class="text-center small-text">Purchase Bill</th> -->
                                                        <th scope="col" class="text-center small-text">Invoice</th>
                                                        <th scope="col" class="text-center small-text">Created At</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($order->dispatchOrders->isEmpty())
                                                        <tr>
                                                            <td colspan="8" class="text-center">No orders Present</td>
                                                        </tr>
                                                    @else
                                                         @foreach ($order->dispatchOrders as $dispatchOrder)
                                                            <tr>
                                                                <td scope="row"> {{ $loop->iteration }}</td>
                                                                <td class="text-center">
                                                                    {{ \Carbon\Carbon::parse($dispatchOrder->dispatch_date)->format('d M Y') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ number_format($dispatchOrder->qty_booked, 3) }}
                                                                </td>
                                                                <!--
                                                                    <td class="text-start">
                                                                        {{ $dispatchOrder->vendorOrder ? ucwords($dispatchOrder->vendorOrder->plant->plant_name) : '-' }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->vendorOrder ? number_format($dispatchOrder->vendorOrder->basic_rate, 2) : '-' }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->vendorOrder ? $dispatchOrder->formatted_purchase_rate : '-' }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->sale_bill_amount ? number_format($dispatchOrder->sale_bill_amount, 2) : '-' }}
                                                                    </td>
                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->billDetail->invoice_number ?? '-' }}
                                                                    </td> -->

                                                                @if ($dispatchOrder->vendorOrder)
                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->formatted_sale_rate }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->sale_bill_amount ? number_format($dispatchOrder->sale_bill_amount, 2) : '-' }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->billDetail->invoice_number ?? '-' }}
                                                                    </td>

                                                                    <td class="text-start">
                                                                        {{ ucwords($dispatchOrder->vendorOrder->plant->plant_name) }}
                                                                    </td>

                                                                    <td class="text-center">
                                                                        {{ $dispatchOrder->formatted_purchase_rate }}
                                                                    </td>
                                                                @else
                                                                    <td colspan="5" class="text-center text-muted">
                                                                        Dispatch order created, Vendor Order and bill not
                                                                        attached
                                                                    </td>
                                                                @endif
                                                                <td class="text-center"><span style="font-size:.65rem;">
                                                                        {{ \Carbon\Carbon::parse($dispatchOrder->created_at)->format('d M Y') }}
                                                                    </span> </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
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
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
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
        $(document).ready(function() {
            let brandInputCount = 1;
            $('#add-brand-btn').click(function() {
                brandInputCount++;
                let newInput = `
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="brand-${brandInputCount}" name="brand[]" required>
                        <button class="btn btn-outline-secondary remove-brand-btn" type="button"><i class="fa-solid fa-minus"></i></button>
                    </div>
                `;
                $('#brand-inputs').append(newInput);
            });

            $(document).on('click', '.remove-brand-btn', function() {
                $(this).closest('.input-group').remove();
            });
        });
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
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-down').removeClass('fa-caret-right');
                });
                $this.text('Collapse All');
            } else {
                $targets.each(function() {
                    var $target = $($(this).data('target'));
                    $target.collapse('hide');
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-right').removeClass('fa-caret-down');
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
        if (confirm(`Are you sure you want to delete Sale Sauda #${id}?`)) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function confirmToggleStatusSauda(id, action) {
        if (confirm(`Are you sure you want to ${action} Sale Sauda #${id}?`)) {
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
