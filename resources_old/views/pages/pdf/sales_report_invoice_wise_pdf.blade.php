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

    // Totals
    $salesTotal  = $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    $invoiceNo = $stocks[0]->invoice_no ?? null;

    $receivedAmount = 0;
    $paidToCustomerAmount = 0;

    if($invoiceNo){
        $receivedAmount = (float) DB::table('finance_transactions')
            ->where('invoice_no', $invoiceNo)
            ->where('status', 0)
            ->where('invoice_type', 'PAYMENT')
            ->where('balance_type', 'Dr')
            ->sum('amount');

        $paidToCustomerAmount = (float) DB::table('finance_transactions')
            ->where('invoice_no', $invoiceNo)
            ->where('status', 0)
            ->where('invoice_type', 'PAYBACK')
            ->where('balance_type', 'Cr')
            ->sum('amount');

        $paymentNarration = $paymentNarration ?? DB::table('finance_transactions')
            ->where('invoice_no', $invoiceNo)
            ->where('status', 0)
            ->whereIn('invoice_type', ['PAYMENT','PAYBACK'])
            ->orderBy('id', 'desc')
            ->value('narration');
    }

    $netReceived = $receivedAmount - $paidToCustomerAmount;

    // Balances
    $previousBalance = (float)($previousBalance ?? 0);
    $afterInvoiceBalance = $previousBalance + $netTotal;
    $afterPaidBalance = $afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount;
    $absAfterPaid = abs($afterPaidBalance ?? 0);

    // Helper
    $previousBalanceText     = formatCurrency($previousBalance);
    $afterInvoiceBalanceText = formatCurrency($afterInvoiceBalance);
    $afterPaidBalanceText    = formatCurrency($afterPaidBalance);

    // Safe account fallback
    $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;
@endphp

<!DOCTYPE html>
<html lang="bn">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{ $data['company_name'] }}</title>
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
    .company-name { font-size: 16px; font-weight: bold; letter-spacing: .2px; }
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
</style>
</head>
<body>

{{-- HEADER --}}
<table class="header-table">
<tr>
    <td class="logo-cell">
        @if($imageDataUri)
            <img src="{{ $imageDataUri }}" style="height:45px;" alt="logo">
        @endif
    </td>
    <td class="title-cell center">
        <div class="company-name" style="text-transform:uppercase;">{{ $data['company_name'] }}</div>
        <div class="company-address">
            {{ $data['company_address'] }}<br>{{ $data['company_mobile'] }}
        </div>
        <div class="invoice-title">বিক্রয় ইনভয়েস</div>
    </td>
    <td class="spacer-cell"></td>
</tr>
</table>

{{-- Customer + Invoice info --}}
<table class="info-wrap">
<tr>
<td class="info-left">
    <div class="bold" style="margin-bottom:3px;">ক্রেতার তথ্য</div>
    <table style="border-collapse:collapse;">
        <tr><td style="width:95px;">আইডি</td><td style="width:10px;">:</td><td>{{ $account->id ?? '' }}</td></tr>
        <tr><td>নাম</td><td>:</td><td>{{ $account->account_name ?? '' }}</td></tr>
        <tr><td>ঠিকানা</td><td>:</td><td>{{ $account->account_address ?? '' }}</td></tr>
        <tr><td>মোবাইল</td><td>:</td><td>{{ $account->account_mobile ?? '' }}</td></tr>
    </table>
</td>
<td class="info-right">
    <table style="width:100%; border-collapse:collapse;">
        <tr><td class="right">ইনভয়েস নং : ({{ $stocks[0]->invoice_no ?? '' }})</td></tr>
        <tr><td class="right">ডেলিভারি চালান : ({{ $stocks[0]->delivery_challan_no ?? '' }})</td></tr>
        <tr><td class="right bold">ইনভয়েস তারিখ : {{ $stocks[0]->stock_date ?? '' }}</td></tr>
    </table>
</td>
</tr>
</table>

