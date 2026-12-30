<!DOCTYPE html>
<html lang="bn">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{ $data['company_name'] }}</title>

<style>

    @page{
        margin: 12mm 12mm 18mm 12mm;
        footer: page-footer;
    }

    body{
        font-family: kalpurush, 'Kalpurush', sans-serif;
        font-size:13px;
        line-height:1.7;
        color:#000;
    }

    body, table, th, td, div, span, p, b, strong, h1,h2,h3,h4,h5,h6, small {
        font-family:'kalpurush' !important;
    }

    table{
        width:100%;
        border-collapse:collapse;
        table-layout:fixed;
    }

    td{
        vertical-align:top;
        word-break:break-word;
        overflow-wrap:break-word;
    }

    .center{ text-align:center; }
    .right{ text-align:right; }
    .bold{ font-weight:bold; }

    /* =========================
        HEADER
    ========================== */

    .logo-cell{ width:20%; vertical-align:middle; }
    .title-cell{ width:60%; vertical-align:middle; }
    .spacer-cell{ width:20%; }

    .company-name{
        font-size:19px;
        font-weight:bold;
        letter-spacing:.5px;
        text-transform:uppercase;
    }

    .company-address{
        font-size:11px;
        line-height:1.5;
        margin-top:2px;
    }

    .company-mobile{
        font-size:11px;
    }

    .header-divider{
        border-bottom: 2px solid #000;
        margin-top: 10px;
        margin-bottom: 8px;
    }

    .voucher-title{
        text-align:center;
        font-size:15px;
        font-weight:bold;
        letter-spacing:1px;
        margin-bottom: 10px;
    }

    /* =========================
        META
    ========================== */

    .meta-strip{
        border-bottom: 1px dashed #000;
        padding-bottom: 8px;
        margin-bottom: 14px;
    }

    .meta-strip td{
        font-size:13px;
    }

    /* =========================
        BODY
    ========================== */

    .receipt-box{
        min-height:300px;
        line-height:1.8;
    }

    .info-table td{
        padding:4px 0;
        font-size:13px;
    }

    .label-col{
        width:160px;
        font-weight:bold;
    }

    .colon-col{
        width:14px;
    }

    .description-text{
        line-height:1.9;
        font-size:13px;
        margin:12px 0;
    }

    .amount-table{
        margin-top:12px;
    }

    .amount-table td{
        padding:5px 0;
        font-size:13px;
    }

    .amount-row-primary td{
        font-size:15px;
        font-weight:bold;
        border-top: 1px dashed #000;
        padding-top:8px;
    }

    .amount-words-row td{
        font-size:12.5px;
        padding-top:2px;
        padding-bottom:8px;
    }

    .details-table{
        margin-top:14px;
    }

    .details-table td{
        padding:5px 0;
        font-size:13px;
    }

    .narration-row td{
        padding-top:14px;
        font-size:13px;
        line-height:1.8;
        text-align:justify;
    }

    .balance-table{
        margin-top:18px;
        border-top: 1px dashed #000;
        padding-top:10px;
    }

    .balance-table td{
        padding:5px 0;
        font-size:13px;
    }

    .balance-final-row td{
        font-weight:bold;
        font-size:14px;
        border-top: 1px solid #000;
        padding-top:8px;
    }

    /* =========================
        SIGNATURE
    ========================== */

    .signature-table{
        margin-top:70px;
    }

    .signature-line{
        border-top:1px solid #000;
        width:180px;
        padding-top:6px;
        text-align:center;
        font-weight:bold;
        font-size:12px;
    }

    .footer-small{
        font-size:10.5px;
        border-top: 1px solid #000;
        padding-top:5px;
    }

</style>
</head>

<body>
@php
use Illuminate\Support\Facades\Storage;

$imagePath = !empty($data['company_logo_one'])
    ? public_path(Storage::url($data['company_logo_one']))
    : '';
@endphp

{{-- =========================
    HEADER
========================= --}}
<table>

<tr>

    <td class="logo-cell">
    @if($imagePath && file_exists($imagePath))
        <img src="{{ $imagePath }}" style="height:55px;" alt="logo">
    @endif
</td>

    <td class="title-cell center">

        <div class="company-name">{{ $data['company_name'] }}</div>
        <div class="company-address">{{ $data['company_address'] }}</div>

        @if(!empty($data['company_mobile']))
        <div class="company-mobile">মোবাইল: {{ bnNumber($data['company_mobile']) }}</div>
        @endif

    </td>

    <td class="spacer-cell"></td>

</tr>

</table>

<div class="header-divider"></div>

<div class="voucher-title">{{ $data['title'] ?? 'মানি রিসিপ্ট' }}</div>

{{-- =========================
    RECEIPT META
========================= --}}
<table class="meta-strip">

<tr>

    <td style="width:50%;">
        <strong>রিসিপ্ট নং :</strong> {{ $voucherNo[0]->voucher_no ?? '' }}
    </td>

    <td style="width:50%;" class="right">
        <strong>তারিখ :</strong> {{ bnDate($voucherNo[0]->transaction_date ?? '') }}
    </td>

</tr>

</table>

{{-- =========================
    MAIN BODY
========================= --}}
<div class="receipt-box">

@foreach ($voucherNo as $voucherData)

@if ($voucherData->to_acc_name != 'Sales Account')

@php
    $customerName = !empty($data['customer_name']) ? $data['customer_name'] : $voucherData->to_acc_name;
@endphp

{{-- CUSTOMER INFO --}}
<table class="info-table">

