<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Wise Sales Summary Report</title>
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }

        .header p {
            margin: 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #999;
            padding: 4px 6px;
        }

        thead th {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

        td.text-end, th.text-end {
            text-align: right;
        }

        td.text-center {
            text-align: center;
        }

        .text-success {
            color: #198754;
        }

        .text-danger {
            color: #dc3545;
        }

        tfoot td, .total-row td {
            background-color: #e9ecef;
            font-weight: bold;
        }

        /* header_pdf partial-এর ভেতরে যত এলিমেন্ট আছে (table, td, th, img)
           সবগুলোর বর্ডার জোর করে বাদ দেওয়া হলো, কারণ শুধু wrapper div-এ
           border:none দিলে ভেতরের table/td-র নিজস্ব বর্ডার থেকে যায় */
        .pdf-header-no-border,
        .pdf-header-no-border table,
        .pdf-header-no-border tr,
        .pdf-header-no-border td,
        .pdf-header-no-border th,
        .pdf-header-no-border img,
        .pdf-header-no-border div {
            border: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>

    <div class="pdf-header-no-border"><?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></div>

    <div class="header">
        <h2>Customer Wise Sales Summary Report</h2>
        <p>
            From: <?php echo e(\Carbon\Carbon::parse($from_date)->format('d-m-Y')); ?>

            &nbsp;&nbsp;To: <?php echo e(\Carbon\Carbon::parse($to_date)->format('d-m-Y')); ?>

        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">SL</th>
                <th style="width: 180px;">Customer</th>
                <th style="width: 80px;">Phone</th>
                <th class="text-end">Total Sale</th>
                <th class="text-end">Cash Paid</th>
                <th class="text-end">Bank Paid</th>
                <th class="text-end">Discount</th>
                <th class="text-end">Sale Return</th>
                <th class="text-end">Replace</th>
                <th class="text-end">Total Due</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-center"><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($row->party_name); ?> (<?php echo e($row->address); ?>)</td>
                    <td><?php echo e($row->phone); ?></td>
                    <td class="text-end"><?php echo e(number_format($row->total_sale, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($row->total_cash, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($row->total_bank, 2)); ?></td>
                    <td class="text-end text-success"><?php echo e(number_format($row->total_discount, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($row->total_return, 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($row->total_replace, 2)); ?></td>
                    <td class="text-end <?php echo e($row->total_due > 0 ? 'text-danger' : ''); ?>">
                        <?php echo e(number_format($row->total_due, 2)); ?>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="10" class="text-center">No Data Found</td>
                </tr>
            <?php endif; ?>

            <?php if($report->count()): ?>
                <tr class="total-row">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end"><?php echo e(number_format($report->sum('total_sale'), 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($report->sum('total_cash'), 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($report->sum('total_bank'), 2)); ?></td>
                    <td class="text-end text-success"><?php echo e(number_format($report->sum('total_discount'), 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($report->sum('total_return'), 2)); ?></td>
                    <td class="text-end"><?php echo e(number_format($report->sum('total_replace'), 2)); ?></td>
                    <td class="text-end text-danger"><?php echo e(number_format($report->sum('total_due'), 2)); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/customer_wise_summary_pdf.blade.php ENDPATH**/ ?>