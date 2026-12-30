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
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Daily Sales Register</h5>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <h5 class="pb-0 mb-0 pt-0 pdf_title">Date Wise Sales Register</h5>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <?php
        $currentRow = 1;
    ?>

    <table class="table table-bordered table-striped table-sm table-hover pt-0">
        <?php if($dateWiseSalesSearch): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="20px">Sales Date</th>
                    <th scope="col" class="text-center align-middle" width="20px">Invoice</th>
                    <th scope="col" class="text-center align-middle" width="300px">Customer Name</th>
                    
                    <th scope="col" class="text-center align-middle" width="40px">Net Sales(BDT)</th>
            </thead>
            <tbody>
                <?php
                    $sum_total_amount = 0;
                    $sum_discount = 0;
                    $sum_net_Sales = 0;
                ?>

                <?php $__currentLoopData = $dateWiseSalesSearch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateWiseSales): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $discount = $dateWiseSales->total_discount ? $dateWiseSales->total_discount : 0;
                        $total_amount = $dateWiseSales->total_amount ? $dateWiseSales->total_amount : 0;
                        $salesAmount = $total_amount + $discount;

                    ?>
                    <tr style="font-size: 10px;">
                        
                        <td class="text-center"><?php echo e(\Carbon\Carbon::parse($dateWiseSales->stock_date)->format('d/m/Y')); ?>

                        </td>
                        <td class="text-center"><?php echo e($dateWiseSales->invoice_no); ?></td>
                        <td>
                            <span style="font-size: 10px; font-style: italic;"><?php echo e($dateWiseSales->account_name); ?></span>
                        </td>
                        
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($total_amount)); ?>

                        </td>
                    </tr>
                    <?php
                        $sum_total_amount += $salesAmount;
                        $sum_discount += $discount;
                        $sum_net_Sales += $total_amount;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td colspan="3" style="font-weight: bold; text-align: right;">Total:</td>
                    
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_net_Sales)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_net_Sales)); ?></span>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/sales_date_invoice_wise_report_pdf.blade.php ENDPATH**/ ?>