<tr>
    <td class="label-col">গ্রাহকের আইডি</td>
    <td class="colon-col">:</td>
    <td>##00-{{ bnNumber($data['customer_id'] ?? $voucherData->acid) }}</td>
</tr>

<tr>
    <td class="label-col">গ্রাহকের নাম</td>
    <td class="colon-col">:</td>
    <td>{{ $customerName }}</td>
</tr>
<tr>
    <td class="label-col">গ্রাহকের ঠিকানা</td>
    <td class="colon-col">:</td>
    <td>{{ $data['account_address'] }}</td>
</tr>

</table>

{{-- DESCRIPTION --}}
<div class="description-text">
    @if($data['has_cash'] && $data['has_commission'])
        ধন্যবাদসহ গ্রহণ করা হলো
        <strong>{{ $customerName }}</strong>
        এর নিকট হতে এবং কমিশন / ছাড় প্রদান করা হলো।
    @elseif($data['has_cash'])
        ধন্যবাদসহ গ্রহণ করা হলো
        <strong>{{ $customerName }}</strong>
        এর নিকট হতে।
    @else
        <strong>{{ $customerName }}</strong>
        কে কমিশন / ছাড় প্রদান করা হলো।
    @endif
</div>

{{-- AMOUNT DETAILS --}}
<table class="amount-table">

@if($data['has_cash'])
<tr>
    <td class="label-col">জমার পরিমাণ</td>
    <td class="colon-col">:</td>
    <td><h2>{{ bnNumber(number_format($data['cash_amount'], 2)) }}/-</h2></td>
</tr>
<tr class="amount-words-row">
    <td class="label-col">কথায়</td>
    <td class="colon-col">:</td>
    <td>{{ numberToWord($data['cash_amount']) }}</td>
</tr>
@endif

@if($data['has_commission'])
<tr>
    <td class="label-col">কমিশনের পরিমাণ</td>
    <td class="colon-col">:</td>
    <td><h2>{{ bnNumber(number_format($data['commission_amount'], 2)) }}/-</h2></td>
</tr>
<tr class="amount-words-row">
    <td class="label-col">কথায়</td>
    <td class="colon-col">:</td>
    <td>{{ numberToWord($data['commission_amount']) }}</td>
</tr>
@endif

</table>

{{-- PAYMENT DETAILS --}}
<table class="details-table">

<tr>
    <td class="label-col">পরিশোধের মাধ্যম</td>
    <td class="colon-col">:</td>
    <td>
    @if(!$data['has_cash'])
        কমিশন / ছাড়
    @elseif($voucherData->payment_type == 'Cash in hand')
        নগদ জমা
    @elseif($voucherData->payment_type == 'Bank Account')
        ব্যাংক জমা
    @elseif($voucherData->payment_type == 'Mobile Bank')
        মোবাইল ব্যাংকিং
    @else
        {{ $voucherData->payment_type }}
    @endif
    @if($data['has_cash'] && $data['has_commission'])
        (কমিশন / ছাড় সহ)
    @endif
</td>
</tr>

@if($voucherData->cheque_no != 0)

<tr>
    <td class="label-col">চেক নং</td>
    <td class="colon-col">:</td>
    <td>{{ bnNumber($voucherData->cheque_no) }}</td>
</tr>

<tr>
    <td class="label-col">চেক তারিখ</td>
    <td class="colon-col">:</td>
    <td>{{ bnDate($voucherData->cheque_date) }}</td>
</tr>

@endif

<tr>
    <td class="label-col">হিসাব বাবদ</td>
    <td class="colon-col">:</td>
    <td>{{ $voucherNo[0]->to_acc_name }}</td>
</tr>

<tr class="narration-row">
    <td class="label-col">বিবরণ</td>
    <td class="colon-col">:</td>
    <td>{{ $data['narration'] ?? ($voucherNo[0]->narration ?? '') }}</td>
</tr>

</table>

{{-- BALANCE --}}
<table class="balance-table">

<tr>
    <td>পূর্বের বকেয়া</td>
    <td class="right">{{ bnNumber(number_format($data['previous_balance'],2)) }}/-</td>
</tr>

@if($data['has_cash'])
<tr>
    <td>নগদ জমা/ব্যাংক জমা</td>
    <td class="right">(-) {{ bnNumber(number_format($data['cash_amount'],2)) }}/-</td>
</tr>
@endif

@if($data['has_commission'])
<tr>
    <td>কমিশন / ছাড়</td>
    <td class="right">(-) {{ bnNumber(number_format($data['commission_amount'],2)) }}/-</td>
</tr>
@endif

<tr class="balance-final-row">
    <td>বর্তমান বকেয়া</td>
    <td class="right">
        {{ bnNumber(number_format(
            $data['previous_balance']
            - ($data['has_cash'] ? $data['cash_amount'] : 0)
            - ($data['has_commission'] ? $data['commission_amount'] : 0),
        2)) }}/-
    </td>
</tr>

</table>

@endif
@endforeach

</div>

{{-- =========================
    SIGNATURE
========================= --}}
<table class="signature-table">

<tr>

    <td class="signature-line">অনুমোদিত স্বাক্ষর</td>

    <td></td>

    <td class="signature-line">গ্রহণকারীর স্বাক্ষর</td>

</tr>

</table>

{{-- =========================
    FOOTER
========================= --}}
<htmlpagefooter name="page-footer">

<div class="footer-small">

    <table style="width:100%; margin-top:6px;">

        <tr>
            <td>Design and Develop by: NRB Software</td>
            <td class="right">{DATE j F Y, H:i}</td>
        </tr>

    </table>

</div>

</htmlpagefooter>

</body>
</html>