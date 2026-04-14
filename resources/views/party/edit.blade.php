@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-user-pen me-2 text-primary"></i>Edit Party Details
                </h4>
                <p class="text-muted mb-0">Update configuration for <strong>{{ $parties->name }}</strong></p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('party.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('party.update', $parties->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Party Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name', $parties->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between">
                                <label for="gst" class="form-label fw-semibold">GST Number <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-link p-0 text-decoration-none small" id="generate-gst" style="font-size: 0.75rem;">
                                    Change Randomly
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-receipt text-muted"></i></span>
                                <input type="text" class="form-control @error('gst') is-invalid @enderror"
                                    id="gst" name="gst" value="{{ old('gst', $parties->gst) }}" required>
                            </div>
                            @error('gst')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-location-dot text-muted"></i></span>
                                <input type="text" class="form-control @error('address') is-invalid @enderror"
                                    id="address" name="address" value="{{ old('address', $parties->address) }}" required>
                            </div>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                            <select name="state" class="form-select @error('state') is-invalid @enderror" id="state" required>
                                <option value="" disabled>Select State</option>
                                @foreach(config('formdata.indian_states') as $key => $state)
                                    <option value="{{ $key }}" {{ old('state', $parties->state) == $key ? 'selected' : '' }}>
                                        {{ ucwords($state) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold">Party Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="" disabled>Select Type</option>
                                @foreach(['project', 'dealer', 'ihb', 'influencer'] as $type)
                                    <option value="{{ $type }}" {{ old('type', $parties->type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="d-flex justify-content-start gap-2">
                        <button type="submit" class="btn btn-primary px-5 shadow-sm">
                            <i class="fa-solid fa-check-double me-2"></i>Update Party
                        </button>
                        <a href="{{ route('party.index') }}" class="btn btn-light px-4 border">Cancel Changes</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // GST Generator Logic
            $('#generate-gst').click(function() {
                var gstInput = $('#gst');
                var randomGst = Math.floor(100000000000000 + Math.random() * 900000000000000);
                gstInput.val(randomGst);

                $(this).text('Updated!').addClass('text-success');
                setTimeout(() => {
                    $(this).text('Change Randomly').removeClass('text-success');
                }, 1500);
            });
        });
    </script>
@endsection
