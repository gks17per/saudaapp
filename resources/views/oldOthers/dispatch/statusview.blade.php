@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">TMT Dispatch Bills</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/TMT Dispatch Bills/{{ ucwords($status) }}({{ $dispatches->count() }})</li>
    </ol>
    <div class="btn-group btn-group-sm pb-3" role="group" aria-label="Basic outlined example">
        @if ($statusCounts['open'] > 0)
            <a href="{{ route('dispatch.statusView', 'open') }}" type="button" class="btn {{ request()->route('status') == 'open'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Open : {{ $statusCounts['open'] }}</a>
        @endif
        @if ($statusCounts['canceled'] > 0)
            <a href="{{ route('dispatch.statusView', 'canceled') }}" type="button" class="btn {{ request()->route('status') == 'canceled'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Cancled : {{ $statusCounts['canceled'] }}</a>
        @endif
        @if ($statusCounts['approved'] > 0)
            <a href="{{ route('dispatch.statusView', 'approved') }}" type="button" class="btn {{ request()->route('status') == 'approved'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Aprroved : {{ $statusCounts['approved'] }}</a>
        @endif
        @if ($statusCounts['closed'] > 0)
            <a href="{{ route('dispatch.statusView', 'closed') }}" type="button" class="btn {{ request()->route('status') == 'closed'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Closed : {{ $statusCounts['closed'] }}</a>
        @endif
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Dispatch Bills
            <a role="button" class="btn btn-secondary btn-sm float-end" href="{{ route('dispatch.index')}}">Back</a>
        </div>
        @if (session('message'))
            <div class="alert alert-success m-3" role="alert">
                {{session('message')}}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger m-3" role="alert">
                {{session('error')}}
            </div>
        @endif
        <div class="card-body table-responsive">
            @if (count($dispatches) > 0)
                <table id="myTable" class="table table-bordered table-striped align-middle">
                    <thead class="">
                        <tr class="text-center">
                            <th scope="col" class="small-text">No</th>
                            <th scope="col" class="small-text">DO No.</th>
                            <th scope="col" class="small-text">Billing Via</th>
                            <th scope="col" class="small-text">Buyer</th>
                            <th scope="col" class="small-text">Consignee</th>
                            <th scope="col" class="small-text">Basic</th>
                            <th scope="col" class="small-text">Total Products</th>
                            <th scope="col" class="small-text">Fright</th>
                            <th scope="col" class="small-text">Status</th>
                            <th scope="col" class="small-text"><i class="fa-solid fa-circle-info"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dispatches as $dispatch)
                        <tr class="text-center">
                            <td class="small-text">{{ $loop->iteration }}</td>
                            <td class="small-text" data-bs-toggle="tooltip"
                                data-bs-placement="right"
                                title="Date: {{ ucwords($dispatch->date) }} , Loading From: {{ ucwords($dispatch->loading_from) }}, Order By: {{ ucwords($dispatch->order_book_by) }}"
                                style="word-wrap: break-word;">
                                {{ ucwords($dispatch->do_number) }}
                            </td>

                            <td class="small-text" style="word-wrap: break-word;">
                                {{ ucwords($dispatch->billing_via) }}
                            </td>

                            <td class="small-text" style="word-wrap: break-word;">
                                {{ ucwords($dispatch->buyer->name) }}
                            </td>

                            <td class="small-text" data-bs-toggle="tooltip"
                                data-bs-placement="right"
                                title="Delivery Address: {{ ucwords($dispatch->delivery_address) }} , Contact Person: {{ ucwords($dispatch->contact_person_number) }}"
                                style="word-wrap: break-word;">
                                {{ ucwords($dispatch->consignee->name) }}
                            </td>

                            <td class="small-text" data-bs-toggle="tooltip"
                                data-bs-placement="right"
                                title="Tax Type: {{ ucwords($dispatch->tax_type) }} , Frieght: {{ ucwords($dispatch->freight) }}"
                                style="word-wrap: break-word;">
                                ₹{{ number_format(($dispatch->basic_rate),2) }}
                            </td>


                            <td class="small-text" data-bs-toggle="tooltip" data-bs-placement="right" title="@foreach($dispatch->products as $product) [{{ ucwords($product->item) }} ({{ $product->qty }} MT, ₹{{ number_format($dispatch->basic_rate + $product->gauge + $dispatch->loading + $dispatch->insurance, 2) }})], @endforeach" style="word-wrap: break-word;">
                                {{ $dispatch->products->count() }}
                            </td>

                            <td class="small-text" style="word-wrap: break-word;">
                                {{ ucwords($dispatch->freight) }}
                            </td>

                            <td class="small-text">
                                @if ($dispatch->status == 'open')
                                    <span class="badge text-bg-warning">Open</span>
                                @elseif ($dispatch->status == 'approved')
                                    <span class="badge text-bg-success">Approved</span>
                                @elseif ($dispatch->status == 'canceled')
                                    <span class="badge text-bg-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="Reason :: {{ ucwords($dispatch->description) }}">
                                        Canceled
                                    </span>
                                @elseif ($dispatch->status == 'closed')
                                    <span class="badge text-bg-secondary">Closed</span>
                                @endif
                            </td>
                            <td class="small-text">
                                <a href="{{ route('dispatch.viewdo', $dispatch->id) }}" class="text-danger me-2 pe-2" title="View DO">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                @if ($dispatch->status == 'approved'|| $dispatch->status == 'closed')
                                    <a href="{{ route('dispatch.printdo', $dispatch->id) }}" class="text-black me-2" title="Print DO">
                                        <i class="fas fa-print"></i>
                                    </a>
                                @elseif ($dispatch->status == 'canceled' || $dispatch->status == 'open')
                                    <a href="{{ route('dispatch.edit', $dispatch->id) }}" class="text-black me-2" title="Edit DO">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="row d-flex justify-content-center">
                    {{ $dispatches->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="text-center">
                    <h4>No Record Found</h4>
                    <small><a href="{{ route('dispatch.create') }}">Let's create First Dispatch</a></small>
                </div>
            @endif
        </div>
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
@endsection
