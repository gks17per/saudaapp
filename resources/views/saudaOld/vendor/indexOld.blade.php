<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Vendor Order</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Vendor Orders ({{ $orders->count() }})</li>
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

        <!-- <div class="btn-group btn-group-sm pb-2" role="group" aria-label="Basic outlined example">
            <a href="{{ route('plantWiseOrder') }}" type="button" class="btn btn-outline-success"
                aria-current="page">Plant Wise View</a>
        </div>
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('vendorOrder.completedIndex') }}">Completed Orders</a> /
            <a href="{{ route('vendorOrder.deactivatedIndex') }}" style="color: red;">Deactivated Orders</a>
        </div> -->

        @include('sauda.includeFiles.vendorLinks')

        <!-- DataTable for Orders -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Vendor Orders
                    <a href="{{ route('vendorOrder.selectVendor') }}" class="btn btn-primary btn-sm float-end">
                        Create Order
                    </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($orders) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Plant</th>
                                <th scope="col" class="small-text text-center" style="">Date</th>
                                <th scope="col" class="small-text text-center" style="">Brand</th>
                                <th scope="col" class="small-text text-center" style="">Material</th>
                                <th scope="col" class="small-text text-center" style="">Rate</th>
                                <th scope="col" class="small-text text-center" style="">Qty</th>
                                <th scope="col" class="small-text text-center" style="">Left</th>
                                <th scope="col" class="small-text text-center" style="">Do Left</th>
                                <th scope="col" class="small-text text-center" style="">Division</th>
                                <th scope="col" class="small-text text-center" style="">User</th>
                                <th scope="col" class="small-text text-center" style="">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr data-toggle="collapse" data-target="#child-{{ $order->id }}" aria-expanded="false" aria-controls="{{ $order->plant->plant_name }}">
                                    <th scope="row"> {{ $loop->iteration }}
                                    </th>
                                    <td class="text-start">
                                        <span data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($order->plant->plant_name) }}">
                                            {{ ucwords(strlen($order->plant->plant_name)) > 20 ? ucwords(substr($order->plant->plant_name, 0, 20)) . '...' : ucwords($order->plant->plant_name) }}
                                        </span>
                                    </td>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($order->purchase_date)->format('d M Y') }}</td>
                                    <td class="text-start">{{ ucwords($order->brand->name) }}</td>
                                    <td class="text-center">{{ ucwords($order->material_type) }}</td>
                                    <td class="text-center">{{ number_format(($order->basic_rate),2) }}</td>
                                    <td class="text-center">{{ number_format(($order->qty_booked),3) }}</td>
                                    <td class="text-center fw-bold text-success">
                                        @php
                                            $doQtyLeft = $order->qty_booked - $order->dispatchOrders->sum('qty_booked');
                                            $qtyLeft = $order->qty_booked - $order->dispatchOrders->where('has_bill', 1)->sum('qty_booked');

                                        @endphp
                                        <span style="{{ $qtyLeft < 1.5 ? 'color:red;' : '' }}">
                                            {{ number_format($qtyLeft, 3) }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold text-secondary">
                                            {{ number_format($doQtyLeft, 3) }}
                                    </td>
                                    <td class="text-center">
                                        {{ ucwords(config('formdata.divisions')[$order->division] ?? '-') }}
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
                                                <a class="dropdown-item" href="{{ route('vendorOrder.edit', $order->id) }}" title="Edit Sale Book">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                @if (in_array(Auth::id(), config('authorized.admin_ids')))
                                                    <a class="dropdown-item" href="#"
                                                        title="{{ $order->status == 1 ? 'Deactivate' : 'Activate' }} Order"
                                                        onclick="event.preventDefault(); confirmToggleStatus({{ $order->id }}, '{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $order->status == 1 ? 0 : 1 }});">
                                                        <i class="fas {{ $order->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                        <span style="{{ $order->status == 1 ? 'color:red' : 'color:green' }}">{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                                    </a>
                                                @endif
                                                @if (in_array(Auth::id(), config('authorized.complete_status_ids')))
                                                    <a class="dropdown-item" href="#"
                                                        title="Complete Sale Book"
                                                        onclick="event.preventDefault(); confirmToggleStatus({{ $order->id }}, 'Complete', 2);">
                                                        <i class="fas fa-check text-primary"></i>
                                                        <span style="color:blue">Complete</span>
                                                    </a>
                                                @endif
                                                    <form id="toggle-status-form-{{ $order->id }}"
                                                        action="{{ route('vendorOrder.toggle-status', ['TmtVendorOrder' => $order->id, 'status' => '__STATUS__']) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>

                                                <li><hr class="dropdown-divider"></li>
                                                @if(in_array(Auth::id(), config('authorized.deleteVendorOrder_ids')))
                                                    <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $order->id }});">
                                                        <i class="fas fa-trash text-danger"></i> Delete
                                                    </a>
                                                    <form id="delete-form-{{ $order->id }}" action="{{ route('vendorOrder.destroy', $order->id) }}" method="POST" style="display: none;">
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
                                <!-- Child Row for Dispatch Orders -->
                                <tr id="child-{{ $order->id }}" class="collapse">
                                        <td colspan="17" style="background: #fdfdfd;">
                                            <table class="table table-sm table-bordered mx-auto mt-2" style="width: 95%;">
                                                <thead>
                                                    <tr class="bg-danger text-white" style="font-size: 0.9rem;">
                                                        <th scope="col" class="text-center small-text">S No</th>
                                                        <th scope="col" class="text-center small-text">Party</th>
                                                        <th scope="col" class="text-center small-text">Dispatch Date</th>
                                                        <th scope="col" class="text-center small-text">Rate</th>
                                                        <th scope="col" class="text-center small-text">Updated Rate</th>
                                                        <th scope="col" class="text-center small-text">Qty Booked</th>
                                                        <th scope="col" class="text-center small-text">Purchase Bill</th>
                                                        <!-- Only to show to admins and the users allowed to see sale bill
                                                        <th scope="col" class="text-center small-text">Sale Bill</th>-->
                                                        <th scope="col" class="text-center small-text">Invoice</th>
                                                        <th scope="col" class="text-center small-text">Action</th>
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
                                                                <td class="text-start">
                                                                    {{ ucwords($dispatchOrder->partyOrder->party->name) }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ \Carbon\Carbon::parse($dispatchOrder->dispatch_date)->format('d M Y') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ number_format($dispatchOrder->partyOrder->basic_rate, 2) }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $dispatchOrder->formatted_sale_rate }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ number_format($dispatchOrder->qty_booked, 3) }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $dispatchOrder->sale_bill_amount ? number_format($dispatchOrder->sale_bill_amount, 2) : '-' }}
                                                                </td>
                                                                 <!--  <td class="text-center">
                                                                    {{ $dispatchOrder->purchase_bill_amount ? number_format($dispatchOrder->purchase_bill_amount, 2) : '-' }}
                                                                </td> -->
                                                                <td class="text-center">
                                                                    {{ ($dispatchOrder->billDetail->invoice_number ?? '-') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown">
                                                                        <button
                                                                            class="btn btn-sm btn-primary dropdown-toggle"
                                                                            type="button" id="dropdownMenuButton"
                                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                                            aria-expanded="false"
                                                                            style="padding: 1px 10px 1px 10px;">
                                                                            <i class="fa-solid fa-gear fa-xs"></i>
                                                                        </button>
                                                                        <div class="dropdown-menu"
                                                                            aria-labelledby="dropdownMenuButton">
                                                                            <h6 style="font-size: 8px;text-align: center;">
                                                                                Created At :
                                                                                {{ \Carbon\Carbon::parse($dispatchOrder->created_at)->format('d M Y') }}
                                                                            </h6>
                                                                            <li>
                                                                                <hr class="dropdown-divider">
                                                                            </li>

                                                                            <a class="dropdown-item text-success"
                                                                                href="{{ route('dispatchBill.viewdo', $dispatchOrder->id) }}"
                                                                                title="View Do">
                                                                                <i class="fas fa-eye"></i> View DO
                                                                            </a>

                                                                            @if ($dispatchOrder->vendorChanged == 0)
                                                                                <a class="dropdown-item text-primary"
                                                                                    href="{{ route('dispatchOrder.changeVendor', $dispatchOrder->id) }}"
                                                                                    title="Edit Dispatch Order">
                                                                                    <i class="fa-solid fa-arrow-right-arrow-left"></i> Change Vendor
                                                                                </a>
                                                                            @else
                                                                                    <span class="dropdown-item text-muted" style="cursor: not-allowed;font-size:.8rem;">Vender Changed Once</span>
                                                                            @endif

                                                                            <li>
                                                                                <hr class="dropdown-divider">
                                                                            </li>

                                                                            <!-- Edit and Delete Bills -->

                                                                            @if ($dispatchOrder->has_bill == 1)
                                                                                <a class="dropdown-item"
                                                                                    href="{{ route('dispatchBill.edit', $dispatchOrder->billDetail->id) }}"
                                                                                    title="Edit Bill">
                                                                                    <i class="fas fa-edit"></i> Edit Bill
                                                                                </a>

                                                                                <form action="{{ route('dispatchBill.destroy', $dispatchOrder->billDetail->id) }}"
                                                                                    method="POST"
                                                                                    onsubmit="return confirm('Are you sure you want to delete this bill?')">

                                                                                    @csrf
                                                                                    @method('DELETE')

                                                                                    <button type="submit" class="dropdown-item text-danger">
                                                                                        <i class="fas fa-trash"></i> Delete Bill
                                                                                    </button>
                                                                                </form>

                                                                            @else
                                                                                <a class="dropdown-item"
                                                                                    href="{{ route('dispatchBill.create', $dispatchOrder->id) }}"
                                                                                    title="Add Bill">
                                                                                    <i class="fas fa-plus"></i> Add Bill
                                                                                </a>
                                                                            @endif



                                                                        </div>
                                                                    </div>
                                                                </td>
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
        if (confirm("Are you sure you want to delete this Order?")) {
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
        if (confirm("Are you sure you want to delete this Order?")) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function confirmToggleStatusSauda(id, action) {
        if (confirm(`Are you sure you want to ${action} this Order?`)) {
            document.getElementById('toggle-status-form-' + id).submit();
        }
    }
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
            $('#plant option').each(function() {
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
