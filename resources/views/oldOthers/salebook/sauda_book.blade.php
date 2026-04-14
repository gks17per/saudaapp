<!-- resources/views/plants/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h2 class="mt-4">Sale Sauda Book</h2>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Dashboard/Sale Book ({{ $salesaudas->count() }})</li>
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
                    Sale Book
                    <a href="{{ route('party.index') }}" class="btn btn-primary btn-sm float-end">
                        Create Order
                    </a>
                <button type="button" class="btn btn-secondary btn-sm float-end me-2" id="toggle-all">
                    Expand All
                </button>
            </div>
            <div class="card-body">
                @if (count($salesaudas) > 0)
                <div class="table-responsive-md table-responsive-lg">
                    <table id="" class="table table-bordered table-striped align-middle text-center" style="font-size: 0.85rem;">
                        <thead class="text-center bg-primary text-white" style="font-size: 0.9rem;">
                            <tr>
                                <th scope="col" class="small-text text-center" style="">No</th>
                                <th scope="col" class="small-text text-center" style="">Dispatch Date</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Plant</th>
                                <th scope="col" class="small-text text-center" style="">Sale Party</th>
                                <th scope="col" class="small-text text-center" style="">Purchase Bill</th>
                                <th scope="col" class="small-text text-center" style="">Sale Bill</th>
                                <th scope="col" class="small-text text-center" style="">Qty.</th>
                                <th scope="col" class="small-text text-center" style="">Status</th>
                                <th scope="col" class="small-text text-center" style="">User</th>
                                <th scope="col" class="small-text text-center" style="">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesaudas as $salebook)
                                <tr>
                                    <th scope="row"> {{ $loop->iteration }}</th>
                                    <td class="text-start">{{ \Carbon\Carbon::parse($salebook->dispatch_date)->format('d M Y') }}</td>

                                    <td class="text-start">
                                        {{ $salebook->purchase->plant->plant_name . ' (' . $salebook->purchase->brand->name . ')' }}
                                    </td>
                                    <td class="text-start">
                                        {{ $salebook->saleBook->party->name . ' (' . $salebook->saleBook->brand->name . ')' }}
                                    </td>
                                    <td class="text-start">Rs. {{ number_format(($salebook->purchase_bill),2) }}</td>
                                    <td class="text-start">Rs. {{ number_format(($salebook->sale_bill),2) }}</td>
                                    <td class="text-center">{{ number_format(($salebook->qty_booked),3) }}</td>
                                    <td class="text-center">
                                        @if($salebook->status == 1)
                                            <span class="badge text-bg-success" style="padding: 5px 12px 6px 12px;" >Active</span>
                                        @else
                                            <span class="badge text-bg-danger" style="padding: 5px 12px 6px 12px;">Deactive</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ ucwords($salebook->user->username) }}</td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 1px 10px 1px 10px;">
                                                <i class="fa-solid fa-gear fa-xs"></i>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="{{ route('salebook.edit_sauda_book', $salebook->id) }}" title="Edit Sale Book">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                <a class="dropdown-item" href="#" title="{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }} Sale Book" onclick="event.preventDefault(); confirmToggleStatus({{ $salebook->id }}, '{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}');">
                                                    <i class="fas {{ $salebook->status == 1 ? 'fa-lock text-danger' : 'fa-unlock text-success' }}"></i>
                                                    <span style="{{ $salebook->status == 1 ? 'color:red' : 'color:green' }}">{{ $salebook->status == 1 ? 'Deactivate' : 'Activate' }}</span>
                                                </a>

                                                <form id="toggle-status-form-{{ $salebook->id }}" action="{{ route('sauda_book.toggleStatusSaudaBook', $salebook->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('PUT')
                                                </form>
                                                <li><hr class="dropdown-divider"></li>
                                                <a class="dropdown-item" href="#" title="Delete Sale Book" onclick="event.preventDefault(); confirmDelete({{ $salebook->id }});">
                                                    <i class="fas fa-trash text-danger"></i> Delete
                                                </a>
                                                <form id="delete-form-{{ $salebook->id }}" action="{{ route('sauda_book.destroySaudaBook', $salebook->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                @else
                    <div class="text-center">
                        <h4>No Record Found</h4>
                    </small>
                </div>
            @endif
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

<script>
    $('tr[data-toggle="collapse"]').find('td:nth-child(3)').on('click', function() {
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
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-down').removeClass('fa-caret-right');
                });
                $this.text('Collapse All');
            } else {
                $targets.each(function() {
                    var $target = $($(this).data('target'));
                    $target.collapse('hide');
                    $(this).find('th').find('.toggle-caret').addClass('fa-caret-right').removeClass('fa-caret-down');
                });
                $this.text('Expand All');
            }
        });
    });
</script>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this Sale Order?")) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function confirmToggleStatus(id, action) {
        if (confirm(`Are you sure you want to ${action} this Sale Order?`)) {
            document.getElementById('toggle-status-form-' + id).submit();
        }
    }


</script>

@endsection
