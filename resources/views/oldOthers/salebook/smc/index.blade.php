<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Smc Sale Book</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Smc Sale Book ({{ $salebooks->count() }})</li>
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
            <a href="#" type="button" class="btn btn-success" aria-current="page">Sale Book</a>
            <!--<a href="#" type="button" class="btn btn-outline-success" aria-current="page">Division Report</a>-->
            <a href="{{ route('purchase.smc_index') }}" type="button" class="btn btn-outline-success"
                aria-current="page">Purchase Book</a>
        </div>
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('salebook.smc_completed') }}">View Completed Orders</a> /
            <a href="{{ route('salebook.smc_deactivated') }}" style="color: red;">View Deactivated Orders</a>
        </div>
        <div id="search-form" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchForm" method="GET" action="{{ route('salebook.smc_index') }}">
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="party_id">
                                <option value="" selected>Select a party</option>
                                @foreach ($parties as $partyId => $partyName)
                                    <option value="{{ $partyId }}">{{ $partyName }}</option>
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
                Sale Book
                <a href="{{ route('party.index') }}" class="btn btn-primary btn-sm float-end">
                    Create Order
                </a>
                <button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button>
                <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btnsd">
                    Search
                </a>
            </div>
            <!--<div class="" style="padding: 5px 0px 0px 18px;font-size: 0.9rem;">
                        <div class="row" style="padding: 0px 10px 0px 10px;">
                            <div class="col-md-2 p-1">
                                Qty Left -  <span style="font-weight: 600">{{ number_format(
                                    $salebooks->sum(function ($salebook) {
                                        return $salebook->qty_booked - $salebook->saleBookSaudas->sum('qty_booked');
                                    }),
                                    3,
                                ) }} </span>
                            </div>
                        </div>
                    </div> -->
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
                                    <th scope="col" class="small-text text-center" style="">Type</th>
                                    <th scope="col" class="small-text text-center" style="">Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Qty Left</th>
                                    <th scope="col" class="small-text text-center" style="">Booked By</th>
                                    <th scope="col" class="small-text text-center" style="">TM Name</th>
                                    <th scope="col" class="small-text text-center" style="">Section</th>
                                    <th scope="col" class="small-text text-center" style="">Trade Type</th>
                                    <th scope="col" class="small-text text-center" style="">State</th>
                                    <th scope="col" class="small-text text-center" style="">Division</th>
                                    <th scope="col" class="small-text text-center" style="">Status</th>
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
                                        <td class="text-center">{{ ucwords($salebook->material_type) }}</td>
                                        <td class="text-center">{{ number_format($salebook->rate, 2) }}</td>
                                        <td class="text-center">{{ number_format($salebook->qty_booked, 3) }}</td>
                                        <td class="text-center fw-bold">
                                            @php
                                                $qtyLeft =
                                                    $salebook->qty_booked -
                                                    $salebook->saleBookSaudas->sum('qty_booked');
                                            @endphp
                                            <span style="{{ $qtyLeft < 1 ? 'color:red;' : '' }}">
                                                {{ number_format($qtyLeft, 3) }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ ucwords($salebook->booked_by) }}</td>
                                        <td class="text-center">{{ ucwords($salebook->tm_name) }}</td>
                                        <td class="text-center">{{ ucwords($salebook->section ? 'Yes' : 'No') }}</td>
                                        <td class="text-center">{{ ucwords($salebook->trade_type ? 'N-Ubs' : 'Ubs') }}
                                        </td>
                                        <td class="text-center">
                                            {{ strlen(ucwords($salebook->party->state)) > 3 ? substr(ucwords($salebook->party->state), 0, 3) . '...' : ucwords($salebook->party->state) }}
                                        </td>
                                        @php
                                            $divisions = [
                                                0 => 'Raipur',
                                                1 => 'Raigarh',
                                                2 => 'Lodha',
                                                3 => 'Other',
                                                4 => 'Ge',
                                                5 => 'Gk',
                                                6 => 'BW/Nails',
                                                7 => 'Profile Sheet',
                                                8 => 'Non-Trade Cement',
                                                9 => 'Rungta',
                                                10 => 'Putty',
                                                11 => 'Smc',
                                            ];
                                        @endphp

                                        <td class="text-center">
                                            {{ $divisions[$salebook->division] ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($salebook->status == 1)
                                                <i class="fas fa-circle text-success"></i>
                                            @elseif ($salebook->status == 2)
                                                <i class="fas fa-circle text-dark"></i>
                                            @else
                                                <i class="fas fa-circle text-warning"></i>
                                            @endif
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
                                                    <a class="dropdown-item bg-primary text-white"
                                                        href="{{ route('salebook.selectpurchase', $salebook->id) }}"
                                                        title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Create Sale
                                                    </a>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if (in_array(Auth::id(), config('authorized.edit_sale_sauda')))
                                                        <a class="dropdown-item"
                                                            href="{{ route('salebook.edit', $salebook->id) }}"
                                                            title="Edit Sale Book">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                    @else
                                                        <span class="dropdown-item text-muted"
                                                            style="cursor: not-allowed; font-size:.8rem;">
                                                            Edit Unauthorised
                                                        </span>
                                                    @endif



                                                    @if (in_array(Auth::id(), config('authorized.admin_ids')))
                                                        <a class="dropdown-item" href="#"
                                                            title="{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, '{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $salebook->status == 1 ? 0 : 1 }});">
                                                            <i
                                                                class="fas {{ $salebook->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                            <span
                                                                style="{{ $salebook->status == 1 ? 'color:red' : 'color:green' }}">{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                                        </a>
                                                    @endif
                                                    @if (in_array(Auth::id(), config('authorized.complete_status_ids')))
                                                        <a class="dropdown-item" href="#"
                                                            title="Complete Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, 'Complete', 2);">
                                                            <i class="fas fa-check text-primary"></i>
                                                            <span style="color:blue">Complete</span>
                                                        </a>
                                                    @endif
                                                    <form id="toggle-status-form-{{ $salebook->id }}"
                                                        action="{{ route('salebook.toggle-status', ['salebook' => $salebook->id, 'status' => '__STATUS__']) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>
                                                    <!--<li><hr class="dropdown-divider"></li>
                                                            <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                                <i class="fas fa-trash text-danger"></i> Delete
                                                            </a>
                                                            <form id="delete-form-{{ $salebook->id }}" action="{{ route('salebook.destroy', $salebook->id) }}" method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form> -->

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if (Auth::id() == 1 || Auth::id() == 6)
                                                        <a class="dropdown-item" href="#" title="Delete Sale Book"
                                                            onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                            <i class="fas fa-trash text-danger"></i> Delete
                                                        </a>
                                                        <form id="delete-form-{{ $salebook->id }}"
                                                            action="{{ route('salebook.destroy', $salebook->id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    @else
                                                        <span class="dropdown-item text-muted"
                                                            style="cursor: not-allowed;font-size:.8rem;">Delete
                                                            Unauthorised</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="child-{{ $salebook->id }}" class="collapse">
                                        <td colspan="17" style="background: #fdfdfd;">
                                            <table class="table table-sm table-bordered mx-auto mt-2" style="width: 95%;">
                                                <thead>
                                                    <tr class="bg-danger text-white" style="font-size: 0.9rem;">
                                                        <th scope="col" class="text-center small-text">S No</th>
                                                        <th scope="col" class="text-center small-text">Plant</th>
                                                        <th scope="col" class="text-center small-text">Dispatch Date
                                                        </th>
                                                        <th scope="col" class="text-center small-text">Qty Booked</th>
                                                        <th scope="col" class="text-center small-text">Sale Bill</th>
                                                        <th scope="col" class="text-center small-text">Purchase Bill
                                                        </th>
                                                        <th scope="col" class="text-center small-text">Invoice</th>
                                                        <th scope="col" class="text-center small-text">Status</th>
                                                        <th scope="col" class="text-center small-text">Created At</th>
                                                        <th scope="col" class="text-center small-text">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($salebook->saleBookSaudas->isEmpty())
                                                        <tr>
                                                            <td colspan="8" class="text-center">No orders Present</td>
                                                        </tr>
                                                    @else
                                                        @foreach ($salebook->saleBookSaudas as $saleBookSauda)
                                                            <tr>
                                                                <td scope="row"> {{ $loop->iteration }}</td>
                                                                <td class="text-start">
                                                                    {{ ucwords($saleBookSauda->purchase->plant->plant_name) }}
                                                                    <span
                                                                        style="font-size:.65rem;">({{ ucwords($saleBookSauda->purchase->rate) }})
                                                                    </span>
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ \Carbon\Carbon::parse($saleBookSauda->dispatch_date)->format('d M Y') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ number_format($saleBookSauda->qty_booked, 3) }}</td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->including_above == 0 ? $saleBookSauda->sale_bill : 'Including Above' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->including_above == 0 ? $saleBookSauda->purchase_bill : 'Including Above' }}
                                                                </td>
                                                                <td class="text-center" data-bs-toggle="tooltip"
                                                                    data-bs-placement="right"
                                                                    title="Payment Terms : {{ ucwords($saleBookSauda->payment_terms ?? 'Na') }}">
                                                                    {{ ucwords($saleBookSauda->invoice_number ?? 'Na') }}
                                                                </td>
                                                                <td class="text-center">
                                                                    @if ($saleBookSauda->status == 1)
                                                                        <span class="badge text-bg-success"
                                                                            style="padding: 5px 12px 6px 12px;">Active</span>
                                                                    @else
                                                                        <span class="badge text-bg-danger"
                                                                            style="padding: 5px 12px 6px 12px;">Deactive</span>
                                                                    @endif
                                                                </td>
                                                                <td class="text-center"><span style="font-size:.65rem;">
                                                                        {{ \Carbon\Carbon::parse($saleBookSauda->created_at)->format('d M Y') }}
                                                                    </span> </td>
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


                                                                            @if (in_array(Auth::id(), config('authorized.edit_salebook')))
                                                                                <a class="dropdown-item"
                                                                                    href="{{ route('salebook.edit_sauda_book', $saleBookSauda->id) }}"
                                                                                    title="Edit Sale Book">
                                                                                    <i class="fas fa-edit"></i> Edit
                                                                                </a>
                                                                            @else
                                                                                <span class="dropdown-item text-muted"
                                                                                    style="cursor: not-allowed; font-size:.8rem;">
                                                                                    Edit Unauthorised
                                                                                </span>
                                                                            @endif
                                                                            <!--
                                                                                    <a class="dropdown-item" href="#" title="{{ $saleBookSauda->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book" onclick="event.preventDefault(); confirmToggleStatusSauda({{ $saleBookSauda->id }}, '{{ $saleBookSauda->status == 1 ? 'Deactivate' : 'Activate' }}');">
                                                                                        <i class="fas {{ $saleBookSauda->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                                                        <span style="{{ $saleBookSauda->status == 1 ? 'color:red' : 'color:green' }}">{{ $saleBookSauda->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                                                                    </a>

                                                                                    <form id="toggle-status-form-{{ $saleBookSauda->id }}" action="{{ route('sauda_book.toggleStatusSaudaBook', $saleBookSauda->id) }}" method="POST" style="display: none;">
                                                                                        @csrf
                                                                                        @method('PUT')
                                                                                    </form> -->
                                                                            <!-- <li><hr class="dropdown-divider"></li>
                                                                                    <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDeleteSauda({{ $saleBookSauda->id }});">
                                                                                        <i class="fas fa-trash text-danger"></i> Delete
                                                                                    </a>
                                                                                    <form id="delete-form-{{ $saleBookSauda->id }}" action="{{ route('sauda_book.destroySaudaBook', $saleBookSauda->id) }}" method="POST" style="display: none;">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                    </form> -->

                                                                            <li>
                                                                                <hr class="dropdown-divider">
                                                                            </li>
                                                                            @if (Auth::id() == 1 || Auth::id() == 6)
                                                                                <a class="dropdown-item" href="#"
                                                                                    title="Delete Sale Book"
                                                                                    onclick="event.preventDefault(); confirmDeleteSauda({{ $saleBookSauda->id }});">
                                                                                    <i
                                                                                        class="fas fa-trash text-danger"></i>
                                                                                    Delete
                                                                                </a>
                                                                                <form
                                                                                    id="delete-form-{{ $saleBookSauda->id }}"
                                                                                    action="{{ route('sauda_book.destroySaudaBook', $saleBookSauda->id) }}"
                                                                                    method="POST" style="display: none;">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                </form>
                                                                            @else
                                                                                <span class="dropdown-item text-muted"
                                                                                    style="cursor: not-allowed;font-size:.8rem;">Delete
                                                                                    Unauthorised</span>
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
