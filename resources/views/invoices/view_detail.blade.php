<!DOCTYPE html>
<html>
<head>
    <title>Invoice Detail</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 90%; margin: 0 auto; }
        .header { border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .invoice-section { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        .total-box { border: 2px solid #000; padding: 10px; margin-top: 20px; }
        .footer { margin-top: 30px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Company Header -->
        <div class="header">
            <h2>INNOVATIVE WATER TECHNOLOGY & SOLUTION</h2>
            <p>PLOT NO 18/II, KHAYABAN E TARIQ, PHASE VI, DHA, DHA, KARACHI South Saddar Town<br>
               Tel: 00923115123892</p>
            
            @php
                if ($invoice->invoice_type_group == 'Sales'){
                    $companyCnic = settings('sellar_ntn');
                }
                else{
                    $companyCnic = settings('buyer_ntn');
                }
            @endphp
           
            <div style="float: right;">
                <p>NTN #: {{$companyCnic}}</p>
                <p>STRN #: -</p>
                <p>POS ID #: -</p>
            </div>
        </div>

        <!-- Invoice Details -->
        <div class="invoice-section">
            <div style="float: left; width: 60%;">
                <table>
                    <tr>
                        <td><strong>Invoice No.</strong></td>
                        <td>{{ $invoice->invoice_no }}</td>
                        <td><strong>Invoice Date</strong></td>
                        <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                    </tr>
                </table>
            </div>
            
            <div style="float: right; width: 35%;">
                <h3 style="background: #f0f0f0; padding: 5px;">SALES TAX INVOICE</h3>
                <p><strong>Terms of Payment:</strong> CASH</p>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="invoice-section">
            <div style="float: left; width: 60%;">
                <table>
                    <tr>
                        <td colspan="2"><strong>To:</strong> M/s {{ $invoice->buyer_seller_name }}</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Address:</strong> {{ $invoice->destination_address }}</td>
                    </tr>
                    <tr>
                        <td><strong>Telephone:</strong> 123</td>
                        <td><strong>N.T.N./C.N.I.C:</strong> {{ $invoice->ntn_cnic }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Invoice Items Table -->
        <div class="invoice-section">
            <table>
                <thead>
                    <tr>
                        <th>S. No.</th>
                        <th>Description</th>
                        <th>H S Code</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Amount</th>
                        <th>Discount</th>
                        <th>Net Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->invoice_items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->product_description }}</td>
                        <td>{{ $item->hsCode?->hs_code }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->rateInfo?->rate_desc }}</td>
                        <td>{{ $item->value_sales_excluding_st }}</td>
                        <td>{{ $item->discount ?? 0.00 }}</td>
                        <td>{{ $item->value_sales_excluding_st }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Section -->
        <div class="invoice-section">
            <div style="float: left; width: 60%;">
                <p><strong>Amount in Words:</strong> Rupees {{ numberToWords($invoice->total_retail_price) }} only.</p>
            </div>
            
            <div class="total-box" style="float: right; width: 35%;">
                <table>
                    <tr>
                        <td><strong>Gross Amount</strong></td>
                        <td>{{ $invoice->total_value_sales_excluding_st }}</td>
                    </tr>
                    <tr>
                        <td><strong>Discount</strong></td>
                        <td>{{ $invoice->discount ?? 0.00 }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Excluding Sales Tax Rs.</strong></td>
                        <td>{{ $invoice->total_value_sales_excluding_st }}</td>
                    </tr>
                    <tr>
                        <td><strong>Sales Tax Rs.</strong></td>
                        <td>{{ $invoice->total_sales_tax_applicable }}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Including Sales Tax Rs.</strong></td>
                        <td>{{ $invoice->total_retail_price }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div>
                <img src="{{ asset('images/fbr_logo.png') }}" alt="FBR Logo" width="150">
                <p>FBR Invoice #<br>{{ $invoice->invoice_no }}</p>
            </div>
            
            <div>
                <img src="{{ QrCode::size(150)->generate($invoice->invoice_no) }}" alt="QR Code">
            </div>
        </div>

        <p style="text-align: center; margin-top: 20px;">Powerd By: Switcher Techno - 0324-2419744 / 0335-3058349 - www.switcher techno.com</p>
    </div>
</body>
</html>