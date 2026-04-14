<div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
   <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">
               Dispatch Orders - {{ ucwords($order->party->name) }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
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
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($order->dispatchOrders as $dispatchOrder)
                  <tr>
                     <td>{{ $loop->iteration }}</td>
                     <td>{{ \Carbon\Carbon::parse($dispatchOrder->dispatch_date)->format('d M Y') }}</td>
                     <td>{{ number_format($dispatchOrder->qty_booked, 3) }}</td>
                     @if ($dispatchOrder->vendorOrder)
                     <td>{{ $dispatchOrder->formatted_sale_rate }}</td>
                     <td>{{ $dispatchOrder->sale_bill_amount ? number_format($dispatchOrder->sale_bill_amount, 2) : '-' }}</td>
                     <td>{{ $dispatchOrder->billDetail->invoice_number ?? '-' }}</td>
                     <td>{{ $dispatchOrder->vendorOrder->plant->plant_name }}</td>
                     <td>{{ $dispatchOrder->formatted_purchase_rate }}</td>
                     @else
                     <td colspan="5" class="text-center text-muted">
                        No Vendor/Bill attached
                     </td>
                     @endif
                     <td>
                        <a href="{{ route('dispatchOrder.edit', $dispatchOrder->id) }}"
                           class="btn btn-sm btn-primary">
                        Edit
                        </a>
                     </td>
                  </tr>
                  @empty
                  <tr>
                     <td colspan="9" class="text-center">No orders present</td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
