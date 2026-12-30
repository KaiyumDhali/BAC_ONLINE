<?php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\DB;

    $companySetting = \App\Models\CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data['company_name']     = $companySetting->company_name ?? '';
    $data['company_address']  = $companySetting->company_address ?? '';
    $data['factory_address']  = $companySetting->factory_address ?? '';
    $data['company_mobile']   = $companySetting->company_mobile ?? '';
    $data['company_logo_one'] = $companySetting->company_logo_two ?? '';

    $imagePath = $data['company_logo_one'] ? public_path(Storage::url($data['company_logo_one'])) : '';
    $imageDataUri = '';
    if($data['company_logo_one'] && $imagePath && file_exists($imagePath)){
        $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
    }
    ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo e($data['company_name']); ?></title>
     <style>
        body {
            font-family: kalpurush, sans-serif;
            font-size: 11px;
            color: #000;
        }

        * {
            box-sizing: border-box;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .header {
            width: 100%;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
            border: none;
        }

        .header-table td {
            border: none;
            vertical-align: top;
        }

        .logo {
            width: 60px;
        }

        .company-name {
            font-size: 32px;
           
        }

        .company-info {
            font-size: 12px;
            line-height: 1.4;
        }

        .report-title {
            margin-top: 4px;
            font-size: 13px;
            font-weight: bold;
        }

        .date-title {
            margin-top: 2px;
            font-size: 11px;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            border: 0.4px solid #cfcfcf;
            padding: 4px;
            font-size: 10px;
        }

        .report-table th {
            background: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }

        .report-table td {
            text-align: center;
        }

        .report-table td.text-left {
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #fcfcfc;
        }
    </style>
</head>
<body>
    

     <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="text-center">
        <h5 class="pdf_title">Replace Product Stock Report</h5>
      
            <p><?php echo e($date); ?></p>
     
    </div>
  
    <table class="report-table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Product</th>
                <th>Category</th>
                <th>Sub Category</th>
                <th>Brand</th>
                <th>Previous Stock</th>
                <th>Current Replace Received</th>
                 <th>Current Replace delivery</th>
                 
                <th>Current Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($key+1); ?></td>
                <td class="text-left"><?php echo e($row['product_name']); ?></td>
                <td class="text-left"><?php echo e($row['category']); ?></td>
                <td class="text-left"><?php echo e($row['sub_category']); ?></td>
                <td class="text-left"><?php echo e($row['brand']); ?></td>
                <td><?php echo e($row['previous_stock']); ?></td>
                <td><?php echo e($row['client_replace_received'] ?? 0); ?></td>
                 <td><?php echo e($row['client_replace'] ?? 0); ?></td>
                <td><?php echo e($row['current_stock']); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/all_replace_stock_report_pdf.blade.php ENDPATH**/ ?>