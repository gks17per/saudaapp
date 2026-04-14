<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>viewdo Bill for {{ ucwords($viewdo->do->consignee_name) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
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
                        <img src="{{ asset('assets/image/do_logo/ar_logo.webp') }}" alt="Logo" width="100px">
                    </div>
                    <div class="pt-2" style="font-size: 12px;">
                        <strong>DO No: </strong>
                        {{ strtoupper($viewdo->do->do_number) }}
                    </div>
                </div>
                <div class="col-2" style="text-align: center;align-content: center;">
                </div>
                <div class="col-5" style="align-content: center;">
                    <div class="float-end pt-3 pe-3" style="font-size: 12px;">
                        <address style="margin-bottom: 0;">
                            <span style="font-size: 12px;"><strong>AR ENTERPRISES : DO</strong></span><br>
                            <span style="font-size: 14px;"><strong>Date:
                                </strong>{{ \Carbon\Carbon::parse($viewdo->do_date)->format('d-M-Y') }}</span><br>
                            <span style="font-size: 14px;"><strong>Booked By:
                                </strong>{{ $viewdo->order->order_by }}</span><br>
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
                            <strong>Buyer Name : {{ ucwords($viewdo->party->name) }}</strong><br>
                            <strong>Buyer Address : </strong>{{ ucwords($viewdo->party->address) }}<br>
                            <strong>GST No : </strong>{{ strtoupper($viewdo->party->gst) }}<br>
                        </address>
                    </div>
                </div>
                <div class="col-2">
                    <!-- Blank Area -->
                </div>
                <div class="col-5">
                    <div class="" style="font-size: 14px;">
                        <address style="margin-bottom: 0;">
                            <strong>
                                Consignee Name :
                                <span class="editable" style="font-weight: normal;"
                                    data-original="{{ ucwords($viewdo->do->consignee_name) }}"
                                    ondblclick="editText(this)">
                                    {{ ucwords($viewdo->do->consignee_name) }}
                                </span>
                            </strong><br>
                            <strong>
                                Consignee Address :
                                <span class="editable" style="font-weight: normal;"
                                    data-original="{{ ucwords($viewdo->do->consignee_address) }}"
                                    ondblclick="editText(this)">
                                    {{ ucwords($viewdo->do->consignee_address) }}
                                </span>
                            </strong><br>
                            <strong>
                                GST No :
                                <!-- <span style="font-weight: normal;">
                                    {{ strtoupper($viewdo->do->consignee_gst) }}
                                </span> -->
                                <span class="editable" style="font-weight: normal;"
                                    data-original="{{ strtoupper($viewdo->do->consignee_gst) }}"
                                    ondblclick="editText(this)">
                                    {{ strtoupper($viewdo->do->consignee_gst) }}
                                </span>
                            </strong>
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3" style="font-size: 14px;">
            <address style="margin-bottom: 0;">
                <hr style="margin: 10px 0;">
                <strong>
                    <span class="editable" style="font-weight: normal;" data-original="Delivery Address"
                        ondblclick="editText(this)">
                        Delivery Address
                    </span> :
                    <span class="editable" style="font-weight: normal;"
                        data-original="{{ ucwords($viewdo->consignee->delivery_address ?? '-') }}"
                        ondblclick="editText(this)">
                        {{ ucwords($viewdo->consignee->delivery_address ?? '-') }}
                    </span>
                </strong><br>
                <strong>
                    <span class="editable" style="font-weight: normal;" data-original="Contact Person"
                        ondblclick="editText(this)">
                        Vehical Detail
                    </span> :
                    <span class="editable" style="font-weight: normal;"
                        data-original="{{ ucwords($viewdo->do->vehicle_detail ?? '-') }}" ondblclick="editText(this)">
                        {{ ucwords($viewdo->do->vehicle_detail ?? '-') }}
                    </span>
                </strong><br>
            </address>
        </div>
        <!-- Buyer and  Consignee Starts-->

        @php
            $sizes = [
                '6mm' => [
                    'qty' => $viewdo->size_6mm,
                    'remark' => $viewdo->do->extra->remark_6mm,
                    'gauge' => $viewdo->do->extra->gauge_6mm,
                ],
                '8mm' => [
                    'qty' => $viewdo->size_8mm,
                    'remark' => $viewdo->do->extra->remark_8mm,
                    'gauge' => $viewdo->do->extra->gauge_8mm,
                ],
                '10mm' => [
                    'qty' => $viewdo->size_10mm,
                    'remark' => $viewdo->do->extra->remark_10mm,
                    'gauge' => $viewdo->do->extra->gauge_10mm,
                ],
                '12mm' => [
                    'qty' => $viewdo->size_12mm,
                    'remark' => $viewdo->do->extra->remark_12mm,
                    'gauge' => $viewdo->do->extra->gauge_12mm,
                ],
                '16mm' => [
                    'qty' => $viewdo->size_16mm,
                    'remark' => $viewdo->do->extra->remark_16mm,
                    'gauge' => $viewdo->do->extra->gauge_16mm,
                ],
                '20mm' => [
                    'qty' => $viewdo->size_20mm,
                    'remark' => $viewdo->do->extra->remark_20mm,
                    'gauge' => $viewdo->do->extra->gauge_20mm,
                ],
                '25mm' => [
                    'qty' => $viewdo->size_25mm,
                    'remark' => $viewdo->do->extra->remark_25mm,
                    'gauge' => $viewdo->do->extra->gauge_25mm,
                ],
                '28mm' => [
                    'qty' => $viewdo->size_28mm,
                    'remark' => $viewdo->do->extra->remark_28mm,
                    'gauge' => $viewdo->do->extra->gauge_28mm,
                ],
                '32mm' => [
                    'qty' => $viewdo->size_32mm,
                    'remark' => $viewdo->do->extra->remark_32mm,
                    'gauge' => $viewdo->do->extra->gauge_32mm,
                ],
            ];
        @endphp


        <!-- Product Table Start-->
        <div class="col-12 pt-3 pb-1" style="margin: auto;">
            <div class="row" style="margin: auto;">
                <div class="col-12">
                    <table class="table table-sm table-bordered border-dark"
                        style="text-align: center;font-size: 14px;">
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
                            @php $row = 1; @endphp



                            @foreach ($sizes as $label => $item)
                                @if ($item['qty'] > 0)
                                    <tr>
                                        <th scope="row">{{ $row++ }}</th>
                                        <td class="no-line">TMT {{ $label }}</td>
                                        <td class="no-line">{{ ucwords($item['remark']) }}</td>
                                        <td class="no-line">{{ $item['qty'] }}</td>
                                        <td class="no-line">MT</td>
                                        <td class="no-line">{{ ucwords($viewdo->order->brand_type) }}</td>
                                        <td class="no-line">
                                            {{ number_format($item['gauge'], 0) }} |
                                            {{ number_format($viewdo->do->loading, 0) }}
                                        </td>
                                        <td class="no-line">
                                            Rs.
                                            {{ number_format($viewdo->order->basic_rate + $item['gauge'] + $viewdo->do->loading, 2) }}
                                        </td>
                                    </tr>
                                @endif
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
                                <td class="no-line bg-light">
                                    <strong>{{ number_format($viewdo->total_qty, 2) }}</strong>
                                </td>
                                <td class="no-line bg-light">MT</td>
                                <td class="no-line"></td>
                                <td class="no-line text-end"><strong>Insurance</strong></td>
                                <td class="no-line">{{ number_format($viewdo->do->insurance, 0) }}</td>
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
                                <td class="no-line bg-light"><strong>{{ ucwords($viewdo->do->billing_via) }}</strong>
                                </td>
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
                                <td class="no-line"><strong>{{ ucwords($viewdo->do->freight) }}</strong></td>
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
                                <td class="no-line"><strong><span>Basic :
                                            {{ number_format($viewdo->order->basic_rate, 2) }}</span></strong></td>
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
                            If any Change of Taxations in that case, same will be applicable in time of viewdo of
                            Material.
                        </address>
                    </div>
                </div>
                <div class="col-4 m-auto">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('success') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Please check the following errors:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="row m-auto mb-3">
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto ">
                            <a href="{{ route('primary_tmt.sale_edit', $viewdo->id) }}"
                                class="btn btn-primary btn-block no-print" role="button">Edit Do</a>
                        </div>
                        <div class="d-grid col-md-3 mt-2 mb-2 m-auto">
                            <button class="btn btn-dark btn-block no-print" onclick="window.history.back();"
                                role="button">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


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
