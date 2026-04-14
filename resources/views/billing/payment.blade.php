<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Payment Tab</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Payment Tab ({{ $salesaudas->count() }})</li>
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
        <div id="search-form-plant" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormPlant" method="GET" action="{{ route('billing.payment', ['id' => '']) }}">
                    <input type="hidden" name="type" value="plant"> <!-- Add this hidden input -->
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-inputs" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select " id="plant" name="id" onchange="updateFormAction('plant')"> <!-- Added onchange event -->
                                <option value="" selected>Select a Plant</option>
                                @foreach($plants as $plantId => $plantName)
                                    <option value="{{ $plantId }}">{{ $plantName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Plant</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div id="search-form-party" style="display: none;" class="dropdown-serach-function">
            <div class="row">
                <form id="searchFormParty" method="GET" action="{{ route('billing.payment', ['id' => '']) }}">
                    <input type="hidden" name="type" value="party"> <!-- Add this hidden input -->
                    <div class="row">
                        <div class="col-12 col-md-4 pb-2">
                            <input class="form-control" type="text" id="search-input" placeholder="Search party...">
                        </div>
                        <div class="col-12 col-md-4 pb-2">
                            <select class="form-select" id="party" name="id" onchange="updateFormAction('party')"> <!-- Added onchange event -->
                                <option value="" selected>Select a Party</option>
                                @foreach($parties as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <button type="submit" class="btn btn-primary" style="width:100%">Search Party</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                    Payment Tab
                    <a href="{{ route('billing.payment') }}" class="btn btn-dark btn-sm float-end">
                        Reset
                    </a>
                    <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btn-plant">
                        Search Plant
                    </a>
                    <a href="#" class="btn btn-primary btn-sm float-end me-2" id="search-btn-party">
                        Search Party
                    </a>
            </div>
            <div class="card-body">
                @if (count($salesaudas) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Date</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Acc</th>
                                <th scope="col" class="small-text text-center" style="">Qty.</th>
                                <th scope="col" class="small-text text-center" style="">P. Rate</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Bill</th>
                                <th scope="col" class="small-text text-center" style="">TDS</th>
                                <th scope="col" class="small-text text-center" style="">Brand</th>
                                <th scope="col" class="small-text text-center" style="">Sale Party</th>
                                <th scope="col" class="small-text text-center" style="">Type</th>
                                <th scope="col" class="small-text text-center" style="">State</th>
                                <th scope="col" class="small-text text-center" style="">Invoice</th>
                                <th scope="col" class="small-text text-center" style="">Days</th>
                                <th scope="col" class="small-text text-center" style="">Check</th>
                                <th scope="col" class="small-text text-center" style="">Payment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesaudas as $salebook)
                                <tr>
                                    <th scope="row"> {{ $loop->iteration }}</th>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($salebook->dispatch_date)->format('d M Y') }}</td>
                                    <td class="text-start">{{ ucwords($salebook->purchase->plant->plant_name) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->qty_booked),3) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->purchase->rate),2) }}</td>
                                    <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->purchase_bill, 2) : 'Including Above' }}</td>
                                    <td class="text-start">{{ $salebook->including_above == 0 ? number_format($salebook->purchase_bill * .001, 2) : '0' }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->brand->name) }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->party->name) }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->trade_type == 0 ? 'Ubs' : 'Non Ubs') }}</td>
                                    <td class="text-start">{{ ucwords($salebook->saleBook->party->state) }}</td>

                                    <td class="text-start">{{ strtoupper($salebook->invoice_number) }}</td>
                                    <td class="text-center">
                                        @php
                                            $interval = floor(abs(now()->diffInDays(new DateTime($salebook->dispatch_date))));
                                        @endphp
                                         {{ $interval }}
                                    </td>
                                    <!--<td class="text-center">{{ ucwords($salebook->user->username) }}</td>-->
                                    <td class="text-center">
                                        @if ($salebook->paymentCheck)
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle text-white
                                                {{
                                                    (($salebook->paymentCheck->account && $salebook->paymentCheck->billing && $salebook->paymentCheck->sale) ? 'bg-success' :
                                                    (($salebook->paymentCheck->billing && $salebook->paymentCheck->sale) ? 'bg-warning' :
                                                    (($salebook->paymentCheck->billing) ? 'bg-primary' :
                                                    (($salebook->paymentCheck->sale) ? 'bg-primary' :
                                                    (($salebook->paymentCheck->error) ? 'bg-danger' :
                                                    (($salebook->paymentCheck->account) ? 'bg-warning' :
                                                    'bg-secondary'
                                                ))))))
                                                }}" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 1px 6px 0px 6px;">
                                                {{
                                                    (($salebook->paymentCheck->account && $salebook->paymentCheck->billing && $salebook->paymentCheck->sale) ? 'All Checked' :
                                                    (($salebook->paymentCheck->billing && $salebook->paymentCheck->sale) ? 'Billing/Sale' :
                                                    (($salebook->paymentCheck->billing) ? 'Billing' :
                                                    (($salebook->paymentCheck->sale) ? 'Sale' :
                                                    (($salebook->paymentCheck->error) ? 'Error' :
                                                    (($salebook->paymentCheck->account) ? 'Account' :
                                                    'Pending'
                                                ))))))
                                                }}
                                            </button>
                                            <ul class="dropdown-menu">
                                                @if($salebook->paymentCheck->billing && $salebook->paymentCheck->sale && $salebook->paymentCheck->account)
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="error" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Error</button>
                                                        </form>
                                                    </li>
                                                @elseif($salebook->paymentCheck->billing && $salebook->paymentCheck->sale)
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="account" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Account</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="error" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Error</button>
                                                        </form>
                                                    </li>
                                                @elseif($salebook->paymentCheck->billing)
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="sale" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Sale</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="account" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Account</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="error" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Error</button>
                                                        </form>
                                                    </li>
                                                @elseif($salebook->paymentCheck->sale)
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="billing" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Billing</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="account" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Account</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="error" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Error</button>
                                                        </form>
                                                    </li>
                                                @elseif($salebook->paymentCheck->error)
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="billing" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Billing</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="sale" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Sale</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post" onsubmit="return confirm('Are you sure you want to submit this form?')">
                                                            @csrf
                                                            <input type="hidden" name="account" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Account</button>
                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                        @else
                                            <div class="dropdown">
                                                <button class="btn btn-sm dropdown-toggle text-white bg-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 1px 6px 0px 6px">
                                                    Pending
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post">
                                                            @csrf
                                                            <input type="hidden" name="billing" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Billing</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post">
                                                            @csrf
                                                            <input type="hidden" name="sale" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Sale</button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('billing.store_payment_check') }}" method="post">
                                                            @csrf
                                                            <input type="hidden" name="error" value="1">
                                                            <input type="hidden" name="sale_book_sauda_id" value="{{ $salebook->id }}">
                                                            <button class="dropdown-item" type="submit">Error</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('billing.payment_status', $salebook->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to {{ $salebook->payment_done ? 'mark as unpaid (Payment not recieved)' : 'mark as paid (Payment recieved)' }}?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" style="background: none;border: none;padding: 0;">
                                                <span class="badge {{ $salebook->payment_done ? 'text-bg-success' : 'text-bg-danger' }}" style="padding: 5px 12px 6px 12px;">
                                                    {{ $salebook->payment_done ? 'Done' : 'Not Done' }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="row d-flex justify-content-center">
                    {{ $salesaudas->links('pagination::bootstrap-5') }}
                </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </small>
                </div>
            @endif
        </div>
    </div>
        
        @include('links_files.usefull_link')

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
  //  $(document).ready(function() {
  //      $('#search-btn-plant').on('click', function() {
  //          $('#search-form-plant').toggle();
  //      });
  //  });

  //  $(document).ready(function() {
  //      $('#search-btn-party').on('click', function() {
  //          $('#search-form-party').toggle();
  //      });
  //  });

    $(document).ready(function() {
        $('#search-btn-plant').on('click', function() {
            $('#search-form-party').hide(); // Hide the party form
            $('#search-form-plant').toggle();
        });

        $('#search-btn-party').on('click', function() {
            $('#search-form-plant').hide(); // Hide the plant form
            $('#search-form-party').toggle();
        });
    });
</script>

<script>
    function updateFormAction(type) {
        var id, form, baseUrl, url;

        if (type === 'plant') {
            id = document.getElementById('plant').value;
            form = document.getElementById('searchFormPlant');
        } else if (type === 'party') {
            id = document.getElementById('party').value;
            form = document.getElementById('searchFormParty');
        }

        baseUrl = "{{ route('billing.payment', ['id' => '']) }}";

        // Construct the URL without any existing query parameters
        url = baseUrl.split('?')[0];

        if (id) {
            url += '/' + id; // Add ID to the URL path
        }

        // Set the new URL with query parameter `type`
        form.action = url + '?type=' + type;
    }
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

    $(document).ready(function() {
        $('#search-inputs').on('keyup', function() {
            var searchQuery = $(this).val().toLowerCase();
            $('#plant option').each(function() {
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
