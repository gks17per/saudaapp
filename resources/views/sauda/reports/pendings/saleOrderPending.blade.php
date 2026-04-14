<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Party Order Pending</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Party Order Pending</li>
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
            <a href="#" type="button" class="btn btn-primary pb-1" aria-current="page">Party Order Pending</a>
            <a href="{{ route('report.vendorOrderPending') }}" type="button" class="btn btn-outline-primary pb-1" aria-current="page">Vendor Order Pending</a>
            <a href="{{ route('report.divisionWisePending') }}" type="button" class="btn btn-outline-primary pb-1" aria-current="page">Division & Brand Report</a>
        </div>
        <div id="" style="" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormPlant" method="GET" action="{{ route('report.partyOrderPending', ['state' => request('state'), 'trade' => request('ubs'), 'division' => request('division')]) }}">
                    <div class="row">
                        <div class="col-12 col-md-3">
                            <select class="form-select" id="state" name="state" required>
                                <option value="">Select a State</option>
                                <option value="all" @selected(request('state') == 'all')>All</option>
                                @foreach($states as $state)
                                    <option value="{{ $state }}" @selected(request('state') == $state)>
                                        {{ config('formdata.indian_states')[$state] ?? strtoupper($state) }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <select class="form-select " id="trade" name="trade" required>
                                <option value="" @if(request('trade') == '') selected @endif>Select UBS Type</option>
                                <option value="all" @if(request('trade') == 'all') selected @endif>All</option>
                                <option value="ubs" @if(request('trade') == 'ubs') selected @endif>UBS</option>
                                <option value="non-ubs" @if(request('trade') == 'non-ubs') selected @endif>Non-UBS</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <select class="form-select" id="division" name="division" required>
                                <option value="" @selected(request('division') == '')>Select a Division</option>
                                <option value="all" @selected(request('division') == 'all')>All</option>
                                @foreach(config('formdata.reportDivisions') as $key => $division)
                                    <option value="{{ $key }}" @selected(request('division') == $key)>
                                        {{ ucwords($division) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search</button>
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
                        Pending Report for State: {{ request('state') ? strtoupper(request('state')) : 'No State' }}, Trade Type: {{ request('trade') ? strtoupper(request('trade')) : 'No UBS Type' }}, Division Type: {{ request('division') ? strtoupper(request('division')) : 'No Division' }}
                </div>
                <div class="card-body" style="padding-bottom: 0px;">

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
                                        <th scope="col" class="small-text text-center" style="">Left Qty</th>
                                        <th scope="col" class="small-text text-center" style="">Order Date</th>
                                        <th scope="col" class="small-text text-center" style="">Interval</th>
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
                                            <td class="text-center">{{ number_format(($saleBook->basic_rate),2)  }}</td>
                                            <td class="text-center">{{ number_format(($saleBook->qty_booked),3) }}</td>
                                            @php $remaining = $saleBook->qty_booked - $saleBook->dispatched_qty; @endphp
                                            <td class="text-center fw-bold {{ $remaining < 1 ? 'text-danger' : ($remaining < 5 ? 'text-warning' : '') }}">
                                                {{ number_format($remaining,3) }}
                                            </td>
                                            <td class="text-center">{{ \Carbon\Carbon::parse($saleBook->order_date)->format('d M Y') }}</td>
                                            <td class="text-center">
                                                @php
                                                    $interval = floor(abs(now()->diffInDays(new DateTime($saleBook->order_date))));
                                                @endphp
                                                {{ $interval }}
                                            </td>
                                            <td class="text-center">{{ ucwords($saleBook->party->state) }}</td>
                                            <td class="text-center">{{ $saleBook->trade_type == 0 ? 'UBS' : 'Non-UBS' }}</td>
                                            <td class="text-center">{{ ucwords(config('formdata.divisions')[$saleBook->division] ?? '-') }}</td>
                                        </tr>
                                    @endforeach
                                        <tr class="bg-primary text-white" style="font-weight: 600;">
                                            <td colspan="2"></td>
                                            <td colspan="2" class="text-center text-white">Total</td>
                                            <td class="text-center text-white">{{ number_format($saleBooks->sum('qty_booked'),3) }} Mt</td>
                                            <td class="text-center text-white">{{ number_format($saleBooks->sum('qty_booked') - $saleBooks->sum('dispatched_qty'),3) }} Mt</td>
                                            <td colspan="7"></td>
                                        </tr>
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
@endsection
