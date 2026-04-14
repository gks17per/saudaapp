<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Plant Pending</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Plant Pending</li>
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
            <a href="{{ route('billing.pending') }}" type="button" class="btn btn-outline-primary" aria-current="page">Sale Pending</a>
            <a href="#" type="button" class="btn btn-primary" aria-current="page">Plant Pending</a>
            <!--<a href="{{ route('billing.division_report') }}" type="button" class="btn btn-outline-success" aria-current="page">Division Report</a>-->
            <a href="{{ route('billing.brand_report') }}" type="button" class="btn btn-outline-success pb-1" aria-current="page">Division & Brand Report</a>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar"></i>
                    Plant Pending Report
            </div>
            <div class="card-body">
                @if (count($plants) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">S.No</th>
                                    <th scope="col" class="small-text text-center" style="">City</th>
                                    <th scope="col" class="small-text text-center" style="">Plant</th>
                                    <!--<th scope="col" class="small-text text-center" style="">Total Qty Booked</th>-->
                                    <th scope="col" class="small-text text-center" style="">Left Qty</th>
                                    <!--<th scope="col" class="small-text text-center" style="">Diff</th> -->
                                    <th scope="col" class="small-text text-center" style="">Avg Rate</th> <!-- New column for Avg Rate -->
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalDifference = 0;
                                @endphp
                                @foreach ($plants  as $plant)
                                    <tr>
                                        <td scope="row"> {{ $loop->iteration }}</td>
                                        <td class="text-start">{{ ucwords($plant->city) }}</td>
                                        <td class="text-start">{{ ucwords($plant->plant_name) }}</td>
                                        <!--<td class="text-center">{{ number_format(($plant->purchases_sum_qty_booked),3) }} Mt</td>-->
                                        <td class="text-center">{{ number_format(($plant->pending_qty),3) }} Mt</td>
                                        <!--<td class="text-center">
                                            @php
                                                $difference = $plant->purchases_sum_qty_booked - $plant->pending_qty;
                                                $totalDifference += $difference;
                                            @endphp
                                            {{ number_format($difference,3) }} Mt
                                        </td> -->
                                        <td class="text-center">{{ number_format(($plant->purchases_avg_rate), 2) }} </td> <!-- Display Avg Rate -->
                                    </tr>
                                @endforeach
                                    <tr class="bg-warning" style="font-weight: 600;">
                                        <td colspan="3" class="text-center">Total</td>
                                        <!--<td class="text-center">{{ number_format($plants->sum('purchases_sum_qty_booked'),3) }} Mt</td>-->
                                        <td class="text-center">{{ number_format($plants->sum('pending_qty'),3) }} Mt</td>
                                       <!-- <td class="text-center">{{ number_format($totalDifference,3) }} Mt</td> -->
                                       <td class="text-center">{{ number_format($plants->avg('purchases_avg_rate'), 2) }}</td> <!-- Display Avg Rate for Total -->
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
        @include('links_files.usefull_link')

@endsection
