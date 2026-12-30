

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Item Wise Stock Report</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>

        <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>


    </style>

</head>

<body style="font-size:10px">
    
    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="text-center">
        <h5 class="pb-0 mb-0 pt-0 pdf_title">Item Wise Stock Ledger</h5>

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
                <th class="min-w-100px text-center">Date</th>
                <th class="min-w-50px text-center">Invoice No</th>
                <th class="min-w-100px text-center">Product Name</th>
                <th class="min-w-50px text-center">Unit</th>
                <th class="min-w-100px text-center">In Qty</th>
                <th class="min-w-100px text-center">Out Qty</th>
                <th class="min-w-100px text-center">Blance</th>
            </tr>
        </thead>
        
        <tbody class="fw-semibold text-gray-600">
            <?php
                $cumulativeBalance = 0;
            ?>
            <?php $__currentLoopData = $stockReportItemWise; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    // Define variables for InQty, OutQty, OpeningBalance, and Invoice
                    $invoice_no = $stock->invoice_no !== null ? $stock->invoice_no : 'Opening Balance';
                    $InQty = $stock->InQty !== null ? $stock->InQty : 0;
                    $OutQty = $stock->OutQty !== null ? $stock->OutQty : 0;
                    $OpeningBalance = $stock->OpeningBalance !== null ? $stock->OpeningBalance : 0;

                    // Calculate balance for the current row
                    $balance = $OpeningBalance + $InQty - $OutQty;
                    $cumulativeBalance += $balance;

                    // Format stock_date or use the start date if null
                    $stockDate = $stock->stock_date
                        ? \Carbon\Carbon::parse($stock->stock_date)->format('Y-m-d h:i A')
                        : $data['start_date'];

                    // Format balance cell depending on whether it's an opening balance
                    $balanceCell =
                        $stock->product_id !== null
                            ? number_format($cumulativeBalance, 2)
                            : number_format($OpeningBalance, 2);
                ?>
                <tr>
                    <td class="text-left"><?php echo e($stockDate); ?></td>
                    <td class="text-left"><?php echo e($invoice_no); ?></td>
                    <td class="text-left"><?php echo e($stock->product_name); ?></td>
                    <td class="text-left"><?php echo e($stock->unit_name); ?></td>
                    <td class="text-right"><?php echo e(number_format($InQty, 2)); ?></td>
                    <td class="text-right"><?php echo e(number_format($OutQty, 2)); ?></td>
                    <td class="text-right"><?php echo e($balanceCell); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>

    </table>
    
    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/stock_report_item_wise_pdf.blade.php ENDPATH**/ ?>