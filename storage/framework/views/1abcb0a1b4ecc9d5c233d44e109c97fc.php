<?php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));

    // ✅ object syntax (->) ব্যবহার — stdClass এবং Eloquent model দুটোতেই কাজ করবে
    $isAllMode = !isset($accountHead->id);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo e($data['company_name']); ?></title>

   

   <style>
    body, table, th, td, h1, h2, h3, h4, h5, h6 {
        font-family: 'kalpurush', sans-serif;
    }

    .double-underline {
        border-bottom: 4px double;
    }

    .pagenum:before {
        content: counter(page);
    }

    /* ✅ Bootstrap টেবিল ক্লাসের বদলে প্লেইন CSS (Bootstrap CDN ছাড়াই একই ডিজাইন) */
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .table th,
    .table td {
        padding: 4px 6px;
        vertical-align: middle;
    }

    /* table-bordered */
    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }

    /* table-striped (জোড় সংখ্যক row এ হালকা ছায়া) */
    .table-striped tbody tr:nth-of-type(even) {
        background-color: rgba(0, 0, 0, 0.05);
    }

    /* table-sm (কম প্যাডিং) */
    .table-sm th,
    .table-sm td {
        padding: 3px 5px;
    }

    /* table-hover - PDF-এ hover কাজ করে না, তাই স্কিপযোগ্য, রাখলেও ক্ষতি নেই */

    .text-center {
        text-align: center;
    }

    .text-uppercase {
        text-transform: uppercase;
    }

    .align-middle {
        vertical-align: middle;
    }

    <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>

</style>

<body style="font-size:12px">

    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="text-center">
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
All Transaction Ledger
    </span>
</div>
        
        <?php if($data['start_date'] == $data['end_date']): ?>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <table class="table table-bordered table-striped table-sm table-hover pt-0 pb-5"
        style="table-layout: fixed; width: 100%;">
        <?php if($bank_book): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 9px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" style="width:4%">SL</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Date</th>
                    <?php if($isAllMode): ?>
                        <th scope="col" class="text-center align-middle" style="width:12%">Account</th>
                    <?php endif; ?>
                    <th scope="col" class="text-center align-middle" style="width:<?php echo e($isAllMode ? '17%' : '22%'); ?>">Particulars</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Vch Type</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Vch No</th>
                    <th scope="col" class="text-center align-middle" style="width:13%">Debit Amount</th>
                    <th scope="col" class="text-center align-middle" style="width:13%">Credit Amount</th>
                    <th scope="col" class="text-center align-middle" style="width:14%">Balance (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sl = 1;
                    $balance = 0;
                    $dr_balance = 0;
                    $cr_balance = 0;
                ?>

                <?php
                    $sorted_bank_book = collect($bank_book)->sortBy(fn($item) => strtotime($item->date));
                ?>

                <?php $__currentLoopData = $sorted_bank_book; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $general_ledgers): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="word-wrap:break-word;"><?php echo e($sl); ?></td>
                        <td style="word-wrap:break-word;">
                            <?php if($general_ledgers->voucher_no): ?>
                                <?php echo e(\Carbon\Carbon::parse($general_ledgers->date)->format('d-m-Y')); ?>

                            <?php endif; ?>
                        </td>
                        <?php if($isAllMode): ?>
                            <td style="word-wrap:break-word;"><?php echo e($general_ledgers->account_name ?? '-'); ?></td>
                        <?php endif; ?>
                        <td style="word-wrap:break-word;">
                            <?php if(!$general_ledgers->voucher_no): ?>
                                <?php echo e($general_ledgers->narration); ?>

                            <?php else: ?>
                                <?php echo e($general_ledgers->to_acc_name); ?>

                            <?php endif; ?>
                        </td>
                        <td style="word-wrap:break-word;">
                            <?php
                                $type = '';
                                if ($general_ledgers->type === 'SV') {
                                    $type = $general_ledgers->balance_type === 'Dr' ? 'Sales' : 'Received';
                                } elseif ($general_ledgers->type === 'PV') {
                                    $type = $general_ledgers->balance_type === 'Cr' ? 'Purchase' : 'Payment';
                                } elseif ($general_ledgers->type === 'CR') {
                                    $type = 'Received';
                                } elseif ($general_ledgers->type === 'CP') {
                                    $type = 'Payment';
                                } else {
                                    $type = $general_ledgers->type;
                                }
                            ?>
                            <span
                                style="font-size: 9px; font-style: italic; font-weight: bold"><?php echo e($type); ?></span>
                        </td>
                        <td style="word-wrap:break-word;"><?php echo e($general_ledgers->voucher_no); ?></td>
                        <td style="text-align: right; word-wrap:break-word;">
                            <?php if($general_ledgers->balance_type == 'Dr'): ?>
                                <?php echo formatCurrency($general_ledgers->amount); ?>
                                <?php $dr_balance += $general_ledgers->amount ?>
                            <?php else: ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right; word-wrap:break-word;">
                            <?php if($general_ledgers->balance_type == 'Cr'): ?>
                                <?php echo formatCurrency($general_ledgers->amount); ?>
                                <?php $cr_balance += $general_ledgers->amount ?>
                            <?php else: ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right; word-wrap:break-word;">
                            <?php
                                $balance = $dr_balance - $cr_balance;
                                $balanceFormat =
                                    $balance >= 0
                                        ? formatCurrency($balance) . ' Dr'
                                        : '(' . formatCurrency(abs($balance)) . ') Cr';
                            ?>
                            <?php echo e($balanceFormat); ?>

                        </td>
                    </tr>
                    <?php
                        $sl++;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td colspan="<?php echo e($isAllMode ? 6 : 5); ?>" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($dr_balance); ?></span></td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($cr_balance); ?></span></td>
                    <?php
                        $balanceFormat =
                            $balance >= 0
                                ? formatCurrency($balance) . ' Dr'
                                : '(' . formatCurrency(abs($balance)) . ') Cr';
                    ?>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo e($balanceFormat); ?></span></td>
                </tr>
            </tbody>
        <?php else: ?>
            <tr class="text-center">
                <td colspan="<?php echo e($isAllMode ? 8 : 7); ?>">No Statistics History Found !!!</td>
            </tr>
        <?php endif; ?>
    </table>

 

</body>

</html><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/all_transaction_ledger_pdf.blade.php ENDPATH**/ ?>