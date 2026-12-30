<?php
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
       $receivedAmountpayment_type = DB::table('finance_transactions')
    ->where('invoice_no', $invoiceNo)
    ->where('status', 0)
    ->where('invoice_type', 'PAYMENT')
    ->where('balance_type', 'Dr')
    ->get(); // এখানে collection ফিরে আসবে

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
    
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php echo e($data['company_name']); ?></title>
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
    .company-name { font-size: 32px; font-weight: bold; letter-spacing: .2px; }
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

 
<table class="header-table" style="width:100%; border-collapse:collapse;">
    <tr>
        <!-- LEFT: LOGO -->
        <td class="logo-cell" style="width:20%; vertical-align:top;">
            <?php if($imageDataUri): ?>
                <img src="<?php echo e($imageDataUri); ?>" style="height:75px; width:136px;" alt="logo">
            <?php endif; ?>
        </td>

        <!-- RIGHT: ALL INFO -->
        <td class="title-cell right" style="width:80%; text-align:right; vertical-align:top;">

            <div class="company-name" style="text-transform:uppercase;">
                <?php echo e($data['company_name']); ?>

            </div>

            <div class="company-address">
                <h3 style="margin:0;">
                    <?php echo e($data['company_mobile']); ?> ,
                    <?php echo e($data['company_phone']); ?>

                </h3>

                <h3 style="margin:2px 0;">
                    এখানে অটো রিক্সার যাবতীয় যন্ত্রাংশ, মোটর সেট, চায়না ব্যাটারী পাইকারী ও খুচরা বিক্রয় করা হয়।
                </h3>

                <h3 style="margin:2px 0;">
                    <?php echo e($data['company_address']); ?>

                </h3>

            </div>

        </td>
    </tr>
</table>

<!-- FULL WIDTH THICK LINE -->
<table align="center" cellpadding="0" cellspacing="0">
    <tr>
        <td style="
            border:1px solid #000;
            border-radius:20px;
            background:#444444;
            color:#fff;
            padding:5px 30px;
            font-weight:bold;
            font-size:15px;
            text-align:center;
        ">
            Bill / Challan
        </td>
    </tr>
</table>
<div style="
    width:100%;
    border-top:3px solid #000;
    margin-top:8px;
    margin-bottom:8px;
"></div>

<!-- CENTER INVOICE TITLE -->
<div style="text-align:center; width:100%;">
    <span class="invoice-title" style="
        display:inline-block;
        border:1px solid #000;
        border-radius:20px;
        padding:4px 25px;
        font-weight:bold;
        font-size:15px;
        background:#fff;
    ">
    <?php
    $typeText = match(strtolower($customerTypeName ?? '')) {
        'retailer' => 'খুচরা',
        'dealer' => 'পাইকারি',
        default => 'সাপ্লাইয়ার',
    };
?>

<?php echo e($typeText); ?> বিক্রয় ইনভয়েস
    </span>
</div>


<table class="info-wrap">
<tr>
<td class="info-left">
    <div class="bold" style="margin-bottom:3px;">ক্রেতার তথ্য</div>
    <table style="border-collapse:collapse;">
        <tr><td style="width:95px;">আইডি</td><td style="width:10px;">:</td><td><?php echo e(bnNumber( $account->id ?? '' )); ?></td></tr>
        <tr><td>নাম</td><td>:</td><td><?php echo e($account->account_name ?? ''); ?></td></tr>
        <tr><td>ঠিকানা</td><td>:</td><td><?php echo e($account->account_address ?? ''); ?></td></tr>
        <tr><td>মোবাইল</td><td>:</td><td><?php echo e(bnNumber( $account->account_mobile ?? ''  )); ?></td></tr>
    </table>
</td>
<td class="info-right">
    <table style="width:100%; border-collapse:collapse;">
        <tr><td class="right">ইনভয়েস নং : (<?php echo e(bnNumber(  $stocks[0]->invoice_no ?? '' )); ?>)</td></tr>
        <tr><td class="right">ডেলিভারি চালান : (<?php echo e(bnNumber(   $stocks[0]->delivery_challan_no ?? '')); ?>)</td></tr>
        <tr><td class="right bold">ইনভয়েস তারিখ : <?php echo e(bnDate($stocks[0]->stock_date ?? '')); ?></td> </tr>
    </table>
