<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Select Purchase</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Select Purchase</li>
                </ol>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                    Select Purchase for Sale
            </div>
            <div class="card-body">
                @if (count($purchases) > 0)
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
                                <th scope="col" class="small-text text-center" style="">Booked Qty</th>
                                <th scope="col" class="small-text text-center" style="">Qty Left</th>
                                <th scope="col" class="small-text text-center" style="">Status</th>
                                <th scope="col" class="small-text text-center" style="">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchases as $purchase)
                                <tr data-toggle="collapse" data-target="#child-{{ $purchase->id }}" aria-expanded="false" aria-controls="{{ $purchase->plant->plant_name }}">
                                    <th scope="row"> {{ $loop->iteration }}
                                    </th>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') }}</td>

                                    <td class="text-start">
                                        <span data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($purchase->plant->plant_name) }}">
                                            {{ strlen($purchase->plant->plant_name) > 20 ? substr($purchase->plant->plant_name, 0, 20) . '...' : $purchase->plant->plant_name }}
                                        </span>
                                    </td>
                                    <td class="text-start">{{ ucwords($purchase->brand->name) }}</td>
                                    <td class="text-start">{{ ucwords($purchase->material_type ) }}</td>
                                    <td class="text-center">{{ number_format(($purchase->rate),2) }}</td>
                                    <td class="text-center">{{ number_format(($purchase->qty_booked),3) }}</td>
                                    <td class="text-center">
                                        @php
                                            $qtyLeft = $purchase->qty_booked - $purchase->saleBookSaudas->sum('qty_booked');
                                        @endphp
                                        <span style="{{ $qtyLeft < 1 ? 'color:red;' : '' }}">
                                            {{ number_format($qtyLeft, 3) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        {{ $purchase->status ? 'Active' : 'Deactive' }}
                                    </td>
                                    <td class="text-center">
                                        <!--<a class="dropdown-item" href="{{ route('purchase.edit', $purchase->id) }}" title="Edit Sale Book">
                                            <i class="fas fa-edit"></i> Select
                                        </a> -->
                                        <a class="dropdown-item" href="{{ route('salebook.createsauda', ['purchase_id' => $purchase->id, 'salebook_id' => $sale_book_id]) }}" title="Edit Sale Book">
                                            <i class="fas fa-edit"></i> Select
                                        </a>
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

