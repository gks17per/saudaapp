<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <h2 class="mt-4">Plants</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard/Plants ({{ $plants->count() }})</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Plants
                <button type="button" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#createPlantModal">
                    Create Plant
                </button>
            </div>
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
            <div class="card-body table-responsive">
                @if (count($plants) > 0)
                <table id="datatable" class="table table-bordered table-striped align-middle text-center">
                    <thead class="text-center">
                        <tr>
                            <th scope="col" class="small-text text-center">No</th>
                            <th scope="col" class="small-text text-center">Plant Name</th>
                            <th scope="col" class="small-text text-center">City</th>
                            <th scope="col" class="small-text text-center">State</th>
                            <th scope="col" class="small-text text-center">Status</th>
                            <th scope="col" class="small-text text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($plants as $plant)
                            <tr>
                                <td class="small-text text-center">{{ $loop->iteration }}</td>
                                <td class="small-text text-start">
                                    <span data-bs-toggle="tooltip" data-bs-placement="right" title="{{ ucwords($plant->description) }}">
                                        {{ ucwords($plant->plant_name) }}
                                    </span>
                                </td>
                                <td class="small-text">{{ ucwords($plant->city) }}</td>
                                <td class="small-text">{{ strtoupper($plant->state) }}</td>
                                <td class="small-text">
                                    @if($plant->status == 1)
                                        <span class="badge text-bg-success" style="padding: 5px 12px 6px 12px;" >Active</span>
                                    @else
                                        <span class="badge text-bg-danger" style="padding: 5px 12px 6px 12px;">Deactive</span>
                                    @endif
                                </td>
                                <td class="small-text">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                            <i class="fa-solid fa-gear fa-xs"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{ route('plant.edit', $plant->id) }}" title="Edit Plant">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a class="dropdown-item" href="#" title="{{ $plant->status == 1 ? 'Deactivate' : 'Activate' }} Plant" onclick="event.preventDefault(); document.getElementById('toggle-status-form-{{ $plant->id }}').submit();">
                                                <i class="fas {{ $plant->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                <span style="{{ $plant->status == 1 ? 'color:red' : 'color:green' }}">{{ $plant->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                            </a>
                                            <form id="toggle-status-form-{{ $plant->id }}" action="{{ route('plant.toggle-status', $plant->id) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('PUT')
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                        <small><a class="text-primary" role="button" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#createPlantModal">Let's add First Plant</a>
                    </small>
                </div>
            @endif
        </div>
    </div>

<!-- Create Plant Modal -->
<div class="modal fade" id="createPlantModal" tabindex="-1" aria-labelledby="createPlantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPlantModalLabel">Create Plant</h5><br>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('plant.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="plant_name" class="form-label">Plant Name*</label>
                        <input type="text" class="form-control" id="plant_name" name="plant_name" required>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-4">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>
                        <div class="col-4">
                            <label for="city" class="form-label">City*</label>
                            <input type="text" class="form-control" id="city" name="city" required>
                        </div>
                        <div class="col-4">
                            <label for="state" class="form-label">State*</label><small id="emailHelp" class="form-text text-muted" style="font-size: 10px;"> (Ex. Chhattisgarh -> CG)</small>
                            <input type="text" class="form-control" id="state" name="state" required>
                        </div>
                    </div>
                    <div class="mb-3" id="brand-inputs">
                        <label for="brand" class="form-label">Add Brands</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="brand" name="brand[]" required>
                            <button class="btn btn-outline-secondary" type="button" id="add-brand-btn"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    <small id="emailHelp" class="form-text text-muted" style="font-size: 10px;">Required fields are marked with an asterisk (*) </small>
                </div>
                <div class="modal-footer flex">
                    <button type="submit" class="btn btn-primary flex-grow-1">Create Plant</button>
                    <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>

    <script>
        setTimeout(function() {
            document.getElementById("alert-message").style.display = "none";
            document.getElementById("alert-errors").style.display = "none";
        }, 1200);
    </script>

    <script>
        $(document).ready(function() {
            let brandInputCount = 1;
            $('#add-brand-btn').click(function() {
                brandInputCount++;
                let newInput = `
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="brand-${brandInputCount}" name="brand[]" required>
                        <button class="btn btn-outline-secondary remove-brand-btn" type="button"><i class="fa-solid fa-minus"></i></button>
                    </div>
                `;
                $('#brand-inputs').append(newInput);
            });

            $(document).on('click', '.remove-brand-btn', function() {
                $(this).closest('.input-group').remove();
            });
        });
    </script>

@endsection
