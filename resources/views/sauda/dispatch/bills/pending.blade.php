<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h4 class="mt-4">Pending Details</h4>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Pending Vendor & Bills Details ({{ $billPendings->count() }})</li>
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
                Peding Dispatch Orders
                <a href="{{ url()->previous() }}" class="btn btn-dark float-end me-2">Back</a>
                <!--<button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button> -->
            </div>
            <div class="card-body" style="padding-top: 5px;">
                @if (count($billPendings) > 0)
                    <div class="table-responsive-md table-responsive-lg">
                        <table id="" class="table table-bordered table-striped align-middle text-center"
                            style="font-size: 0.8rem;">
                            <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                                <tr>
                                    <th scope="col" class="small-text text-center" style="">No</th>
                                    <th scope="col" class="small-text text-center" style="">Delayed By</th>
                                    <th scope="col" class="small-text text-center" style="">Dispatch Date</th>
                                    <th scope="col" class="small-text text-center" style="">Party</th>
                                    <th scope="col" class="small-text text-center" style="">Basic Rate</th>
                                    <th scope="col" class="small-text text-center" style="">Qty</th>
                                    <th scope="col" class="small-text text-center" style="">Add</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($billPendings as $billPending)
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }} </th>
                                        @php
                                            $dispatchDate = \Carbon\Carbon::parse($billPending->dispatch_date)->startOfDay();
                                        @endphp

                                        <td class="text-center">
                                                {{ $dispatchDate->diffInDays(now()->startOfDay()) }} days delayed
                                        </td>

                                        <td class="text-center">
                                            {{ $dispatchDate->format('d M Y') }}
                                        </td>
                                        <td class="text-start">
                                            <span data-bs-toggle="tooltip" data-bs-placement="right"
                                                title="{{ ucwords($billPending->partyOrder->party->name) }}">
                                                {{ strlen(ucwords($billPending->partyOrder->party->name)) > 20 ? substr(ucwords($billPending->partyOrder->party->name), 0, 20) . '...' : ucwords($billPending->partyOrder->party->name) }}
                                            </span>
                                        </td>
                                        <td class="text-center">{{ ($billPending->formatted_sale_rate) }} </td>
                                        <td class="text-center">{{ number_format($billPending->qty_booked, 3) }}</td>
                                        <td class="text-center">
                                            <a class="dropdown-item text-primary"
                                                href="{{ route('dispatchOrder.selectPurchase', $billPending->id) }}"
                                                title="Add VO/Bill">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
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
        $('tr[data-toggle="collapse"]').find('td:nth-child(2)').on('click', function() {
            var $this = $(this);
            var $target = $($this.parent().data('target'));
            var $caret = $this.find('th').find('.toggle-caret');

            $target.collapse('toggle');
            $caret.toggleClass('fa-caret-down fa-caret-right');
        });

        $(document).ready(function() {
            $('#toggle-all').click(function() {
                var $this = $(this);
                var $targets = $('tr[data-toggle="collapse"]');

                if ($this.text() === 'Expand All') {
                    $targets.each(function() {
                        var $target = $($(this).data('target'));
                        $target.collapse('show');
                        $(this).find('th').find('.toggle-caret').addClass('fa-caret-down')
                            .removeClass('fa-caret-right');
                    });
                    $this.text('Collapse All');
                } else {
                    $targets.each(function() {
                        var $target = $($(this).data('target'));
                        $target.collapse('hide');
                        $(this).find('th').find('.toggle-caret').addClass('fa-caret-right')
                            .removeClass('fa-caret-down');
                    });
                    $this.text('Expand All');
                }
            });
        });
    </script>

    <script>
        function confirmDelete(id) {
            if (confirm(`Are you sure you want to delete Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatus(id, action, status) {
            if (confirm(`Are you sure you want to ${action} Order #${id}?`)) {
                const form = document.getElementById('toggle-status-form-' + id);
                // Update the form action with the correct status
                form.action = form.action.replace('__STATUS__', status);
                form.submit();
            }
        }


        function confirmDeleteSauda(id) {
            if (confirm(`Are you sure you want to delete Dispatch Order #${id}?`)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        function confirmToggleStatusSauda(id, action) {
            if (confirm(`Are you sure you want to ${action} Dispatch Order #${id}?`)) {
                document.getElementById('toggle-status-form-' + id).submit();
            }
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#search-btn').click(function() {
                var partyId = $('#party_id').val();
                window.location.href = "{{ route('salebook.index') }}" + "?party_id=" + partyId;
            });
        });
    </script>

    <script>
        jQuery('.buyer_list').chosen();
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
