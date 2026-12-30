<!DOCTYPE html>
<html >

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purchase Invoice</title>

  <!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purchase Invoice</title>

<style>
.footer {
    position: fixed;
    bottom: 0;
    left: 10;
    right: 0;
}
    @page{
        margin: 12mm 10mm 12mm 10mm;
    }

    body{
        font-size: 10px;
        font-family: kalpurush, sans-serif !important;
        color:#000;
    }

    *{
        font-family: kalpurush, sans-serif !important;
    }

    h1,h2,h3,h4,h5,h6,p,span,td,th,div{
        font-family: kalpurush, sans-serif !important;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    .table{
        width:100%;
        margin-top:10px;
    }

    .table-bordered{
        border:1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td{
        border:1px solid #dee2e6;
    }

    .table-sm th,
    .table-sm td{
        padding:4px;
    }

    .table-striped tbody tr:nth-child(even){
        background-color:#f8f9fa;
    }

    thead th{
        background-color:#e9ecef;
        font-weight:bold;
        text-transform:uppercase;
    }

    th{
        text-align:center;
        vertical-align:middle;
    }

    td{
        vertical-align:middle;
    }

    .text-center{
        text-align:center;
    }

    .text-left{
        text-align:left;
    }

    .text-right{
        text-align:right;
    }

    .pdf_title{
        border:1px solid #000;
        display:inline-block;
        padding:4px 15px;
        font-size:18px;
        font-weight:bold;
        margin:8px 0 15px 0;
    }

    .report-header th{
        font-size:12px;
        padding:6px 4px;
    }

</style>

</head>

<body style="font-size:12px">

    

    
    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div style="width:100%;border-top:3px solid #000;margin:8px 0;"></div>

    <div class="text-center">
    <span class="pdf_title">Purchase Invoice</span>
</div>

    <h2 class="my-0" >Supplier Details</h2>
    

    <table style="font-size: 12px; font-weight: bold; width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width: 65%; vertical-align: top;">
            <table style="width: 100%;">
                <tr>
                    <td>Supplier ID</td>
                    <td>: <?php echo e(optional($partyAccount)->id ?? '-'); ?></td>
                </tr>
                <tr>
                    <td style="width: 100px;">Supplier Name</td>
                    <td>: <?php echo e(optional($partyAccount)->account_name ?? '-'); ?></td>
                </tr>
                <tr>
                    <td>Mobile No</td>
                    <td>: <?php echo e(optional($partyAccount)->account_mobile ?? '-'); ?></td>
                </tr>
            </table>
        </td>

        <td style="width: 35%; vertical-align: top; text-align: right;">
            <table style="width: 100%;">
                <tr>
                    <td>Invoice No :</td>
                    <td>(<?php echo e($stocks[0]->invoice_no); ?>)</td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Invoice Date :</td>
                    <td><?php echo e($stocks[0]->stock_date); ?></td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 100px;">Address</td>
                    <td>: <?php echo e(optional($partyAccount)->account_address ?? '-'); ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>


    


    <table class="table table-bordered table-striped table-sm table-hover pt-3">
        <!--begin::Table head-->
        <thead >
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
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Subtotal</td>
                <td  class="text-right" style="font-weight: bold; text-align: right;">
                    <?php echo e(formatCurrency($initialTotal)); ?></td>
            </tr>
            <!--end::Subtotal-->
            <!--begin::VAT-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">VAT Amount
                    (<?php echo e($stocks[0]->vat_rate); ?> %)</td>
                <td  class="text-right" style="font-weight: bold;"><?php echo e($stocks[0]->vat_amount); ?></td>
            </tr>
            <!--end::VAT-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Total With VAT</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e(formatCurrency($initialTotal + $stocks[0]->vat_amount)); ?>

                </td>
            </tr>

            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">INV Discount</td>
                <td  class="text-right" style="font-weight: bold;"><?php echo e($stocks[0]->inv_discount); ?></td>
            </tr>



            <!--begin::Grand total-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">After Discount Net Payable</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e(formatCurrency($net_amount = $initialTotal + $stocks[0]->vat_amount - $stocks[0]->inv_discount)); ?>

                </td>
            </tr>

               <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Transport Cost</td>
                <td  class="text-right" style="font-weight: bold;"><?php echo e($stocks[0]->other_cost); ?></td>
            </tr>

            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Net Payable</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e(formatCurrency($net_amounts = $net_amount + $stocks[0]->other_cost)); ?>

                </td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Previous Blance</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e($prevBalance); ?>

                </td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Paid Amount</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e(formatCurrency($supplierPayment)); ?></td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Current Blance</td>
                <td  class="text-right" style="font-weight: bold;">
                    <?php echo e($currentBalance); ?></td>
            </tr>
            <!-- <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Due Amount</td>
                <td colspan="7" class="text-bold text-right" style="font-weight: bold;">
                    <span class="double-underline"><?php echo e(formatCurrency($net_amounts - $supplierPayment)); ?></span>
                </td>
            </tr> -->
            <!--end::Grand total-->
        </tbody>

    </table>

    <!-- <p><b>In Word:</b> <?php echo e(numberToWord($net_amount)); ?></p> -->

    

    
    <p><b>Remarks:</b> <?php echo e($stocks[0]->remarks ?: 'N/A'); ?></p>


<table style="width: 100%; text-align: center; bottom: 0; margin-top: 300px;">
        <tr>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Prepared By</td>
            <td></td>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Checked By</td>
            <td></td>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Authorized By</td>
        </tr>
    </table>


    
<div class="footer">
    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>

</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/purchase_report_invoice_wise_pdf.blade.php ENDPATH**/ ?>