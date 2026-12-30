<!DOCTYPE html>
<html lang="en">

<head>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title><?php echo e($data['company_name']); ?></title>
<style>
 @page{
            margin: 12mm 10mm 22mm 10mm;
        }

        body{
            font-family: kalpurush, sans-serif;
            font-size: 12px;
            color:#000;
        }
    *{
        font-family: kalpurush, sans-serif !important;
    }
h1,h2,h3,h4,h5,h6{
    font-family: kalpurush, sans-serif !important;
}
    .pdf_title{
        font-size:14px !important;
        border:1px solid #000;
        display:inline-block;
        padding:2px 5px;
    }

</style>
    <style>

        @page{
            margin: 12mm 10mm 22mm 10mm;
        }

        body{
            font-family: kalpurush, sans-serif;
            font-size: 14px;
            color:#000;
        }

        *{
            box-sizing:border-box;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        .text-center{ text-align:center; }
        .text-right{ text-align:right; }

        /* HEADER */
        .company-name{
            font-size:22px;
            font-weight:bold;
        }

        .company-info{
            font-size:12px;
            line-height:18px;
        }

        .pdf_title{
            border:1px solid #000;
            display:inline-block;
            padding:4px 15px;
            font-size:18px;
            font-weight:bold;
            margin:8px 0 15px 0;
        }

        /* DETAILS SECTION (IMPORTANT FIX) */
        .details-table-wrap{
            width:100%;
        }

        .details-table-wrap td{
            vertical-align:top;
        }

        .details-title{
            font-size:16px;
            font-weight:bold;
            padding-bottom:8px;
        }

        .label{
            width:140px;
            font-weight:bold;
        }

        .colon{
            width:10px;
            text-align:center;
        }

        .value{
            font-weight:bold;
        }

        /* RIGHT ALIGN FIX */
        .right-block{
            text-align:right;
        }

        /* PRODUCT TABLE */
        .product-table{
            margin-top:18px;
        }

        .product-table th{
            border:1px solid #cfcfcf;
            background:#dcdcdc;
            padding:10px 5px;
            font-size:12px;
            text-transform:uppercase;
        }

        .product-table td{
            border:1px solid #d9d9d9;
            padding:7px 5px;
            font-size:12px;
        }

        /* REMARKS */
        .remarks{
            margin-top:25px;
            font-size:13px;
            font-weight:bold;
        }

        /* FOOTER */
        footer{
            position:fixed;
            bottom:10px;
            left:0;
            right:0;
        }

        .signature-table td{
            text-align:center;
            padding-top:55px;
        }

        .signature-line{
            border-top:1px solid #000;
            display:inline-block;
            min-width:120px;
            padding-top:3px;
            font-weight:bold;
        }

    </style>

</head>

<body>

<?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div style="width:100%;border-top:3px solid #000;margin:8px 0;"></div>


<div class="text-center">
    <span class="pdf_title">Delivery Challan</span>
</div>

<?php
    use Illuminate\Support\Str;

    $gatePassNo = '';

    if(Str::startsWith($stocks[0]->invoice_no, 'INV')){
        $gatePassNo = Str::replaceFirst('INV', 'GP', $stocks[0]->invoice_no);
    }
?>
<table class="details-table-wrap">

    <tr>

        
        <td style="width:55%;">

            <div class="details-title">Customer Details</div>

            <table>

                <tr>
                    <td class="label">Customer ID</td>
                    <td class="colon">:</td>
                    <td class="value">
                        <?php echo e($stocks[0]->customer_finance_account->id ?? $stocks[0]->supplier_finance_account->id); ?>

                    </td>
                </tr>

                <tr>
                    <td class="label">Customer Name</td>
                    <td class="colon">:</td>
                    <td class="value">
                        <?php echo e($stocks[0]->customer_finance_account->account_name ?? $stocks[0]->supplier_finance_account->account_name ?? ''); ?>

                    </td>
                </tr>

                <tr>
                    <td class="label">Destination</td>
                    <td class="colon">:</td>
                    <td class="value">
                        <?php echo e($stocks[0]->customer_finance_account->account_address ?? $stocks[0]->supplier_finance_account->account_address ?? ''); ?>

                    </td>
                </tr>

                <tr>
                    <td class="label">Mobile No</td>
                    <td class="colon">:</td>
                    <td class="value">
                        <?php echo e($stocks[0]->customer_finance_account->account_mobile ?? $stocks[0]->supplier_finance_account->account_mobile ?? ''); ?>

                    </td>
                </tr>

            </table>

        </td>

        
        <td style="width:45%;" class="right-block">

            <table>

                <tr>
                    <td class="label">Invoice No</td>
                    <td class="colon">:</td>
                    <td class="value"><?php echo e($stocks[0]->invoice_no); ?></td>
                </tr>

                <tr>
                    <td class="label">Delivery Challan No</td>
                    <td class="colon">:</td>
                    <td class="value"><?php echo e($stocks[0]->delivery_challan_no); ?></td>
                </tr>

                <tr>
                    <td class="label">Date</td>
                    <td class="colon">:</td>
                    <td class="value">
                        <?php echo e($stocks[0]->stock_date); ?>

                    </td>
                </tr>

                

            </table>

        </td>

    </tr>

</table>

<br>

    <p><b>Dear Sir,</b><br>Incompliance  with your orders reffered hereunder, please receive the following material which we hope you will find in conformity with you requirement.</p>


    <table class="product-table">
        <!--begin::Table head-->

        <thead>
            <tr class="text-start text-uppercase text-center report-header">
                <th class="min-w-50px align-middle">SL</th>
                <th class="min-w-175px align-middle">Product Code</th>
                <th class="min-w-175px align-middle">Product Name</th>
                <th class="min-w-70px align-middle">Unit <br>(PCS/DZN)</th>
                <th class="min-w-70px align-middle">Total Quantity</th>
            </tr>
        </thead>
        <!--end::Table head-->
        <!--begin::Table body-->
        <tbody >
            <!--begin::Products-->
            <span class="d-none"><?php echo e($initialTotal = 0, $initialDiscount = 0); ?></span>
            <?php $__currentLoopData = $stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="text-center">
                    <td class=""><?php echo e($loop->iteration); ?></td>
                    <td class=""><?php echo e($stock->product_id); ?></td>
                    <td class="text-left"><?php echo e($stock->product->product_name); ?></td>
                    <td class="text-center"><?php echo e($stock->product->unit->unit_name); ?></td>
                    <td class="text-center"><?php echo e($stock->stock_out_quantity); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <!--end::Products-->
        </tbody>
        <!--end::Table head-->
    </table>

    <p><b>Remarks: </b><?php echo e($stocks[0]->remarks); ?> </p>


    <p class="text-capitalize"> <div style="
    font-family: kalpurush, sans-serif !important;
    
    
    margin: 0;
    padding: 0;
">
    <b style="text-transform: uppercase;">For</b> <?php echo e($data['company_name']); ?>

</div></p>
 

    

    


    
    

    <footer>
        <div>
            <div class="footer-signature pb-3">
                <p style="display: inline-block; width: 120px;">Prepared by </p>
                <p style="display: inline-block; width: 120px;">Checked by</p>
                <p style="display: inline-block; width: 120px;">Issued by</p>
                <p style="display: inline-block; width: 120px;">Delivered by</p>
                <p style="display: inline-block; width: 120px;">Received by</p>
                
            </div>
            <p class="pb-3" style="text-align: center; font-weight: bold;">N. B: Please return back duly signed duplicate copy. </p>

    </footer>
   
    
    <?php echo $__env->make('pages.pdf.partials.footer_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/sales_report_challan_wise_pdf.blade.php ENDPATH**/ ?>