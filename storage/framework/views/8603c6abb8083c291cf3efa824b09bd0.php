

<?php
    use Carbon\Carbon;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Details Report</title>
    <style>
        @page {
            margin: 30px 20px 60px 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #000;
        }

        footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 30px;
            font-size: 9px;
            text-align: center;
            color: #555;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.report-table th,
        table.report-table td {
            border: 1px solid #999;
            padding: 3px 4px;
        }

        table.report-table thead th {
            background-color: #e9e9e9;
            text-align: center;
            font-weight: bold;
        }

        .text-end { text-align: right; }
        .text-start { text-align: left; }
        .text-center { text-align: center; }

        .sub-label {
            font-size: 7px;
            color: #888;
            display: block;
            font-weight: normal;
        }

        tr.row-date-header td {
            background-color: #2c2c2a;
            color: #d3d1c7;
            font-weight: bold;
        }

        tr.row-invoice-header td {
            background-color: #E6F1FB;
            color: #0C447C;
            font-weight: bold;
        }

        tr.row-inv-total td {
            background-color: #EAF3DE;
            font-weight: bold;
        }

        tr.row-date-total td {
            background-color: #FAEEDA;
            font-weight: bold;
            color: #633806;
        }

        tr.row-grand-total td {
            background-color: #D3D1C7;
            font-weight: bold;
            color: #2C2C2A;
        }

        .dim { color: #aaa; }
        .text-profit { color: #27500A; }
        .text-due { color: #854F0B; }
        .text-paid { color: #185FA5; }
        .text-final { color: #27500A; font-weight: bold; }

        .no-data {
            text-align: center;
            color: #b00000;
            padding: 10px;
        }
    </style>
</head>
<body>

 <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="text-center">
        <h5 class="pdf_title">Sales Details Report</h5>
        <?php if($from_date == $to_date): ?>
            <p><?php echo e(\Carbon\Carbon::parse($from_date)->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <p>From <?php echo e(\Carbon\Carbon::parse($from_date)->translatedFormat('d F Y')); ?> to
                <?php echo e(\Carbon\Carbon::parse($to_date)->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    <footer>
        Printed on: <?php echo e(Carbon::now()->format('Y-m-d h:i A')); ?> &nbsp; | &nbsp; Page {PAGENO} of {nbpg}
    </footer>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width:9%">Invoice No</th>
                <th style="width:23%" class="text-start">Customer / Product</th>
                <th style="width:7%" class="text-end">Qty</th>
                <th style="width:10%" class="text-end">Pur Price</th>
                <th style="width:10%" class="text-end">Unit Price</th>
                <th style="width:12%" class="text-end">Total</th>
                <th style="width:11%" class="text-end">Paid</th>
                <th style="width:9%" class="text-end">Due</th>
                <th style="width:9%" class="text-end">Profit</th>
            </tr>
        </thead>
        <tbody>

<?php
    $grouped = collect($sales)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty    = 0;
    $grandTotal  = 0;
    $grandPaid   = 0;
    $grandDue    = 0;
    $grandProfit = 0;
?>

<?php $__empty_1 = true; $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $dateRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    
    <tr class="row-date-header">
        <td colspan="9">Date : <?php echo e($date); ?></td>
    </tr>

    <?php
        $invoiceGroups = $dateRows->groupBy('invoice_no');
        $dateQty    = 0;
        $dateTotal  = 0;
        $datePaid   = 0;
        $dateDue    = 0;
        $dateProfit = 0;
    ?>

    <?php $__currentLoopData = $invoiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoiceNo => $invoiceRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <?php
            $first       = $invoiceRows->first();
            $invQty      = $invoiceRows->sum('quantity');
            $invTotal    = $invoiceRows->sum('total_amount');
            $invPaid     = $first->paid_amount ?? 0;
            $invReceived = $first->received_amount ?? 0;
            $invPayback  = $first->payback_amount ?? 0;
            $invDue      = $invTotal - $invPaid;
            $invProfit   = $invoiceRows->sum('profit');
        ?>

        
        <tr class="row-invoice-header">
            <td><?php echo e($invoiceNo); ?></td>
            <td><?php echo e($first->customer_name); ?></td>
            <td colspan="7" class="dim" style="font-size:8px;"><?php echo e($invoiceRows->count()); ?> product(s)</td>
        </tr>

        
        <?php $__currentLoopData = $invoiceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="dim text-center">—</td>
                <td style="padding-left:10px;"><?php echo e($row->product_name); ?></td>
                <td class="text-end"><?php echo e(number_format($row->quantity, 2)); ?></td>
                <td class="text-end dim"><?php echo e(number_format($row->purchase_price, 2)); ?></td>
                <td class="text-end"><?php echo e(number_format($row->unit_price, 2)); ?></td>
                <td class="text-end text-final"><?php echo e(number_format($row->total_amount, 2)); ?></td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
                <td class="text-end text-profit"><?php echo e(number_format($row->profit, 2)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <tr class="row-inv-total">
            <td colspan="2" class="text-end">Invoice Total :</td>
            <td class="text-end"><?php echo e(number_format($invQty, 2)); ?></td>
            <td class="text-end dim">—</td>
            <td class="text-end dim">—</td>
            <td class="text-end text-final"><?php echo e(number_format($invTotal, 2)); ?></td>
            <td class="text-end text-paid">
                <?php echo e(number_format($invPaid, 2)); ?>

                <span class="sub-label">Recv: <?php echo e(number_format($invReceived, 2)); ?> / Back: <?php echo e(number_format($invPayback, 2)); ?></span>
            </td>
            <td class="text-end text-due"><?php echo e(number_format($invDue, 2)); ?></td>
            <td class="text-end text-profit"><?php echo e(number_format($invProfit, 2)); ?></td>
        </tr>

        <?php
            $dateQty    += $invQty;
            $dateTotal  += $invTotal;
            $datePaid   += $invPaid;
            $dateDue    += $invDue;
            $dateProfit += $invProfit;
        ?>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <tr class="row-date-total">
        <td colspan="2" class="text-end">Date Total :</td>
        <td class="text-end"><?php echo e(number_format($dateQty, 2)); ?></td>
        <td class="text-end">—</td>
        <td class="text-end">—</td>
        <td class="text-end"><?php echo e(number_format($dateTotal, 2)); ?></td>
        <td class="text-end"><?php echo e(number_format($datePaid, 2)); ?></td>
        <td class="text-end"><?php echo e(number_format($dateDue, 2)); ?></td>
        <td class="text-end"><?php echo e(number_format($dateProfit, 2)); ?></td>
    </tr>

    <?php
        $grandQty    += $dateQty;
        $grandTotal  += $dateTotal;
        $grandPaid   += $datePaid;
        $grandDue    += $dateDue;
        $grandProfit += $dateProfit;
    ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="9" class="no-data">No sales data found.</td>
    </tr>
<?php endif; ?>

            <?php if(count($sales) > 0): ?>
                <tr class="row-grand-total">
                    <td colspan="2" class="text-end">Grand Total :</td>
                    <td class="text-end"><?php echo e(number_format($grandQty, 2)); ?></td>
                    <td class="text-end">—</td>
                    <td class="text-end">—</td>
                    <td class="text-end"><?php echo e(number_format($grandTotal, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($grandPaid, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($grandDue, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($grandProfit, 2)); ?></td>
                </tr>
            <?php endif; ?>

        </tbody>
    </table>

</body>
</html><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/sales_details_pdf.blade.php ENDPATH**/ ?>