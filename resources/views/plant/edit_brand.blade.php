@extends('layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Brand
            </h4>
            <p class="text-muted mb-0">Update the details for <strong>{{ $brand->name }}</strong></p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('plant.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('plant_brand.update_brand', $brand->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name"
                               value="{{ old('name', $brand->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="plant_id" class="form-label fw-semibold">Associated Plant <span class="text-danger">*</span></label>
                        <select class="form-select @error('plant_id') is-invalid @enderror" id="plant_id" name="plant_id" required>
                            @foreach($plants as $id => $plant_name)
                                <option value="{{ $id }}" {{ $brand->plant_id == $id ? 'selected' : '' }}>
                                    {{ ucwords($plant_name) }}
                                </option>
                            @endforeach
                        </select>
                        @error('plant_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <input type="text" class="form-control @error('description') is-invalid @enderror"
                               id="description" name="description"
                               value="{{ old('description', $brand->description) }}"
                               placeholder="Enter brief brand description">
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="1" {{ $brand->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $brand->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4 text-muted opacity-25">

                <div class="d-flex justify-content gap-2">
                    <button type="submit" class="btn btn-primary px-5 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Update Brand
                    </button>
                    <a href="{{ route('plant.index') }}" class="btn btn-light px-4 border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
