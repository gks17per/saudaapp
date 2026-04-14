@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-industry me-2 text-primary"></i>Edit Plant Details
                </h4>
                <p class="text-muted mb-0">Modify configuration for <strong>{{ $plant->plant_name }}</strong></p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('plant.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('plant.update', $plant->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="plant_name" class="form-label fw-semibold">Plant Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('plant_name') is-invalid @enderror"
                                id="plant_name" name="plant_name"
                                value="{{ old('plant_name', $plant->plant_name) }}" required>
                            @error('plant_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror"
                                id="description" name="description"
                                value="{{ old('description', $plant->description) }}"
                                placeholder="Short location or purpose tag">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-city text-muted"></i></span>
                                <input type="text" class="form-control @error('city') is-invalid @enderror"
                                    id="city" name="city"
                                    value="{{ old('city', $plant->city) }}" required>
                            </div>
                            @error('city')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('state') is-invalid @enderror"
                                id="state" name="state"
                                value="{{ old('state', $plant->state) }}"
                                placeholder="e.g. CG" required>
                            <div class="form-text" style="font-size: 0.7rem;">Use 2-letter abbreviation.</div>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-flex justify-content gap-2">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">
                            <i class="fa-solid fa-check-double me-2"></i>Save Changes
                        </button>
                        <a href="{{ route('plant.index') }}" class="btn btn-light px-4 border">Cancel Changes</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
