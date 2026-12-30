<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sales Invoice</title>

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
        <h5 class="pb-0 mb-0 pt-0 pdf_title">Sales Return Invoice</h5>
    </div>

    <h6 class="my-0">Customer Details</h6>
    <table style="font-size: 14px; font-style:bold;">
        <thead class="">
            <tr class="">
                <td>Customer ID</td>
                <td>:</td>
                <td><?php echo e($stocks[0]->customer_finance_account->id); ?></td>
            </tr>
            <tr class="">
                <td scope="col">Customer Name</td>
                <td>:</td>
                <td><?php echo e($stocks[0]->customer_finance_account->account_name); ?></td>
            </tr>
            <tr class="">
                <td scope="col">Address</td>
                <td>:</td>
                <td><?php echo e($stocks[0]->customer_finance_account->account_address); ?></td>
            </tr>
            <tr class="">
                <td scope="col">Mobile No</td>
                <td>:</td>
                <td><?php echo e($stocks[0]->customer_finance_account->account_mobile); ?></td>
            </tr>
        </thead>
    </table>
    <table style="position: absolute; font-size: 14px; font-style:bold; margin-top: -50px;" align="right">
        <thead style="text-align: right;">
            <tr>
                <td>
                    Return Invoice No : (<?php echo e($stocks[0]->invoice_no); ?>)
                </td>
            </tr>
            <tr>
                <td scope="col" style="text-align: right; font-weight: bold;">Invoice Date : <?php echo e($stocks[0]->stock_date); ?></td>
            </tr>
        </thead>
        
    </table>

    <table class="table table-bordered table-striped table-sm table-hover pt-3">
        <!--begin::Table head-->
        <thead>
            <tr class="text-start text-uppercase text-center report-header">
                <th class="min-w-50px">SL</th>
                <th class="min-w-175px">Product ID</th>
                <th class="min-w-175px">Product Name</th>
                <th class="min-w-70px">Unit</th>
                <th class="min-w-70px">Quantity</th>
                <th class="min-w-100px">Unit Price</th>
                <th class="min-w-100px">Discount</th>
                <th class="min-w-100px">Total (BDT)</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-600">
            <!--begin::Products-->
            <span class="d-none"><?php echo e($initialTotal = 0, $initialDiscount = 0); ?></span>
            <?php $__currentLoopData = $stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="text-center">
                    <td class=""><?php echo e($loop->iteration); ?></td>
                    <td class=""><?php echo e($stock->product_id); ?></td>
                    <td class="text-left"><?php echo e($stock->product->product_name); ?></td>
                    <td class="text-center"><?php echo e($stock->product->unit->unit_name); ?></td>
                    <td class=""><?php echo e($stock->stock_in_quantity); ?></td>
                    <td class="text-right">
                        <?php echo e(formatCurrency($stock->stock_in_unit_price)); ?></td>
                    <td class="text-right">
                        <?php echo e(formatCurrency($stock->stock_in_discount)); ?></td>
                    <td class="text-right">
                        <?php echo e(formatCurrency($productTotal = $stock->stock_in_total_amount)); ?>

                    </td>
                    <span
                        class="d-none"><?php echo e($initialTotal = $initialTotal + $productTotal, $initialDiscount = $initialDiscount + $stock->stock_in_discount); ?></span>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <!--end::Products-->
            <!--begin::Subtotal-->
            <tr class="">
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Return Amount</td>
                <td colspan="7" class="text-right" style="font-weight: bold; text-align: right;">
                    <?php echo e(formatCurrency($initialTotal)); ?></td>
            </tr>
            <!--end::Subtotal-->
            <!--begin::VAT-->
            
            <!--end::Grand total-->
        </tbody>

    </table>

    <p><b>In Word:</b> <?php echo e(numberToWord($initialTotal)); ?></p>
    <?php if($stocks[0]->remarks): ?>
        <p><b>Remarks: </b><?php echo e($stocks[0]->remarks); ?> </p>
    <?php endif; ?>
    
   

    
    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/sales_return_invoice_wise_pdf.blade.php ENDPATH**/ ?>