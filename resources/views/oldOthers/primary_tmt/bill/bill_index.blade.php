<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Primary TMT Bills</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Primary TMT Bills ({{ $bills->count() }})</li>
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
                Primary TMT Invoice Details
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($bills) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Client</th>
                                    <th scope="col" class="small-text text-center" style="">Date</th>
                                    <th scope="col" class="small-text text-center" style="">Number</th>
                                    <th scope="col" class="small-text text-center" style="">Sale Amount</th>
                                    <th scope="col" class="small-text text-center" style="">Purchase Amount</th>
                                    <th scope="col" class="small-text text-center" style="">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bills as $bill)
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td class="text-start">
                                            {{ ucwords($bill->sale->party->name ?? 'N/A') }}
                                        </td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($bill->invoice_date)->format('d M Y') }}
                                        </td>
                                        <td class="text-start">
                                            {{ ucwords($bill->invoice_number) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucwords($bill->sale_amount) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucwords($bill->purchase_amount) }}
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                                    <i class="fa-solid fa-gear fa-xs"></i>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <h6 style="font-size: 9px;text-align: center;">
                                                        Created At :
                                                        {{ \Carbon\Carbon::parse($bill->created_at)->format('d M Y') }}
                                                    </h6>
                                                    <hr>

                                                    <a class="dropdown-item" style="margin-top: -10px;"
                                                        href="{{ route('primary_tmt.edit_bill', $bill->id) }}"
                                                        title="Edit Bill">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>

                                                    @if (in_array(Auth::id(), config('authorized.delete_primary_sauda')) ||
                                                            (Auth::id() === $bill->created_by && $bill->created_at->diffInMinutes(now()) <= 60))
                                                        <a class="dropdown-item" href="#" title="Delete Sale"
                                                            onclick="event.preventDefault(); confirmDelete({{ $bill->id }});">
                                                            <i class="fas fa-trash text-danger"></i>
                                                            Delete
                                                        </a>
                                                        <form id="delete-form-{{ $bill->id }}"
                                                            action="{{ route('primary_tmt.bill_destroy', $bill->id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    @else
                                                        <span class="dropdown-item text-muted"
                                                            style="cursor: not-allowed;font-size:.8rem;">
                                                            Delete Unauthorised
                                                        </span>
                                                    @endif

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
                            {{ $bills->links('pagination::bootstrap-5') }}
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
        function confirmDelete(id) {
            if (confirm(`Are you sure you want to delete Bill #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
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
