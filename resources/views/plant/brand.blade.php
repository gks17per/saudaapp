<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-8">
                <h4 class="mt-4">Brands</h4>
                <p class="text-secondary">Manage Brands </p>
            </div>
            <div class="col-4 mx-auto" style="margin: auto;">
                <button type="button" class="me-2 btn btn-outline-dark btn-sm float-end" data-bs-toggle="modal" data-bs-target="#createPlantModal">
                    Add Brand
                </button>
            </div>
        </div>
        <div class="col-12 col-md-12">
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
        <div class="border-top m-4">
            @if (count($brands) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle shadow-sm">
                        <thead class="table-light border-bottom">
                            <tr class="text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                <th scope="col" class="ps-3" style="width: 5%">#</th>
                                <th scope="col" style="width: 30%">Plant</th>
                                <th scope="col" style="width: 30%">Brand Name</th>
                                <th scope="col" class="text-center" style="width: 20%">Status</th>
                                <th scope="col" class="text-end pe-3" style="width: 15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($brands as $brand)
                                <tr class="{{ $brand->status == 0 ? 'opacity-75 bg-light' : '' }}">
                                    <td class="ps-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fa-solid fa-industry text-muted me-2" style="font-size: 0.8rem;"></i>
                                            <span class="fw-semibold text-dark">{{ ucwords($brand->plant->plant_name) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-dark">{{ ucwords($brand->name) }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($brand->status == 1)
                                            <span class="badge rounded-pill border border-success text-success fw-normal px-3" style="font-size: 0.7rem;">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge rounded-pill border border-danger text-danger fw-normal px-3" style="font-size: 0.7rem;">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('plant.edit_brand', $brand->id) }}"
                                        class="btn btn-sm btn-outline-warning rounded-circle shadow-sm"
                                        title="Edit Brand"
                                        style="width: 30px; height: 30px; padding: 0; line-height: 30px;">
                                            <i class="fas fa-edit fa-xs"></i>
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
                </div>
            @endif
        </div>
    </div>

    <!-- Create Brand Modal -->
    <div class="modal fade" id="createPlantModal" tabindex="-1" aria-labelledby="createPlantModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="createPlantModalLabel">
                        <i class="fa-solid fa-tag me-2 text-primary"></i>Add New Brand
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" action="{{ route('brand.store') }}">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name"
                                placeholder="e.g. UltraTech" required
                                value="{{ old('name') }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"
                                    placeholder="Brief details about the brand..."></textarea>
                        </div>

                        <input type="hidden" name="plant_id" value="{{ $plant_id }}">

                        <div class="form-text text-muted mt-3" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Required fields are marked with an asterisk (<span class="text-danger">*</span>)
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-link text-decoration-none text-muted" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            Confirm & Add Brand
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Initialize Tooltips
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));

            // 2. Smooth Alert Auto-Dismiss
            // We use Bootstrap's 'fade' class logic for a professional exit
            const autoDismissAlerts = ['alert-message', 'alert-errors'];

            autoDismissAlerts.forEach(id => {
                const alertEl = document.getElementById(id);
                if (alertEl) {
                    setTimeout(() => {
                        // Add the 'fade' effect if not already there
                        alertEl.classList.add('fade');

                        // Use a Bootstrap instance to close it properly
                        const bsAlert = new bootstrap.Alert(alertEl);
                        bsAlert.close();
                    }, 3000); // Increased to 3s: 1.2s is often too fast for users to read
                }
            });
        });
    </script>

@endsection
