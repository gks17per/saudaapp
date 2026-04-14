@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Sale Book</h4>
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item active">Dashboard / Salebook</li>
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
        <!--Select the division -->
        <div class="card mb-4">
            <div class="card-body pt-2 pb-1">
                <div class="text-center pt-3">
                    <h5 class="fw-bold">Select the Division</h5>
                </div>
                <hr>
                <!--Primary & Secoundary -->
                <div class="pt-2 pb-3">
                    <div class="row me-0 ms-0">
                        <div class="col-md-6 col-12">
                            <div class="card p-3 mt-3">
                                <span class="fw-bold">Primary Sauda Book<span>
                                        <hr>
                                        <div class="row me-0">
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('primary_tmt.index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Primary </a>
                                            </div>
                                        </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="card p-3 mt-3">
                                <span class="fw-bold ">Secoundary Sauda Book<span>
                                        <hr>
                                        <div class="row me-0">
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.gk_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">GK</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.rungta_index') }}"
                                                    class="w-100  btn btn-outline-dark ms-2 me-2 mt-2">Rungta</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.smc_index') }}"
                                                    class="w-100  btn btn-outline-dark ms-2 me-2 mt-2">Smc</a>
                                            </div>
                                        </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="card p-3 mt-3">
                                <span class="fw-bold">Local Sauda Book<span>
                                        <hr>
                                        <div class="row me-0">
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.raipur_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Raipur</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.raigarh_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Raigarh</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.lodha_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Lodha</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.other_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Other</a>
                                            </div>
                                            <div class="col-md-3 col-12 ps-1 pe-1">
                                                <a href="{{ route('salebook.gyanesh_index') }}"
                                                    class="w-100  btn btn-outline-dark ms-2 me-2 mt-2">GE</a>
                                            </div>
                                        </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class=" card p-3 mt-3 mb-3">
                                <span class="fw-bold">Other Sauda Book<span>
                                        <hr>
                                        <div class="row me-0">
                                            <div class="col-md-3 col-12  ps-1 pe-1">
                                                <a href="{{ route('salebook.group_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">BW/Nail</a>
                                            </div>
                                            <div class="col-md-4 col-12  ps-1 pe-1">
                                                <a href="{{ route('salebook.psheet_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Profile Sheets</a>
                                            </div>
                                            <div class="col-md-4 col-12  ps-1 pe-1">
                                                <a href="{{ route('salebook.ntcement_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Non-Trade Cement</a>
                                            </div>
                                            <div class="col-md-3 col-12  ps-1 pe-1">
                                                <a href="{{ route('salebook.putty_index') }}"
                                                    class="w-100 btn btn-outline-dark ms-2 me-2 mt-2">Putty</a>
                                            </div>
                                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
