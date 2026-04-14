<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Change Vendor Order</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Change vendorOrder</li>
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
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                    Change vendorOrder for Sale Order

                <a href="{{ route('vendorOrder.index') }}" class="btn btn-dark btn-sm float-end">
                    Back
                </a>
            </div>
            <div class="card-body">
                @if (count($vendorOrders) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="datatable" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Date</th>
                                <th scope="col" class="small-text text-center" style="">Plant</th>
                                <th scope="col" class="small-text text-center" style="">Brand</th>
                                <th scope="col" class="small-text text-center" style="">Mtype</th>
                                <th scope="col" class="small-text text-center" style="">Rate</th>
                                <th scope="col" class="small-text text-center" style="">Qty</th>
                                <th scope="col" class="small-text text-center" style="">Lifted</th>
                                <th scope="col" class="small-text text-center" style="">Left</th>
                                <th scope="col" class="small-text text-center" style="">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vendorOrders as $vendorOrder)
                                <tr data-toggle="collapse" data-target="#child-{{ $vendorOrder->id }}" aria-expanded="false" aria-controls="{{ $vendorOrder->plant->plant_name }}">
                                    <th scope="row"> {{ $loop->iteration }}
                                    </th>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($vendorOrder->vendorOrder_date)->format('d M Y') }}</td>
                                    <td class="text-start">
                                            {{ strlen(ucwords($vendorOrder->plant->plant_name)) > 20 ? substr(ucwords($vendorOrder->plant->plant_name, 0, 20)) . '...' : ucwords($vendorOrder->plant->plant_name) }}
                                        </span>
                                    </td>
                                    <td class="text-start">{{ ucwords($vendorOrder->brand->name) }}</td>
                                    <td class="text-start">{{ ucwords($vendorOrder->material_type ) }}</td>
                                    <td class="text-center">{{ number_format(($vendorOrder->basic_rate),2) }}</td>
                                    <td class="text-center">{{ number_format(($vendorOrder->qty_booked),3) }}</td>
                                    <td class="text-center">{{ number_format(($vendorOrder->qty_lifted),3) }}</td>
                                    <td class="text-center fw-bold">
                                        @php
                                            $qtyLeft = $vendorOrder->qty_booked - $vendorOrder->qty_lifted;
                                        @endphp
                                        <span style="{{ $qtyLeft < 1.5 ? 'color:red;' : '' }}">
                                            {{ number_format($qtyLeft, 3) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('dispatchOrder.updateVendor', [
                                                'dispatchOrder' => $dispatchOrder->id,
                                                'vendorOrder' => $vendorOrder->id
                                            ]) }}" method="POST">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="dropdown-item">
                                                <i class="fa-solid fa-share"></i> Change
                                            </button>
                                        </form>

                                    </td>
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

@endsection

