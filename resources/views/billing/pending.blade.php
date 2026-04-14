<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Sale Pending</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Sale Pending</li>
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
         <div class="btn-group btn-group-sm pb-3" role="group" aria-label="Basic outlined example">
            <a href="#" type="button" class="btn btn-primary pb-1" aria-current="page">Sale Pending</a>
            <a href="{{ route('billing.plant_pending') }}" type="button" class="btn btn-outline-primary pb-1" aria-current="page">Plant Pending</a>
            <!--<a href="{{ route('billing.division_report') }}" type="button" class="btn btn-outline-success" aria-current="page">Division Report</a>-->
            <a href="{{ route('billing.brand_report') }}" type="button" class="btn btn-outline-success pb-1" aria-current="page">Division & Brand Report</a>
        </div>
        <!--<div id="" style="" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormPlant" method="GET" action="{{ route('billing.pending', ['state' => request('state'), 'trade' => request('ubs')]) }}">
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <select class="form-select " id="state" name="state">
                                <option value="all" @if(request('state') == 'all') selected @endif>All</option>
                                <option value="" @if(request('state') == '') selected @endif>Select a State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state }}" @if(request('state') == $state) selected @endif>{{ strtoupper($state) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <select class="form-select " id="trade" name="trade">
                                <option value="" @if(request('trade') == '') selected @endif>Select UBS Type</option>
                                <option value="all" @if(request('trade') == 'all') selected @endif>All</option>
                                <option value="ubs" @if(request('trade') == 'ubs') selected @endif>UBS</option>
                                <option value="non-ubs" @if(request('trade') == 'non-ubs') selected @endif>Non-UBS</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Plant</button>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->
        <div id="" style="" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormPlant" method="GET" action="{{ route('billing.pending', ['state' => request('state'), 'trade' => request('ubs'), 'division' => request('division')]) }}">
                    <div class="row">
                        <div class="col-12 col-md-3">
                            <select class="form-select " id="state" name="state">
                                <option value="all" @if(request('state') == 'all') selected @endif>All</option>
                                <option value="" @if(request('state') == '') selected @endif>Select a State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state }}" @if(request('state') == $state) selected @endif>{{ strtoupper($state) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <select class="form-select " id="trade" name="trade">
                                <option value="" @if(request('trade') == '') selected @endif>Select UBS Type</option>
                                <option value="all" @if(request('trade') == 'all') selected @endif>All</option>
                                <option value="ubs" @if(request('trade') == 'ubs') selected @endif>UBS</option>
                                <option value="non-ubs" @if(request('trade') == 'non-ubs') selected @endif>Non-UBS</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <select class="form-select" id="division" name="division">
                                <option value="" @if(request('division') == '') selected @endif>Select a Division</option>
                                @foreach ([
                                    'raipur' => 'Raipur',
                                    'raigarh' => 'Raigarh',
                                    'lodha' => 'Lodha',
                                    'other' => 'Other',
                                    'Gyanesh' => 'Ge',
                                    'gk' => 'GK',
                                    'bw/nails' => 'Bw/Nails',
                                    'profile sheet' => 'Profile Sheet',
                                    'nt cement' => 'NT Cement',
                                    'rungta' => 'Rungta',
                                ] as $key => $label)
                                    <option value="{{ $key }}" @if(request('division') == $key) selected @endif>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Plant</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @if(request('state') || request('trade'))
            <!--<div class="row">
                <div class="col-12">
                    <p>Selected State: {{ request('state') ? strtoupper(request('state')) : 'No State' }}, Trade Type: {{ request('trade') ? strtoupper(request('trade')) : 'No UBS Type' }}</p>
                </div>
            </div> -->

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar"></i>
                    Pending Report for State: {{ request('state') ? strtoupper(request('state')) : 'No State' }}, Trade Type: {{ request('trade') ? strtoupper(request('trade')) : 'No UBS Type' }}
            </div>
            <div class="card-body" style="padding-bottom: 0px;">
                <div class="row" style="padding: 0px 10px 0px 10px;">
                    <!--<div class="col-md-2 border border-secondary m-1 p-2 rounded">
                        Total Party: <span style="font-weight: 600">{{ count($saleBooks) }} </span>
                    </div>
                    <div class="col-md-2 border border-secondary m-1 p-2 rounded">
                        Total Brand: <span style="font-weight: 600">{{ $saleBooks->pluck('brand_id')->unique()->count() }} </span>
                    </div> -->
                    <div class="col-md-2 border border-secondary m-1 p-2 rounded">
                        Qty Left: <span style="font-weight: 600">{{ number_format($saleBooks->sum(function ($saleBook) {
                            return $saleBook->qty_booked - $saleBook->saleBookSaudas->sum('qty_booked');
                        }), 3) }} </span>
                    </div>
                    <div class="col-md-2 border border-secondary m-1 p-2 rounded">
                        Avg Rate: <span style="font-weight: 600">{{ number_format($saleBooks->avg('rate'), 2) }} </span>
                    </div>
                    <div class="col-md-2 border border-secondary m-1 p-2 rounded">
                        Avg Days: <span style="font-weight: 600">{{ number_format($saleBooks->avg(function ($saleBook) {
                            return floor(abs(now()->diffInDays(new DateTime($saleBook->order_date))));
                        }), 2) }} </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if (count($saleBooks) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">S.No</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Brand</th>
                                    <th scope="col" class="small-text text-center" style="">Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Qty Left</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Days</th>
                                    <th scope="col" class="small-text text-center" style="">State</th>
                                    <th scope="col" class="small-text text-center" style="">Trade Type</th>
                                    <th scope="col" class="small-text text-center" style="">Division</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($saleBooks as $saleBook)
                                    <tr>
                                        <td scope="row"> {{ $loop->iteration }}</td>
                                        <td class="text-start">{{ ucwords($saleBook->party->name) }}</td>
                                        <td class="text-start">{{ ucwords($saleBook->brand->name) }}</td>
                                        <td class="text-center">{{ number_format(($saleBook->rate),2)  }}</td>
                                        <td class="text-center">{{ number_format(($saleBook->qty_booked),3) }}</td>
                                        <td class="text-center">{{ number_format(($saleBook->qty_booked - $saleBook->saleBookSaudas->sum('qty_booked')),3) }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($saleBook->order_date)->format('d M Y') }}</td>
                                        <td class="text-center">
                                            @php
                                                $interval = floor(abs(now()->diffInDays(new DateTime($saleBook->order_date))));
                                            @endphp
                                            {{ $interval }}
                                        </td>
                                        <td class="text-center">{{ ucwords($saleBook->party->state) }}</td>
                                        <td class="text-center">{{ $saleBook->trade_type == 0 ? 'UBS' : 'Non-UBS' }}</td>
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
                                            ];
                                        @endphp

                                        <td class="text-center">
                                            {{ $divisionNames[$saleBook->division] ?? '-' }}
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
        @endif

        @include('links_files.usefull_link')
@endsection
