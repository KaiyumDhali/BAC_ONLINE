@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\DB;

    $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data['company_name']     = $companySetting->company_name ?? '';
    $data['company_address']  = $companySetting->company_address ?? '';
    $data['factory_address']  = $companySetting->factory_address ?? '';
    $data['company_mobile']   = $companySetting->company_mobile ?? '';
    $data['company_logo_one'] = $companySetting->company_logo_two ?? '';

    $imagePath = $data['company_logo_one'] ? public_path(Storage::url($data['company_logo_one'])) : '';
    $imageDataUri = '';
    if($data['company_logo_one'] && $imagePath && file_exists($imagePath)){
        $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
    }

   
    
@endphp


<!DOCTYPE html>
<html>
<head>
    <title>Replace Report</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #eee; }
        .text-right { text-align: right; }
    </style>
    <style>
    @page { margin: 10mm 10mm 18mm 10mm; footer: page-footer; }
    body { font-family: kalpurush, 'Kalpurush', sans-serif; font-size: 14px; color:#000; }
    .center { text-align:center; }
    .right { text-align:right; }
    .bold { font-weight: bold; }
    body, table, th, td, div, span, p, b, strong, h1,h2,h3,h4,h5,h6, small, li {
        font-family: 'kalpurush' !important;
    }
    .header-table { width:100%; border-collapse:collapse; margin-bottom: 4px; }
    .logo-cell { width:18%; vertical-align: top; }
    .title-cell { width:64%; vertical-align: top; }
    .spacer-cell{ width:18%; }
    .company-name { font-size: 16px; letter-spacing: .2px; }
    .company-address { font-size: 10px; line-height: 1.25; }
    .invoice-title { display:inline-block; border: 1px solid #000; padding: 3px 14px; font-weight: bold; margin-top: 4px; font-size: 14px; }
    .info-wrap { width:100%; border-collapse:collapse; margin-top: 6px; }
    .info-left { width:60%; vertical-align: top; }
    .info-right{ width:40%; vertical-align: top; }
    .section-h { font-weight:bold; font-size: 14px; margin: 10px 0 4px; }
    table.report { width:100%; border-collapse:collapse; border:1px solid #000; }
    table.report th, table.report td { border:1px solid #000; padding:4px 6px; }
    table.report thead th { text-align:center; font-weight:bold; }
    table.report tbody td { vertical-align: middle; }
    .striped tbody tr:nth-child(even) td { background:#efefef; }
    table.summary { width:100%; border-collapse:collapse; margin-top:16px;  }
    table.summary td { border:1px solid #000; padding:4px 6px; }
    table.summary td:first-child { width:75%; }
    table.summary td:last-child { width:25%; text-align:right; font-weight:bold; }
    .footer-small { font-size: 12px; }
    .sig-table { width:100%; border-collapse:collapse; margin-top: 2px; }
    .sig-line { border-top:1px solid #000; width:180px; padding-top:3px; font-weight:bold; text-align:center; }
    .sig-gap { width:auto; }
.narration-box {
    display: block;       /* block হিসেবে force করা */
    margin: 15px 0 0 0;   /* উপরের margin বড় করা, নিচের 0 */
    padding-top: 5px;     /* উপরের padding ছোট করে */
    font-size: 14px;      /* optional, text বড় করতে চাইলে */
    line-height: 1.5;     /* spacing ঠিক রাখতে */
    color: #000;          /* optional, text color */
}
</style>
</head>
<body>
<table class="header-table">
<tr style="border: none;">
    <td class="logo-cell" style="border: none;">
        @if($imageDataUri)
            <img src="{{ $imageDataUri }}" style="height:45px;" alt="logo">
        @endif
    </td>
    <td class="title-cell center" style="border: none;">
        <div class="company-name" style="text-transform:uppercase;">{{ $data['company_name'] }}</div>
        <div class="company-address">
            {{ $data['company_address'] }}<br>{{ $data['company_mobile'] }}
        </div>
        <div class="invoice-title">{{ $title }}</div>
    </td>
    <td class="spacer-cell" style="border: none;"></td>
</tr>
</table>
<h3>Party Wise Replace Report</h3>

<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Invoice</th>
            <th>Type</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Size</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
    $totalQty = 0;
    $totalAmount = 0;
@endphp
        @foreach($sales as $row)
        @php
    $qty = $row->quantity > 0 ? $row->quantity : $row->inquantity;

    $totalQty += $qty;
    $totalAmount += $row->total_amount;
@endphp
        <tr>
             <td>{{ $loop->iteration }}</td>
             <td>{{ \Carbon\Carbon::parse($row->date)->format('Y-m-d') }}</td>
            <td>{{ $row->invoice_no }}</td>
            <td>
                @if($row->invoice_type == 'CLIENTRECEIVED')
                    Received
                @elseif($row->invoice_type == 'CLIENTDELEVERY')
                    Delivery
                @else
                    {{ $row->invoice_type }}
                @endif
            </td>
            <td>{{ $row->party_name }}</td>
            <td>{{ $row->product_name }}</td>
            <td>{{ $row->size }}</td>
            <td class="text-right">
                {{ $row->quantity > 0 ? $row->quantity : $row->inquantity }}
            </td>
            <td class="text-right">{{ number_format($row->total_amount, 2) }}</td>
        </tr>

        @endforeach
    </tbody>
            <tr style="font-weight: bold; background: #f2f2f2;">
    <td colspan="7" class="text-right">Total</td>
    <td class="text-right">{{ number_format($totalQty, 2) }}</td>
    <td class="text-right">{{ number_format($totalAmount, 2) }}</td>
</tr>
</table>

<br>

@if(request('status') == 11)

    {{-- ================= PENDING VIEW (status = 11) - SIZE WISE ================= --}}
    <table>
        <thead>
            <tr>
                <th>Size</th>
                <th>Category</th>
                <th>Total Pending Received Qty</th>
                <th>Total Pending Delivery Qty</th>
                <th>Total Pending Balance Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sizeSummary as $item)
            <tr>
                <td>{{ $item->size_name }}</td>
                <td>{{ $item->category_name }}</td>
                <td class="text-right">{{ $item->pendingRecv }}</td>
                <td class="text-right">{{ $item->pendingDlv }}</td>
                <td class="text-right">{{ $item->pendingRecv - $item->pendingDlv }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    {{-- ================= PENDING VIEW (status = 11) - OVERALL ================= --}}
    <table>
        <tr>
            <td><b>Total Pending Received Qty:</b> {{ $pendingReceivedQty }}</td>
            <td><b>Total Pending Delivery Qty:</b> {{ $pendingDeliveryQty }}</td>
            <td><b>Total Pending Balance Qty:</b> {{ $pendingBalanceQty }}</td>
        </tr>
    </table>

@else

    {{-- ================= DEFAULT / APPROVED VIEW ================= --}}
    <table>
        <thead>
            <tr>
                <th>Size</th>
                <th>Category</th>
                <th>Total Received</th>
                <th>Pending Delivery</th>
                <th>Approve Delivery</th>
                <th>Approve by Value Adjustment</th>
                <th>Balance Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sizeSummary as $item)
            <tr>
                <td>{{ $item->size_name }}</td>
                <td>{{ $item->category_name }}</td>
                <td class="text-right">{{ $item->received_qty }}</td>
                <td class="text-right">{{ $item->pendingDlv }}</td>
                <td class="text-right">{{ $item->approvedDlv }}</td>
                <td class="text-right">{{ $item->approved_qty }}</td>
                <td class="text-right">
                    {{ $item->received_qty - ($item->pendingDlv + $item->approvedDlv + $item->approved_qty) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <table>
        <tr>
            <td><b>Total Received:</b> {{ $totalReceivedQty }}</td>
            <td><b>Pending Delivery:</b> {{ $pendingDeliveryQty }}</td>
            <td><b>Approve Delivery:</b> {{ $approvedDeliveryQty }}</td>
            <td><b>Approve by Value Adjustment:</b> {{ $totalApprovedQty }}</td>
            <td><b>Balance Qty:</b> {{ $blanceQty }}</td>
        </tr>
    </table>

@endif
</body>
</html>