{{-- SALE --}}
@if($saleStocks->isNotEmpty())
<div class="section-h">বিক্রিত পণ্য (SALE)</div>
<table class="report striped">
    <thead>
        <tr>
            <th>ক্রমিক</th><th>পণ্য আইডি</th><th>পণ্যের নাম</th><th>একক</th><th>পরিমাণ</th><th>একক মূল্য</th><th>ছাড়</th><th>মোট টাকা</th>
        </tr>
    </thead>
    <tbody>
        @foreach($saleStocks as $stock)
        <tr>
            <td class="center">{{ $loop->iteration }}</td>
            <td class="center">{{ $stock->product_id }}</td>
            <td>{{ $stock->product->product_name ?? '' }}</td>
            <td class="center">{{ $stock->product->unit->unit_name ?? '' }}</td>
            <td class="center">{{ number_format((float)($stock->stock_out_quantity ?? 0), 2) }}</td>
            <td class="right">{{ formatCurrency($stock->stock_out_unit_price ?? 0) }}</td>
            <td class="right">{{ formatCurrency($stock->stock_out_discount ?? 0) }}</td>
            <td class="right">{{ formatCurrency($stock->stock_out_total_amount ?? 0) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- RETURN --}}
@if($returnStocks->isNotEmpty())
<div class="section-h" style="margin-top:10px;">বিক্রয় ফেরত পণ্য (RETURN)</div>
<table class="report striped">
<thead>
<tr>
<th>ক্রমিক</th><th>পণ্য আইডি</th><th>পণ্যের নাম</th><th>একক</th><th>পরিমাণ</th><th>একক মূল্য</th><th>ছাড়</th><th>মোট টাকা</th>
</tr>
</thead>
<tbody>
@foreach($returnStocks as $rStock)
@php
$rQty   = $rStock->stock_in_quantity ?? 0;
$rPrice = $rStock->stock_in_unit_price ?? $rStock->stock_out_unit_price ?? 0;
$rDisc  = $rStock->stock_in_discount ?? $rStock->stock_out_discount ?? 0;
$rTotal = $rStock->stock_in_total_amount ?? $rStock->stock_out_total_amount ?? 0;
@endphp
<tr>
<td class="center">{{ $loop->iteration }}</td>
<td class="center">{{ $rStock->product_id }}</td>
<td>{{ $rStock->product->product_name ?? '' }}</td>
<td class="center">{{ $rStock->product->unit->unit_name ?? '' }}</td>
<td class="center">{{ number_format((float)$rQty, 2) }}</td>
<td class="right">{{ formatCurrency($rPrice) }}</td>
<td class="right">{{ formatCurrency($rDisc) }}</td>
<td class="right">{{ formatCurrency($rTotal) }}</td>
</tr>
@endforeach
</tbody>
</table>
@endif

{{-- SUMMARY + PAYMENT DETAILS (2-column table) --}}
<table style="width:100%; margin-top:12px; border-collapse:collapse;">
<tr>
    {{-- PAYMENT DETAILS (Left) --}}
    <td style="width:65%; vertical-align:top;">
