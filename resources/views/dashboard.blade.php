@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    <hr class="solid pb-3">
    <div class="row">
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $partyCount }}</h4>
                    <small>Total Party</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $plantCount }}</h4>
                    <small>Total Plant</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $sikadoCount }}</h4>
                    <small>Total Sika DO</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $localtmtdoCount }}</h4>
                    <small>Total TMT DO</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $saleCount }}</h4>
                    <small>Total Sale</small>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-6">
            <div class="card border border-secondary mb-4">
                <div class="card-body">
                    <h4 class="fw-normal mb-0">{{ $purchaseCount }}</h4>
                    <small>Total Purchase</small>
                </div>
            </div>
        </div>
    </div>

    @include('links_files.usefull_link')
</div>
@endsection
