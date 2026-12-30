<?php
$transprot = $stocks[0]->other_cost ?? null;
?>
<?php if (isset($component)) { $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e = $attributes; } ?>
<?php $component = App\View\Components\DefaultLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('default-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\DefaultLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .card .card-header { min-height: 40px; }
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
        .summary-table td { font-size: 16px; }
        .summary-table .label { font-weight: 600; }
    </style>
<style>
/* ===== A4 PAGE SETUP ===== */
@page {
    size: A4;
    margin: 15mm;
}

body {
    font-family: "Segoe UI", sans-serif;
    font-size: 13px;
    color: #000;
}

/* ===== PRINT FIX ===== */
@media print {
    body {
        background: #fff;
    }

    .no-print {
        display: none !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    table {
        page-break-inside: avoid;
    }

    tr {
        page-break-inside: avoid;
    }

    thead {
        display: table-header-group;
    }

    tfoot {
        display: table-footer-group;
    }
}

/* ===== LAYOUT ===== */
.a4-container {
    width: 210mm;
    min-height: 297mm;
    margin: auto;
    background: #fff;
    padding: 10mm;
}

/* ===== HEADER ===== */
.invoice-header {
    display: flex;
    justify-content: space-between;
    border-bottom: 2px solid #000;
    margin-bottom: 10px;
    padding-bottom: 10px;
}

.invoice-title {
    font-size: 20px;
    font-weight: bold;
}

/* ===== TABLE ===== */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table th, .table td {
    border: 1px solid #000;
    padding: 5px;
}

.table th {
    background: #f2f2f2;
}

/* ===== SUMMARY ===== */
.summary-table td {
    padding: 6px;
}

.summary-table .label {
    font-weight: bold;
}

/* ===== TEXT ALIGN ===== */
.text-end { text-align: right; }
.text-center { text-align: center; }
.text-start { text-align: left; }
</style>
    <?php if(!empty($stocks) && count($stocks) > 0): ?>

        <?php
 

            // Received (PAYMENT) & Payback
            $receivedAmount = (float)($receivedAmount ?? 0);
            $paidToCustomerAmount = (float)($paidToCustomerAmount ?? 0);
            $netReceived = (float)($netReceived ?? ($receivedAmount - $paidToCustomerAmount));

            // Balances (from controller)
            $previousBalance = (float)($previousBalance ?? 0);
            $afterInvoiceBalance = (float)($afterInvoiceBalance ?? ($previousBalance + $netTotal));
            $afterPaidBalance = (float)($afterPaidBalance ?? ($afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount));

            $absAfterPaid = abs($afterPaidBalance);

            // If you still want "Paid/Due" basic view:
            $paidAmount = $receivedAmount; // PAYMENT only
        ?>
<div class="">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="">
                <div class="d-flex flex-column gap-5 gap-lg-5">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_ecommerce_sales_order_summary" role="tab-panel">
                            <div class="d-flex flex-column gap-5 gap-lg-5">

                                
                                <div class="d-flex flex-column flex-xl-row gap-5 gap-lg-5">

                                    
                                    <div class="card card-flush flex-row-fluid overflow-hidden pt-3" style="text-align:left">
                                        <div class="card-header">
                                            <div class="card-title"><h2>Customer Details</h2></div>
                                        </div>
                                        <div class="card-body py-0 pt-2">
                                                                        <?php
                                            // Fallback: customer first, then supplier
                                            $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;

                                            if($stocks[0]->customer_finance_account) {
                                                $type = 'Customer';
                                            } elseif($stocks[0]->supplier_finance_account) {
                                                $type = 'Supplier';
                                            } else {
                                                $type = '';
                                            }
                                        ?>

                                        <b>
                                            Customer Type : <?php echo e($type); ?> <br>
                                            Customer ID : <?php echo e($account->id ?? ''); ?> <br>
                                            Name : <?php echo e($account->account_name ?? ''); ?> <br>
                                            Address : <?php echo e($account->account_address ?? ''); ?> <br>
                                            Mobile No : <?php echo e($account->account_mobile ?? ''); ?>

                                        </b>


                                        </div>
                                    </div>

                                    
                                    <div class="card card-flush py-0 flex-row-fluid overflow-hidden" style="text-align:right">
                                        <div class="card-body pt-5">
                                            <a href="<?php echo e(route('sales.print1', $stocks[0]->invoice_no)); ?>"
                                               class="btn btn-sm btn-danger px-5 my-3" target="_blank">
                                                <?php echo e(__('Print')); ?>

                                            </a>

                                            <h5>Invoice No (#<?php echo e($stocks[0]->invoice_no); ?>)</h5>
                                            <h5>Delivery Challan No (#<?php echo e($stocks[0]->delivery_challan_no); ?>)</h5>
                                            <h5>Invoice Date : <?php echo e($stocks[0]->stock_date); ?></h5>

                                            <?php if(!empty($productServiceDetail)): ?>
                                                <h5>Service Product : <?php echo e($productServiceDetail->product_name); ?></h5>
                                                <h5>Service Location : <?php echo e($productServiceDetail->service_location); ?></h5>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            Sales Products <span class="badge bg-success ms-2">SALE</span>
                                        </h3>
                                    </div>

                                    <div class="card-body py-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th class="min-w-50px">SL</th>
                                                        <th class="min-w-175px">Product ID</th>
                                                        <th class="min-w-175px">Product Name</th>
                                                        <th class="min-w-70px">Unit</th>
                                                        <th class="min-w-70px">Qty</th>
                                                        <th class="min-w-100px">Unit Price</th>
                                                        <th class="min-w-100px">Discount</th>
                                                        <th class="min-w-100px">Total (BDT)</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="fw-semibold text-gray-600">
                                                    <?php $__empty_1 = true; $__currentLoopData = $saleStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                        <tr class="text-center">
                                                            <td><?php echo e($loop->iteration); ?></td>
                                                            <td><?php echo e($stock->product_id); ?></td>
                                                            <td class="text-start"><?php echo e($stock->product->product_name ?? ''); ?></td>
                                                            <td class="text-center"><?php echo e($stock->product->unit->unit_name ?? ''); ?></td>
                                                            <td><?php echo e(number_format((float)($stock->stock_out_quantity ?? 0), 2)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($stock->stock_out_unit_price ?? 0)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($stock->stock_out_discount ?? 0)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($stock->stock_out_total_amount ?? 0)); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4">No sales items found.</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            Sales Return Products <span class="badge bg-warning text-dark ms-2">RETURN</span>
                                        </h3>
                                    </div>

                                    <div class="card-body py-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th class="min-w-50px">SL</th>
                                                        <th class="min-w-175px">Product ID</th>
                                                        <th class="min-w-175px">Product Name</th>
                                                        <th class="min-w-70px">Unit</th>
                                                        <th class="min-w-70px">Qty</th>
                                                        <th class="min-w-100px">Unit Price</th>
                                                        <th class="min-w-100px">Discount</th>
                                                        <th class="min-w-100px">Total (BDT)</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="fw-semibold text-gray-600">
                                                    <?php $__empty_1 = true; $__currentLoopData = $returnStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rStock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                        <?php
                                                            $rQty = $rStock->stock_in_quantity ?? 0;
                                                            $rPrice = $rStock->stock_in_unit_price ?? $rStock->stock_out_unit_price ?? 0;
                                                            $rDisc = $rStock->stock_in_discount ?? $rStock->stock_out_discount ?? 0;
                                                            $rTotal = $rStock->stock_in_total_amount ?? $rStock->stock_out_total_amount ?? 0;
                                                        ?>

                                                        <tr class="text-center">
                                                            <td><?php echo e($loop->iteration); ?></td>
                                                            <td><?php echo e($rStock->product_id); ?></td>
                                                            <td class="text-start"><?php echo e($rStock->product->product_name ?? ''); ?></td>
                                                            <td class="text-center"><?php echo e($rStock->product->unit->unit_name ?? ''); ?></td>
                                                            <td><?php echo e(number_format((float)$rQty, 2)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($rPrice)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($rDisc)); ?></td>
                                                            <td class="text-end"><?php echo e(formatCurrency($rTotal)); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4">No return items found.</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">Summary</h3>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table summary-table">
                                                <tr>
                                                    <td class="label text-end" style="width:70%">Sales Total</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($salesTotal)); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="label text-end">Return Total</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($returnTotal)); ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="label text-end fs-4">Net Total (Sales - Return)</td>
                                                    <td class="text-end fs-4 fw-bolder"><?php echo e(formatCurrency($netTotal)); ?></td>
                                                </tr>
                                                    <tr>
                                                        <td class="label text-end">Invoice Discount</td>
                                                        <td class="text-end"><?php echo e(formatCurrency($invoiceDiscount)); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td class="label text-end">After Discount Net Total</td>
                                                        <td class="text-end"><?php echo e(formatCurrency($netTotal - $invoiceDiscount)); ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td class="label text-end">Transport Bill</td>
                                                        <td class="text-end"><?php echo e(formatCurrency($transprot)); ?></td>
                                                    </tr>
                                                <tr>
                                                    <td class="label text-end">Customer Previous Balance</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($previousBalance)); ?></td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">After This Invoice Balance</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($afterInvoiceBalance)); ?></td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Received from Customer (PAYMENT)</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($receivedAmount)); ?></td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Paid to Customer (PAYBACK)</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($paidToCustomerAmount)); ?></td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Net Received (PAYMENT - PAYBACK)</td>
                                                    <td class="text-end"><?php echo e(formatCurrency($netReceived)); ?></td>
                                                </tr>

                                                <?php if($afterPaidBalance < 0): ?>
                                                    <tr>
                                                        <td class="label text-end text-danger fw-bold">Customer Will Get</td>
                                                        <td class="text-end text-danger fw-bold"><?php echo e(formatCurrency($absAfterPaid)); ?></td>
                                                    </tr>
                                                <?php elseif($afterPaidBalance > 0): ?>
                                                    <tr>
                                                        <td class="label text-end text-success fw-bold">Company Will Get</td>
                                                        <td class="text-end text-success fw-bold"><?php echo e(formatCurrency($absAfterPaid)); ?></td>
                                                    </tr>
                                                <?php else: ?>
                                                    <tr>
                                                        <td class="label text-end fw-bold">Balance</td>
                                                        <td class="text-end fw-bold"><?php echo e(formatCurrency(0)); ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                            </table>
                                        </div>

                                        <div class="pt-4" style="font-size: 16px">
                                            <?php $netTotalAbs = abs((float)$netTotal); ?>
                                                    <!-- <p>
                                                        <b>In Word:</b>
                                                        <?php echo e($netTotal < 0 ? 'Minus ' : ''); ?><?php echo e(numberToWord($netTotalAbs)); ?>

                                                    </p> -->


                                            <?php if(!empty($paymentNarration)): ?>
                                                <p><b>Narration:</b> <?php echo e($paymentNarration); ?></p>
                                            <?php elseif(!empty($stocks[0]->remarks)): ?>
                                                <p><b>Remarks:</b> <?php echo e($stocks[0]->remarks); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php if(!empty($invoicePayments) && $invoicePayments->count()): ?>
                                       
                                                <h3 class="card-title">Payment History (Invoice Wise)</h3>
                                           

                                           
                                      
                                      
                                        <table class="table">
                                        <thead class="text-center">
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Dr</th>
                                                <th>Cr</th>
                                                <th>Narration</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $invoicePayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td class="text-center">
                                                        <?php echo e(\Carbon\Carbon::parse($p->voucher_date)->format('d-m-Y')); ?>

                                                    </td>

                                                    <td class="text-center">
                                                        <?php echo e($p->invoice_type); ?>

                                                    </td>

                                                    <td class="text-end">
                                                        <?php echo e($p->balance_type === 'Dr' ? formatCurrency($p->amount) : ''); ?>

                                                    </td>

                                                    <td class="text-end">
                                                        <?php echo e($p->balance_type === 'Cr' ? formatCurrency($p->amount) : ''); ?>

                                                    </td>

                                                    <td>
                                                        <?php echo e($p->narration); ?>

                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                      <?php endif; ?>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/replace_report_invoice_details.blade.php ENDPATH**/ ?>