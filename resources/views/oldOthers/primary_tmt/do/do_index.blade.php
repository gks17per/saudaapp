<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Primary TMT DO</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Primary TMT DO ({{ $dos->count() }})</li>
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
                Primary TMT DO
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($dos) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Billing Via</th>
                                    <th scope="col" class="small-text text-center" style="">Date</th>
                                    <th scope="col" class="small-text text-center" style="">DO No</th>
                                    <th scope="col" class="small-text text-center" style="">Buyer</th>
                                    <th scope="col" class="small-text text-center" style="">Consignee</th>
                                    <th scope="col" class="small-text text-center" style="">Total Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Vehicle Details</th>
                                    <th scope="col" class="small-text text-center" style="">Status</th>
                                    <th scope="col" class="small-text text-center" style="">User</th>
                                    <th scope="col" class="small-text text-center" style="">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dos as $do)
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>

                                        <td class="text-start">
                                            {{ ucwords($do->billing_via) }}
                                        </td>
                                        <td class="text-start">
                                            {{ \Carbon\Carbon::parse($do->order_date)->format('d M Y') }}
                                        </td>
                                        <td class="text-start">
                                            {{ ucwords($do->do_number) }}
                                        </td>
                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($do->party->name) }}">
                                                {{ strlen(ucwords($do->party->name)) > 20 ? substr(ucwords($do->party->name), 0, 20) . '...' : ucwords($do->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($do->consignee_name) }}">
                                                {{ strlen(ucwords($do->consignee_name)) > 20 ? substr(ucwords($do->consignee_name), 0, 20) . '...' : ucwords($do->consignee_name) }}
                                            </span>
                                        </td>
                                        <td class="text-start">
                                            {{ ucwords($do->sale->total_qty) }}
                                        </td>
                                        <td class="text-start">
                                            {{ ucwords($do->vehicle_detail) }}
                                        </td>
                                        <td class="text-start">
                                            {{ ucwords($do->status) }}
                                        </td>
                                        <td class="text-center">{{ ucwords($do->user->username) }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false"
                                                    style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;">
                                                        Created At :
                                                        {{ \Carbon\Carbon::parse($do->created_at)->format('d M Y') }}
                                                    </h6>
                                                    <hr>
                                                    <a class="dropdown-item" style="margin-top: -10px;"
                                                        href="{{ route('primary_tmt.sale_edit', $do->ptmt_sale_id) }}"
                                                        title="Edit Sale Book">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a class="dropdown-item text-success" href="{{ route('primary_tmt.viewdo', $do->ptmt_sale_id) }}" title="View Do">
                                                        <i class="fas fa-eye"></i> View DO
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row d-flex justify-content-center">
                        @if (!request()->input('party_id'))
                            {{ $dos->links('pagination::bootstrap-5') }}
                        @endif
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </div>
                @endif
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



    <script>
        $(document).ready(function() {
            $('#search-btn').click(function() {
                var partyId = $('#party_id').val();
                window.location.href = "{{ route('salebook.primary_index') }}" + "?party_id=" + partyId;
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $('#search-btnsd').on('click', function() {
                $('#search-form').toggle();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#search-input').on('keyup', function() {
                var searchQuery = $(this).val().toLowerCase();
                $('#party option').each(function() {
                    var optionText = $(this).text().toLowerCase();
                    if (optionText.indexOf(searchQuery) === -1) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                });
            });
        });
    </script>
@endsection
