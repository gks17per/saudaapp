<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Brand Report</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Brand Report</li>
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
        <div class="btn-group m-3">
            <a href="{{ route('billing.brand_report', ['division' => 'raipur']) }}" class="btn btn-primary">Raipur</a>
            <a href="{{ route('billing.brand_report', ['division' => 'raigarh']) }}" class="btn btn-danger">Raigarh</a>
            <a href="{{ route('billing.brand_report', ['division' => 'lodha']) }}" class="btn btn-success">Lodha</a>

            <a href="{{ route('billing.pending') }}" class="btn btn-secondary ms-1">Back</a>

            <button type="button" class="btn btn-outline-primary">{{ collect($pur_results)->sum('purchase_left') }} - {{ collect($results)->sum('Sale_Left') }} = {{ collect($pur_results)->sum('purchase_left') - collect($results)->sum('Sale_Left') }}</button>
        </div>
        <div class="row">


            <!-- Purchase Report -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                            Purchase Report ({{ collect($pur_results)->sum('purchase_left') }})
                    </div>

                    <!--<div class="card-body">-->
                        <div class="table-responsive-md table-responsive-lg">
                            <table class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                                <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                    <tr>
                                        <th >Plant Name</th>
                                        <th >Brand Name</th>
                                        <th >Purchase Left</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pur_results as $presult)
                                        <tr>
                                            <td class="text-start">{{ $presult->plant_name }}</td>
                                            <td class="text-start">{{ $presult->brand_name }} ({{ $presult->brand_id }})</td>
                                            <td class="text-center {{ $presult->purchase_left < 0 ? 'text-danger' : '' }}">{{ $presult->purchase_left }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    <!--</div> -->
                </div>
            </div>

            <!-- Sales Report -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                            Sales Report ({{ collect($results)->sum('Sale_Left') }})
                    </div>

                    <!--<div class="card-body"> -->
                        <div class="table-responsive-md table-responsive-lg">
                            <table class="table table-bordered table-striped align-middle text-center" style="font-size: 0.8rem;">
                                <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                    <tr>
                                        <th >Plant Name</th>
                                        <th >Brand Name</th>
                                        <th >Sale Left</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
                                        <tr>
                                            <td class="text-start">{{ $result->plant_name }}</td>
                                            <td class="text-start">{{ $result->brand_name }} ({{ $result->brand_id }})</td>
                                            <td class="text-center {{ $result->Sale_Left < 0 ? 'text-danger' : '' }}">{{ $result->Sale_Left }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    <!--</div> -->
                </div>
            </div>
        </div>
            @include('links_files.usefull_link')
    </div>


    <script>
        setTimeout(function() {
            document.getElementById("alert-message").style.display = "none";
            document.getElementById("alert-errors").style.display = "none";
        }, 1200);
    </script>

@endsection
