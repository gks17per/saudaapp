@extends('layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mt-4 mb-5">
        <div class="col-md-7">
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-address-book me-2 text-primary"></i>Parties
            </h4>
            <p class="text-muted mb-0">Manage your directory of {{ $parties->count() }} registered parties</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a class="btn btn-primary shadow-sm" href="{{ route('party.create') }}">
                <i class="fa-solid fa-plus me-1"></i> Create New Party
            </a>
        </div>
    </div>

    @if (session('success') || session('message') || $errors->any())
        <div class="row" id="alert-container">
            <div class="col-12">
                @if (session('success') || session('message'))
                    <div class="alert alert-{{ session('type') ?? 'success' }} border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('message') ?? session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        <strong>Whoops!</strong> There were some problems.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="border-top m-4 ">
        @if (count($parties) > 0)
            <div class="table-responsive">
                <table id="datatable" class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase fw-bold" width="50">No</th>
                            <th class="py-3 small text-uppercase fw-bold">Type</th>
                            <th class="py-3 small text-uppercase fw-bold">Party Name</th>
                            <th class="py-3 small text-uppercase fw-bold">Location</th>
                            <th class="py-3 small text-uppercase fw-bold">GST Number</th>
                            <th class="pe-4 py-3 text-center small text-uppercase fw-bold" width="100">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($parties as $party)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                            <td>
                                @php
                                    $typeColor = match(strtolower($party->type)) {
                                        'dealer' => 'bg-info text-dark',
                                        'project' => 'bg-primary text-dark',
                                        'influencer' => 'bg-purple', // Custom color or bg-secondary
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $typeColor }} bg-opacity-10 fw-normal border">
                                    {{ ucwords($party->type ?? '-') }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold small text-dark">{{ ucwords($party->name) }}</div>
                            </td>
                            <td>
                                <div class="small text-dark">
                                    {{ ucwords($party->address) }}
                                </div>
                            </td>
                            <td>
                                <code class="text-primary fw-bold">{{ strtoupper($party->gst) }}</code>
                            </td>
                            <td class="pe-4 text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border shadow-sm rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px;">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('party.edit', $party->id) }}">
                                                <i class="fas fa-edit me-2 text-warning"></i> Edit Party
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('salebook.create', $party->id) }}">
                                                <i class="fas fa-plus-circle me-2 text-success"></i> Create Order
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-25" alt="No data">
                <h5 class="text-muted">No Parties Found</h5>
                <p class="small text-muted mb-4">Start by adding your first customer or vendor party.</p>
                <a href="{{ route('party.create') }}" class="btn btn-primary btn-sm px-4">Add First Party</a>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Auto-hide Alerts after 3 seconds
        setTimeout(function() {
            let alertContainer = document.getElementById("alert-container");
            if(alertContainer) {
                alertContainer.style.transition = "opacity 0.5s ease";
                alertContainer.style.opacity = "0";
                setTimeout(() => alertContainer.remove(), 500);
            }
        }, 3000);
    });
</script>

<style>
    .bg-purple { background-color: #6f42c1 !important; }
    .table thead th { font-size: 0.75rem; letter-spacing: 0.05em; }
    .dropdown-item:active { background-color: #f8f9fa; color: #000; }
</style>
@endsection
