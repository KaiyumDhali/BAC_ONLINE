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
        .card .card-header {
            min-height: 40px;
        }
        .table > :not(caption) > * > * {
            padding: 0.3rem !important;
        }
        .dataTables_filter {
            float: right;
        }
        .dataTables_buttons {
            float: left;
        }
        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            padding: 5px 12px;
            font-size: 1rem;
        }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
              
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Customer & Item Wise Profit Report</h4>
                        <a href="<?php echo e(route('report.customer-item-profit.pdf', request()->all())); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('report.customer-item-profit')); ?>" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="fw-bold">Customer</label>
                            <select name="customer_id" class="form-control form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All</option>
                                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cust->ac_id); ?>" <?php echo e(request('customer_id') == $cust->ac_id ? 'selected' : ''); ?>>
                                        <?php echo e($cust->customer_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="fw-bold">Product</label>
                            <select name="product_id" class="form-control form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All</option>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prod->id); ?>" <?php echo e(request('product_id') == $prod->id ? 'selected' : ''); ?>>
                                        <?php echo e($prod->product_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="fw-bold">From</label>
                            <input type="date" name="from_date" class="form-control form-select-sm" value="<?php echo e(request('from_date')); ?>">
                        </div>

                    <div class="col-md-2">
                        <label class="fw-bold">To</label>
                        <input type="date" name="to_date" class="form-control form-select-sm" value="<?php echo e(request('to_date')); ?>">
                    </div>

                      <div class="col-md-2 d-flex align-items-end ms-auto">
                        <div class="align-items-end ms-auto">
                          <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-search"></i>Search</button>
                        </div>
  
                    </div>

                    </form>

                    <div class="table-responsive py-5">
                        <table class="table table-bordered table-sm table-striped">
                            <thead>
                                <tr class="text-center">
                                    <th>Customer ID</th>
                                    <th>Customer Name</th>
                                    <th>Product</th>
                                    <th>Total Sales Qty</th>
                                    <th>Avg Purchase Price</th>
                                    <th>Total Purchase Amount</th>
                                    <th>Avg Sales Price</th>
                                    <th>Total Sales Amount</th>
                                    <th>Total Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sum_qty = $sum_pur = $sum_sale = $av_pur_amt = $av_sale_amt = $sum_profit = 0;
                                ?>

                                <?php $__empty_1 = true; $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="text-end">
                                        <td class="text-start"><?php echo e($row->customer_id); ?></td>
                                        <td class="text-start"><?php echo e($row->customer_name); ?></td>
                                        <td class="text-start"><?php echo e($row->product_name); ?></td>
                                        <td><?php echo e(number_format($row->total_sales_qty, 2)); ?></td>
                                        <td><?php echo e(number_format($row->avg_purchase_price, 2)); ?></td>
                                        <td><?php echo e(number_format($row->total_purchase_amount, 2)); ?></td>
                                        <td><?php echo e(number_format($row->avg_sales_price, 2)); ?></td>
                                        <td><?php echo e(number_format($row->total_sales_amount, 2)); ?></td>
                                        <td><?php echo e(number_format($row->total_profit, 2)); ?></td>
                                    </tr>

                                    <?php
                                        $sum_qty += $row->total_sales_qty;
                                        $sum_pur += $row->total_purchase_amount;
                                        $sum_sale += $row->total_sales_amount;
                                        $av_pur_amt += $row->avg_purchase_price;
                                        $av_sale_amt += $row->avg_sales_price;
                                        $sum_profit += $row->total_profit;
                                    ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No data found</td>
                                    </tr>
                                <?php endif; ?>

                                <tr class="fw-bold text-end bg-light">
                                    <td colspan="3" class="text-left">Total</td>
                                    <td><?php echo e(number_format($sum_qty, 2)); ?></td>
                                    <td><?php echo e(number_format($av_pur_amt, 2)); ?></td>
                                    <td><?php echo e(number_format($sum_pur, 2)); ?></td>
                                    <td><?php echo e(number_format( $av_sale_amt, 2)); ?></td>
                                    <td><?php echo e(number_format($sum_sale, 2)); ?></td>
                                    <td><?php echo e(number_format($sum_profit, 2)); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end container -->
    </div> <!-- end app-content -->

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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/customer_item_profit_report.blade.php ENDPATH**/ ?>