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
            margin-bottom: 10px;
        }
        .dataTables_buttons {
            float: left;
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
                        <h4 class="mb-0">Income and Expense Detail Report</h4>
               
                         <a href="<?php echo e(route('report.income-expense-detail.pdf', request()->all())); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a> 
                    </div>
                </div>

                <div class="card-body p-5">
                    <form method="GET" action="<?php echo e(route('report.income-expense-detail')); ?>" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo e(request('from_date', date('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo e(request('to_date', date('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-2 align-self-end d-grid">
                            <button class="btn btn-primary">Filter</button>
                        </div>
                    </form>

                    
                    <h5 class="fw-bold mt-4">Income</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher No</th>
                                    <th>Account</th>
                                    <th>Details</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $incomes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($row->transaction_date); ?></td>
                                    <td><?php echo e($row->voucher_no); ?></td>
                                    <td><?php echo e($row->account_name); ?></td>
                                    <td><?php echo e($row->narration); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row->amount, 2)); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    
                    <h5 class="fw-bold mt-4">Expense</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Voucher No</th>
                                    <th>Account</th>
                                    <th>Details</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($row->transaction_date); ?></td>
                                    <td><?php echo e($row->voucher_no); ?></td>
                                    <td><?php echo e($row->account_name); ?></td>
                                    <td><?php echo e($row->narration); ?></td>
                                    <td class="text-end"><?php echo e(number_format($row->amount, 2)); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    
                    <h5 class="fw-bold mt-4">Summary</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-end">
                            <tr>
                                <th>Total Sales</th>
                                <td><?php echo e(number_format($totalSales, 2)); ?></td>
                            </tr>
                            <tr>
                                <th>Total Purchase</th>
                                <td><?php echo e(number_format($totalPurchase, 2)); ?></td>
                            </tr>
                            <tr>
                                <th>Total Income</th>
                                <td><?php echo e(number_format($totalIncome, 2)); ?></td>
                            </tr>
                            <tr>
                                <th>Total Expense</th>
                                <td><?php echo e(number_format($totalExpense, 2)); ?></td>
                            </tr>
                            <tr>
                                <th>Total Profit</th>
                                <td class="fw-bold"><?php echo e(number_format($profit, 2)); ?></td>
                            </tr>
                        </table>
                    </div>

                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div>
    </div>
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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/income_expense_report.blade.php ENDPATH**/ ?>