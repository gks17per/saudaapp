@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Division & Brand Report</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Division & Brand Qty Left Report</li>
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
        <div class="btn mb-3 mt-0">
            @php
                $divisions = [
                    'Raipur', 'Raigarh', 'Lodha', 'Other', 'Gyanesh', 'GK', 'Bw/Nails', 'Profile Sheet', 'NT Cement'
                ];
            @endphp

            @foreach ($divisions as $key => $name)
                @php
                    // Alternate colors: even index = primary, odd index = info
                    $color = ($key % 2) === 0 ? 'primary' : 'info';

                    // Determine button classes for active/inactive buttons
                    if ($divisionName === strtolower($name)) {
                        $btnClass = "btn btn-$color btn-sm";
                    } else {
                        $btnClass = "btn btn-outline-$color btn-sm";
                        // Add text-dark class on outline-info buttons for visibility
                        if ($color === 'info') {
                            $btnClass .= ' text-dark';
                        }
                    }
                @endphp

                <a href="{{ route('billing.brand_report', ['division' => strtolower($name)]) }}"
                type="button"
                class="{{ $btnClass }}">
                    {{ $name }}
                </a>
            @endforeach
            <a href="{{ route('billing.pending') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
        <div class="row">
            <!-- Division Report -->
            <!--<div class="col-md-6"> -->
            <div class="col-md-{{ !empty($divisionName) ? 6 : 12 }}">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-table me-1"></i>
                            Division Left Qty Report
                    </div>

                    <!--<div class="card-body">-->
                        <div class="table-responsive-md table-responsive-lg">
                            <table class="table table-bordered table-striped align-middle text-center mb-0" style="font-size: 0.8rem;">
                                <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                    <tr>
                                        <th >Division</th>
                                        <th >Diff</th>
                                        <th >Purchase Left</th>
                                        <th >Sale Left</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($division_results as $dresult)
                                        <tr>
                                            <!--<td class="text-start">{{ ucwords($dresult->division) }}</td>-->
                                            @php
                                                $divisions = [
                                                    0 => 'Raipur',
                                                    1 => 'Raigarh',
                                                    2 => 'Lodha',
                                                    3 => 'Other',
                                                    4 => 'Ge',
                                                    5 => 'GK',
                                                    6 => 'Bw/Nails',
                                                    7 => 'Profile Sheet',
                                                    8 => 'NT Cement',
                                                ];
                                            @endphp

                                            <td class="text-start">
                                                {{ $divisions[$dresult->division] ?? '-' }}
                                            </td>
                                            <td class="text-center {{ number_format($dresult->purchase_left - $dresult->sale_left, 2) < 10 ? 'text-danger' : '' }}">
                                                {{ number_format($dresult->purchase_left - $dresult->sale_left, 2) }}
                                            </td>
                                            <td class="text-center {{ number_format($dresult->purchase_left, 2) < 10 ? 'text-danger' : '' }}">
                                                {{ number_format($dresult->purchase_left, 2) }}
                                            </td>
                                            <td class="text-center {{ number_format($dresult->sale_left, 2) < 10 ? 'text-danger' : '' }}">
                                                {{ number_format($dresult->sale_left, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    <!--</div> -->
                </div>
                @include('links_files.usefull_link')
            </div>


            @if(!empty($divisionName))
                <!-- Purchase Report -->
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header bg-info text-secoundary">
                            <i class="fas fa-table me-1" ></i>
                            Brand Left Qty Report for <span style="font-weight: 600;">{{ strtoupper($divisionName) }} Division</span>
                        </div>

                        @if(!empty($results))
                            <div class="table-responsive-md table-responsive-lg">
                                <table class="table table-bordered table-striped align-middle text-center mb-0" style="font-size: 0.8rem;">
                                    <thead class="text-center bg-info text-secoundary" style="font-size: 0.9rem;">
                                        <tr>
                                            <th >Brand Name</th>
                                            <th >Diff</th>
                                            <th >Purchase Left</th>
                                            <th >Sale Left</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($results as $result)
                                            <tr>
                                                <td class="text-start">{{ ucwords($result->brand_name) }}</td>
                                                <td class="text-center {{ number_format($result->purchase_left - $result->sale_left, 2) < 10 ? 'text-danger' : '' }}" {{ number_format($result->purchase_left - $result->sale_left, 2) < 0 ? 'style=font-weight:600;' : '' }}>
                                                    {{ number_format($result->purchase_left - $result->sale_left, 2) }}
                                                </td>
                                                <td class="text-center {{ number_format($result->purchase_left, 2) < 10 ? 'text-danger' : '' }}">
                                                    {{ number_format($result->purchase_left, 2) }}
                                                </td>
                                                <td class="text-center {{ number_format($result->sale_left, 2) < 10 ? 'text-danger' : '' }}">
                                                    {{ number_format($result->sale_left, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="m-3 text-center">No data available for this division.</div>
                        @endif
                    </div>
                </div>
            @endif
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

    </div>


    <script>
        setTimeout(function() {
            document.getElementById("alert-message").style.display = "none";
            document.getElementById("alert-errors").style.display = "none";
        }, 1200);
    </script>

@endsection
