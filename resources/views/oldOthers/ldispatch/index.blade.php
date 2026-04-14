@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">Local TMT Dispatch Bills</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Local TMT Dispatch Bills ({{ $dispatches->count() }})</li>
    </ol>
    <div class="btn-group btn-group-sm pb-3" role="group" aria-label="Basic outlined example">
        @if ($statusCounts['open'] > 0)
            <a href="{{ route('ldispatch.statusView', 'open') }}" type="button" class="btn btn-warning" aria-current="page">Open : {{ $statusCounts['open'] }}</a>
        @endif
        @if ($statusCounts['canceled'] > 0)
            <a href="{{ route('ldispatch.statusView', 'canceled') }}" type="button" class="btn btn-danger" aria-current="page">Cancled : {{ $statusCounts['canceled'] }}</a>
        @endif
        @if ($statusCounts['approved'] > 0)
            <a href="{{ route('ldispatch.statusView', 'approved') }}" type="button" class="btn btn-success" aria-current="page">Aprroved : {{ $statusCounts['approved'] }}</a>
        @endif
        @if ($statusCounts['closed'] > 0)
            <a href="{{ route('ldispatch.statusView', 'closed') }}" type="button" class="btn btn-secondary" aria-current="page">Closed : {{ $statusCounts['closed'] }}</a>
        @endif
    </div>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Dispatch Bills
            <a role="button" class="btn btn-primary btn-sm float-end" href="{{ route('ldispatch.create')}}">Create DO</a>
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
                            <th scope="col" class="small-text">Date</th>
                            <th scope="col" class="small-text">DO No.</th>
                            <th scope="col" class="small-text">Buyer</th>
                            <th scope="col" class="small-text">Consignee</th>
                            <th scope="col" class="small-text">Basic</th>
                            <th scope="col" class="small-text">Qty</th>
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

                            <td class="small-text table-text-limit">
                                {{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}
                            </td>

                            <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                            data-bs-placement="right" title="{{ strtoupper($dispatch->do_number) }}">
                                {{ strtoupper(explode('/', $dispatch->do_number)[2]) }}
                            </td>

                            <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                                data-bs-placement="right" title="{{ ucwords($dispatch->buyer->name) }}">
                                {{ ucwords($dispatch->buyer->name) }}
                            </td>

                            <td class="small-text table-text-limit" data-bs-toggle="tooltip"
                            data-bs-placement="right" title="{{ ucwords($dispatch->consignee->name) }}">
                                {{ ucwords($dispatch->consignee->name) }}
                            </td>

                            <td class="small-text table-text-limit">
                                ₹{{ number_format(($dispatch->basic_rate),2) }}
                            </td>

                            <td class="small-text table-text-limit">
                                {{ number_format($dispatch->products->sum('qty'), 1) }} Mt
                            </td>
                            <td class="small-text" style="word-wrap: break-word;">
                                @if (\Carbon\Carbon::parse($dispatch->updated_at)->isToday())
                                    Today
                                @else
                                    @php
                                        $days = floor(abs(\Carbon\Carbon::parse($dispatch->updated_at)->diffInDays()));
                                    @endphp
                                    {{ $days }} @if($days == 1) day @else days @endif ago
                                @endif
                            </td>
                            <td class="small-text">
                                <a href="{{ route('ldispatch.viewdo', $dispatch->id) }}" class="text-danger me-2" title="View DO">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <!--
                                    <a href="{{ route('ldispatch.viewtextdo', $dispatch->id) }}" class="text-primary me-2 pe-2" title="View Text DO">
                                    <i class="fa-solid fa-clipboard"></i>
                                    </a>
                                    @if ($dispatch->status == 'approved'|| $dispatch->status == 'closed')
                                        <a href="{{ route('ldispatch.printdo', $dispatch->id) }}" class="text-black me-2" title="Print DO">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    @elseif ($dispatch->status == 'canceled' || $dispatch->status == 'open')
                                        <a href="{{ route('ldispatch.edit', $dispatch->id) }}" class="text-black me-2" title="Edit DO">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                -->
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
