@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-users me-2 text-primary"></i>Create Party
                </h4>
                <p class="text-muted mb-0">Register a new vendor or customer party to the system</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('party.index') }}" class="btn btn-sm btn-outline-secondary shadow-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="{{ route('party.store') }}" method="POST">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Party Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name') }}"
                                placeholder="Enter party or company name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between">
                                <label for="gst" class="form-label fw-semibold">GST Number <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-link p-0 text-decoration-none small" id="generate-gst" style="font-size: 0.75rem;">
                                    Generate Random
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa-solid fa-receipt text-muted"></i></span>
                                <input type="text" class="form-control @error('gst') is-invalid @enderror"
                                    id="gst" name="gst" value="{{ old('gst') }}"
                                    placeholder="Enter 15-digit GSTIN" required>
                            </div>
                            @error('gst')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="address" class="form-label fw-semibold">Office Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror"
                                id="address" name="address" value="{{ old('address') }}"
                                placeholder="Plot No, Street, Area..." required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label fw-semibold">State <span class="text-danger">*</span></label>
                            <select name="state" class="form-select @error('state') is-invalid @enderror" id="state" required>
                                <option value="" selected disabled>Choose State...</option>
                                @foreach(config('formdata.indian_states') as $key => $state)
                                    <option value="{{ $key }}" {{ old('state') == $key ? 'selected' : '' }}>{{ $state }}</option>
                                @endforeach
                            </select>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="type" class="form-label fw-semibold">Party Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="" selected disabled>Select Category...</option>
                                @foreach(['Project', 'Dealer', 'IHB', 'Influencer'] as $type)
                                    <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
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
                            <i class="fa-solid fa-plus me-2"></i>Add Party
                        </button>
                        <a href="{{ route('party.index') }}" class="btn btn-light px-4 border">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Random GST Generator Logic
            $('#generate-gst').click(function() {
                var gstInput = $('#gst');
                var randomGst = Math.floor(100000000000000 + Math.random() * 900000000000000);
                gstInput.val(randomGst).addClass('is-valid');

                // Visual feedback for generation
                $(this).text('Generated!').addClass('text-success');
                setTimeout(() => {
                    $(this).text('Generate Random').removeClass('text-success');
                }, 2000);
            });
        });
    </script>
@endsection
