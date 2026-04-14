<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Recent Entry Sort</h2>
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item active">Dashboard/Recent Entry Sort ({{ $salesaudas->count() }})</li>
                </ol>
                <a href="{{ route('recent_sauda_entry') }}" class="btn btn-dark btn-sm mb-2">
                    Recent Entry
                </a>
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
                <form id="searchFormPlant" method="GET" action="{{ route('sortRecentSaudaEntry') }}">
                    <div class="row">
                        <div class="col-12 col-md-6 pb-2">
                            <input class="form-control" type="date" id="fromDate" placeholder="Select Date" required name="fromDate">
                        </div>
                        <div class="col-12 col-md-6 pb-2">
                            <button type="submit" class="btn btn-primary" style="width:100%">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Sale Book Recent Entrys

                <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btn-plant">
                    Date Filter
                </a>
            </div>
            <div class="card-body">
                @if (count($salesaudas) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Date</th>
                                <th scope="col" class="small-text text-center" style="">Type</th>
                                <th scope="col" class="small-text text-center" style="">Division</th>
                                <th scope="col" class="small-text text-center" style="">Sale Party</th>
                                <th scope="col" class="small-text text-center" style="">Qty.</th>
                                <th scope="col" class="small-text text-center" style="">S. Rate</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Acc.</th>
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
                                    10 => 'Putty',
                                    11 => 'smc',
                                ];
                            @endphp
                            @foreach ($salesaudas as $salebook)
                                <tr>
                                    <th scope="row"> {{ $loop->iteration }}</th>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($salebook->dispatch_date)->format('d M Y') }}</td>
                                    <td class="text-start">{{ $salebook->saleBook->trade_type == 0 ? 'ubs' : 'non ubs' }}</td>
                                    <td class="text-start">
                                        {{ strtolower($divisionNames[$salebook->saleBook->division] ?? 'Unknown Division') }}
                                    </td>
                                    <td class="text-start">{{ strtolower($salebook->saleBook->party->name) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->qty_booked),3) }}</td>
                                    <td class="text-center">
                                        @php
                                            $totalRate = $salebook->saleBook->rate + $salebook->basic_plus;
                                        @endphp
                                        {{ number_format($totalRate, 2) }}
                                        @if ($salebook->basic_plus > 0)
                                            <span style="font-size: 0.6rem;">({{ number_format($salebook->saleBook->rate, 2) }})</span>
                                        @endif
                                    </td>
                                    <td class="text-start">{{ strtolower($salebook->purchase->plant->plant_name) }}</td>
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
            $('#search-btn-plant').on('click', function() {
                $('#search-form-party').hide(); // Hide the party form
                $('#search-form-plant').toggle();
            });
        });
    </script>
@endsection
