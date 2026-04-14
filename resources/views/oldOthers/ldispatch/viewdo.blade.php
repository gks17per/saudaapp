<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DO for {{ ucwords($dispatch->consignee->name) }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


    <style>
        :root {
            --primary: #d32f2f;
            --secondary: #1a2a3a;
            --lightBlue: #13a2e5;
            --lightDark: #686868;
            --black: #353535;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }

        .no-print-zone {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .btn-custom {
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            border: none;
        }

        .btn-print {
            background: #fff;
            border: 1px solid var(--secondary);
        }

        .btn-pdf {
            background: var(--secondary);
            color: #fff;
        }

        .btn-edit {
            background: var(--lightBlue);
            color: #fff;
        }

        .btn-back {
            background: var(--lightDark);
            color: #fff;
        }

        .po-container {
            background: white;
            /*width: 210mm;*/
            width: 100%;
            margin: auto;
            padding: 12mm;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--lightBlue);
            padding-bottom: 10px;
        }

        .logo h1 {
            margin: 0;
            color: var(--primary);
            font-size: 30px;
            font-weight: 800;
        }

        .company-top-info {
            text-align: right;
            font-size: 11px;
            line-height: 1.4;
        }

        .po-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border: 1.5px solid var(--black);
            margin: 20px 0 10px 0;
            padding: 6px;
            color: #03aeef;
        }

        .address-section {
            display: flex;
            border: 1px solid var(--black);
            margin-bottom: 10px;
        }

        .address-block {
            flex: 1;
            padding: 12px;
            font-size: 13px;
            border-right: 1px solid var(--black);
        }

        .address-block:last-child {
            border-right: none;
        }

        .address-block strong.label {
            display: block;
            margin-bottom: 4px;
            text-decoration: underline;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid var(--black);
            padding: 5px;
        }

        th {
            background: #f4f4f4;
        }

        .total-row {
            font-weight: bold;
            background: #fafafa;
        }

        .tc-box {
            border: 1px solid #ddd;
            padding: 10px;
            font-size: 12px;
            margin-top: 15px;
        }

        .signature-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 50px;
            text-align: center;
        }

        .sig-box {
            border-top: 1px solid var(--black);
            padding-top: 5px;
            font-size: 10px;
            font-weight: bold;
        }

        @media (max-width: 576px) {
            .btn-custom {
                width: 48%;
                font-size: 13px;
                padding: 10px;
            }
        }


        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .no-print-zone {
                display: none;
            }

            .po-container {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    {{-- PRINT / PDF BUTTONS (EXACT DESIGN POSITION) --}}
    <div class="no-print-zone">
        <button class="btn-custom btn-print" onclick="window.print()">Print Document</button>
        <button class="btn-custom btn-pdf" onclick="downloadAsPDF()">Download PDF</button>
        <a href="{{ route('ldispatch.edit', $dispatch->id) }}" class="btn-custom btn-edit text-center"
            role="button">Edit Do</a>
        <button class="btn-custom btn-back" onclick="window.history.back();" role="button">Back</button>
    </div>

    <div class="po-container" id="printable-po">

        <header>
            <div class="logo">
                <img src="{{ asset('assets/image/do_logo/ar_logo.webp') }}" alt="Logo" width="100px">
            </div>
            <div class="company-top-info">
                <strong>AR ENTERPRISES</strong><br>
                A/10 Maul Shree Vihar, VIP Road,
                Raipur (C.G.) - 492006<br>
                GST: 22AAVFA2967M2ZV
            </div>
        </header>

        <div class="po-title">TMT DISPATCH ORDER</div>

        {{-- EXACT POSITION --}}
        <div style="font-size: 13px; margin-bottom: 10px; text-align: center;">
            <strong>DO No:</strong> {{ strtoupper($dispatch->do_number) }} &nbsp; | &nbsp;
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }} &nbsp; | &nbsp;
            <strong>Order By:</strong> {{ ucwords($dispatch->order_book_by) }}
        </div>

        <div class="address-section">
            <div class="address-block">
                <strong class="label" style="color: #03aeef;">Billing details:</strong>
                <strong>{{ ucwords($dispatch->buyer->name) }}</strong><br>
                GST No: {{ strtoupper($dispatch->buyer->gst) }}<br>
                {{ ucwords($dispatch->buyer->address) }}
            </div>

            <div class="address-block">
                <strong class="label" style="color: #03aeef;">Delivery details:</strong>
                <strong>{{ ucwords($dispatch->consignee->name) }}</strong><br>
                GST No: {{ strtoupper($dispatch->consignee->gst) }}<br>
                {{ ucwords($dispatch->delivery_address ?: $dispatch->consignee->address) }}<br>
                @if (!empty($dispatch->contact_person_number))
                    {{ ucwords($dispatch->contact_person_number) }}
                @endif
            </div>
        </div>

        <table >
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Item</th>
                    <th class="text-center">Qty(Mt.)</th>
                    <th class="text-center">Unit</th>
                    <th class="text-center">Brand</th>
                    <th class="text-center">Basic</th>
                    <th class="text-center">Gauge|Loading</th>
                    <th class="text-center">Rate(Rs/Mt)</th>
                    <th class="text-center">Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($dispatch->products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ strtoupper($product->item) }}</td>
                        <!-- <td class="text-center">{{ $product->qty }}</td> -->
                        <td class="text-center qty-cell" data-qty="{{ $product->qty }}">
                            {{ $product->qty }}
                        </td>

                        <td class="text-center">MT</td>
                        <td class="text-center">{{ ucwords($dispatch->brand) }}</td>
                        <td class="text-center">
                            {{ $product->ubasic !== null && $product->ubasic > 0 ? number_format($product->ubasic, 2) : number_format($dispatch->basic_rate, 2) }}
                        </td>
                        <td class="text-center">{{ number_format($product->gauge, 0) }} |
                            {{ number_format($dispatch->loading, 0) }}</td>
                        <td class="text-start rate-cell"
                            data-rate="{{ (is_null($product->ubasic) || $product->ubasic == 0 ? $dispatch->basic_rate : $product->ubasic) + $product->gauge + $dispatch->loading }}">
                            ₹
                            {{ number_format((is_null($product->ubasic) || $product->ubasic == 0 ? $dispatch->basic_rate : $product->ubasic) + $product->gauge + $dispatch->loading, 2) }}
                        </td>

                        <td class="text-start amount-cell">₹ 0.00</td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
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
                <!-- EXTRA INFO ROWS (before total) -->
                <tr>
                    <td colspan="2" class="total-row text-center">TOTAL QTY</td>
                    <td colspan="2" class="total-row text-center">
                        {{ number_format($dispatch->products->sum('qty'), 3) }} MT</td>
                    <td colspan="3"></td>
                    <td class="text-start">
                        <strong>Insurance - </strong>₹{{ number_format($dispatch->insurance, 0) }}/Mt
                    </td>
                    <td class="text-start" id="insurance-amount" data-insurance="{{ $dispatch->insurance }}">
                        ₹ 0.00
                    </td>

                </tr>

                <tr>
                    <td colspan="7"></td>
                    <td class="total-row text-start">Total Amount</td>
                    <td class="total-row text-start" id="total-amount">₹ 0.00</td>
                </tr>

                <!--<tr>
                    <td colspan="7"></td>
                    <td class="text-start"><strong>SGST @ 9%</strong></td>
                    <td class="text-start" id="sgst-amount">₹ 0.00</td>
                </tr> -->

                <tr>
                    <td colspan="7" class="text-center" id="tax-breakup">
                        SGST@9% = ₹ 0.00 | CGST@9% = ₹ 0.00 | IGST@18% = ₹ 0.00
                    </td>
                    <td class="text-start"><strong>Total Tax</strong></td>
                    <td class="text-start" id="total-tax">₹ 0.00</td>
                </tr>

                <!-- FINAL TOTAL -->
                <tr class="total-row">
                    <td colspan="8" class="text-center">GRAND TOTAL <small>(Approx.)</small></td>
                    <td class="text-start" id="grand-total">₹ 0.00</td>
                </tr>

                <!-- Note -->
                <tr style="background: #fffde6;">
                    <td colspan="1" class="text-center fw-bold">Note :: </td>
                    <td colspan="6" class="text-center">
                        <span>
                            @if ($ubasic_mt > 0)
                                <strong>{{ $basic_mt }} MT</strong> ( ₹ {{ number_format($basic, 2) }} ) |
                                <strong>{{ $ubasic_mt }} MT</strong> ( ₹ {{ number_format($ubasic, 2) }} )
                            @else
                                <strong>{{ $basic_mt }} MT</strong> ( ₹ {{ number_format($basic, 2) }} )
                            @endif
                        </span>
                    </td>
                    <td colspan="2" class="text-center">
                        <strong>Freight</strong> : Ex-Raipur | <strong>TCS</strong> : NA
                    </td>
                </tr>
            </tfoot>
        </table>


        <div style="font-size: 13px; margin-bottom: 15px; margin-top: 15px;">
            <strong>Amount in words:</strong>
            <span id="amount-in-words"></span>
        </div>

        <div style="font-size: 13px; margin-bottom: 15px; margin-top: 15px; color: red;">
            <strong>Note** - </strong>
            <span> Kindly verify and calculate the exact amounts at your end.</span>
        </div>



        <div class="tc-box">
            <strong>Terms & Conditions:</strong><br>
            Payment : {{ ucwords($dispatch->ptype ?: 'N/A') }}<br>
            Validity : <br>
            Delivery : {{ ucwords($dispatch->delivery_tc ?: 'N/A') }}<br>
            Unloading : Born by Consignee<br>
            Quantity Tolerance : Should be ± 5% variation<br>
            Weight Tolerance : N/A<br>
            Test Certificate Provided<br>
            If any Change of Taxations in that case, same will be applicable in time of Dispatch of
            Material.
        </div>

        <!--<div class="signature-section">
            <div class="sig-box">Prepared By</div>
            <div class="sig-box">Sales</div>
            <div class="sig-box">Accounts</div>
            <div class="sig-box">Authorised Signatory</div>
        </div>-->

    </div>

    {{-- EXISTING EDIT / BACK / APPROVE / MODALS REMAIN SAME --}}


    <script>
        function downloadAsPDF() {
            const element = document.getElementById('printable-po');
            html2pdf().set({
                margin: [8, 5, 8, 5],
                filename: 'Purchase_Order.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            }).from(element).save();
        }
    </script>


    <script>
        const grandTotal = {{ round($dispatch->products->sum(fn($p) => $p->qty * $p->rate)) }};

        function numberToWordsIndian(num) {
            const words = [
                '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven',
                'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen',
                'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'
            ];

            const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

            if (num === 0) return 'Zero';

            function convert(n) {
                let str = '';

                if (n >= 10000000) {
                    str += convert(Math.floor(n / 10000000)) + ' Crore ';
                    n %= 10000000;
                }
                if (n >= 100000) {
                    str += convert(Math.floor(n / 100000)) + ' Lakh ';
                    n %= 100000;
                }
                if (n >= 1000) {
                    str += convert(Math.floor(n / 1000)) + ' Thousand ';
                    n %= 1000;
                }
                if (n >= 100) {
                    str += convert(Math.floor(n / 100)) + ' Hundred ';
                    n %= 100;
                }
                if (n > 0) {
                    if (n < 20) {
                        str += words[n];
                    } else {
                        str += tens[Math.floor(n / 10)] + ' ' + words[n % 10];
                    }
                }

                return str.trim();
            }

            return convert(num);
        }

        document.getElementById('amount-in-words').innerText =
            numberToWordsIndian(grandTotal) + ' Rupees Only/-';
    </script>


    <script>
        function formatIndianNumber(num) {
            return num.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    </script>

    <script>
        function calculateAmounts() {
            let materialAmount = 0;
            let totalQty = 0;

            // Material calculation
            document.querySelectorAll('tbody tr').forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-cell')?.dataset.qty || 0);
                const rate = parseFloat(row.querySelector('.rate-cell')?.dataset.rate || 0);

                const amount = qty * rate;

                totalQty += qty;
                materialAmount += amount;

                row.querySelector('.amount-cell').innerText =
                    '₹ ' + formatIndianNumber(amount);
            });

            // Insurance
            const insuranceRate = parseFloat(
                document.getElementById('insurance-amount')?.dataset.insurance || 0
            );
            const insuranceAmount = totalQty * insuranceRate;

            document.getElementById('insurance-amount').innerText =
                '₹ ' + formatIndianNumber(insuranceAmount);

            // Total Amount (material + insurance)
            const totalAmount = materialAmount + insuranceAmount;
            document.getElementById('total-amount').innerText =
                '₹ ' + formatIndianNumber(totalAmount);

            // Tax calculation
            const sgst = totalAmount * 0.09;
            const cgst = totalAmount * 0.09;
            const igst = 0; // change later if applicable

            // Tax breakup text
            document.getElementById('tax-breakup').innerHTML =
                `<strong>SGST@9% =</strong> ₹ ${formatIndianNumber(sgst)}  /  ` +
                `<strong>CGST@9% =</strong> ₹ ${formatIndianNumber(cgst)}  /  ` +
                `<strong>IGST@18% =</strong> ₹ ${formatIndianNumber(igst)}`;

            // Total tax
            const totalTax = sgst + cgst + igst;
            document.getElementById('total-tax').innerText =
                '₹ ' + formatIndianNumber(totalTax);

            // Grand total
            const grandTotal = totalAmount + totalTax;
            document.getElementById('grand-total').innerText =
                '₹ ' + formatIndianNumber(grandTotal);

            // Amount in words
            document.getElementById('amount-in-words').innerText =
                numberToWordsIndian(Math.round(grandTotal)) + ' Rupees Only/-';
        }

        document.addEventListener('DOMContentLoaded', calculateAmounts);
    </script>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
