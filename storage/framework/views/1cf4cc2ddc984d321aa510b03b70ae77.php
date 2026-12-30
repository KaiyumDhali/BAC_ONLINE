<?php
    $runningDrBalance = 0;
    $runningCrBalance = 0;
    $rowsPerPage = 12;
?>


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

        .page-break {
            page-break-before: always;
        }

        .page-header {
            display: block;
            position: fixed;
            top: 0;
            width: 100%;
            text-align: center;
            margin-top: -40px;
        }

        <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>

        
    </style>

</head>

<body style="font-size:10px">

    
    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="text-center">
        <?php if($data['start_date'] == $data['end_date']): ?>
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Daily Purchase Register</h5>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Date Wise Purchase Register</h5>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <?php
        $currentRow = 1;
    ?>

    <table class="table table-bordered table-striped table-sm table-hover pt-0">
        <?php if($dateWisePurchaseSearch): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="65px">Date</th>
                    <th scope="col" class="text-center align-middle">Party Name</th>
                    <th scope="col" class="text-center align-middle" width="60px">Voucher Type</th>
                    <th scope="col" class="text-center align-middle" width="60px">Voucher No</th>
                    <th scope="col" class="text-center align-middle" width="45px">Debit <br> Amount</th>
                    <th scope="col" class="text-center align-middle" width="45px">Credit <br> Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $dr_balance = 0;
                    $cr_balance = 0;
                ?>

                <?php $__currentLoopData = $dateWisePurchaseSearch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateWiseSales): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($currentRow % $rowsPerPage == 0 && $currentRow != 1): ?>
                        <tr>
                            <td colspan="4" style="font-weight: bold; text-align: center;">Carried Over:</td>
                            <td style="font-weight: bold; text-align: right;">
                                <?php if(!empty($dr_balance)): ?>
                                    <span class="double-underline"><?php echo e(formatCurrency($dr_balance)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: bold; text-align: right;">
                                <?php if(!empty($cr_balance)): ?>
                                    <span class="double-underline"><?php echo e(formatCurrency($cr_balance)); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <tr class="page-break"></tr>

                        <div class="page-header">
                            <h6 class="pb-0 mb-0 pt-0"><?php echo e($data['company_name']); ?></h6>
                            <p>Sales Register:
                                <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                                <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
                        </div>

                        <tr>
                            <td colspan="4" style="font-weight: bold; text-align: center;">Brought Forward</td>
                            <td style="font-weight: bold; text-align: right;">
                                <?php if(!empty($dr_balance)): ?>
                                    <span><?php echo e(formatCurrency($dr_balance)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: bold; text-align: right;">
                                <?php if(!empty($cr_balance)): ?>
                                    <span><?php echo e(formatCurrency($cr_balance)); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php
                        // Determine the type based on both type and balance_type
                        $type = '';
                        if ($dateWiseSales->type === 'PV') {
                            if ($dateWiseSales->balance_type === 'Dr') {
                                $type = 'Purchase';
                                $dr_balance += $dateWiseSales->amount;
                                $runningDrBalance += $dateWiseSales->amount;
                            } elseif ($dateWiseSales->balance_type === 'Cr') {
                                $type = 'Payment';
                                $cr_balance += $dateWiseSales->amount;
                                $runningCrBalance += $dateWiseSales->amount;
                            }
                        } else {
                            $type = $dateWiseSales->type; // Default to original type if not matched
                        }
                    ?>

                    <tr>
                        <td><?php echo e(\Carbon\Carbon::parse($dateWiseSales->transaction_date)->format('d/m/Y')); ?></td>
                        <td>
                            <span
                                style="font-size: 10px; font-style: italic; font-weight: bold"><?php echo e($dateWiseSales->account_name); ?></span>
                            <br>
                            
                            <?php echo e(\Illuminate\Support\Str::limit($dateWiseSales->narration, 90, '...')); ?>


                        </td>
                        <td><?php echo e($type); ?></td>
                        <td><?php echo e($dateWiseSales->voucher_no); ?></td>
                        <td style="text-align: right;">
                            <?php if($dateWiseSales->balance_type == 'Dr'): ?>
                                <?php echo e(formatCurrency($dateWiseSales->amount)); ?>

                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <?php if($dateWiseSales->balance_type == 'Cr'): ?>
                                <?php echo e(formatCurrency($dateWiseSales->amount ? $dateWiseSales->amount : 0)); ?>

                            <?php endif; ?>
                        </td>
                    </tr>

                    <?php
                        $currentRow++;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td colspan="4" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($dr_balance)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($dr_balance)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($cr_balance)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($cr_balance)); ?></span>
                        <?php endif; ?>
                    </td>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/purchase_report_supplier_wise_pdf.blade.php ENDPATH**/ ?>