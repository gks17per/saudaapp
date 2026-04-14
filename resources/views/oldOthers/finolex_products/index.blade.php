@extends('layouts.master')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mt-4">Finolex Products</h2>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard/Finolex Products ({{ $finolexProducts->count() }})</li>
    </ol>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Finolex Products
            <a role="button" class="btn btn-primary btn-sm float-end" href="{{ route('finolex.create')}}">Create Products</a>
        </div>
        @if (session('message'))
            <div class="alert alert-success m-3" role="alert">
                {{session('message')}}
            </div>
        @endif
        <div id="flash-message" class="alert alert-success alert-dismissible fade show" role="alert" style="display: none;">
            <span id="flash-message-content"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <div class="card-body table-responsive">
            @if (count($finolexProducts) > 0)
                <table id="datatable" class="table table-bordered table-striped align-middle">
                    <thead class="">
                        <tr class="text-start">
                            <th scope="col" class="small-text">No</th>
                            <th scope="col" class="small-text">Code</th>
                            <th scope="col" class="small-text">Material Group</th>
                            <th scope="col" class="small-text">Product</th>
                            <th scope="col" class="small-text">Pkg</th>
                            <th scope="col" class="small-text">Size in Inch</th>
                            <th scope="col" class="small-text">Size in MM</th>
                            <th scope="col" class="small-text">Price</th>
                            <th scope="col" class="small-text">Stock Qty</th>
                            <th scope="col" class="small-text"><i class="fa-solid fa-circle-info"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($finolexProducts as $finolexProduct)
                        <tr class="text-center">
                            <td class="small-text">{{ $loop->iteration }}</td>
                            <td class="small-text text-start" onclick="copyToClipboard(this)">{{ ucwords($finolexProduct->material_code) }}</td>
                            <td class="small-text text-start">{{ ucwords($finolexProduct->material_group ?? 'na') }}</td>
                            <td class="small-text text-start">{{ ucwords($finolexProduct->material_description) }}({{ ucwords($finolexProduct->material_description ?? '-') }})</td>
                            <td class="small-text text-start">{{ ucwords($finolexProduct->packaging ?? 'na') }}</td>
                            <td class="small-text text-start">{{ ucwords($finolexProduct->size_in_inch ?? 'na') }}"</td>
                            <td class="small-text text-start">{{ ucwords($finolexProduct->size_in_mm ?? 'na') }}mm</td>
                            <td class="small-text text-start">
                                {{ $finolexProduct->price_list ? '₹' . $finolexProduct->price_list : 'na' }}
                            </td>
                            <td class="small-text text-start">
                                {{ $finolexProduct->stock_qty ?? 0 }}
                            </td>
                            <td class="small-text">
                                <a href="#" class="text-primary me-2" title="Edit Products">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            @else
                <div class="text-center">
                    <h4>No Record Found</h4>
                    <small><a href="{{ route('finolex.create') }}">Let's add First Finolex Products</a></small>
                </div>
            @endif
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
function copyToClipboard(element) {
    const text = element.textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        //console.log('Text copied to clipboard:', text);  // Debugging statement
        toastr.success(`Copied: ${text}`, '', {
            positionClass: 'toast-bottom-left',
            timeOut: 2000
        });
    }).catch((error) => {
        //console.error('Clipboard error:', error);  // Debugging statement
        toastr.error(`Error: ${error}`, '', {
            positionClass: 'toast-bottom-left',
            timeOut: 2000
        });
    });
}

</script>
@endsection
