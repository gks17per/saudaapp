<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Dispatch Bill for {{ ucwords($dispatch->consignee->name) }}</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <style>
        @media print
        {
            .no-print {
                display: none;
            }
        }
        </style>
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
                  <div class="pt-2" style="font-size: 14px;">
                     <strong>DO No: </strong><br>
                     {{ strtoupper($dispatch->do_number) }}
                  </div>
               </div>
               <div class="col-2" style="text-align: center;align-content: center;">
               </div>
               <div class="col-5" style="align-content: center;">
                  <div class="float-end pt-3 pe-3" style="font-size: 14px;">
                     <address style="margin-bottom: 0;">
                        <span style="font-size: 12px;"><strong>AR ENTERPRISES : DISPATCH ORDER</strong></span><br>
                        <span style="font-size: 14px;"><strong>Date: </strong>{{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }}</span><br>
                        <span style="font-size: 14px;"><strong>Order Booked By: </strong>{{ $dispatch->order_book_by }}</span><br>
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
                      <!-- <div class=" " style="font-size: 14px;">
                         <address style="margin-bottom: 0;">
                            <strong>Consignee Name : {{ ucwords($dispatch->consignee->name) }}</strong><br>
                            <strong>Consignee Address : </strong>{{ ucwords($dispatch->consignee->address) }}<br>
                            <strong>GST No : </strong>{{ strtoupper($dispatch->consignee->gst) }}<br>
                            <hr style="margin: 10px 0;">
                            <strong>Dilivery Address : </strong><br>
                            <strong>Contact Person : </strong><br>
                         </address>
                      </div> -->

                    <div class="" style="font-size: 14px;">
                        <address style="margin-bottom: 0;">
                            <strong>
                                Consignee Name :
                                <span class="editable" style="font-weight: normal;" data-original="{{ ucwords($dispatch->consignee->name) }}" ondblclick="editText(this)">
                                    {{ ucwords($dispatch->consignee->name) }}
                                </span>
                            </strong><br>
                            <strong>
                                Consignee Address :
                                <span class="editable"  style="font-weight: normal;" data-original="{{ ucwords($dispatch->consignee->address) }}" ondblclick="editText(this)">
                                    {{ ucwords($dispatch->consignee->address) }}
                                </span>
                            </strong><br>
                            <strong>
                                GST No :
                                <!-- <span style="font-weight: normal;">
                                    {{ strtoupper($dispatch->consignee->gst) }}
                                </span> -->
                                <span class="editable"  style="font-weight: normal;" data-original="{{ strtoupper($dispatch->consignee->gst) }}" ondblclick="editText(this)">
                                    {{ strtoupper($dispatch->consignee->gst) }}
                                </span>
                            </strong><br>
                            <hr style="margin: 10px 0;">
                            <strong>
                                <span class="editable" style="font-weight: normal;" data-original="Delivery Address" ondblclick="editText(this)">
                                    Delivery Address
                                </span> :
                                <span class="editable" style="font-weight: normal;" data-original="{{ ucwords($dispatch->consignee->delivery_address ?? '-') }}" ondblclick="editText(this)">
                                    {{ ucwords($dispatch->consignee->delivery_address ?? '-') }}
                                </span>
                            </strong><br>
                            <strong>
                                <span class="editable" style="font-weight: normal;" data-original="Contact Person" ondblclick="editText(this)">
                                    Contact Person
                                </span> :
                                <span class="editable"  style="font-weight: normal;" data-original="{{ ucwords($dispatch->consignee->contact_person ?? '-') }}" ondblclick="editText(this)">
                                    {{ ucwords($dispatch->consignee->contact_person ?? '-') }}
                                </span>
                            </strong><br>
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
                           <th scope="col" class="bg-light">Item</th>
                           <th scope="col" class="bg-light">Qty(Mt.)</th>
                           <th scope="col" class="bg-light">Unit</th>
                           <th scope="col" class="bg-light">Brand</th>
                           <th scope="col" class="bg-light">Basic</th>
                           <th scope="col" class="bg-light" style="width: 12%;">Gauge/Loading</th>
                           <th scope="col" class="bg-light">Rate(Rs/Mt)</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($dispatch->products as $index => $product)
                        <tr>
                           <th scope="row">{{ $index + 1 }}</th>
                           <td class="no-line">{{ strtoupper($product->item) }}</td>
                           <td class="no-line">{{ $product->qty }}</td>
                           <td class="no-line">MT</td>
                           <td class="no-line">{{ ucwords($dispatch->brand) }}</td>
                           <td class="no-line">{{ $product->ubasic !== null && $product->ubasic > 0 ? number_format($product->ubasic,2) : number_format($dispatch->basic_rate,2) }}</td>
                           <td class="no-line">{{ number_format($product->gauge, 0) }} | {{ number_format($dispatch->loading,0) }}</td>
                           <td class="no-line">Rs. {{ number_format(((is_null($product->ubasic) || $product->ubasic == 0)? $dispatch->basic_rate : $product->ubasic) + $product->gauge + $dispatch->loading, 2) }}</td>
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
                        <tr>
                            <td class="no-line"></td>
                            <td class="no-line bg-light"><strong>Total</strong></td>
                            <td class="no-line bg-light"><strong>{{ number_format($dispatch->products->sum('qty'), 2) }}</strong></td>
                            <td class="no-line"></td>
                            <td class="no-line"></td>
                            <td class="no-line"></td>
                            <td class="no-line text-end"><strong>Insurance</strong></td>
                            <td class="no-line">{{ number_format($dispatch->insurance, 0) }}</td>
                         </tr>
                        <tr class="thick-line">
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
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>SGST</strong></td>
                           <td class="no-line">SGST @ 9% Extra</td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>IGST @ 18%</strong></td>
                           <td class="no-line">NA</td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                           <td colspan="2" class="no-line"><strong>Basic</strong></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line"></td>
                           <td class="no-line text-end"><strong>Fright</strong></td>
                           <td class="no-line">Ex-Raipur</td>
                        </tr>
                        <tr>
                           <td class="no-line"></td>
                            @php
                                $basic = 0;
                                $ubasic = 0;
                                $basic_mt = 0;
                                $ubasic_mt = 0;

                                foreach ($dispatch->products as $product) {
                                    if (is_null($product->ubasic) || $product->ubasic == 0) {
                                        $basic = $dispatch->basic_rate;
                                        $basic_mt += $product->qty;
                                    } elseif ($product->ubasic > 0) {
                                        $ubasic = $product->ubasic;
                                        $ubasic_mt += $product->qty;
                                    }
                                }
                            @endphp
                            <td colspan="2" class="no-line">
                                <strong>
                                    <span>
                                        @if($ubasic_mt > 0)
                                            ₹ {{ number_format($basic, 2) }} ({{ $basic_mt }} mt) | ₹ {{ number_format($ubasic, 2) }} ({{ $ubasic_mt }} mt)
                                        @else
                                            ₹ {{ number_format($basic, 2) }} ({{ $basic_mt }} mt)
                                        @endif
                                    </span>
                                </strong>
                            </td>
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
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('success') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Please check the following errors:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row m-auto mb-3">
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button type="button" class="btn btn-light btn-block no-print" id="open-snippet-button">Screenshort</button>
                        </div>

                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button class="btn btn-success btn-block no-print" onclick="window.print();" role="button">Print</button>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <a href="{{ route('ldispatch.edit', $dispatch->id) }}" class="btn btn-primary btn-block no-print" role="button">Edit Do</a>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button class="btn btn-dark btn-block no-print" onclick="window.history.back();" role="button">Back</button>
                        </div>
                        @if (!$billExists)
                            <div class="d-grid col-md-12 mt-2 mb-2 m-auto">
                                <button type="button" class="btn btn-success btn-block no-print" data-bs-toggle="modal" data-bs-target="#billModal">Add Bill</button>
                            </div>
                        @else
                            <div class="d-grid col-md-6 mt-2 mb-2 m-auto">
                                <button type="button" class="btn btn-primary btn-block no-print" data-bs-toggle="modal" data-bs-target="#vbillModal">View Bill</button>
                            </div>
                            <div class="d-grid col-md-6 mt-2 mb-2 m-auto">
                                <button type="button" class="btn btn-primary btn-block no-print" data-bs-toggle="modal" data-bs-target="#billModal">Edit Bill</button>
                            </div>
                        @endif
                    </div>
               </div>

            </div>
         </div>
      </div>
      <!-- Add/Edit Bill Modal -->
      <div class="modal fade" id="billModal" tabindex="-1" aria-labelledby="billLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="billModalLabel">{{ $dispatch->lbill? 'Edit Bill' : 'Add Bill' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ $dispatch->lbill? route('ldispatch.updateBill', $dispatch->lbill->id) : route('ldispatch.addBill', $dispatch) }}" method="post">
                    @csrf
                    @if($dispatch->lbill)
                        @method('PUT')
                    @endif
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="bill_date" class="form-label">Bill Date</label>
                            <input type="date" class="form-control" id="bill_date" name="bill_date" value="{{ $dispatch->lbill? $dispatch->lbill->bill_date : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="billno" class="form-label">Bill No.</label>
                            <input type="text" class="form-control" id="billno" name="billno" value="{{ $dispatch->lbill? $dispatch->lbill->billno : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" value="{{ $dispatch->lbill? $dispatch->lbill->amount : '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="received_amount" class="form-label">Received Amount</label>
                            <input type="number" class="form-control" id="received_amount" name="received_amount" value="{{ $dispatch->lbill? $dispatch->lbill->received_amount?? 0 : 0 }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">{{ $dispatch->lbill? 'Update Bill' : 'Add Bill' }}</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($dispatch->lbill)
        <!-- View Bill Modal -->
        <div class="modal fade" id="vbillModal" tabindex="-1" aria-labelledby="vbillLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="vbillModalLabel">Bill Detail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div><strong>Bill Date :</strong> {{  \Carbon\Carbon::parse($dispatch->lbill->bill_date)->format('d-M-Y') }}</div>
                        <div><strong>Bill No. :</strong> {{ strtoupper($dispatch->lbill->billno) }}</div>
                        <div><strong>Amount :</strong> Rs. {{ number_format($dispatch->lbill->amount,2) }}</div>
                        <div><strong>Received Amount :</strong> Rs. {{ number_format($dispatch->lbill->received_amount,2) }}</div>
                        @if($dispatch->lbill->amount == $dispatch->lbill->received_amount)
                            <div class="text-success"><strong>Fully Paid</strong></div>
                        @else
                            <div class="text-danger"><strong>Balance Left :</strong> Rs. {{ number_format($dispatch->lbill->amount - $dispatch->lbill->received_amount,2) }}</div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif


  <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script> -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("open-snippet-button").addEventListener("click", function() {
      // Open Snip & Sketch editor
      window.open("ms-screenclip:", "_self");
    });
  </script>
  <script>
    function editText(element) {
        const originalText = element.getAttribute('data-original');
        const input = document.createElement('input');
        input.type = 'text';
        input.value = originalText;
        input.style.width = '100%'; // Adjust width as needed

        // Replace the span with the input field
        element.innerHTML = '';
        element.appendChild(input);
        input.focus();

        // Handle blur event to revert back to text
        input.addEventListener('blur', function() {
            const newText = input.value || originalText; // Use original if empty
            element.innerHTML = newText;
            element.setAttribute('data-original', newText); // Update the original data
        });

        // Optional: Handle Enter key to blur the input
        input.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                input.blur();
            }
        });
    }
    </script>
   </body>
</html>