</td>
</tr>
</table>


<?php if($saleStocks->isNotEmpty()): ?>
<div class="section-h">বিক্রিত পণ্য (SALE)</div>
<table class="report striped">
    <thead>
        <tr>
            <th>ক্রমিক</th><th>পণ্য আইডি</th><th>পণ্যের নাম</th><th>একক</th><th>পরিমাণ</th><th>একক মূল্য</th><th>ছাড়</th><th>মোট টাকা</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $saleStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="center"><?php echo e(bnNumber(  $loop->iteration)); ?></td>
            <td class="center"><?php echo e(bnNumber(  $stock->product_id)); ?></td>
            <td><?php echo e($stock->product->product_name ?? ''); ?></td>
            <td class="center"><?php echo e(bnNumber(  $stock->product->unit->unit_name ?? '' )); ?></td>
            <td class="center"><?php echo e(bnNumber(  number_format((float)($stock->stock_out_quantity ?? 0), 2))); ?></td>
            <td class="right"><?php echo e(bnNumber(  formatCurrency($stock->stock_out_unit_price ?? 0) )); ?></td>
            <td class="right"><?php echo e(bnNumber(  formatCurrency($stock->stock_out_discount ?? 0) )); ?></td>
            <td class="right"><?php echo e(bnNumber(  formatCurrency($stock->stock_out_total_amount ?? 0) )); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php endif; ?>


<?php if($returnStocks->isNotEmpty()): ?>
<div class="section-h" style="margin-top:10px;">বিক্রয় ফেরত পণ্য (RETURN)</div>
<table class="report striped">
<thead>
<tr>
<th>ক্রমিক</th><th>পণ্য আইডি</th><th>পণ্যের নাম</th><th>একক</th><th>পরিমাণ</th><th>একক মূল্য</th><th>ছাড়</th><th>মোট টাকা</th>
</tr>
</thead>
<tbody>
<?php $__currentLoopData = $returnStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rStock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php
$rQty   = $rStock->stock_in_quantity ?? 0;
$rPrice = $rStock->stock_in_unit_price ?? $rStock->stock_out_unit_price ?? 0;
$rDisc  = $rStock->stock_in_discount ?? $rStock->stock_out_discount ?? 0;
$rTotal = $rStock->stock_in_total_amount ?? $rStock->stock_out_total_amount ?? 0;
?>
<tr>
<td class="center"><?php echo e(bnNumber(  $loop->iteration )); ?></td>
<td class="center"><?php echo e(bnNumber(  $rStock->product_id )); ?></td>
<td><?php echo e($rStock->product->product_name ?? ''); ?></td>
<td class="center"><?php echo e(bnNumber(  $rStock->product->unit->unit_name ?? '' )); ?></td>
<td class="center"><?php echo e(bnNumber(  number_format((float)$rQty, 2) )); ?></td>
<td class="right"><?php echo e(bnNumber(  formatCurrency($rPrice) )); ?></td>
<td class="right"><?php echo e(bnNumber(  formatCurrency($rDisc) )); ?></td>
<td class="right"><?php echo e(bnNumber(  formatCurrency($rTotal) )); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>
<?php endif; ?>


<table style="width:100%; margin-top:12px; border-collapse:collapse;">
<tr>
    
    <td style="width:65%; vertical-align:top;">
<?php if($customerTypeId == 3 && ($invoicePayments->count() > 0 )): ?>

    <div class="section-h">পেমেন্টের বিস্তারিত (Payment Details)</div>
    <table class="report striped">
<tbody>
<?php
$runningBalance = $absAfterPaid;
$lastPaymentAmount = 0;
?>

<?php $__currentLoopData = $invoicePayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $lastPaymentAmount = $payment->amount ?? 0;
        $runningBalance -= $lastPaymentAmount;
    ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php
$previousDue = $absAfterPaid;
?>

<tr>
    <td class="right bold" colspan="2">(+) পূর্বের বকেয়া</td>
    <td class="right"><?php echo e(bnNumber(  formatCurrency($previousDue) )); ?></td>
</tr>

