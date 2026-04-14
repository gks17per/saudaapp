@php
    $showActions = $order->status == 1;
@endphp
<div id="partyName" data-name="{{ ucwords($order->party->name) }}"></div>
<table class="table table-sm table-bordered">
    <thead class="bg-danger text-white">
        <tr>
            <th>S No</th>
            <th>Date</th>
            <th>Qty</th>
            <th>SRate</th>
            <th>Sale Bill</th>
            <th>Invoice</th>
            <th>Plant</th>
            <th>PRate</th>
            @if ($showActions)
                <th>Actions</th>
            @endif
        </tr>
   </thead>
   <tbody>
        @forelse ($order->dispatchOrders as $dispatchOrder)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($dispatchOrder->dispatch_date)->format('d M Y') }}</td>
                <td>{{ number_format($dispatchOrder->qty_booked, 3) }}</td>
                <td>{{ $dispatchOrder->formatted_sale_rate ?? '-' }}</td>
                @if ($dispatchOrder->vendorOrder)
                    <td>{{ $dispatchOrder->sale_bill_amount ? number_format($dispatchOrder->sale_bill_amount, 2) : '-' }}</td>
                    <td>{{ $dispatchOrder->billDetail?->invoice_number ?? '-' }}</td>
                    <td>{{ $dispatchOrder->vendorOrder->plant->plant_name }}</td>
                    <td>{{ $dispatchOrder->formatted_purchase_rate }}</td>
                @else
                    <td colspan="5" class="text-center text-muted">
                        No Vendor/Bill attached
                    </td>
                @endif
                @if ($showActions)
                    <td class="text-center">
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-primary dropdown-toggle"
                                type="button" id="dropdownMenuButton"
                                data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false"
                                style="padding: 1px 10px 1px 10px;">
                            <i class="fa-solid fa-gear fa-xs"></i>
                        </button>
                        <div class="dropdown-menu"
                            aria-labelledby="dropdownMenuButton">
                            <h6 style="font-size: 9px;text-align: center;">
                                Created At :
                                {{ \Carbon\Carbon::parse($dispatchOrder->created_at)->format('d M Y') }}
                            </h6>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!-- Edit and Delete Actions Order -->
                            <a class="dropdown-item"
                                href="{{ route('dispatchOrder.edit', $dispatchOrder->id) }}"
                                title="Edit Dispatch Order">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            @if (Auth::id() == 1 || Auth::id() == 6)
                                <a class="dropdown-item text-danger"
                                    href="#"
                                    title="Delete Sale Book"
                                    onclick="event.preventDefault(); confirmDeleteSauda({{ $dispatchOrder->id }});">
                                    <i class="fas fa-trash text-danger"></i>
                                Delete
                                </a>
                                <form
                                    id="delete-form-{{ $dispatchOrder->id }}"
                                    action="{{ route('dispatchOrder.destroy', $dispatchOrder->id) }}"
                                    method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @else
                                <span class="dropdown-item text-muted"
                                    style="cursor: not-allowed;font-size:.8rem;">Delete Unauthorised
                                </span>
                            @endif
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                                <a class="dropdown-item text-success"
                                    href="{{ route('dispatchBill.viewdo', $dispatchOrder->id) }}"
                                    title="View Do">
                                    <i class="fas fa-eye"></i> View DO
                                </a>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <!-- Edit and Delete Bills -->
                            @if ($dispatchOrder->has_bill == 1)
                                <a class="dropdown-item"
                                    href="{{ route('dispatchBill.edit', $dispatchOrder->billDetail->id) }}"
                                    title="Edit Bill">
                                    <i class="fas fa-edit"></i> Edit Bill
                                </a>
                                <form
                                    action="{{ route('dispatchBill.destroy', $dispatchOrder->billDetail->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this bill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="dropdown-item text-danger">
                                        <i class="fas fa-trash"></i> Delete Bill
                                    </button>
                                </form>
                            @else
                                <a class="dropdown-item"
                                    href="{{ route('dispatchOrder.selectPurchase', $dispatchOrder->id) }}"
                                    title="Add Bill">
                                    <i class="fas fa-plus"></i> Add VO/Bill
                                </a>
                            @endif
                        </div>
                        </div>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">No orders present</td>
            </tr>
        @endforelse
    </tbody>
</table>
