<?php
    use Carbon\Carbon;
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
    .card .card-header {
        min-height: 40px;
    }
    .table> :not(caption)>*>* {
        padding: 0.4rem !important;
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
        margin-top: 10px;
    }
</style>

<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container">

        <div class="card card-flush">

            
            <div class="card-header align-items-center py-5">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h4 class="mb-0">Customer Wise Sales Summary Report</h4>

                    <a href="<?php echo e(route('report.customer.wise.summary.pdf', request()->query())); ?>"
                       target="_blank"
                       class="btn btn-sm btn-light-danger">
                        <i class="fa fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="card-body">

                
                <form method="GET" action="<?php echo e(route('report.customer.wise.summary')); ?>" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label>Customer Type</label>
                        <select name="customer_type" id="customerType" class="form-select form-select-sm" data-control="select2">
                            <option value="">All Types</option>
                            <?php $__currentLoopData = $customerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($id); ?>" <?php echo e(request('customer_type') == $id ? 'selected' : ''); ?>>
                                    <?php echo e($type); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Select Customer</label>
                        <select name="customer_id" id="changeCustomer" class="form-select form-select-sm" data-control="select2">
                            <option value="">All Customers</option>
                            <?php $__currentLoopData = $customerAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customerAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($customerAccount->id); ?>" <?php echo e(request('customer_id') == $customerAccount->id ? 'selected' : ''); ?>>
                                    <?php echo e($customerAccount->account_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control form-control-sm"
                               value="<?php echo e(request('from_date') ?? Carbon::now()->startOfMonth()->toDateString()); ?>">
                    </div>

                    <div class="col-md-2">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control form-control-sm"
                               value="<?php echo e(request('to_date') ?? Carbon::now()->toDateString()); ?>">
                    </div>

                   <div class="col-auto ms-auto d-flex align-items-end">
    <button type="submit" class="btn btn-primary btn-sm px-4">
        <i class="fa fa-search"></i> Search
    </button>
</div>
                </form>

                
                <div class="table-responsive">
                    <table id="customer_wise_summary_table"
                           class="table table-bordered table-striped align-middle fs-7 mb-0">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th class="min-w-50px">SL</th>
                                <th class="min-w-250px">Customer</th>
                                <th class="min-w-125px">Phone Number</th>
                                <th class="text-end min-w-125px">Total Sale</th>
                                <th class="text-end min-w-125px">Total Cash Paid</th>
                                <th class="text-end min-w-125px">Total Bank Paid</th>
                                <th class="text-end min-w-125px">Total Discount</th>
                                <th class="text-end min-w-125px">Total Sale Return</th>
                                <th class="text-end min-w-125px">Total Replace</th>
                                <th class="text-end min-w-125px">Total Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <th></th>
                                <th class="text-end">Total</th>
                                <th></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end text-success"></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end text-danger"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>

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


<script type="text/javascript">
    $(document).ready(function () {

        // ---------- Customer type -> customer dropdown ----------
        $('#customerType').on('change', function () {
            let type = $(this).val();
            let $customerSelect = $('#changeCustomer');

            $customerSelect.empty().append('<option value="">Select Customer</option>');

            if (!type) return;

            $.get('/filter-customers-by-type/' + type, function (res) {
                if (!res || res.length === 0) {
                    $customerSelect.append('<option value="">No data found</option>');
                    return;
                }
                $.each(res, function (i, item) {
                    $customerSelect.append(`<option value="${item.id}">${item.account_name}</option>`);
                });
                $customerSelect.trigger('change.select2');
            });
        });

        // ---------- DataTable (search + export + pagination) ----------
        var reportTitle = 'Perfume PLC\n Customer Wise Sales Summary Report';

        function toNum(v) {
            return parseFloat(String(v).replace(/<[^>]*>/g, '').replace(/,/g, '')) || 0;
        }
        function fmt(n) {
            return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        var table = $('#customer_wise_summary_table').DataTable({
            dom: '<"top"fB>rt<"bottom"lip>',
            buttons: [{
                extend: 'collection',
                text: 'Export',
                className: 'btn btn-sm btn-light-primary',
                buttons: [
                    { extend: 'excel', text: 'Excel', title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'copy',  text: 'Copy',  title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'csv',   text: 'CSV',   title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'pdf',   text: 'PDF',   title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary', orientation: 'landscape' },
                    { extend: 'print', text: 'Print', title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' }
                ]
            }],
            paging: true,
            ordering: false,
            searching: true,
            responsive: false,
            lengthMenu: [10, 25, 50, 100],
            pageLength: 25,
            language: {
                lengthMenu: 'Show _MENU_ entries',
                search: 'Search:',
                emptyTable: 'No Data Found',
                paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
            },
            footerCallback: function () {
                var api = this.api();
                [3, 4, 5, 6, 7, 8, 9].forEach(function (col) {
                    var sum = api.column(col, { search: 'applied' }).data()
                                 .reduce(function (a, b) { return a + toNum(b); }, 0);
                    $(api.column(col).footer()).html(fmt(sum));
                });
            }
        });

    });
</script><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/customer_wise_summary.blade.php ENDPATH**/ ?>