<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Vendor Order Pending</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Vendor Order Pending</li>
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
            <a href="{{ route('report.partyOrderPending') }}" type="button" class="btn btn-outline-primary pb-1" aria-current="page">Party Order Pending</a>
            <a href="#" type="button" class="btn btn-primary pb-1" aria-current="page">Vendor Order Pending</a>
            <a href="{{ route('report.divisionWisePending') }}" type="button" class="btn btn-outline-primary pb-1" aria-current="page">Division & Brand Report</a>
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
                                    <th scope="col" class="small-text text-center" style="">Left Qty</th>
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
                                        <td class="text-center">{{ number_format($plant->left_qty,3) }} Mt</td>
                                    </tr>
                                @endforeach
                                    <tr class="bg-primary" style="font-weight: 600;">
                                        <td colspan="2"></td>
                                        <td colspan="1" class="text-center text-white">Total</td>
                                        <td class="text-center text-white">{{ number_format($plants->sum('left_qty'),3) }} Mt</td>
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

@endsection
