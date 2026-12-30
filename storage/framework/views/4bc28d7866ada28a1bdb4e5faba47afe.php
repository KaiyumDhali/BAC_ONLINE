<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo e($data['company_name']); ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>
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

    <div class="text-center">
        <h5 class="pb-0 mb-0 pt-0 pdf_title">Payment REGISTER</h5>
        <?php if($data['start_date'] == $data['end_date']): ?>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>
    
    <table class="table table-bordered table-striped table-sm table-hover pt-0 pb-5">
        <?php if($paymentVouchers): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 13px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="20px">Voucher Date</th>
                    <th scope="col" class="text-center align-middle" width="200px">Particulars</th>
                    <th scope="col" class="text-center align-middle" width="20px">Voucher Type</th>
                    <th scope="col" class="text-center align-middle" width="20px">Voucher No</th>
                    <th scope="col" class="text-center align-middle" width="80px">Debit Amount</th>
                    <th scope="col" class="text-center align-middle" width="80px">Credit Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $dr_balance = 0;
                    $cr_balance = 0;
                ?>
                <?php $__currentLoopData = $paymentVouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymentVoucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo (new \Carbon\Carbon($paymentVoucher->voucher_date))->format('d-m-Y'); ?></td>
                        <td> <strong><?php echo e($paymentVoucher->acid_name); ?></strong> <br> <?php echo e($paymentVoucher->narration); ?></td>
                        <td><?php echo e($paymentVoucher->payment_type); ?></td>
                        <td><?php echo e($paymentVoucher->voucher_no); ?></td>
                        <td style="text-align: right;">
                            <?php if($paymentVoucher->balance_type == 'Dr'): ?>
                                <?php echo formatCurrency($paymentVoucher->amount); ?>
                                <?php $dr_balance += $paymentVoucher->amount ?>
                            <?php elseif($paymentVoucher->balance_type == 'Cr'): ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <?php if($paymentVoucher->balance_type == 'Cr'): ?>
                                <?php echo formatCurrency($paymentVoucher->amount); ?>
                                <?php $cr_balance += $paymentVoucher->amount ?>
                            <?php elseif($paymentVoucher->balance_type == 'Dr'): ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="4" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($dr_balance); ?></span></td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($cr_balance); ?></span></td>
                </tr>
            </tbody>
        <?php else: ?>
            <tr class="text-center">
                <td colspan="5">No Statistics History Found !!!</td>
            </tr>
        <?php endif; ?>
    </table>

    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/payment_voucher_date_search_pdf.blade.php ENDPATH**/ ?>