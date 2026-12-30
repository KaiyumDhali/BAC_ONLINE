<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo e($data['company_name']); ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <style>
        .d {
            border-collapse: collapse;
            width: 100%;
            height: 10px;
        }

        th {
            font-weight: bold;
        }

        .double-underline {
            border-bottom: 4px double;
        }

        .pagenum:before {
            content: counter(page);
        }
        <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>

    </style>

</head>

<body style="font-size:12px">

    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="customerCopy">
        <div class="backgroundImage"></div>
        <div class="content">
            <!-- Your content goes here -->
            
            <div class="text-center">
                <h5 class="pb-0 mb-0 pt-0 pdf_title"><?php echo e($data['title']); ?></h5>
            </div>
            <table class="pt-3">
                <thead class="">
                    <tr class="">
                        <td>
                            <h6>Voucher No :</h6>
                        </td>
                        <td>
                            <h6>(#<?php echo e($voucherNo[0]->voucher_no); ?>)</h6>
                        </td>
                    </tr>
                </thead>
            </table>

            <table class="" style="position: absolute; margin-top: -30px;" align="right">
                <thead class="" style="text-align: right;">
                    <tr class="">
                        <td scope="col" style="text-align: right; font-weight: bold;">Voucher Date :</td>
                        <td> <?php echo (new \Carbon\Carbon($voucherNo[0]->voucher_date))->format('d-m-Y'); ?> </td>
                    </tr>
                </thead>
            </table>

            <table class="table table-bordered">
                <thead class="text-start text-uppercase text-center report-header">
                    <tr style="font-weight: bold; text-align: center;">
                        <th scope="col" style="width: 5px;">SL</th>
                        <th scope="col">Party Name</th>
                        
                        <th scope="col" style="width: 150px;">Debit</th>
                        <th scope="col" style="width: 150px;">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $index = 1;
                        $dr_balance = 0;
                        $cr_balance = 0;
                    ?>
                    <?php $__currentLoopData = $voucherNo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucherData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($voucherData->to_acc_name != 'Sales Account' && $voucherData->acid != 14): ?>
                            <tr>
                                <th scope="row" style="font-weight: bold; text-align: center;"><?php echo e($index); ?></th>
                                <td><?php echo e($voucherData->to_acc_name); ?></td>
                                
                                <td style="font-weight: bold; text-align: right;">
                                    <?php if($voucherData->balance_type == 'Dr'): ?>
                                        
                                    <?php elseif($voucherData->balance_type == 'Cr'): ?>
                                        <?php echo formatCurrency($voucherData->amount); ?>/-
                                        <?php $dr_balance += $voucherData->amount ?>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight: bold; text-align: right;">
                                    <?php if($voucherData->balance_type == 'Cr'): ?>
                                        
                                    <?php elseif($voucherData->balance_type == 'Dr'): ?>
                                        <?php echo formatCurrency($voucherData->amount); ?>/-
                                        <?php $cr_balance += $voucherData->amount ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php $index++ ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td></td>
                        
                        <td style="font-weight: bold; text-align: center;">Total</td>
                        
                        <td style="font-weight: bold; text-align: right;">
                            <span > = <?php echo formatCurrency($dr_balance); ?>/-</span></td>
                        <td style="font-weight: bold; text-align: right;">
                            <span > = <?php echo formatCurrency($cr_balance); ?>/-</span></td>
                    </tr>
                </tbody>
            </table>

            <div class="d-sm-flex align-items-center justify-content-between pt-3">
                
                <p class="text" style="font-weight: bold;">Total Taka in Words: <?php echo e(numberToWord($voucherNo[0]->amount)); ?></p>
                <p class="text"><strong>Purpose:</strong> <?php echo e($voucherNo[0]->narration); ?></p>
            </div>

            <table class="table text-center" style="border: none; border-top: none; margin-top: 100;">
                <tr>
                    <td style="border-top: 1px solid #000000; font-weight: bold;">
                        Prepared by
                    </td>
                    <td style="border: none;"></td>
                    <td style="border-top: 1px solid #000000; font-weight: bold;">
                        Checked By
                    </td>
                    <td style="border: none;"></td>
                    <td style="border-top: 1px solid #000000; font-weight: bold;">
                        Approved by
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/received_voucher_credit_journal_report_pdf.blade.php ENDPATH**/ ?>