

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Finish Good Wise Stock Report</title>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>

        <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>


    </style>

</head>

<body style="font-size:10px">
    
    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="text-center">

        <h5 class="pb-0 mb-0 pt-0 pdf_title">
            Finish Goods Stock Report - <?php echo e($stockReportFinishGoodWise[0]->warehouse_name); ?>

        </h5>

        



        <?php if($data['start_date'] == $data['end_date']): ?>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>
    <table class="table table-bordered table-striped table-sm table-hover">
        <!--begin::Table head-->
        <thead>
            <tr class="text-start text-uppercase text-center report-header">
                <th class="min-w-50px">ID</th>
                <th class="min-w-100px">Product Name</th>
                <th class="min-w-100px">Unit</th>
                <th class="min-w-100px">Previous Qty</th>
                <th class="min-w-100px">In Qty</th>
                <th class="min-w-100px">Total Qty</th>
                <th class="min-w-100px">Out Qty</th>
                <th class="min-w-100px">BAL QTY</th>
                <th class="min-w-100px">Production Cost</th>
                <th class="min-w-100px">Total Value</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-600">
            <?php
                $totalStockValue = 0;
            ?>
            <?php $__currentLoopData = $stockReportFinishGoodWise; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $product_stock = $stock->TotQty - $stock->OutQty;
                    $finishProductWiseStockValue = $product_stock * $stock->purchase_price;
                    $totalStockValue += $finishProductWiseStockValue;
                ?>
                <tr>
                    <td class="text-center">
                        <a class="text-dark text-hover-primary"><?php echo e($stock->id); ?></a>
                    </td>
                    <td class="text-left"><?php echo e($stock->product_name); ?></td>
                    <td class="text-center"><?php echo e($stock->unit_name); ?></td>
                    <td style="text-align: right;"><?php echo e($stock->PreQty); ?></td>
                    <td style="text-align: right;"><?php echo e($stock->InQty); ?></td>
                    <td style="text-align: right;"><?php echo e($stock->TotQty); ?></td>
                    <td style="text-align: right;"><?php echo e($stock->OutQty); ?></td>
                    <td style="text-align: right;"><?php echo e($product_stock); ?></td>
                    <td style="text-align: right;"><?php echo e($stock->purchase_price ?? 0); ?></td>
                    <td style="text-align: right;"><?php echo e(number_format($finishProductWiseStockValue, 2)); ?></td>

                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <!-- Total row -->
            <tr>
                <td colspan="9" class="text-right font-weight-bold">Total Stock Value:</td>
                <td style="text-align: right; font-weight: bold;"><?php echo e(number_format($totalStockValue, 2)); ?></td>
            </tr>

        </tbody>

    </table>
    
    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/stock_report_finish_good_wise_pdf.blade.php ENDPATH**/ ?>