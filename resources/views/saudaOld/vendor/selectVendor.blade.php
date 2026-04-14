<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Select Vendor</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Select Vendor ({{ $plants->count() }})</li>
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
                Vendor's
            </div>
            <div class="card-body table-responsive">
                @if (count($plants) > 0)
                    <table id="" class="table table-bordered table-striped align-middle text-center"
                        style="font-size: 0.85rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="width: 5%">No</th>
                                <th scope="col" class="small-text text-center" style="width: 20%">Plant Name</th>
                                <th scope="col" class="small-text text-center" style="width: 25%">Brands</th>
                                <th scope="col" class="small-text text-center" style="width: 15%">Location</th>
                                <th scope="col" class="small-text text-center" style="width: 15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plants as $plant)
                                <tr data-toggle="collapse" data-target="#child-{{ $plant->id }}" aria-expanded="false"
                                    aria-controls="{{ $plant->plant_name }}">
                                    <th scope="row">
                                        <!--<i class="fas fa-caret-right toggle-caret" aria-hidden="true"></i>-->
                                        {{ $loop->iteration }}
                                    </th>
                                    <td class="text-start">
                                        <span data-bs-toggle="tooltip" data-bs-placement="right"
                                            title="{{ ucwords($plant->description) }}">
                                            {{ ucwords($plant->plant_name) }} ({{ ucwords($plant->id) }})
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        @foreach ($plant->brands as $brand)
                                            {{ ucwords($brand->name) }}@if (!$loop->last)
                                                ,
                                            @endif
                                        @endforeach
                                    </td>
                                    <td class="text-start">{{ ucwords($plant->city) }} ({{ ucwords($plant->state) }})</td>
                                    <td class="text-center">
                                        <a class="dropdown-item" href="{{ route('vendorOrder.create', $plant->id) }}"><i
                                                class="fa-solid fa-share"></i> </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                        <small><a class="text-primary" role="button" style="cursor: pointer;" data-bs-toggle="modal"
                                data-bs-target="#createPlantModal">Let's add First Plant</a>
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @endsection
