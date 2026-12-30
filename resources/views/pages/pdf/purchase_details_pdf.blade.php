{{-- resources/views/reports/purchase_details_pdf.blade.php --}}
{{-- mpdf দিয়ে রেন্ডার করার জন্য বানানো — flexbox/grid নেই, শুধু table layout --}}
@php
    use Carbon\Carbon;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Details Report</title>
    <style>
        @page {
            margin: 30px 20px 60px 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        header {
           
        }

        footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 30px;
            font-size: 9px;
            text-align: center;
            color: #555;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            margin: 4px 0 0 0;
        }

        .filter-info {
            font-size: 9px;
            color: #333;
            margin: 4px 0 10px 0;
        }

        .filter-info span {
            margin-right: 15px;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.report-table th,
        table.report-table td {
            border: 1px solid #999;
            padding: 4px 5px;
        }

        table.report-table thead th {
            background-color: #e9e9e9;
            text-align: center;
            font-weight: bold;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        tr.total-row td {
            background-color: #e9e9e9;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            color: #b00000;
            padding: 10px;
        }
    </style>
</head>
<body>

 @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        <h5 class="pdf_title">Purchase Details Report</h5>
        @if ($from_date == $to_date)
            <p>{{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }}</p>
        @else
            <p>From {{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($to_date)->translatedFormat('d F Y') }}</p>
        @endif
    </div>
    <!-- <header>
        <p class="company-name">{{ $company_name ?? config('app.name') }}</p>
        <p class="report-title">Purchase Details Report</p>
        <p class="filter-info">
            <span>From: {{ request('from_date') ?? Carbon::now()->toDateString() }}</span>
            <span>To: {{ request('to_date') ?? Carbon::now()->toDateString() }}</span>
            @if(request('customer_id') && isset($customer_name))
                <span>Customer: {{ $customer_name }}</span>
            @endif
            @if(request('category_id') && isset($category_name))
                <span>Category: {{ $category_name }}</span>
            @endif
        </p>
    </header> -->

    <footer>
        Printed on: {{ Carbon::now()->format('Y-m-d h:i A') }} &nbsp; | &nbsp; Page {PAGENO} of {nbpg}
    </footer>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width:8%">Date</th>
                <th style="width:8%">Invoice No</th>
                <th style="width:20%">Customer</th>
                <th style="width:22%">Product</th>
                <th style="width:6%" class="text-end">Qty</th>
                <!-- <th style="width:8%" class="text-end">Pur. Price</th> -->
                <th style="width:8%" class="text-end">Unit Price</th>
                <th style="width:10%" class="text-end">Total</th>
                <th style="width:8%" class="text-end">Paid</th>
                <th style="width:7%" class="text-center">Payment Type</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sum_total_qty = 0;
                $sum_total_pur = 0;
                $sum_total_up = 0;
                $sum_total_amount = 0;
                $sum_total_paid = 0;
            @endphp

            @forelse ($sales as $row)
                <tr>
                    <td>{{ Carbon::parse($row->date)->format('Y-m-d') }}</td>
                    <td>{{ $row->invoice_no }}</td>
                    <td>{{ $row->party_name }}</td>
                    <td>{{ $row->product_name }}</td>
                    <td class="text-end">{{ number_format($row->quantity, 2) }}</td>
                    <!-- <td class="text-end">{{ number_format($row->purchase_price, 2) }}</td> -->
                    <td class="text-end">{{ number_format($row->unit_price, 2) }}</td>
                    <td class="text-end">{{ number_format($row->total_amount, 2) }}</td>
                    <td class="text-end">{{ number_format($row->paid_amount, 2) }}</td>
                    <td class="text-center">{{ $row->payment_type }}</td>
                </tr>
                @php
                    $sum_total_qty += $row->quantity;
                    $sum_total_pur += $row->purchase_price;
                    $sum_total_up += $row->unit_price;
                    $sum_total_amount += $row->total_amount;
                    $sum_total_paid += $row->paid_amount;
                @endphp
            @empty
                <tr>
                    <td colspan="10" class="no-data">No sales data found.</td>
                </tr>
            @endforelse

            @if(count($sales) > 0)
                <tr class="total-row">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">{{ number_format($sum_total_qty, 2) }}</td>
                    <td class="text-end">{{ number_format($sum_total_pur, 2) }}</td>
                    <td class="text-end">{{ number_format($sum_total_up, 2) }}</td>
                    <td class="text-end">{{ number_format($sum_total_amount, 2) }}</td>
                    <td class="text-end">{{ number_format($sum_total_paid, 2) }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>