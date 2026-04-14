@extends('layouts.master')

@section('content')

<div class="container-fluid px-4">
    <h2 class="mt-4">Edit Plant</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Plant/Edit</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Edit Plant
        </div>
        <div class="card-body">
            <form action="{{ route('plant.update', $plant->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="plant_name" type="text" name="plant_name" placeholder="Enter Plant Name" value="{{ $plant->plant_name }}"/>
                            <label for="plant_name">Plant Name</label>
                            @error('plant_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="city" type="text" name="city" placeholder="Enter City" value="{{ $plant->city }}"/>
                            <label for="city">City</label>
                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="state" type="text" name="state" placeholder="Enter State" value="{{ $plant->state }}"/>
                            <label for="state">State</label>
                            @error('state')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12 pt-2">
                        <div class="form-floating">
                            <textarea class="form-control" id="description" name="description" placeholder="Enter Description">{{ $plant->description }}</textarea>
                            <label for="description">Description</label>
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <button type="submit" class="btn btn-primary">Update Plant</button>
                    </div>
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <a href="{{ route('plant.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