@if($customerTypeId == 3)

    <div class="section-h">পেমেন্টের বিস্তারিত (Payment Details)</div>
    <table class="report striped">
        <tbody>
            @if(($previousBalance ?? 0) != 0)
                <tr>
                    <td class="right bold" colspan="2">
                        @if($previousBalance > 0)
                            (+) পূর্বের বকেয়া
                        @else
                            (-) পূর্বের ব্যালেন্স
                        @endif
                    </td>
                    <td>
                        {{ formatCurrency(abs($previousBalance)) }}
                    </td>
                </tr>
            @endif

            @foreach($invoicePayments as $payment)
            <tr>
                <td class="center">
                    {{ \Carbon\Carbon::parse($payment->voucher_date)->format('d-m-Y') }}
                </td>

                <td>
                    @if(isset($paymenttype->payment_type))
                        @if($paymenttype->payment_type === 'Cash in hand')
                            নগদ জমা
                        @elseif($paymenttype->payment_type === 'Mobile Bank')
                            মোবাইল ব্যাংক জমা
                        @elseif($paymenttype->payment_type === 'Bank Account')
                            ব্যাংক জমা
                        @else
                            {{ $paymenttype->payment_type }}
                        @endif
                    @endif
                </td>

                <td class="right">
                    {{ formatCurrency($payment->amount ?? 0) }}
                </td>

                <td>
                    {{ $payment->narration ?? '' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endif
</td>

    {{-- SUMMARY (Right) --}}
    <td style="width:35%; vertical-align:top;">
        <table class="summary">
            <tr><td class="right bold">মোট বিক্রয়</td><td class="right bold">{{ formatCurrency($salesTotal) }}</td></tr>
             @if(($returnTotal ?? 0) != 0)
            <tr><td class="right bold">(-) বিক্রয় ফেরত</td><td class="right bold">{{ formatCurrency($returnTotal) }}</td></tr>
            @endif
            <tr><td class="right bold">(-) ডিসকাউন্ট</td><td class="right bold">{{ formatCurrency($invoiceDiscount) }}</td></tr>
            <tr><td class="right bold">নীট বিক্রয়</td><td class="right bold">{{ formatCurrency($netTotal) }}</td></tr>
            <tr> 
            @if(($previousBalance ?? 0) != 0)
             <td class="right bold">
                        @if($previousBalance > 0)
                            (+) পূর্বের বকেয়া
                        @else
                            (-) পূর্বের ব্যালেন্স
                        @endif
                    </td>
                    <td class="right bold">
                        {{ formatCurrency(abs($previousBalance)) }}
                    </td>
              @endif
            </tr>
            <tr><td class="right bold">সর্বমোট পাওনা</td><td class="right bold">{{ $afterInvoiceBalanceText }}</td></tr>
            @if($receivedAmount > 0)
            <tr>
                <td class="right bold"> 
                    @if(isset($paymenttype->payment_type))
                        @if($paymenttype->payment_type === 'Cash in hand')
                            নগদ জমা
                        @elseif($paymenttype->payment_type === 'Mobile Bank')
                            মোবাইল ব্যাংক জমা
                        @elseif($paymenttype->payment_type === 'Bank Account')
                            ব্যাংক জমা
                        @else
                            {{ $paymenttype->payment_type }}
                        @endif
                    @endif
                </td>
                <td class="right bold">{{ formatCurrency($receivedAmount) }}</td>
            </tr>
            @endif

            @if($paidToCustomerAmount > 0)
            <tr>
                <td class="right bold">(+) নগদ/অন্যন্য ফেরত</td>
                <td class="right bold">{{ formatCurrency($paidToCustomerAmount) }}</td>
            </tr>
            @endif

            @if(($afterPaidBalance ?? 0) < 0)
            <tr><td class="right bold">বর্তমান ব্যালেন্স</td><td class="right bold">{{ formatCurrency($absAfterPaid) }}</td></tr>
            @elseif(($afterPaidBalance ?? 0) > 0)
            <tr><td class="right bold">বর্তমান বকেয়া</td><td class="right bold">{{ formatCurrency($absAfterPaid) }}</td></tr>
            @else
            <tr><td class="right bold">ব্যালেন্স</td><td class="right bold">{{ formatCurrency(0) }}</td></tr>
            @endif
        </table>
    </td>
</tr>
</table>

{{-- FOOTER --}}
<htmlpagefooter name="page-footer">
<div class="footer-small">
    <table class="sig-table">
        <tr>
            <td class="sig-line">অনুমোদিত স্বাক্ষর</td>
            <td class="sig-gap"></td>
            <td class="sig-line">গ্রাহকের স্বাক্ষর</td>
        </tr>
    </table>
    <table style="width:100%; margin-top:6px; border-collapse:collapse;">
        <tr>
            <td>Design and Develop by: NRB Software</td>
            <td class="right">{DATE j F Y, H:i}</td>
        </tr>
    </table>
</div>
</htmlpagefooter>

</body>
</html>
