<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="row align-items-center  mt-4 mb-5">
            <div class="col-md-8">
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-industry me-2 text-primary"></i>Vendor Management
                </h4>
                <p class="text-secondary mb-0">Configure and oversee your manufacturing plants and suppliers</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createPlantModal">
                    <i class="fa-solid fa-plus me-1"></i> Create Vendor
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
        <div class="border-top m-4 ">
                @if (count($plants) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle shadow-sm">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                    <th scope="col" class="ps-3" style="width: 5%">#</th>
                                    <th scope="col" style="width: 20%">Plant Details</th>
                                    <th scope="col" style="width: 30%">Brands</th>
                                    <th scope="col" style="width: 15%">Location</th>
                                    <th scope="col" style="width: 15%">Status</th>
                                    <th scope="col" class="text-center" style="width: 5%"><i class="fa-solid fa-ellipsis-vertical"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($plants as $plant)
                                    <tr class="{{ $plant->status == 0 ? 'opacity-75 bg-light' : '' }}">
                                        <td class="ps-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="small fw-bold text-dark" data-bs-toggle="tooltip" title="{{ $plant->description }}">
                                                    {{ ucwords($plant->plant_name) }}
                                                </span>
                                                <small class="text-muted" style="font-size: 0.7rem;">ID: #{{ $plant->id }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($plant->brands as $brand)
                                                    <span class="badge rounded-pill border border-dark text-dark fw-normal"
                                                        style="font-size: 0.8rem; padding: 0.35em 0.65em;">
                                                        {{ ucwords($brand->name) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <i class="fa-solid fa-location-dot fa-xs text-muted me-1"></i>
                                                {{ ucwords($plant->city) }}, {{ ucwords($plant->state) }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($plant->status == 1)
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success px-3">Active</span>
                                            @else
                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger px-3">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border shadow-sm rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px;">
                                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                    <li><h6 class="dropdown-header">Actions</h6></li>
                                                    <li><a class="dropdown-item" href="{{ route('purchase.create', $plant->id) }}"><i class="fas fa-plus-circle me-2 text-primary"></i>New Order</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('plant.brands', $plant->id) }}"><i class="fas fa-eye me-2 text-info"></i>View Brands</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('plant.edit', $plant->id) }}"><i class="fas fa-edit me-2 text-warning"></i>Edit Plant</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('toggle-status-{{ $plant->id }}').submit();">
                                                            @if($plant->status == 1)
                                                                <i class="fas fa-lock me-2 text-danger"></i>Deactivate
                                                            @else
                                                                <i class="fas fa-unlock me-2 text-success"></i>Activate
                                                            @endif
                                                        </a>
                                                    </li>
                                                </ul>
                                                <form id="toggle-status-{{ $plant->id }}" action="{{ route('plant.toggle-status', $plant->id) }}" method="POST" class="d-none">
                                                    @csrf @method('PUT')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                        <small>
                            <a class="text-primary" role="button" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#createPlantModal">
                                Let's add First Vendor
                            </a>
                        </small>
                    </div>
                @endif
        </div>
    </div>

    <!-- Create Vendor Modal -->
    <div class="modal fade" id="createPlantModal" tabindex="-1" aria-labelledby="createPlantModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="createPlantModalLabel">
                        <i class="fa-solid fa-industry me-2 text-primary"></i>Create New Vendor
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" action="{{ route('plant.store') }}">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label for="plant_name" class="form-label fw-semibold">Vendor Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('plant_name') is-invalid @enderror"
                                    id="plant_name" name="plant_name" value="{{ old('plant_name') }}"
                                    placeholder="e.g. Xyz Trades/Plant" required>
                                @error('plant_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <input type="text" class="form-control" id="description" name="description"
                                    placeholder="Short tag line">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="city" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror"
                                    id="city" name="city" required>
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror"
                                    id="state" name="state" placeholder="e.g. CG" required>
                                <div class="form-text mt-1" style="font-size: 0.75rem;">
                                    Use abbreviations (Ex. Chhattisgarh &rarr; <strong>CG</strong>)
                                </div>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="mb-2" id="brand-inputs">
                            <label for="brand" class="form-label fw-semibold">Add Brands</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-tag text-muted"></i></span>
                                <input type="text" class="form-control" id="brand" name="brand[]" placeholder="Enter brand name">
                                <button class="btn btn-outline-primary" type="button" id="add-brand-btn">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-link text-decoration-none text-muted" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            Create Plant
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <script>
    $(document).ready(function() {
        // 1. Initialize Tooltips (Bootstrap)
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // 2. Auto-hide Alerts after 1.2 seconds
        setTimeout(function() {
            $('#alert-message, #alert-errors').fadeOut('slow');
            // Note: Changed to jQuery fadeOut for a smoother UI
        }, 1200);

        // 3. Dynamic Brand Inputs
        let brandInputCount = 1;

        $('#add-brand-btn').click(function() {
            brandInputCount++;
            let newInput = `
                <div class="input-group mt-2 animate__animated animate__fadeIn">
                    <span class="input-group-text bg-light text-muted">
                        <i class="fa-solid fa-tag"></i>
                    </span>
                    <input type="text"
                        class="form-control"
                        id="brand-${brandInputCount}"
                        name="brand[]"
                        placeholder="Enter another brand"
                        required>
                    <button class="btn btn-outline-danger remove-brand-btn"
                            type="button"
                            title="Remove Brand">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            `;
            $('#brand-inputs').append(newInput);
        });

        // Handle removal of dynamic rows
        $(document).on('click', '.remove-brand-btn', function() {
            // Optional: Add a quick fadeOut before removing for a smoother UI
            $(this).closest('.input-group').fadeOut(200, function() {
                $(this).remove();
            });
        });

        // 4. Table Row Collapse Logic
        $('tr[data-toggle="collapse"]').find('td:nth-child(3)').on('click', function() {
            var $this = $(this);
            var $target = $($this.parent().data('target'));
            var $caret = $this.find('th').find('.toggle-caret');

            $target.collapse('toggle');
            $caret.toggleClass('fa-caret-down fa-caret-right');
        });

        // 5. Toggle All (Expand/Collapse)
        $('#toggle-all').click(function() {
            var $this = $(this);
            var $targets = $('tr[data-toggle="collapse"]');

            if ($this.text() === 'Expand All') {
                $targets.each(function() {
                    var $target = $($(this).data('target'));
                    $target.collapse('show');
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-down').removeClass('fa-caret-right');
                });
                $this.text('Collapse All');
            } else {
                $targets.each(function() {
                    var $target = $($(this).data('target'));
                    $target.collapse('hide');
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-right').removeClass('fa-caret-down');
                });
                $this.text('Expand All');
            }
        });
    });
</script>

@endsection
