<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Billing</h2>
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item active">Dashboard/Billing ({{ $salesaudas->count() }})</li>
                </ol>
                <a href="{{ route('billing.index_previous') }}" class="btn btn-dark btn-sm mb-2">
                    Previous Month Sheet
                </a>
                @if (Auth::id() == 1)
                    <a href="{{ route('recent_sauda_entry') }}" class="btn btn-dark btn-sm mb-2">
                        Recent Sauda Entry
                    </a>
                @endif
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
        <div id="search-form-plant" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormPlant" method="GET" action="{{ route('billing.payment', ['id' => '']) }}">
                    <input type="hidden" name="type" value="plant"> <!-- Add this hidden input -->
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-inputs" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select " id="plant" name="id" onchange="updateFormAction('plant')"> <!-- Added onchange event -->
                                <option value="" selected>Select a Plant</option>
                                @foreach($plants as $plantId => $plantName)
                                    <option value="{{ $plantId }}">{{ $plantName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Plant</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div id="search-form-party" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormParty" method="GET" action="{{ route('billing.payment', ['id' => '']) }}">
                    <input type="hidden" name="type" value="party"> <!-- Add this hidden input -->
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="id" onchange="updateFormAction('party')"> <!-- Added onchange event -->
                                <option value="" selected>Select a Party</option>
                                @foreach($parties as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Party</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                @php
                    // Get the current month and the previous two months
                    $currentMonth = now()->format('M'); // Current month (e.g., "May")
                    $twoMonthsAgo = now()->subMonths(2)->format('M'); // Two months ago (e.g., "Mar")
                @endphp
                    <i class="fas fa-table me-1"></i>
                    Sale Book (Data from {{ $twoMonthsAgo }} - {{ $currentMonth }})

                    <a href="{{ route('billing.index') }}" class="btn btn-dark btn-sm float-end">
                        Reset
                    </a>
                    <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btn-plant">
                        Search Plant
                    </a>
                    <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btn-party">
                        Search Party
                    </a>
            </div>
            <div class="card-body">
                @if (count($salesaudas) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Division</th>
                                <th scope="col" class="small-text text-center" style="">Sale Party</th>
                                <th scope="col" class="small-text text-center" style="">Type</th>
                                <th scope="col" class="small-text text-center" style="">State</th>
                                <th scope="col" class="small-text text-center" style="">Qty.</th>
                                <th scope="col" class="small-text text-center" style="">Date</th>
                                <th scope="col" class="small-text text-center" style="">Brand</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Acc</th>
                                <th scope="col" class="small-text text-center" style="">P. Rate</th>
                                <th scope="col" class="small-text text-center" style="">S. Rate</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Bill</th>
                                <th scope="col" class="small-text text-center" style="">Sale Bill</th>
                                <th scope="col" class="small-text text-center" style="">Invoice</th>
                                <th scope="col" class="small-text text-center" style="">Booked By</th>
                                <th scope="col" class="small-text text-center" style="">Confirm Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $divisionNames = [
                                    0 => 'Raipur',
                                    1 => 'Raigarh',
                                    2 => 'Lodha',
                                    3 => 'Other',
                                    4 => 'Gyanesh',
                                    5 => 'GK',
                                    6 => 'Bw/Nails',
                                    7 => 'Profile Sheet',
                                    8 => 'NT Cement',
                                    9 => 'Rungta',
                                ];
                            @endphp
                            @foreach ($salesaudas as $salebook)
                                <tr>
                                    <th scope="row"> {{ $loop->iteration }}</th>
                                    <td class="text-start">
                                        {{ $divisionNames[$salebook->saleBook->division] ?? 'Unknown Division' }}
                                    </td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->party->name) }}</td>
                                    <td class="text-start">{{ $salebook->saleBook->trade_type == 0 ? 'Ubs' : 'Non Ubs' }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->party->state) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->qty_booked),3) }}</td>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($salebook->dispatch_date)->format('d M Y') }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->brand->name) }}</td>
                                    <td class="text-start">{{ ucwords($salebook->purchase->plant->plant_name) }}</td>
                                    <!--<td class="text-center">{{ number_format(($salebook->purchase->rate),2) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->saleBook->rate),2) }}</td>-->
                                    <td class="text-center">
                                        @php
                                            $totalpRate = $salebook->purchase->rate + $salebook->purchase_plus;
                                        @endphp
                                        {{ number_format($totalpRate, 2) }}
                                        @if ($salebook->purchase_plus > 0)
                                            <span style="font-size: 0.6rem;">({{ number_format($salebook->purchase->rate, 2) }})</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $totalRate = $salebook->saleBook->rate + $salebook->basic_plus;
                                        @endphp
                                        {{ number_format($totalRate, 2) }}
                                        @if ($salebook->basic_plus > 0)
                                            <span style="font-size: 0.6rem;">({{ number_format($salebook->saleBook->rate, 2) }})</span>
                                        @endif
                                    </td>
                                    <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->purchase_bill, 2) : 'Including Above' }}</td>
                                    <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->sale_bill, 2) : 'Including Above' }}</td>
                                    <td class="text-start">{{ ucwords($salebook->invoice_number) }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->booked_by) }}</td>
                                    <td class="text-center @if($salebook->confirm_status == 0) bg-secondary @elseif($salebook->confirm_status == 1) bg-warning @elseif($salebook->confirm_status == 2) bg-success @else bg-danger @endif">
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle text-white" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 1px 6px 1px 6px;">
                                                {{ ucfirst($salebook->confirm_status == 0 ? 'Pending' : ($salebook->confirm_status == 1 ? 'Confirmed' : ($salebook->confirm_status == 2 ? 'Approved' : 'Rejected'))) }}
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('billing.confirm_status', $salebook->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="confirm_status" value="1">
                                                        <button type="submit" class="dropdown-item">Confirmed</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('billing.confirm_status', $salebook->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="confirm_status" value="2">
                                                        <button type="submit" class="dropdown-item">Approved</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('billing.confirm_status', $salebook->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="confirm_status" value="3">
                                                        <button type="submit" class="dropdown-item">Rejected</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="row d-flex justify-content-center">
                    {{ $salesaudas->links('pagination::bootstrap-5') }}
                </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </small>
                </div>
            @endif
        </div>
    </div>
    @include('links_files.usefull_link')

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
        if (confirm("Are you sure you want to delete this Sale Order?")) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function confirmToggleStatus(id, action) {
        if (confirm(`Are you sure you want to ${action} this Sale Order?`)) {
            document.getElementById('toggle-status-form-' + id).submit();
        }
    }


</script>

<script>
    $(document).ready(function() {
        $('#search-btn-plant').on('click', function() {
            $('#search-form-party').hide(); // Hide the party form
            $('#search-form-plant').toggle();
        });

        $('#search-btn-party').on('click', function() {
            $('#search-form-plant').hide(); // Hide the plant form
            $('#search-form-party').toggle();
        });
    });
</script>

<script>
    function updateFormAction(type) {
        var id, form, baseUrl, url;

        if (type === 'plant') {
            id = document.getElementById('plant').value;
            form = document.getElementById('searchFormPlant');
        } else if (type === 'party') {
            id = document.getElementById('party').value;
            form = document.getElementById('searchFormParty');
        }

        baseUrl = "{{ route('billing.index', ['id' => '']) }}";

        // Construct the URL without any existing query parameters
        url = baseUrl.split('?')[0];

        if (id) {
            url += '/' + id; // Add ID to the URL path
        }

        // Set the new URL with query parameter `type`
        form.action = url + '?type=' + type;
    }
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

    $(document).ready(function() {
        $('#search-inputs').on('keyup', function() {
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
