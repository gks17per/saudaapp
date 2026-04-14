<div class="btn-group btn-group-sm pb-2" role="group" aria-label="Basic outlined example">
    <a href="{{ route('plantWiseOrder') }}" type="button" class="btn btn-outline-success" aria-current="page">Vendor
        Wise</a>
    <div class="btn-group btn-group-sm">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            Division Filter
        </button>

        <ul class="dropdown-menu">
            <a class="dropdown-item text-danger" href="{{ route('vendorOrder.index') }}">Main Page</a>
            @foreach(config('projectLinks.vendorWiseOrders') as $name => $route)
                <li>
                    <a class="dropdown-item" href="{{ route($route) }}">
                        {{ $name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="pb-2" style="font-size:13px;">
    <a href="{{ route('vendorOrder.completedIndex') }}">Completed Orders</a> /
    <a href="{{ route('vendorOrder.deactivatedIndex') }}" style="color: red;">Deactivated Orders</a>
</div>
