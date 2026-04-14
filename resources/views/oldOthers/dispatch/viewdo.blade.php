<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Dispatch Bill for {{ ucwords($dispatch->consignee->name) }}</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body>
      <div class="px-3 pt-2">
         <!-- Logo and Header Starts-->
         <div class="col-12 py-3" style="margin: auto; border-bottom: 1px solid #00000030;">
            <div class="row" style="margin: auto;">
               <div class="col-5">
                  <div class="pt-3">
                     <img src="{{asset('assets/image/do_logo/ar_logo.webp')}}" alt="Logo" width="100px">
                  </div>
                  <div class="pt-2" style="font-size: 12px;">
                     <strong>DO No: </strong><br>
                     {{ strtoupper($dispatch->do_number) }}
                  </div>
               </div>
               <div class="col-2" style="text-align: center;align-content: center;">
               </div>
               <div class="col-5" style="align-content: center;">
                  <div class="float-end pt-3 pe-3" style="font-size: 12px;">
                     <address style="margin-bottom: 0;">
                        <span style="font-size: 12px;"><strong>AR ENTERPRISES : DO</strong></span><br>
                        <span style="font-size: 14px;"><strong>Date: </strong>{{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}</span><br>
                        <span style="font-size: 14px;"><strong>Booked By: </strong>{{ $dispatch->order_book_by }}</span><br>
                     </address>
                  </div>
               </div>
            </div>
         </div>
         <!-- Logo and Header Ends-->
         <!-- Buyer and  Consignee Starts-->
         <div class="col-12 py-4" style="margin: auto;">
            <div class="row" style="margin: auto;">
               <div class="col-5">
                  <div style="font-size: 14px;">
                     <address style="margin-bottom: 0;">
                        <strong>Buyer Name : {{ ucwords($dispatch->buyer->name) }}</strong><br>
                        <strong>Buyer Address : </strong>{{ ucwords($dispatch->buyer->address) }}<br>
                        <strong>GST No : </strong>{{ strtoupper($dispatch->buyer->gst) }}<br>
                        <strong>Purchase Order No. : </strong>{{ ucwords($dispatch->purchase_order_no) }}<br>
                        <strong>Document Date : </strong>{{ $dispatch->document_date ? \Carbon\Carbon::parse($dispatch->document_date)->format('d-M-Y') : '' }}<br>
                     </address>
                  </div>
               </div>
               <div class="col-2">
                  <!-- Blank Area -->
               </div>
               <div class="col-5">
                  <div class=" " style="font-size: 14px;">
                     <address style="margin-bottom: 0;">
                        <strong>Consignee Name : {{ ucwords($dispatch->consignee->name) }}</strong><br>
                        <strong>Consignee Address : </strong>{{ ucwords($dispatch->consignee->address) }}<br>
                        <strong>GST No : </strong>{{ strtoupper($dispatch->consignee->gst) }}<br>
                        <hr style="margin: 10px 0;">
                        <strong>Dilivery Address : </strong>{{ ucwords($dispatch->delivery_address) }}<br>
                        <strong>Contact Person : </strong>{{ ucwords($dispatch->contact_person_number) }}<br>
                     </address>
                  </div>
               </div>
            </div>
         </div>
         <!-- Buyer and  Consignee Starts-->
         <!-- Product Table Start-->
         <div class="col-12 pt-3 pb-1" style="margin: auto;">
            <div class="row" style="margin: auto;">
               <div class="col-12">
                  <table class="table table-sm table-bordered border-dark" style="text-align: center;font-size: 14px;">
                     <thead>
                        <tr>
                           <th scope="col" class="bg-light">#</th>
                           <th scope="col" class="bg-light">Item Discription</th>
                           <th scope="col" class="bg-light">Remark</th>
                           <th scope="col" class="bg-light">Qty(Mt.)</th>
                           <th scope="col" class="bg-light">Unit</th>
                           <th scope="col" class="bg-light">Brand</th>
                           <th scope="col" class="bg-light" style="width: 12%;">Gauge/Loading</th>
                           <th scope="col" class="bg-light">Basic Rate(Rs/Mt)</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($dispatch->products as $index => $product)
                        <tr>
                           <th scope="row">{{ $index + 1 }}</th>
                           <td class="no-line">{{ strtoupper($product->item) }}</td>
                           <td class="no-line">{{ ucwords($product->remark) }}</td>
                           <td class="no-line">{{ $product->qty }}</td>
                           <td class="no-line">MT</td>
                           <td class="no-line">{{ ucwords($dispatch->brand) }}</td>
                           <td class="no-line">{{ number_format($product->gauge, 0) }} | {{ number_format($dispatch->loading,0) }}</td>
                           <td class="no-line">Rs. {{ number_format($dispatch->basic_rate + $product->gauge + $dispatch->loading, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line invisible">dcs</td>
                        </tr>
                        <tr class="thick-line">
                            <td class="no-line"></td>
                            <td class="no-line"></td>
                            <td class="no-line bg-light"><strong>Total</strong></td>
                            <td class="no-line bg-light"><strong>{{ number_format($dispatch->products->sum('qty'), 2) }}</strong></td>
                            <td class="no-line bg-light">MT</td>
                            <td class="no-line"></td>
                            <td class="no-line text-end"><strong>Insurance</strong></td>
                            <td class="no-line">Rs. {{ number_format($dispatch->insurance, 0) }} /-</td>
                         </tr>
                         <tr>
                             <td class="no-line"></td>
                             <td class="no-line"></td>
                             <td class="no-line"></td>
                             <td class="no-line"></td>
                             <td class="no-line"></td>
                           <td class="no-line"></td>
                             <td class="no-line text-end"><strong>CGST</strong></td>
                             <td class="no-line">CGST @ 9% Extra</td>
                          </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line bg-light">Billing Via</td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>SGST</strong></td>
                           <td class="no-line">SGST @ 9% Extra</td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line bg-light"><strong>{{ ucwords($dispatch->billing_via) }}</strong></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>IGST @ 18%</strong></td>
                           <td class="no-line">NA</td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>Fright</strong></td>
                           <td class="no-line"><strong>{{ ucwords($dispatch->fright) }}</strong></td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>TCS</strong></td>
                           <td class="no-line"></td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line"><strong><span>Basic : {{ number_format($dispatch->basic_rate, 2) }}</span></strong></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end bg-light"><strong>Grand Total</strong></td>
                           <td class="no-line bg-light"><strong></strong></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <!-- Product Table End-->
         <div class="col-12 pt-4 pb-3 mb-3" style="margin: auto; border-bottom: 1px solid #00000030;">
            <div class="row" style="margin: auto;">
               <div class="col-8">
                  <div style="font-size: 12px;">
                     <address style="margin-bottom: 0;">
                        <strong>Terms & Conditions</strong><br>
                        <strong>Payment : </strong><br>
                        <strong>Validity : </strong><br>
                        <strong>Delivery : </strong><br>
                        <strong>Unloading : </strong>Born by Consignee<br>
                        <strong>Quantity Tolerance : </strong> Should be ± 5% variation<br>
                        <strong>Weight Tolerance : </strong><br>
                        Test Certificate Provided<br>
                        If any Change of Taxations in that case, same will be applicable in time of Dispatch of Material.
                     </address>
                  </div>
               </div>
               <div class="col-4 m-auto">
                  <div class="row m-auto mb-3">
                     @if($dispatch->status == 'canceled')
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-light btn-block" id="open-snippet-button">Screenshort</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.edit', $dispatch->id) }}" class="btn btn-primary btn-block" role="button">Edit</a>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                        </div>
                     @elseif($dispatch->status == 'open')
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-light btn-block" id="open-snippet-button">Screenshort</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.edit', $dispatch->id) }}" class="btn btn-primary btn-block" role="button">Edit</a>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-success btn-block" data-bs-toggle="modal" data-bs-target="#approveModal">Approve</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal" data-bs-target="#cancelModal">Cancel</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                        </div>
                     @elseif($dispatch->status == 'approved')
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-light btn-block" id="open-snippet-button">Screenshort</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-primary btn-block" data-bs-toggle="modal" data-bs-target="#closeModal">Close</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                        </div>
                    @elseif($dispatch->status == 'closed')
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-light btn-block" id="open-snippet-button">Screenshort</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('dispatch.index') }}" class="btn btn-dark btn-block" role="button">Back</a>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Approve Modal -->
      <div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
         <div class="modal-dialog" role="document">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="approveModalLabel">Approve Dispatch</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                  </button>
               </div>
               <div class="modal-body">
                  Are you sure you want to approve this dispatch?
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                  <form action="{{ route('dispatch.approve', $dispatch->id) }}" method="post">
                     @csrf
                     @method('patch')
                     <button type="submit" class="btn btn-success">Yes, Approve</button>
                  </form>
               </div>
            </div>
         </div>
      </div>

      <!-- Close Modal -->
      <div class="modal fade" id="closeModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
           <div class="modal-content">
              <div class="modal-header">
                 <h5 class="modal-title" id="approveModalLabel">Close Dispatch</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                 </button>
              </div>
              <div class="modal-body">
                 Are you sure you want to close this dispatch?
              </div>
              <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                 <form action="{{ route('dispatch.close', $dispatch->id) }}" method="post">
                    @csrf
                    @method('patch')
                    <button type="submit" class="btn btn-success">Yes, Close</button>
                 </form>
              </div>
           </div>
        </div>
     </div>

      <!-- Cancel Modal -->
        <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelModalLabel">Cancel Dispatch</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('dispatch.cancel', $dispatch->id) }}" method="post">
                        @csrf
                        @method('patch')
                        <div class="modal-body">
                            Are you sure you want to cancel this dispatch?
                            <div class="form-group">
                                <label for="cancel_reason">Reason for cancellation:</label>
                                <textarea class="form-control" id="cancel_reason" name="cancel_reason"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                            <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      <script>
        document.getElementById("open-snippet-button").addEventListener("click", function() {
          // Open Snip & Sketch editor
          window.open("ms-screenclip:", "_self");
        });
      </script>
   </body>
</html>
