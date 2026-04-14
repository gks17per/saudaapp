@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h3 class="mt-4">{{ ucfirst(request()->route('status')) }} Dispatch Order</h3>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/{{ ucfirst(request()->route('status')) }} Dispatch Orders/{{ ucwords($status) }}({{ $dispatches->count() }})</li>
    </ol>

    <div class="btn-group btn-group-sm pb-3" role="group" aria-label="Basic outlined example">
            <a href="{{ route('finolexdispatch.statusView', 'Finolex') }}" type="button" class="btn {{ request()->route('status') == 'open'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Finolex</a>
            <a href="{{ route('finolexdispatch.statusView', 'bpd') }}" type="button" class="btn {{ request()->route('status') == 'canceled'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">BPD</a>
            <a href="{{ route('finolexdispatch.statusView', 'finolex') }}" type="button" class="btn {{ request()->route('status') == 'approved'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Finolex</a>
            <a href="{{ route('finolexdispatch.statusView', 'limewash') }}" type="button" class="btn {{ request()->route('status') == 'closed'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">LimeWash</a>
            <a href="{{ route('finolexdispatch.statusView', 'other') }}" type="button" class="btn {{ request()->route('status') == 'closed'? 'btn-outline-dark active' : 'btn-outline-secondary text-dark' }}">Other</a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            {{ ucfirst(request()->route('status')) }} Dispatch Orders <small>(Last 35 Days)</small>
            <a role="button" class="btn btn-secondary btn-sm float-end" href="{{ route('finolexdispatch.index')}}">Back</a>
            <a role="button" class="btn btn-primary btn-sm float-end mr-1" style="margin-right: 5px;" href="{{ route('finolexdispatch.create')}}">Create DO</a>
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
                            <th scope="col" class="small-text">User</th>
                            <th scope="col" class="small-text">Brand</th>
                            <th scope="col" class="small-text">Date</th>
                            <th scope="col" class="small-text">DO No.</th>
                            <th scope="col" class="small-text">Buyer</th>
                            <th scope="col" class="small-text">Consignee</th>
                            <th scope="col" class="small-text">Amount</th>
                            <th scope="col" class="small-text">Unit</th>
                            <th scope="col" class="small-text">Status</th>
                            <th scope="col" class="small-text">Days</th>
                            <th scope="col" class="small-text"><i class="fa-solid fa-circle-info"></i></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($dispatches as $dispatch)
                            <tr class="text-center">
                                <td class="small-text">{{ $loop->iteration }}</td>

                                <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                                data-bs-placement="right" title="{{ ucwords($dispatch->creator->name ?? '-') }}">
                                    {{ ucwords($dispatch->creator->username ?? '-') }}
                                </td>

                                <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                                data-bs-placement="right" title="{{ ucwords($dispatch->brand_type ?? '-') }}">
                                    {{ ucwords($dispatch->brand_type ?? '-') }}
                                </td>

                                <td class="small-text table-text-limit">
                                    {{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}
                                </td>

                                <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                                data-bs-placement="right" title="{{ strtoupper($dispatch->do_number) }}">
                                    {{ strtoupper($dispatch->do_number) }}
                                </td>

                                <td class="small-text table-text-limit text-start" data-bs-toggle="tooltip"
                                data-bs-placement="right" title="{{ ucwords($dispatch->buyer->name) }}">
                                    {{ ucwords($dispatch->buyer->name) }}
                                </td>

                                <td class="small-text table-text-limit text-start" data-bs-toggle="tooltip"
                                    data-bs-placement="right" title="{{ ucwords($dispatch->consignee->name) }}">
                                    {{ ucwords($dispatch->consignee->name) }}
                                </td>

                                <td class="small-text table-text-limit">
                                    ₹{{ number_format($dispatch->products->sum('rate'),2) }}
                                </td>

                                <td class="small-text table-text-limit">
                                    {{ number_format($dispatch->products->sum('qty'), 1) }}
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
                                <td class="small-text" style="word-wrap: break-word;">
                                    @if (\Carbon\Carbon::parse($dispatch->date)->isToday())
                                        Today
                                    @else
                                        @php
                                            $days = floor(abs(\Carbon\Carbon::parse($dispatch->date)->diffInDays()));
                                        @endphp
                                        {{ $days }} @if($days == 1) day @else days @endif ago
                                    @endif
                                </td>
                                <td class="small-text">
                                    <a href="{{ route('finolexdispatch.viewdo', $dispatch->id) }}" class="text-danger me-2 pe-2" title="View DO">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @if ($dispatch->status == 'approved'|| $dispatch->status == 'closed')
                                        <a href="{{ route('finolexdispatch.printdo', $dispatch->id) }}" class="text-black me-2" title="Print DO">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    @elseif ($dispatch->status == 'canceled' || $dispatch->status == 'open')
                                        <a href="{{ route('finolexdispatch.edit', $dispatch->id) }}" class="text-black me-2" title="Edit DO">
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