<?php $__currentLoopData = $invoicePayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td class="center"><?php echo e(bnDate( \Carbon\Carbon::parse($payment->voucher_date)->format('d-m-Y') )); ?></td>
    <td>
        <?php if(isset($payment->payment_type)): ?>
            <?php if($payment->payment_type === 'Cash in hand'): ?> নগদ জমা
            <?php elseif($payment->payment_type === 'Mobile Bank'): ?> মোবাইল ব্যাংক জমা
            <?php elseif($payment->payment_type === 'Bank Account'): ?> ব্যাংক জমা
            <?php else: ?> <?php echo e($payment->payment_type); ?> <?php endif; ?>
        <?php endif; ?>
    </td>
    <td class="right"><?php echo e(bnNumber(   formatCurrency($payment->amount ?? 0) )); ?></td>
</tr>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<tr>
<?php if($runningBalance <= 0): ?>
<tr>
    <td class="right" colspan="3">Paid</td>
</tr>
<?php else: ?>
<tr>
    <td class="right" colspan="2">বর্তমান বকেয়া</td>
    <td class="right"><?php echo e(bnNumber(   formatCurrency($runningBalance) )); ?></td>
</tr>
<?php endif; ?>
</tr>
</tbody>
    </table>
<?php if($invoicePaymentsnaration->count() > 0): ?>

    <br><div class="narration-box">
        <strong>Narration:</strong>
        <?php echo e($invoicePaymentsnaration->map(function($note){
            return $note->to_acc_name == 'Cash' 
                ? "Cash In Hand = ".bnNumber($note->amount)
                : $note->to_acc_name." = ".bnNumber($note->amount);
        })->implode(' | ')); ?>

    </div>
<?php endif; ?>
<br>
<div>
    <?php if($invoicePaymentsnaration->last()->remarks ?? false): ?>
        <strong>REMARK: <?php echo e($invoicePaymentsnaration->last()->remarks); ?></strong>
        <span style="color:red;"></span>
        <?php else: ?>
          <strong>REMARK: <?php echo e($stocks->last()->remarks); ?></strong>
    <?php endif; ?>
</div>
<br>

<?php if($runningBalance > 0 && !empty(optional($stocks->first())->commitment_date)): ?>
<div>
    <strong>Commitment date:</strong>
    <span style="color:red;">
        <?php echo e(bnDate(\Carbon\Carbon::parse($stocks->first()->commitment_date)->format('d-m-Y'))); ?>

    </span>
</div>
<?php endif; ?>
<?php else: ?>
<?php if($invoicePaymentsnaration->count() > 0): ?>

    <br><div class="narration-box">
        <strong>Narration:</strong>
        <?php echo e($invoicePaymentsnaration->map(function($note){
            return $note->to_acc_name == 'Cash' 
                ? "Cash In Hand = ".bnNumber($note->amount)
                : $note->to_acc_name." = ".bnNumber($note->amount);
        })->implode(' | ')); ?>

    </div>
<?php endif; ?>
<br><div>
    <?php if($invoicePaymentsnaration->last()->remarks ?? false): ?>
        <strong>REMARK: <?php echo e($invoicePaymentsnaration->last()->remarks); ?></strong>
        <span style="color:red;"></span>
        <?php else: ?>
        <strong>REMARK: <?php echo e($stocks->last()->remarks); ?></strong>
    <?php endif; ?>
