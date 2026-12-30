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

<body style="font-size:12px">
    
    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="text-center">
        <?php if($data['start_date'] == $data['end_date']): ?>
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Daily Purchase Return</h5>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Date Wise Purchase Return</h5>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <?php
        $currentRow = 1;
    ?>

    <table class="table table-bordered table-striped table-sm table-hover pt-0">
        <?php if($dateWisePurchaseSearch): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 12px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="65px">Purchase Date</th>
                    <th scope="col" class="text-center align-middle" width="60px">Invoice</th>
                    <th scope="col" class="text-center align-middle" width="60px">Supplier Name</th>
                    <th scope="col" class="text-center align-middle" width="60px">Total Amount</th>
                    <th scope="col" class="text-center align-middle" width="40px">Discount</th>
                    <th scope="col" class="text-center align-middle" width="40px">Net Sales(BDT)</th>
            </thead>
            <tbody>
                <?php
                    $sum_total_amount = 0;
                    $sum_discount = 0;
                    $sum_net_purchase = 0;
                ?>

                <?php $__currentLoopData = $dateWisePurchaseSearch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateWisePurchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $discount = $dateWisePurchase->total_discount ? $dateWisePurchase->total_discount : 0;
                        $total_amount = $dateWisePurchase->total_amount ? $dateWisePurchase->total_amount : 0;
                        $purchaseAmount = $total_amount + $discount;
                    ?>
                    <tr>
                        
                        <td><?php echo e(\Carbon\Carbon::parse($dateWisePurchase->stock_date)->format('d/m/Y')); ?></td>
                        <td><?php echo e($dateWisePurchase->invoice_no); ?></td>
                        <td>
                            <span
                                style="font-size: 12px; font-style: italic; font-weight: bold"><?php echo e($dateWisePurchase->account_name); ?></span>
                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($purchaseAmount)); ?>

                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($discount)); ?>

                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($total_amount)); ?>

                        </td>
                    </tr>
                    <?php
                        $sum_total_amount += $purchaseAmount;
                        $sum_discount += $discount;
                        $sum_net_purchase += $total_amount;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td colspan="3" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_total_amount)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_total_amount)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: bold; text-align: right;">
                        <span class="double-underline"><?php echo e(formatCurrency($sum_discount)); ?></span>
                        
                    </td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_net_purchase)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_net_purchase)); ?></span>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/purchase_date_invoice_wise_return_report_pdf.blade.php ENDPATH**/ ?>