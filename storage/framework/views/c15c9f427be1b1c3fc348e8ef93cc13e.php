<?php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));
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

        .pagenum:before {
            content: counter(page);
        }

        <?php echo file_get_contents(resource_path('views/pdf/style.css')); ?>


        /* body {
            margin: 0;
            padding: 0;
            background-image: url('<?php echo e($imageDataUri); ?>');
            background-position: center;
            background-repeat: no-repeat;
            background-size: auto;
            font-family: Arial, sans-serif;
            color: #ffffff;
            opacity: 0.2;
        } */
    </style>

</head>

<body style="font-size:10px">

    <?php echo $__env->make('pages.pdf.partials.header_pdf', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="text-center">
        <h5 class="pb-0 mb-0 pt-0 pdf_title">Cash Book </h5>
        
        <h6 class="pb-0 mb-0 pt-0"><?php echo str_replace('A/C', '<br>A/C', $accountHead['account_name']); ?></h6>
        <?php if($data['start_date'] == $data['end_date']): ?>
            <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?></p>
        <?php else: ?>
            <p>Form <?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
        <?php endif; ?>
    </div>

    

    <table class="table table-bordered table-striped table-sm table-hover pt-0 pb-5">
        <?php if($bank_book): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="15px">SL</th>
                    <th scope="col" class="text-center align-middle" width="65px">Date</th>
                    <th scope="col" class="text-center align-middle" width="100px">Particulars</th>
                    <th scope="col" class="text-center align-middle" width="60px">Vch Type</th>
                    <th scope="col" class="text-center align-middle" width="60px">Vch No</th>
                    <th scope="col" class="text-center align-middle" width="90px">Debit Amount</th>
                    <th scope="col" class="text-center align-middle" width="90px">Credit Amount</th>
                    <th scope="col" class="text-center align-middle" width="110px">Balance (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sl = 1;
                    $balance = 0;
                    $dr_balance = 0;
                    $cr_balance = 0;
                ?>

                <?php $__currentLoopData = $bank_book; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $general_ledgers): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php echo e($sl); ?>

                        </td>
                        <td>
                            <?php if(!$general_ledgers->voucher_no): ?>
                                
                            <?php else: ?>
                                <?php echo (new \Carbon\Carbon($general_ledgers->date))->format('d-m-Y'); ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!$general_ledgers->voucher_no): ?>
                            <?php echo e($general_ledgers->narration); ?>

                            <?php else: ?>
                            <?php echo e($general_ledgers->to_acc_name); ?>

                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                // Determine the type based on both type and balance_type
                                $type = '';
                                if ($general_ledgers->type === 'SV') {
                                    if ($general_ledgers->balance_type === 'Dr') {
                                        $type = 'Sales';
                                    } elseif ($general_ledgers->balance_type === 'Cr') {
                                        $type = 'Received';
                                    }
                                } elseif ($general_ledgers->type === 'PV') {
                                    if ($general_ledgers->balance_type === 'Cr') {
                                        $type = 'Purchase';
                                    } elseif ($general_ledgers->balance_type === 'Dr') {
                                        $type = 'Payment';
                                    }
                                } elseif ($general_ledgers->type === 'CR') {
                                    $type = 'Received';
                                } elseif ($general_ledgers->type === 'CP') {
                                    $type = 'Payment';
                                } else {
                                    $type = $general_ledgers->type; // Default to original type if not matched
                                }
                            ?>
                            <span style="font-size: 10px; font-style: italic; font-weight: bold"><?php echo e($type); ?></span>
                        </td>
                        <td>
                            <?php echo e($general_ledgers->voucher_no); ?>

                        </td>
                        <td style="text-align: right;">
                            <?php if($general_ledgers->balance_type == 'Dr'): ?>
                                <?php echo formatCurrency($general_ledgers->amount); ?>
                                <?php $dr_balance += $general_ledgers->amount ?>
                            <?php elseif($general_ledgers->balance_type == 'Cr'): ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <?php if($general_ledgers->balance_type == 'Cr'): ?>
                                <?php echo formatCurrency($general_ledgers->amount); ?>
                                <?php $cr_balance += $general_ledgers->amount ?>
                            <?php elseif($general_ledgers->balance_type == 'Dr'): ?>
                                <?php echo formatCurrency(0); ?>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <?php 
                                $balance = $dr_balance - $cr_balance;
                                $balanceFormat = ($balance >= 0) ? formatCurrency($balance) . ' Dr' : '('.formatCurrency(abs($balance)).')' . ' Cr';
                            ?>
                            <?php echo e($balanceFormat); ?>

                        </td>
                    </tr>
                    <?php
                        $sl ++;
                    ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="5" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($dr_balance); ?></span></td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo formatCurrency($cr_balance); ?></span></td>
                    <?php 
                        $balanceFormat = ($balance >= 0) ? formatCurrency($balance) . ' Dr' : '('.formatCurrency(abs($balance)).')' . ' Cr';
                    ?>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline"><?php echo e($balanceFormat); ?></span></td>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/cash_book_pdf.blade.php ENDPATH**/ ?>