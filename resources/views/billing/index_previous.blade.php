<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Previous Month Billing - {{ \Carbon\Carbon::now()->subMonth()->format('F') }}</h4>
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item active">Dashboard/Billing ({{ $salesaudas->count() }})</li>
                </ol>
                <button type="button" class="btn btn-primary btn-sm mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Select Month
                </button>
                <a href="{{ url()->previous() }}" class="btn btn-dark btn-sm mb-2">
                    Back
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

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                    Sale Book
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
                                        <!-- <td class="text-center">{{ number_format(($salebook->purchase->rate),2) }}</td> -->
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
                                        <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->purchase_bill, 2) : 0 }}</td>
                                        <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->sale_bill, 2) : 0 }}</td>
                                        <td class="text-start">{{ ucwords($salebook->invoice_number) }}</td>
                                        <td class="text-center">{{ ucwords(trim($salebook->salebook->booked_by)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    @else
                        <div class="text-center">
                            <h4>No Record Found</h4>
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Structure -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Select Month and Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="monthYearForm" action="{{ route('billing.index_previous') }}" method="GET">
                        <div class="mb-3">
                            <label for="monthSelect" class="form-label">Select Month</label>
                            <select class="form-select" id="monthSelect" name="month" required>
                                <option value="">Select Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="yearSelect" class="form-label">Select Year</label>
                            <select class="form-select" id="yearSelect" name="year" required>
                                @php
                                    $currentYear = date('Y');
                                @endphp
                                <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                <option value="{{ $currentYear - 1 }}">{{ $currentYear - 1 }}</option>
                                <option value="{{ $currentYear - 2 }}">{{ $currentYear - 2 }}</option>
                                <option value="{{ $currentYear - 3 }}">{{ $currentYear - 3 }}</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @include('links_files.usefull_link')
    </div>
@endsection
