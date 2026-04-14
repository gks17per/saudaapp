<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Primary TMT Sale</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Primary TMT Sale ({{ $sales->count() }})</li>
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
        <div class="pb-2" style="font-size:13px;">
            <a href="{{ route('primary_tmt.sale_bill_left') }}">View Sales->Bill Left</a>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Primary TMT Sale Booking
                <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btnsd">
                    Search
                </a>
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($sales) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Order Date</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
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
                                    <th scope="col" class="small-text text-center" style="">Bill</th>
                                    <th scope="col" class="small-text text-center" style="">User</th>
                                    <th scope="col" class="small-text text-center" style="">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sales as $sale)
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td class="text-start">
                                            {{ \Carbon\Carbon::parse($sale->dispatch_date)->format('d M Y') }}</td>

                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($sale->party->name) }}">
                                                {{ strlen(ucwords($sale->party->name)) > 20 ? substr(ucwords($sale->party->name), 0, 20) . '...' : ucwords($sale->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-center"><strong
                                                style="color:black">{{ number_format($sale->total_qty, 3) }}</strong>
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_6mm > 0 ? number_format($sale->size_6mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_8mm > 0 ? number_format($sale->size_8mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_10mm > 0 ? number_format($sale->size_10mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_12mm > 0 ? number_format($sale->size_12mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_16mm > 0 ? number_format($sale->size_16mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_20mm > 0 ? number_format($sale->size_20mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_25mm > 0 ? number_format($sale->size_25mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_28mm > 0 ? number_format($sale->size_28mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ $sale->size_32mm > 0 ? number_format($sale->size_32mm, 3) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($sale->has_bill == 1)
                                                <span class="badge text-bg-success">Yes</span>
                                            @elseif ($sale->has_bill == 0)
                                                <span class="badge text-bg-danger">No</span>
                                            @else
                                                <span class="badge text-bg-warning">Na</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ ucwords($sale->user->username) }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false"
                                                    style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;">
                                                        Created At :
                                                        {{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y') }}
                                                    </h6>
                                                    <hr>

                                                    <a class="dropdown-item" style="margin-top: -10px;"
                                                        href="{{ route('primary_tmt.sale_edit', $sale->id) }}"
                                                        title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>

                                                    @if ($sale->has_bill == 1)
                                                        <a class="dropdown-item"
                                                            href="{{ route('primary_tmt.edit_bill', $sale->bill->id) }}"
                                                            title="Edit Bill">
                                                            <i class="fas fa-edit"></i> Edit Bill
                                                        </a>
                                                    @else
                                                        <a class="dropdown-item"
                                                            href="{{ route('primary_tmt.create_bill', $sale->id) }}"
                                                            title="Add Bill">
                                                            <i class="fas fa-plus"></i> Add Bill
                                                        </a>
                                                    @endif
                                                    <a class="dropdown-item text-success" href="{{ route('primary_tmt.viewdo', $sale->id) }}" title="View Do">
                                                        <i class="fas fa-eye"></i> View DO
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row d-flex justify-content-center">
                        @if (!request()->input('party_id'))
                            {{ $sales->links('pagination::bootstrap-5') }}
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
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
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


@endsection
