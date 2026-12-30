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

        .pdf_title {
            text-transform: uppercase;  /* Ensure all letters are capital */
            font-size: 14px !important;
            border: 1px solid;  /* Add border */
            display: inline-block;  /* Ensure border wraps only around the text */
            padding: 2px 5px;  /* Optional: Add padding to give space between text and border */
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

    <table class="table table-borderless table-sm m-0">
        <tbody>
            <tr class="text-center">
                <td>
                    <h5 class="py-0 my-0" style="text-transform: uppercase;"><?php echo e($data['company_name']); ?></h5>
                    <p class="py-0 mb-1">
                        <?php echo e($data['company_address']); ?>

                        <br>
                        <?php echo e($data['factory_address']); ?>

                        <br>
                        <?php echo e($data['company_mobile']); ?>

                    </p>
                    <h5 class="pb-0 mb-0 pt-0 pdf_title">General Ledger Report </h5>
                    
                    <p><?php echo e(\Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y')); ?> to
                        <?php echo e(\Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y')); ?></p>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="" style="position: absolute; margin-top: -145px;" align="start">
        <tbody>
            <tr class="text-center">
                <td>
                    <img src="<?php echo e($imageDataUri); ?>" alt="<?php echo e($data['company_name']); ?>" height="60" />
                </td>
            </tr>
        </tbody>
    </table>

    <table class="table table-borderless table-sm m-0">
        <tbody>
            <tr>
                <p class="" style="font-size: 10px">
                    Name: <?php echo e($data['customerInfo']->account_name); ?>

                    <br>
                    <?php if($data['customerInfo']->account_mobile): ?>
                        Mobile: <?php echo e($data['customerInfo']->account_mobile); ?>

                        <br>
                    <?php endif; ?>
                    
                    <?php if($data['customerInfo']->account_email): ?>
                        Email: <?php echo e($data['customerInfo']->account_email); ?>

                        <br>
                    <?php endif; ?>
                    <?php if($data['customerInfo']->account_address): ?>
                    Address: <?php echo e($data['customerInfo']->account_address); ?>

                    <?php endif; ?>
                </p>
            </tr>
        </tbody>
    </table>

    <table class="table table-bordered table-striped table-sm table-hover pt-0 pb-5">
        <?php if($generalLedger): ?>
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 10px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" width="60px">Voucher Date</th>
                    <th scope="col" class="text-center align-middle">Voucher No</th>
                    <th scope="col" class="text-center align-middle">Invoice No</th>
                    <th scope="col" class="text-center align-middle">Voucher Type</th>

                    <th scope="col" class="text-center align-middle" width="80px">Debit Amount</th>
                    <th scope="col" class="text-center align-middle" width="80px">Credit Amount</th>
                    <th scope="col" class="text-center align-middle" width="90px">Balance (BDT)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $balance = 0;
                    $dr_balance = 0;
                    $cr_balance = 0;
                ?>

                <?php $__currentLoopData = $generalLedger; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $general_ledgers): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php echo (new \Carbon\Carbon($general_ledgers->date))->format('d-m-Y'); ?>
                            
                        </td>
                        <td>
                            <?php echo e($general_ledgers->voucher_no); ?>

                        </td>
                        <td>
                            <?php echo e($general_ledgers->invoice_no); ?>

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
                            <span style="font-size: 10px; font-style: italic; font-weight: bold"><?php echo e($type); ?></span> <br>
                            <?php echo e($general_ledgers->to_acc_name); ?>

                        </td>
                        <!-- <td style="font-size: 10px;">
                            <?php echo e($general_ledgers->narration); ?>

                        </td> -->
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="4" style="font-weight: bold; text-align: right;">Total:</td>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/generalLedger_pdf.blade.php ENDPATH**/ ?>