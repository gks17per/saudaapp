@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <h3 class="mt-4">Other Po</h3>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Other Po ({{ $dispatches->count() }})</li>
        </ol>

        <div class="btn-group btn-group-sm pb-3" role="group" aria-label="Basic outlined example">
            <a href="{{ route('po.statusView', 'sika') }}" type="button" class="btn btn-warning" aria-current="page">Sika</a>
            <a href="{{ route('po.statusView', 'bpd') }}" type="button" class="btn btn-danger" aria-current="page">BPD</a>
            <a href="{{ route('po.statusView', 'finolex') }}" type="button" class="btn btn-primary"
                aria-current="page">Finolex</a>
            <a href="{{ route('po.statusView', 'limewash') }}" type="button" class="btn btn-warning"
                aria-current="page">Limewash</a>
            <a href="{{ route('po.statusView', 'other') }}" type="button" class="btn btn-secondary"
                aria-current="page">Other</a>
            <a href="{{ route('po.index') }}" type="button" class="btn btn-dark"
            aria-current="page">Reset</a>
        </div>


        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Po <small>(Last 35 Days)</small>
                <a role="button" class="btn btn-primary btn-sm float-end" href="{{ route('po.create') }}">Create Po</a>
            </div>
            @if (session('message'))
                <div class="alert alert-success m-3" role="alert">
                    {{ session('message') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger m-3" role="alert">
                    {{ session('error') }}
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
                                <th scope="col" class="small-text">Po No.</th>
                                <th scope="col" class="small-text">Supplier</th>
                                <th scope="col" class="small-text">Buyer</th>
                                <th scope="col" class="small-text">Qty</th>
                                <th scope="col" class="small-text">Amount</th>
                                <th scope="col" class="small-text">Days</th>
                                <th scope="col" class="small-text"><i class="fa-solid fa-eye"></i></th>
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
                                        data-bs-placement="right" title="{{ strtoupper($dispatch->po_number) }}">
                                        {{ strtoupper($dispatch->po_number) }}
                                    </td>

                                    <td class="small-text table-text-limit text-start" data-bs-toggle="tooltip"
                                        data-bs-placement="right" title="{{ ucwords($dispatch->poto->name) }}">
                                        {{ ucwords($dispatch->poto->name) }}
                                    </td>

                                    <td class="small-text table-text-limit text-start" data-bs-toggle="tooltip"
                                        data-bs-placement="right" title="{{ ucwords($dispatch->buyer->name) }}">
                                        {{ ucwords($dispatch->buyer->name) }}
                                    </td>

                                    <td class="small-text table-text-limit">
                                        {{ number_format($dispatch->products->sum('qty'), 1) }}
                                    </td>

                                    <td class="small-text table-text-limit">
                                        ₹{{ number_format($dispatch->products->sum(fn($p) => $p->qty * $p->rate), 2) }}
                                    </td>


                                    <td class="small-text" style="word-wrap: break-word;">
                                        @if (\Carbon\Carbon::parse($dispatch->date)->isToday())
                                            Today
                                        @else
                                            @php
                                                $days = floor(
                                                    abs(\Carbon\Carbon::parse($dispatch->date)->diffInDays()),
                                                );
                                            @endphp
                                            {{ $days }} @if ($days == 1)
                                                day
                                            @else
                                                days
                                            @endif ago
                                        @endif
                                    </td>
                                    <td class="small-text">
                                        <a href="{{ route('po.viewdo', $dispatch->id) }}"
                                            class="text-danger text-center" title="View PO">
                                            <i class="fas fa-print"></i>
                                        </a>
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
                        <small><a href="{{ route('po.create') }}">Let's create First Po</a></small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection
