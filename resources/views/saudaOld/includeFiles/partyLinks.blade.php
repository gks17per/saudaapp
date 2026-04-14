<div class="btn-group btn-group-sm pb-2" role="group" aria-label="Basic outlined example">
    <a href="{{ route('partyWiseOrder') }}" type="button" class="btn btn-outline-success" aria-current="page">Party
        Wise View</a>
    <div class="btn-group btn-group-sm">
        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
            Division Filters
        </button>

        <ul class="dropdown-menu">
            <a class="dropdown-item text-danger" href="{{ route('party_order.index') }}">Main Page</a>
            @foreach(config('projectLinks.partyWiseOrders') as $name => $route)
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
    <a href="{{ route('party_order.completedIndex') }}">Completed Orders</a> /
    <a href="{{ route('party_order.deactivatedIndex') }}" style="color: red;">Deactivated Orders</a>
</div>