</div>
<?php endif; ?>
</td>

    
    <td style="width:35%; vertical-align:top;">
        <table class="summary">
            <tr><td class="right bold">মোট বিক্রয়</td><td class="right bold"><?php echo e(bnNumber(  formatCurrency($salesTotal))); ?></td></tr>
             <?php if(($returnTotal ?? 0) != 0): ?>
            <tr><td class="right bold">(-) বিক্রয় ফেরত</td><td class="right bold"><?php echo e(bnNumber(  formatCurrency($returnTotal) )); ?></td></tr>
            <?php endif; ?>
            <tr><td class="right bold">(-) ডিসকাউন্ট</td><td class="right bold"><?php echo e(bnNumber(  formatCurrency($invoiceDiscount) )); ?></td></tr>
            <tr><td class="right bold">নীট বিক্রয়</td><td class="right bold"><?php echo e(bnNumber(  formatCurrency($netTotal) )); ?></td></tr>
            <tr> 
            <?php if(($previousBalance ?? 0) != 0): ?>
             <td class="right bold">
                        <?php if($previousBalance > 0): ?>
                            (+) পূর্বের বকেয়া
                        <?php else: ?>
                            (-) পূর্বের ব্যালেন্স
                        <?php endif; ?>
                    </td>
                    <td class="right bold">
                        <?php echo e(bnNumber(  formatCurrency(abs($previousBalance)) )); ?>

                    </td>
              <?php endif; ?>
            </tr>
              <?php if(($receivedAmount ?? 0) != 0): ?>
            <tr><td class="right bold">সর্বমোট পাওনা</td><td class="right bold"><?php echo e(bnNumber(   $afterInvoiceBalanceText )); ?></td></tr>
            <?php endif; ?>

            <?php if($receivedAmount > 0 && $receivedAmountpayment_type->count() > 0): ?>
    <?php $__currentLoopData = $receivedAmountpayment_type; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment11): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="right bold"> 
                <?php if(isset($payment11->payment_type)): ?>
                    <?php if($payment11->payment_type === 'Cash in hand'): ?>
                        নগদ জমা
                    <?php elseif($payment11->payment_type === 'Mobile Bank'): ?>
                        মোবাইল ব্যাংক জমা
                    <?php elseif($payment11->payment_type === 'Bank Account'): ?>
                        ব্যাংক জমা
                    <?php else: ?>
                        <?php echo e($payment11->payment_type); ?>

                    <?php endif; ?>
                <?php endif; ?>
            </td>
            <td class="right bold"><?php echo e(bnNumber(   formatCurrency($payment11->amount ?? 0) )); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

            <?php if($paidToCustomerAmount > 0): ?>
            <tr>
                <td class="right bold">(+) নগদ/অন্যন্য ফেরত</td>
                <td class="right bold"><?php echo e(bnNumber(   formatCurrency($paidToCustomerAmount) )); ?></td>
            </tr>
            <?php endif; ?>

            <?php if(($afterPaidBalance ?? 0) < 0): ?>
            <tr><td class="right bold">গ্রাহক পাবে</td><td class="right bold"><?php echo e(bnNumber(   formatCurrency($absAfterPaid) )); ?></td></tr>
            <?php elseif(($afterPaidBalance ?? 0) > 0): ?>
            <tr><td class="right bold">বর্তমান বকেয়া</td><td class="right bold"><?php echo e(bnNumber(   formatCurrency($absAfterPaid) )); ?></td></tr>
            <?php else: ?>
            <tr><td class="right bold">ব্যালেন্স</td><td class="right bold"><?php echo e(bnNumber(   formatCurrency(0) )); ?></td></tr>
            <?php endif; ?>
        </table>
    </td>
</tr>
</table>


<htmlpagefooter name="page-footer">
<div class="footer-small">

    
    <?php if(strtolower($customerTypeName ?? '') === 'dealer'): ?>
    <div style="text-align:center; width:100%;">
        <span style="
            display:inline-block;
            border:1px dashed #000;
            border-radius:6px;
            background:#efefef;
            padding:4px 18px;
            font-size:18px;
            font-weight:bold;
            color:#000;
        ">
            বিশেষ দ্রষ্টব্য: আগামী জানুয়ারি ২০ তারিখ হিসাব ক্লোজিং করার জন্য অনুরোধ রইল।
        </span>
    </div>
    <?php endif; ?>

    
    <table class="sig-table">
        <tr>
            <td colspan="3" style="height:65px; border:none;">&nbsp;</td>
        </tr>
        <tr>
            <td class="sig-line">কাস্টমার স্বাক্ষর</td>
            <td class="sig-gap"></td>
            <td class="sig-line">বিক্রেতার স্বাক্ষর</td>
        </tr>
    </table>

    <h4 class="center">বি:দ্র: ব্যাটারীর গায়ের তারিখ শেষ বা ভাঙ্গা, ফুলা, ফাটা, পুড়া ব্যাটারির গ্যারান্টি থাকবে না।</h4>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/sales_report_invoice_wise_pdf.blade.php ENDPATH**/ ?>