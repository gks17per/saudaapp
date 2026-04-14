<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Primary Sale Book</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Primary Sale Book ({{ $salebooks->count() }})</li>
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
            <a href="{{ route('salebook.primary_report') }}" type="button" class="btn btn-outline-success" aria-current="page">Reports</a>
        </div>
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('salebook.primary_completed') }}">View Completed Orders</a> /
            <a href="{{ route('salebook.primary_deactivated') }}" style="color: red;">View Deactivated Orders</a>
        </div>
        <div id="search-form" style="display: none;"  class="dropdown-serach-function">
            <div class="row">
                <form id="searchForm" method="GET" action="{{ route('salebook.primary_index') }}">
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="party_id">
                                <option value="" selected>Select a party</option>
                                @foreach($parties as $partyId => $partyName)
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
                    <a href="{{ route('salebook.primary.party') }}" class="btn btn-primary btn-sm float-end">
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
                        <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Brand</th>
                                    <th scope="col" class="small-text text-center" style="">Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">LQty</th>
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
                                    <th scope="col" class="small-text text-center" style="">Status</th>
                                    <th scope="col" class="small-text text-center" style="">User</th>
                                    <th scope="col" class="small-text text-center" style="">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($salebooks as $salebook)
                                    <tr data-toggle="collapse" data-target="#child-{{ $salebook->id }}" aria-expanded="false" aria-controls="{{ $salebook->plant_name }}">
                                        <th scope="row"> {{ $loop->iteration }}
                                        </th>
                                        <td class="text-start">{{ \Carbon\Carbon::parse($salebook->order_date)->format('d M Y') }}</td>

                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($salebook->party->name) }}">
                                                {{ strlen(ucwords($salebook->party->name)) > 20 ? substr(ucwords($salebook->party->name), 0, 20) . '...' : ucwords($salebook->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-start">{{ ucwords($salebook->brand->name) }} ({{ ucwords($salebook->id) }})</td>
                                        <td class="text-center">{{ number_format(($salebook->rate),2) }}</td>
                                        <td class="text-center"><strong style="color:black">{{ number_format(($salebook->qty_booked),2) }}</strong></td>
                                        @php
                                            $total_lqty = $salebook->qty_booked - $salebook->primarysauda->sum('qty_booked');
                                        @endphp
                                        <td class="text-center"><strong style="color: {{ $total_lqty < 2 ? 'red' : 'green' }}">{{ number_format(($total_lqty),2) }}</strong></td>
                                        <td class="text-center">
                                            {{ $salebook->size_6mm > 0 ? number_format($salebook->size_6mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_8mm > 0 ? number_format($salebook->size_8mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_10mm > 0 ? number_format($salebook->size_10mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_12mm > 0 ? number_format($salebook->size_12mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_16mm > 0 ? number_format($salebook->size_16mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_20mm > 0 ? number_format($salebook->size_20mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_25mm > 0 ? number_format($salebook->size_25mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_28mm > 0 ? number_format($salebook->size_28mm, 2) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $salebook->size_32mm > 0 ? number_format($salebook->size_32mm, 2) : '-' }}
                                        </td>

                                        <td class="text-center">{{ strlen(ucwords($salebook->party->state)) > 3 ? substr(ucwords($salebook->party->state), 0, 3) . '...' : ucwords($salebook->party->state) }}</td>
                                        <td class="text-center">
                                            @if($salebook->status == 1)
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
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;"> Created At : {{ \Carbon\Carbon::parse($salebook->created_at)->format('d M Y') }} </h6>
                                                    @if ($total_lqty > 0)
                                                        <a class="dropdown-item bg-primary text-white" href="{{ route('salebook.primary.createsale', $salebook->id) }}" title="Create Sale">
                                                            <i class="fas fa-edit"></i> Create Sale
                                                        </a>
                                                    @endif
                                                    <li><hr class="dropdown-divider"></li>
                                                    <a class="dropdown-item" href="{{ route('salebook.primary.edit', $salebook->id) }}" title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>


                                                   @if (in_array(Auth::id(), config('authorized.admin_ids')))
                                                        <a class="dropdown-item" href="#"
                                                            title="{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book"
                                                            onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, '{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}', {{ $salebook->status == 1 ? 0 : 1 }});">
                                                            <i class="fas {{ $salebook->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                            <span style="{{ $salebook->status == 1 ? 'color:red' : 'color:green' }}">{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}</span>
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
                                                            action="{{ route('salebook.primary.toggle-status', ['primarySaleBook' => $salebook->id, 'status' => '__STATUS__']) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>

                                                    <li><hr class="dropdown-divider"></li>
                                                   @if(Auth::id() == 1 || Auth::id() == 6)
                                                        @if($salebook->primarysauda->count() > 0)
                                                            <span class="dropdown-item text-muted" style="cursor: not-allowed; font-size: .8rem;">Delete Not Avaliable :<br> Has some sauda</span>
                                                        @else
                                                            <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                                <i class="fas fa-trash text-danger"></i> Delete
                                                            </a>
                                                            <form id="delete-form-{{ $salebook->id }}" action="{{ route('salebook.primary.destroy', $salebook->id) }}" method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        @endif
                                                    @else
                                                        <span class="dropdown-item text-muted" style="cursor: not-allowed; font-size: .8rem;">Delete Unauthorised</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="child-{{ $salebook->id }}" class="collapse">
                                        <td colspan="20" style="background: #fdfdfd;">
                                            <table class="table table-sm table-bordered mx-auto mt-2" style="width: 95%;">
                                                <thead>
                                                    <tr class="bg-danger text-white" style="font-size: 0.9rem;">
                                                        <th scope="col" class="text-center small-text">S No</th>
                                                        <th scope="col" class="text-center small-text">Dispatch Date</th>
                                                        <th scope="col" class="text-center small-text">Sale Bill</th>
                                                        <th scope="col" class="text-center small-text">Purchase Bill</th>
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
                                                    @if($salebook->primarysauda->isEmpty())
                                                        <tr>
                                                            <td colspan="16" class="text-center">No orders Present</td>
                                                        </tr>
                                                    @else
                                                        @foreach ($salebook->primarysauda as $saleBookSauda)
                                                            <tr>
                                                                <td scope="row"> {{ $loop->iteration }}</td>
                                                                <td class="text-center">{{ \Carbon\Carbon::parse($saleBookSauda->dispatch_date)->format('d M Y') }}</td>
                                                                <td class="text-center">{{ number_format($saleBookSauda->sale_bill, 2) }}</td>
                                                                <td class="text-center">{{ number_format($saleBookSauda->purchase_bill, 2) }}</td>
                                                                <td class="text-center">{{ ucwords($saleBookSauda->invoice_number) }}</td>
                                                                <td class="text-center"><strong style="color:green">{{ number_format($saleBookSauda->qty_booked, 2) }}</strong></td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_6mm > 0 ? number_format($saleBookSauda->size_6mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_8mm > 0 ? number_format($saleBookSauda->size_8mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_10mm > 0 ? number_format($saleBookSauda->size_10mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_12mm > 0 ? number_format($saleBookSauda->size_12mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_16mm > 0 ? number_format($saleBookSauda->size_16mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_20mm > 0 ? number_format($saleBookSauda->size_20mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_25mm > 0 ? number_format($saleBookSauda->size_25mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_28mm > 0 ? number_format($saleBookSauda->size_28mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    {{ $saleBookSauda->size_32mm > 0 ? number_format($saleBookSauda->size_32mm, 2) : '-' }}
                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="dropdown">
                                                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                                                            <i class="fa-solid fa-gear fa-xs"></i>
                                                                        </button>
                                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                            <h6 style="font-size: 9px;text-align: center;"> Created At : {{ \Carbon\Carbon::parse($saleBookSauda->created_at)->format('d M Y') }} </h6>
                                                                            <hr>
                                                                            <!--<a class="dropdown-item" href="{{ route('salebook.edit_sauda_book', $saleBookSauda->id) }}" title="Edit Sale Book">
                                                                                <i class="fas fa-edit"></i> Edit
                                                                            </a>-->
                                                                            @if(in_array(Auth::id(), config('authorized.delete_primary_sauda')))
                                                                                <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDeleteSauda({{ $saleBookSauda->id }});">
                                                                                <i class="fas fa-trash text-danger"></i> Delete
                                                                                </a>
                                                                                <form id="delete-form-{{ $saleBookSauda->id }}" action="{{ route('primary.destroyPrimarySauda', $saleBookSauda->id) }}" method="POST" style="display: none;">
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
                        @if(!request()->input('party_id'))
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
