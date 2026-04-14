<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order for {{ ucwords($dispatch->consignee->name) }}</title>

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
            font-size: 12px;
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
        <a href="{{ route('po.edit', $dispatch->id) }}" class="btn-custom btn-edit text-center" role="button">Edit Do</a>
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

        <div class="po-title">{{ strtoupper($dispatch->brand_type) }} PURCHASE ORDER</div>

        {{-- EXACT POSITION --}}
        <div style="font-size: 13px; margin-bottom: 10px; text-align: center;">
            <strong>PO No:</strong> {{ strtoupper($dispatch->do_number) }} &nbsp; | &nbsp;
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($dispatch->date)->format('d-M-Y') }} &nbsp; | &nbsp;
            <strong>Booked By:</strong> {{ ucwords($dispatch->order_book_by) }}
        </div>

        <div class="address-section">
            <div class="address-block">
                <strong class="label">Supplier details:</strong>
                <strong>{{ ucwords($dispatch->poto->name) }}</strong><br>
                GST No: {{ strtoupper($dispatch->poto->gst) }}<br>
                {{ ucwords($dispatch->poto->address) }}
            </div>

            <div class="address-block">
                <strong class="label">Billing details:</strong>
                <strong>{{ ucwords($dispatch->buyer->name) }}</strong><br>
                GST No: {{ strtoupper($dispatch->buyer->gst) }}<br>
                {{ ucwords($dispatch->buyer->address) }}
            </div>

            <div class="address-block">
                <strong class="label">Delivery details:</strong>
                <strong>{{ ucwords($dispatch->consignee->name) }}</strong><br>
                GST No: {{ strtoupper($dispatch->consignee->gst) }}<br>
                {{ ucwords($dispatch->delivery_address ?: $dispatch->consignee->address) }}<br>
                @if (!empty($dispatch->contact_person_number))
                    {{ ucwords($dispatch->contact_person_number) }}
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">S.No</th>
                    <th class="text-center">Item Description</th>
                    <th class="text-center">Qty (MT)</th>
                    <th class="text-center">Unit</th>
                    <th class="text-center">Brand</th>
                    <th class="text-center">Basic Rate</th>
                    <th class="text-center">Amount</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($dispatch->products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ ucwords($product->item) }}</td>
                        <td class="text-center">{{ $product->qty }}</td>
                        <td class="text-center">{{ ucwords($product->unit) }}</td>
                        <td class="text-center">{{ ucwords($dispatch->brand_type) }}</td>
                        <td class="text-center">{{ number_format($product->rate, 2) }}</td>
                        <td class="text-center">₹{{ number_format($product->qty * $product->rate, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <!-- EXTRA INFO ROWS (before total) -->
                <tr>
                    <td colspan="2" class="total-row text-center">TOTAL</td>
                    <td class="total-row text-center">{{ number_format($dispatch->products->sum('qty'), 3) }}</td>
                    <td colspan="2"></td>
                    <td class="text-center"><strong>SGST @ 9%</strong></td>
                    <td class="text-center">Included</td>
                </tr>

                <tr>
                    <td colspan="5"></td>
                    <td class="text-center"><strong>CGST @ 9%</strong></td>
                    <td class="text-center">Included</td>
                </tr>

                <tr>
                    <td colspan="5"></td>
                    <td class="text-center"><strong>IGST @ 18%</strong></td>
                    <td class="text-center">NA</td>
                </tr>

                <tr>
                    <td colspan="5"></td>
                    <td class="text-center"><strong>Freight</strong></td>
                    <td class="text-center">Ex-Raipur</td>
                </tr>

                <tr>
                    <td colspan="5"></td>
                    <td class="text-center"><strong>TCS</strong></td>
                    <td class="text-center">NA</td>
                </tr>

                <!-- FINAL TOTAL -->
                <tr class="total-row">
                    <td colspan="6" class="text-center">GRAND TOTAL</td>
                    <td class="text-center">
                        ₹{{ number_format($dispatch->products->sum(fn($p) => $p->qty * $p->rate), 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>


        <div style="font-size: 13px; margin-bottom: 15px; margin-top: 15px;">
            <strong>Amount in words:</strong>
            <span id="amount-in-words"></span>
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
