<!DOCTYPE html>
<html lang="bn">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo e($data['company_name']); ?></title>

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

    .meta-strip{
        border-bottom: 1px dashed #000;
        padding-bottom: 8px;
        margin-bottom: 14px;
    }

    .meta-strip td{
        font-size:13px;
    }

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
        padding-top:6px;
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

<?php
use Illuminate\Support\Facades\Storage;

$imagePath = !empty($data['company_logo_one'])
    ? public_path(Storage::url($data['company_logo_one']))
    : '';

$imageDataUri = '';

if (!empty($data['company_logo_one']) && file_exists($imagePath)) {
    $imageDataUri = 'data:' . mime_content_type($imagePath)
        . ';base64,' . base64_encode(file_get_contents($imagePath));
}
?>


<table>
<tr>
    <td class="logo-cell">
        <?php if($imageDataUri): ?>
            <img src="<?php echo e($imageDataUri); ?>" style="height:55px;" alt="logo">
        <?php endif; ?>
    </td>

    <td class="title-cell center">
        <div class="company-name"><?php echo e($data['company_name']); ?></div>
        <div class="company-address"><?php echo e($data['company_address']); ?></div>
        <?php if(!empty($data['company_mobile'])): ?>
        <div class="company-mobile">মোবাইল: <?php echo e(bnNumber($data['company_mobile'])); ?></div>
        <?php endif; ?>
    </td>

    <td class="spacer-cell"></td>
</tr>
</table>

<div class="header-divider"></div>

<div class="voucher-title">পেমেন্ট ভাউচার</div>


<table class="meta-strip">
<tr>
    <td style="width:50%;">
        <strong>ভাউচার নং :</strong> <?php echo e($voucherNo[0]->voucher_no ?? ''); ?>

    </td>
    <td style="width:50%;" class="right">
        <strong>তারিখ :</strong> <?php echo e(bnDate($voucherNo[0]->transaction_date ?? '')); ?>

    </td>
</tr>
</table>


<div class="receipt-box">

<?php if($voucherNo->isNotEmpty()): ?>

<?php $voucherData = $voucherNo[0]; ?>


<table class="info-table">

<tr>
    <td class="label-col">পার্টির আইডি</td>
    <td class="colon-col">:</td>
    <td>##00-<?php echo e(bnNumber($voucherData->acid)); ?></td>
</tr>

<tr>
    <td class="label-col">পার্টির নাম</td>
    <td class="colon-col">:</td>
    <td><?php echo e($voucherData->to_acc_name); ?></td>
</tr>

<tr>
    <td class="label-col">পার্টির ঠিকানা</td>
    <td class="colon-col">:</td>
    <td><?php echo e($data['account_address'] ?? ''); ?></td>
</tr>

</table>


<div class="description-text">
    ধন্যবাদসহ প্রদান করা হলো
    <strong><?php echo e($voucherData->to_acc_name); ?></strong>
    এর নিকট।
</div>


<table class="amount-table">

<tr>
    <td class="label-col">প্রদানের পরিমাণ</td>
    <td class="colon-col">:</td>
    <td><?php echo e(bnNumber(number_format($data['gross_amount'],2))); ?>/-</td>
</tr>


<tr class="amount-words-row">
    <td class="label-col">টাকার পরিমাণ কথায়</td>
    <td class="colon-col">:</td>
    <td><?php echo e(numberToWord($data['net_amount'])); ?></td>
</tr>

</table>


<table class="details-table">

<tr>
    <td class="label-col">পরিশোধের মাধ্যম</td>
    <td class="colon-col">:</td>
    <td>
        <?php if($voucherData->payment_type == 'Cash in hand'): ?>
            নগদ প্রদান
        <?php elseif($voucherData->payment_type == 'Bank Account'): ?>
            ব্যাংক প্রদান
        <?php elseif($voucherData->payment_type == 'Mobile Bank'): ?>
            মোবাইল ব্যাংকিং
        <?php else: ?>
            <?php echo e($voucherData->payment_type); ?>

        <?php endif; ?>
    </td>
</tr>

<?php if($voucherData->cheque_no != 0): ?>
<tr>
    <td class="label-col">চেক নং</td>
    <td class="colon-col">:</td>
    <td><?php echo e(bnNumber($voucherData->cheque_no)); ?></td>
</tr>
<tr>
    <td class="label-col">চেক তারিখ</td>
    <td class="colon-col">:</td>
    <td><?php echo e(bnDate($voucherData->cheque_date)); ?></td>
</tr>
<?php endif; ?>

<tr>
    <td class="label-col">হিসাব বাবদ</td>
    <td class="colon-col">:</td>
    <td><?php echo e($voucherData->to_acc_name); ?></td>
</tr>

<tr class="narration-row">
    <td class="label-col">বিবরণ</td>
    <td class="colon-col">:</td>
    <td><?php echo e($data['narration'] ?? ($voucherData->narration ?? '')); ?></td>
</tr>

</table>


<table class="balance-table">

<tr>
    <td>পূর্বের বকেয়া</td>
    <td class="right"><?php echo e(bnNumber(number_format($data['previous_balance'],2))); ?>/-</td>
</tr>

<tr>
    <td>নগদ প্রদান/ব্যাংক প্রদান</td>
    <td class="right"><?php echo e(bnNumber(number_format($data['net_amount'],2))); ?>/-</td>
</tr>

<?php if($data['has_commission']): ?>
<tr>
    <td>কমিশন (প্রাপ্ত)</td>
    <td class="right"><?php echo e(bnNumber(number_format($data['commission_amount'],2))); ?>/-</td>
</tr>
<?php endif; ?>

<tr class="balance-final-row">
    <td>বর্তমান বকেয়া</td>
    <td class="right">
        <?php echo e(bnNumber(number_format($data['previous_balance'] + $data['net_amount'] + $data['commission_amount'],2))); ?>/-
    </td>
</tr>

</table>

<?php endif; ?>

</div>


<table class="signature-table">
<tr>
    <td class="signature-line">অনুমোদিত স্বাক্ষর</td>
    <td></td>
    <td class="signature-line">গ্রহণকারীর স্বাক্ষর</td>
</tr>
</table>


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
</html><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/payment_voucher_report_pdf.blade.php ENDPATH**/ ?>