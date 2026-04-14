@extends('layouts.master')

@section('content')

<div class="container-fluid px-4">
    <h2 class="mt-4">Create Party</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Sika Product/Create</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Create Sika Product
        </div>
        <div class="card-body">
            <form action="{{ route('sikap.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="name" type="text" name="name" placeholder="Enter Product Name" value="{{ old('name') }}"/>
                            <label for="name">Product Name</label>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="packing" type="text" name="packing" placeholder="Enter Packing" value="{{ old('packing') }}"/>
                            <label for="packing">Packing</label>
                            @error('packing')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="group" type="text" name="group" placeholder="Enter Group" value="{{ old('group') }}"/>
                            <label for="group">Group</label>
                            @error('group')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4 pt-2">
                        <div class="form-floating">
                            <input class="form-control" id="subgroup" type="text" name="subgroup" placeholder="Enter Subgroup" value="{{ old('subgroup') }}"/>
                            <label for="subgroup">Subgroup</label>
                            @error('subgroup')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <button type="submit" class="btn btn-primary">Add Party</button>
                    </div>
                    <div class="d-grid col-md-6 mt-2 mb-0">
                        <a href="{{ route('sikap.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
