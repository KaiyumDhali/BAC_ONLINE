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

        .report-header {
            background-color: rgb(218, 217, 217) !important;
            color: #000000 !important;
        }

        table tr th {
            text-align: center !important;
            vertical-align: middle !important;
        }

        table tr td {
            padding: 2px !important;
            margin: 0 !important;
        }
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
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <?php
        $currentRow = 1;
    ?>

    <table class="table table-bordered table-striped table-sm table-hover pt-0">
        <?php if($dateWisePurchaseSearch): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="20px">Purchase Date</th>
                    <th scope="col" class="text-center align-middle" width="20px">Invoice</th>
                    <th scope="col" class="text-center align-middle" width="150px">Supplier Name</th>
                    <th scope="col" class="text-center align-middle" width="50px">Total Amount With VAT</th>
                    <th scope="col" class="text-center align-middle" width="20px">Invoice Discount</th>
                    <th scope="col" class="text-center align-middle" width="40px">Net Payable (BDT)</th>
            </thead>
            <tbody>
                <?php
                    $sum_totalWithVat = 0;
                    $sum_discount = 0;
                    $sum_netPayable = 0;
                ?>

                <?php $__currentLoopData = $dateWisePurchaseSearch; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateWisePurchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php
                        // $discount = $dateWisePurchase->total_discount ? $dateWisePurchase->total_discount : 0;
                        // $total_amount = $dateWisePurchase->total_amount ? $dateWisePurchase->total_amount : 0;
                        // $purchaseAmount = $total_amount + $discount;

                        $total_amount = $dateWisePurchase->total_amount ? $dateWisePurchase->total_amount : 0;
                        $vat_amount = $dateWisePurchase->vat_amount ? $dateWisePurchase->vat_amount : 0;
                        $discount = $dateWisePurchase->inv_discount ? $dateWisePurchase->inv_discount : 0;

                        $totalWithVat = ($total_amount + $vat_amount);

                        $netPayable = $totalWithVat - $discount;
                    ?>
                    <tr>
                        
                        <td class="text-center align-middle"><?php echo e(\Carbon\Carbon::parse($dateWisePurchase->stock_date)->format('d/m/Y')); ?></td>
                        <td class="text-center align-middle"><?php echo e($dateWisePurchase->invoice_no); ?></td>
                        <td>
                            <span
                                style="font-size: 10px; font-style: italic; font-weight: bold"><?php echo e($dateWisePurchase->account_name); ?></span>
                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($totalWithVat)); ?>

                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($discount)); ?>

                        </td>
                        <td style="text-align: right;">
                            <?php echo e(formatCurrency($netPayable)); ?>

                        </td>
                    </tr>
                    <?php
                        $sum_totalWithVat += $totalWithVat;
                        $sum_discount += $discount;
                        $sum_netPayable += $netPayable;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <tr>
                    <td colspan="3" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_totalWithVat)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_totalWithVat)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_discount)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_discount)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: bold; text-align: right;">
                        <?php if(!empty($sum_netPayable)): ?>
                            <span class="double-underline"><?php echo e(formatCurrency($sum_netPayable)); ?></span>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/purchase_date_invoice_wise_report_pdf.blade.php ENDPATH**/ ?>