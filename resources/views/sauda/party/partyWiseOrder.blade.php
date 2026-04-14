<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Party Wise Orders</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Party Wise Orders ({{ $orders->count() }})</li>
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
        <!-- Navigation Buttons -->
        <div class="btn-group btn-group-sm pb-2" role="group" aria-label="Basic outlined example">
            <a href="#" class="btn btn-primary btn-sm " id="search-btnsd">
                Search
            </a>
            <a href="{{ route('party_order.index') }}" class="btn btn-dark float-end me-2" id="search-btnsd">
                Back
            </a>

        </div>

        <!-- Party Search Form -->
        <div id="search-form" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchForm" method="GET" action="{{ route('partyWiseOrder') }}">
                    <div class="row">

                        <!-- Search Input -->
                        <div class="col-12 col-md-6 pb-2 position-relative">
                            <input
                                class="form-control"
                                type="text"
                                id="search-input"
                                placeholder="Search party (min 3 letters)..."
                                autocomplete="off">

                            <!-- Hidden input to send selected ID -->
                            <input type="hidden" name="party_id" id="party_id">

                            <!-- Dropdown -->
                            <div id="suggestions"
                                class="list-group position-absolute w-100 shadow-sm"
                                style="
                                    z-index:1000;
                                    max-height: 250px;
                                    overflow-y: auto;
                                    border-radius: 6px;
                                ">
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-12 col-md-6 pb-2">
                            <button type="submit" class="btn btn-primary" style="width:100%">
                                Search
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>


        <!-- DataTable for Orders -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Order Book
                <a href="{{ route('party_order.selectParty') }}" class="btn btn-primary btn-sm float-end">
                    Create Order
                </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($orders) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Status</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Brand</th>
                                    <th scope="col" class="small-text text-center" style="">Type</th>
                                    <th scope="col" class="small-text text-center" style="">Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Left</th>
                                    <th scope="col" class="small-text text-center" style="">DO Left</th>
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
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td class="text-center">
                                            @php
                                                $statuses = [
                                                    1 => ['text' => 'Active', 'class' => 'success'],
                                                    2 => ['text' => 'Completed', 'class' => 'primary'],
                                                    0 => ['text' => 'Deactivated', 'class' => 'danger'],
                                                ];

                                                $status = $statuses[$order->status] ?? ['text' => 'Error', 'class' => 'danger'];
                                            @endphp

                                            <h6 class="text-center fw-bold text-{{ $status['class'] }}" style="font-size: 11px;margin-bottom: 0px;">
                                                    {{ $status['text'] }}
                                            </h6>
                                        </td>
                                        <td class="text-start">
                                            <a href="#" class="open-modal" data-id="{{ $order->id }}">

                                                <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                    title="{{ ucwords($order->party->name) }}">
                                                    {{ strlen(ucwords($order->party->name)) > 20
                                                        ? substr(ucwords($order->party->name), 0, 20) . '...'
                                                        : ucwords($order->party->name) }}
                                                </span>
                                            </a>
                                        </td>
                                        <td class="text-start">
                                            {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                                        <td class="text-start">{{ ucwords($order->brand->name) }}</td>
                                        <td class="text-center">{{ ucwords($order->material_type) }}</td>
                                        <td class="text-center">{{ number_format($order->basic_rate, 2) }}</td>
                                        <td class="text-center">{{ number_format($order->qty_booked, 3) }}</td>
                                        <td class="text-center fw-bold text-success">
                                            @php
                                                $doQtyLeft = $order->qty_booked - $order->dispatchOrders->sum('qty_booked');
                                                $qtyLeft = $order->qty_booked - $order->dispatchOrders->where('has_bill', 1)->sum('qty_booked');
                                            @endphp
                                            <span style="{{ $qtyLeft < 1 ? 'color:red;' : '' }}">
                                                {{ number_format($qtyLeft, 3) }}
                                            </span>
                                        </td>
                                        <td class="text-center fw-bold text-secondary">
                                            {{ number_format($doQtyLeft, 3) }}
                                        </td>
                                        <td class="text-center">{{ ucwords($order->booked_by) }}</td>
                                        <td class="text-center">{{ ucwords($order->tm_name) }}</td>
                                        <td class="text-center">{{ ucwords($order->section ? 'Yes' : 'No') }}</td>
                                        <td class="text-center">{{ ucwords($order->trade_type ? 'N-Ubs' : 'Ubs') }}</td>
                                        <td class="text-center">
                                            {{ strlen(ucwords($order->party->state)) > 3 ? substr(ucwords($order->party->state), 0, 3) . '...' : ucwords($order->party->state) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucwords(config('formdata.divisions')[$order->division] ?? '-') }}
                                        </td>
                                        <td class="text-center">{{ ucwords($order->user->username) }}</td>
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
                                                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                                                    </h6>
                                                    <h6 style="font-size: 9px; text-align: center;">
                                                        {{ $order->status == 1 ? 'Active' : ($order->status == 2 ? 'Completed' : 'Deactive') }}
                                                    </h6>
                                                    @if ($qtyLeft > 0.2)
                                                        <a class="dropdown-item bg-primary text-white"
                                                            href="{{ route('dispatchOrder.dispatchOrderForm', $order->id) }}"
                                                            title="Edit Sale Book">
                                                            <i class="fas fa-edit"></i> Create DO/Sale
                                                        </a>
                                                    @endif

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('party_order.edit', $order->id) }}"
                                                        title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>

                                                    @if (in_array(Auth::id(), config('authorized.admin_ids')))
                                                        <a class="dropdown-item" href="#"
                                                            title="{{ $order->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $order->id }}, '{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $order->status == 1 ? 0 : 1 }});">
                                                            <i
                                                                class="fas {{ $order->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                            <span
                                                                style="{{ $order->status == 1 ? 'color:red' : 'color:green' }}">{{ $order->status == 1 ? 'Deactivate' : 'Activate' }}</span>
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
                                                        action="{{ route('party_order.toggle-status', ['TmtPartyOrder' => $order->id, 'status' => '__STATUS__']) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('PUT')
                                                    </form>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if (in_array(Auth::id(), config('authorized.deletePartyOrder_ids')))
                                                        <a class="dropdown-item" href="#" title="Delete Sale Book"
                                                            onclick="event.preventDefault(); confirmDelete({{ $order->id }});">
                                                            <i class="fas fa-trash text-danger"></i> Delete
                                                        </a>
                                                        <form id="delete-form-{{ $order->id }}"
                                                            action="{{ route('party_order.destroy', $order->id) }}"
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


     <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Dispatch Orders</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="modalContent">
                    <div class="text-center p-3">Loading...</div>
                </div>

            </div>
        </div>
    </div>



    <style>
        #suggestions .list-group-item {
            font-size: 14px;
            padding: 8px 12px;
            cursor: pointer;
        }

        #suggestions .list-group-item:hover {
            background-color: #f1f1f1;
        }
    </style>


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


        $(document).on('click', '.open-modal', function(e) {
            e.preventDefault();

            let orderId = $(this).data('id');

            $('#orderModal').modal('show');
            $('#modalContent').html('Loading...');
            $('.modal-title').text('Loading...');

            $.ajax({
                url: '/party_order/dispatch/' + orderId,
                type: 'GET',
                success: function(response) {
                    $('#modalContent').html(response);

                    // Extract party name from response (we’ll pass it)
                    let partyName = $('#modalContent').find('#partyName').data('name');
                    $('.modal-title').text('Dispatch Orders - ' + partyName);
                },
                error: function() {
                    $('#modalContent').html('<div class="text-danger">Failed to load data</div>');
                    $('.modal-title').text('Error');
                }
            });
        });
    </script>


    <script>
        let typingTimer;
        let delay = 300;

        $('#search-input').on('keyup', function () {
            clearTimeout(typingTimer);

            let query = $(this).val();

            if (query.length < 3) {
                $('#suggestions').html('');
                return;
            }

            typingTimer = setTimeout(function () {
                $.ajax({
                    url: "{{ route('search.parties') }}",
                    type: "GET",
                    data: { q: query },
                    success: function (data) {

                        let html = '';

                        if (data.length === 0) {
                            html = '<div class="list-group-item">No results found</div>';
                        } else {
                            data.forEach(function (party) {
                                html += `<a href="#" class="list-group-item list-group-item-action suggestion-item"
                                            data-id="${party.id}"
                                            data-name="${party.name}">
                                            ${party.name} ${party.state ? `(${party.state})` : ''}
                                        </a>`;
                            });
                        }

                        $('#suggestions').html(html);
                    }
                });
            }, delay);
        });


        // Click on suggestion
        $(document).on('click', '.suggestion-item', function (e) {
            e.preventDefault();

            let name = $(this).data('name');
            let id = $(this).data('id');

            $('#search-input').val(name);
            $('#party_id').val(id);
            $('#suggestions').html('');
        });


        // Hide dropdown when clicking outside
        $(document).click(function (e) {
            if (!$(e.target).closest('#search-input, #suggestions').length) {
                $('#suggestions').html('');
            }
        });
    </script>

@endsection
