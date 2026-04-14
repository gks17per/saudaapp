<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Primary TMT Order</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Primary TMT Order ({{ $salebooks->count() }})</li>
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
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('primary_tmt.completed') }}">View Completed Orders</a> /
            <a href="{{ route('primary_tmt.deactivated') }}" style="color: red;">View Deactivated Orders</a>
        </div>
        <div id="search-form" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchForm" method="GET" action="{{ route('primary_tmt.index') }}">
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="party_id">
                                <option value="" selected>Select a party</option>
                                @foreach ($parties as $party)
                                    <option value="{{ $party->id }}">
                                        {{ $party->name }} ({{ $party->state }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Order Book
                <a href="{{ route('primary_tmt.party') }}" class="btn btn-primary btn-sm float-end">
                    Create Order
                </a>
                <button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button>
                <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btnsd">
                    Search
                </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($salebooks) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Brand</th>
                                    <th scope="col" class="small-text text-center" style="">B-Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Total Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Left Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Do Qty</th>
                                    <th scope="col" class="small-text text-center" style="">6-32mm</th>
                                    <th scope="col" class="small-text text-center" style="">6mm</th>
                                    <th scope="col" class="small-text text-center" style="">8mm</th>
                                    <th scope="col" class="small-text text-center" style="">10mm</th>
                                    <th scope="col" class="small-text text-center" style="">12mm</th>
                                    <th scope="col" class="small-text text-center" style="">16mm</th>
                                    <th scope="col" class="small-text text-center" style="">20mm</th>
                                    <th scope="col" class="small-text text-center" style="">25mm</th>
                                    <th scope="col" class="small-text text-center" style="">28mm</th>
                                    <th scope="col" class="small-text text-center" style="">32mm</th>
                                    <th scope="col" class="small-text text-center" style="">State</th>
                                    <th scope="col" class="small-text text-center" style="">User</th>
                                    <th scope="col" class="small-text text-center" style="">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($salebooks as $salebook)
                                    <tr data-toggle="collapse" data-target="#child-{{ $salebook->id }}"
                                        aria-expanded="false" aria-controls="{{ $salebook->plant_name }}">
                                        <th scope="row"> {{ $loop->iteration }}
                                        </th>
                                        <td class="text-start">
                                            {{ \Carbon\Carbon::parse($salebook->order_date)->format('d M Y') }}</td>

                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($salebook->party->name) }}">
                                                {{ strlen(ucwords($salebook->party->name)) > 20 ? substr(ucwords($salebook->party->name), 0, 20) . '...' : ucwords($salebook->party->name) }}
                                            </span>
                                        </td>

                                        <td class="text-start">{{ ucwords($salebook->brand->name) }}
                                            ({{ ucwords($salebook->id) }})
                                        </td>
                                        <td class="text-center">{{ number_format($salebook->basic_rate, 2) }}</td>
                                        <td class="text-center"><strong
                                                style="color:black">{{ number_format($salebook->qty_booked, 3) }}</strong>
                                        </td>

                                        @php
                                            $total_sales_qty = $salebook->sales->sum('total_qty');
                                            $total_lqty = $salebook->qty_booked - $total_sales_qty;
                                        @endphp

                                        @php
                                            // all sale qty
                                            $total_salesQty = $salebook->sales->sum('total_qty');
                                            $total_saleLeftQty = $salebook->qty_booked - $total_salesQty;

                                            // only billed sale qty
                                            $billed_qty = $salebook->sales->where('has_bill', 1)->sum('total_qty');
                                            $total_billedLeftQty = $salebook->qty_booked - $billed_qty;

                                            // remaining qty (only unbilled)
                                            $remaining_qty = $total_saleLeftQty - $total_billedLeftQty;
                                        @endphp

                                        <td class="text-center" data-bs-toggle="tooltip" data-bs-placement="right"
                                            title="{{ number_format($remaining_qty, 3) }}">
                                            <strong style="color: {{ $total_lqty < 2 ? 'red' : 'green' }}">
                                                {{ number_format($total_billedLeftQty, 3) }}
                                            </strong>
                                        </td>
                                        <td class="text-center" data-bs-toggle="tooltip" data-bs-placement="right"
                                            title="{{ number_format($remaining_qty, 3) }}">
                                            <span class="text-secondary">{{ number_format($total_saleLeftQty, 3) }}</span>
                                        </td>

                                        <td class="text-center">
                                            {{ $salebook->size_6_32mm > 0 ? number_format($salebook->size_6_32mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_6mm > 0 ? number_format($salebook->size_6mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_8mm > 0 ? number_format($salebook->size_8mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_10mm > 0 ? number_format($salebook->size_10mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_12mm > 0 ? number_format($salebook->size_12mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_16mm > 0 ? number_format($salebook->size_16mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_20mm > 0 ? number_format($salebook->size_20mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_25mm > 0 ? number_format($salebook->size_25mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_28mm > 0 ? number_format($salebook->size_28mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_32mm > 0 ? number_format($salebook->size_32mm, 3) : '-' }}
                                        </td>

                                        <td class="text-center">
                                            {{ strlen(ucwords($salebook->party->state)) > 3 ? substr(ucwords($salebook->party->state), 0, 3) . '...' : ucwords($salebook->party->state) }}
                                        </td>
                                        <td class="text-center">{{ ucwords($salebook->user->username) }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false"
                                                    style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;"> Created At :
                                                        {{ \Carbon\Carbon::parse($salebook->created_at)->format('d M Y') }}
                                                    </h6>

                                                    <h6 style="font-size: 11px;text-align: center;">
                                                        @if ($salebook->status == 1)
                                                            <span class="text-success fw-bold">Status : Active</span>
                                                        @elseif ($salebook->status == 2)
                                                            <span class="text-primary fw-bold">Status : Completed</span>
                                                        @elseif ($salebook->status == 0)
                                                            <span class="text-warning fw-bold">Status : Deactivated</span>
                                                        @else
                                                            <span class="text-danger fw-bold">Status : Error</span>
                                                        @endif
                                                    </h6>

                                                    @if ($total_lqty > 0.2)
                                                        <a class="dropdown-item bg-primary text-white"
                                                            href="{{ route('primary_tmt.create_sale', $salebook->id) }}"
                                                            title="Create Sale">
                                                            <i class="fas fa-edit"></i> Create Sale
                                                        </a>
                                                    @endif
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('primary_tmt.order.edit', $salebook->id) }}"
                                                        title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>


                                                    {{-- Activate / Deactivate Button --}}
                                                    @if (in_array(Auth::id(), config('authorized.orderStatusPrimaryTMT')))
                                                        <a class="dropdown-item" href="#"
                                                            title="{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, '{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $salebook->status == 1 ? 0 : 1 }});">
                                                            <i
                                                                class="fas {{ $salebook->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                            <span
                                                                style="{{ $salebook->status == 1 ? 'color:red' : 'color:green' }}">
                                                                {{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}
                                                            </span>
                                                        </a>
                                                    @endif

                                                    {{-- Mark as Complete Button --}}
                                                    @if (in_array(Auth::id(), config('authorized.orderStatusPrimaryTMT')))
                                                        <a class="dropdown-item" href="#" title="Mark as Complete"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, 'Complete', 2);">
                                                            <i class="fas fa-check text-primary"></i>
                                                            <span style="color:blue">Complete</span>
                                                        </a>
                                                    @endif

                                                    {{-- Hidden form for status toggles --}}
                                                    <form id="toggle-status-form-{{ $salebook->id }}"
                                                        action="{{ route('primary_tmt.order.toggle-status', ['primaryTmtOrder' => $salebook->id, 'status' => '__STATUS__']) }}"
                                                        method="POST" style="display:none;">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if (in_array(Auth::id(), config('authorized.orderStatusPrimaryTMT')))
                                                        <a class="dropdown-item" href="#" title="Delete Order"
                                                            onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                            <i class="fas fa-trash text-danger"></i> Delete
                                                        </a>

                                                        <form id="delete-form-{{ $salebook->id }}"
                                                            action="{{ route('primary_tmt.order.destroy', $salebook->id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="child-{{ $salebook->id }}" class="collapse">
                                        <td colspan="22" style="background: #fdfdfd;">
                                            <table class="table table-sm table-bordered mx-auto mt-2" style="width: 95%;">
                                                <thead>
                                                    <tr class="bg-danger text-white" style="font-size: 0.9rem;">
                                                        <th scope="col" class="text-center small-text">S No</th>
                                                        <th scope="col" class="text-center small-text">Dispatch Date
                                                        </th>
                                                        <th scope="col" class="text-center small-text">Sale Bill</th>
                                                        <th scope="col" class="text-center small-text">Purchase Bill
                                                        </th>
                                                        <th scope="col" class="text-center small-text">Invoice</th>
                                                        <th scope="col" class="text-center small-text">Qty Booked</th>
                                                        <th scope="col" class="small-text text-center">6mm</th>
                                                        <th scope="col" class="small-text text-center">8mm</th>
                                                        <th scope="col" class="small-text text-center">10mm</th>
                                                        <th scope="col" class="small-text text-center">12mm</th>
                                                        <th scope="col" class="small-text text-center">16mm</th>
                                                        <th scope="col" class="small-text text-center">20mm</th>
                                                        <th scope="col" class="small-text text-center">25mm</th>
                                                        <th scope="col" class="small-text text-center">28mm</th>
                                                        <th scope="col" class="small-text text-center">32mm</th>
                                                        <th scope="col" class="text-center small-text">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($salebook->sales->isEmpty())
                                                        <tr>
                                                            <td colspan="22" class="text-center">No orders Present</td>
                                                        </tr>
                                                    @else
                                                        @foreach ($salebook->sales as $sale)
                                                            <tr>
                                                                <td scope="row"> {{ $loop->iteration }}</td>
                                                                <td class="text-center">
                                                                    {{ \Carbon\Carbon::parse($sale->dispatch_date)->format('d M Y') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->bill ? number_format($sale->bill->sale_amount, 2) : 'NA' }}
                                                                </td>

                                                                <td class="text-center">
                                                                    {{ $sale->bill ? number_format($sale->bill->purchase_amount, 2) : 'NA' }}
                                                                </td>

                                                                <td class="text-center">
                                                                    {{ $sale->bill ? $sale->bill->invoice_number : 'NA' }}
                                                                </td>

                                                                <td class="text-center"><strong
                                                                        style="color:green">{{ number_format($sale->total_qty, 3) }}</strong>
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_6mm > 0 ? number_format($sale->size_6mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_8mm > 0 ? number_format($sale->size_8mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_10mm > 0 ? number_format($sale->size_10mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_12mm > 0 ? number_format($sale->size_12mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_16mm > 0 ? number_format($sale->size_16mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_20mm > 0 ? number_format($sale->size_20mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_25mm > 0 ? number_format($sale->size_25mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_28mm > 0 ? number_format($sale->size_28mm, 3) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $sale->size_32mm > 0 ? number_format($sale->size_32mm, 3) : '-' }}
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
                                                                            <h6 style="font-size: 9px;text-align: center;">
                                                                                Created At :
                                                                                {{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y') }}
                                                                            </h6>
                                                                            <hr>
                                                                            <a class="dropdown-item"
                                                                                style="margin-top: -10px;"
                                                                                href="{{ route('primary_tmt.sale_edit', $sale->id) }}"
                                                                                title="Edit Sale Book">
                                                                                <i class="fas fa-edit"></i> Edit
                                                                            </a>

                                                                            @if ($sale->has_bill == 1)
                                                                                <a class="dropdown-item"
                                                                                    href="{{ route('primary_tmt.edit_bill', $sale->bill->id) }}"
                                                                                    title="Edit Bill">
                                                                                    <i class="fas fa-edit"></i> Edit Bill
                                                                                </a>


                                                                            @else
                                                                                <a class="dropdown-item"
                                                                                    href="{{ route('primary_tmt.create_bill', $sale->id) }}"
                                                                                    title="Add Bill">
                                                                                    <i class="fas fa-plus"></i> Add Bill
                                                                                </a>
                                                                            @endif
                                                                            <a class="dropdown-item text-success"
                                                                                href="{{ route('primary_tmt.viewdo', $sale->id) }}"
                                                                                title="View Do">
                                                                                <i class="fas fa-eye"></i> View DO
                                                                            </a>
                                                                            <hr>
                                                                            @if (in_array(Auth::id(), config('authorized.delete_primary_sauda')) ||
                                                                                    (Auth::id() === $sale->created_by && $sale->created_at->diffInMinutes(now()) <= 60))
                                                                                <a class="dropdown-item" href="#"
                                                                                    title="Delete Sale"
                                                                                    onclick="event.preventDefault(); confirmDeleteSauda({{ $sale->id }});">
                                                                                    <i
                                                                                        class="fas fa-trash text-danger"></i>
                                                                                    Delete
                                                                                </a>
                                                                                <form id="delete-form-{{ $sale->id }}"
                                                                                    action="{{ route('primary_tmt.sale_destroy', $sale->id) }}"
                                                                                    method="POST" style="display: none;">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                </form>
                                                                            @else
                                                                                <span class="dropdown-item text-muted"
                                                                                    style="cursor: not-allowed;font-size:.8rem;">
                                                                                    Delete Unauthorised
                                                                                </span>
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
                    <div class="row d-flex justify-content-center">
                        @if (!request()->input('party_id'))
                            {{ $salebooks->links('pagination::bootstrap-5') }}
                        @endif
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </div>
                @endif
            </div>
        </div>
        @include('links_files.usefull_link')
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
        $('tr[data-toggle="collapse"]').find('td:nth-child(3)').on('click', function() {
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
            if (confirm(`Are you sure you want to delete Sale Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatus(id, action, status) {
            if (confirm(`Are you sure you want to ${action} Sale Order #${id}?`)) {
                const form = document.getElementById('toggle-status-form-' + id);

                // replace the placeholder in form action
                form.action = form.action.replace('__STATUS__', status);

                // submit the form
                form.submit();
            }
        }


        function confirmDeleteSauda(id) {
            if (confirm(`Are you sure you want to delete Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatusSauda(id, action) {
            if (confirm(`Are you sure you want to ${action} Order #${id}?`)) {
                document.getElementById('toggle-status-form-' + id).submit();
            }
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#search-btn').click(function() {
                var partyId = $('#party_id').val();
                window.location.href = "{{ route('salebook.primary_index') }}" + "?party_id=" + partyId;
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
