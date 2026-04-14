@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12 col-md-6">
            <h2 class="mt-4">Select Parties</h2>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard/Primary TMT Order/Parties</li>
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
            Select Parties
            <a role="button" class="btn btn-primary btn-sm float-end" href="{{ route('party.create')}}">Create Party</a>
        </div>
        <div class="card-body table-responsive">
            @if (count($parties) > 0)
                <table id="datatable" class="table table-bordered table-striped align-middle">
                    <thead class="">
                        <tr class="text-center">
                            <th scope="col" class="small-text">No</th>
                            <th scope="col" class="small-text">Type</th>
                            <th scope="col" class="small-text">Party Name</th>
                            <th scope="col" class="small-text">Address</th>
                            <th scope="col" class="small-text">State</th>
                            <th scope="col" class="small-text">GST</th>
                            <!--<th scope="col" class="small-text">Email</th>
                            <th scope="col" class="small-text">Number</th> -->
                            <th scope="col" class="small-text"><i class="fa-solid fa-circle-info"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($parties as $party)
                            <tr class="text-start">
                                <td class="small-text">{{ $loop->iteration }}</td>
                                <td class="small-text">{{ ucwords($party->type ?? '-') }}</td>
                                <td class="small-text">{{ ucwords($party->name) }}</td>
                                <td class="small-text" data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($party->address) }}" style="word-wrap: break-word;">{{ Str::limit(ucwords($party->address), 50, '...') }}</td>
                                <td class="small-text">{{ strtoupper($party->state) }}</td>
                                <td class="small-text">{{ strtoupper($party->gst) }}</td>
                                <td class="small-text"><a class="dropdown-item" href="{{ route('primary_tmt_order.create', $party->id) }}"><i class="fa-solid fa-arrow-right"></i></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center">
                    <h4>No Record Found</h4>
                    <small><a href="{{ route('party.create') }}">Let's add First Party</a></small>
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
<script>
    setTimeout(function() {
        document.getElementById("alert-message").style.display = "none";
        document.getElementById("alert-errors").style.display = "none";
    }, 1200);
</script>


@endsection
