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
            <a href="{{ route('purchase.raipur_index') }}" type="button" class="btn btn-outline-success" aria-current="page">Purchase Book</a>
        </div>
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('salebook.primary_completed') }}">View Completed Orders</a> /
            <a href="{{ route('salebook.primary_deactivated') }}" style="color: red;">View Deactivated Orders</a>
        </div>
        <div id="search-form" style="display: none;"  class="dropdown-serach-function">
            <div class="row">
                <form id="searchForm" method="GET" action="#">
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="party_id">
                                <option value="" selected>Select a party</option>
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
                                        <td class="text-center"><strong style="color:green">{{ number_format(($salebook->qty_booked),2) }}</strong></td>
                                        <td class="text-center">
                                            @if($salebook->size_6mm > 0)
                                                <strong>{{ number_format($salebook->size_6mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_6mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_8mm > 0)
                                                <strong>{{ number_format($salebook->size_8mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_8mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_10mm > 0)
                                                <strong>{{ number_format($salebook->size_10mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_10mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_12mm > 0)
                                                <strong>{{ number_format($salebook->size_12mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_12mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_16mm > 0)
                                                <strong>{{ number_format($salebook->size_16mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_16mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_20mm > 0)
                                                <strong>{{ number_format($salebook->size_20mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_20mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_25mm > 0)
                                                <strong>{{ number_format($salebook->size_25mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_25mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_28mm > 0)
                                                <strong>{{ number_format($salebook->size_28mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_28mm ?: 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($salebook->size_32mm > 0)
                                                <strong>{{ number_format($salebook->size_32mm, 2) }}</strong>
                                            @else
                                                {{ number_format($salebook->size_32mm ?: 0, 2) }}
                                            @endif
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
                                                    <a class="dropdown-item bg-primary text-white" href="{{ route('salebook.primary.createsale', $salebook->id) }}" title="Create Sale">
                                                        <i class="fas fa-edit"></i> Create Sale
                                                    </a>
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
                                                            action="{{ route('salebook.toggle-status', ['salebook' => $salebook->id, 'status' => '__STATUS__']) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>

                                                    <li><hr class="dropdown-divider"></li>
                                                    @if(Auth::id() == 1 || Auth::id() == 6)
                                                        <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                            <i class="fas fa-trash text-danger"></i> Delete
                                                        </a>
                                                        <form id="delete-form-{{ $salebook->id }}" action="{{ route('salebook.destroy', $salebook->id) }}" method="POST" style="display: none;">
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
