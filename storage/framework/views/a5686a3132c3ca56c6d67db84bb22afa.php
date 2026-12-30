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
<h3>Due Invoices</h3>

<?php if($dueInvoices->isEmpty()): ?>
    <div>No due invoices found.</div>
<?php else: ?>
<form method="GET" class="mb-3">

    <div class="row">

        <!-- Customer Filter -->
        <div class="col-md-3">
            <select name="customer_id" class="form-control" data-control="select2">
                <option value="">All Customer</option>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($customer->id); ?>"
                        <?php echo e(request('customer_id') == $customer->id ? 'selected' : ''); ?>>
                        <?php echo e($customer->customer_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- From Date -->
        <div class="col-md-2">
            <input type="date" name="from_date"
                   value="<?php echo e(request('from_date')); ?>"
                   class="form-control">
        </div>

        <!-- To Date -->
        <div class="col-md-2">
            <input type="date" name="to_date"
                   value="<?php echo e(request('to_date')); ?>"
                   class="form-control">
        </div>

        <!-- Filter Button -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Filter
            </button>
        </div>

        <!-- Reset -->
        <div class="col-md-2">
            <a href="<?php echo e(url()->current()); ?>" class="btn btn-secondary w-100">
                Reset
            </a>
        </div>

    </div>

</form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Sales Date</th>
                <th>Commitment Date</th>
                <th>Invoice No</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Invoice Amount</th>
                <th>Paid</th>
                <th>Due</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $dueInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($row['stock_date'])->format('d-m-Y')); ?></td>
                <td class="text-danger">
                    <?php echo e($row['commitment_date'] 
                        ? \Carbon\Carbon::parse($row['commitment_date'])->format('d-m-Y') 
                        : ''); ?>

                </td>
                <td><?php echo e($row['invoice_no']); ?></td>
              <td>
    <strong><?php echo e($row['account_name']); ?></strong><br>
    <small class="text-muted"><?php echo e($row['account_address']); ?></small>
</td>
                <td><?php echo e($row['account_mobile']); ?></td>
                <td><?php echo e(number_format($row['invoice_amount'], 2)); ?></td>
                <td><?php echo e(number_format($row['paid_amount'],2)); ?></td>
                <td class="text-danger"><?php echo e(number_format($row['due_amount'],2)); ?></td>
            <td class="text-center">
                <a href="<?php echo e(route('due.invoice.pay', [
                    'invoiceNo' => $row['invoice_no'],
                    'acid'      => $row['acid']
                ])); ?>" class="btn btn-sm btn-primary">Pay Due</a>

                <a href="<?php echo e(route('sales_invoice_details_pdf', [
                    'data' => $row['invoice_no']
                ])); ?>" class="btn btn-sm btn-success" target="_blank">PDF</a>

                <!-- Print Button -->
<a href="javascript:void(0);" 
   class="btn btn-sm btn-warning btn-print-invoice"
   data-invoice="<?php echo e($row['invoice_no']); ?>">
   Print
</a>
            </td>
            <tfoot>
    <?php
        $totalInvoice = 0;
        $totalPaid = 0;
        $totalDue = 0;
    ?>

    <?php $__currentLoopData = $dueInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $totalInvoice += $row['invoice_amount'];
            $totalPaid += $row['paid_amount'];
            $totalDue += $row['due_amount'];
        ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
</tfoot>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr class="font-weight-bold bg-light">
        <td colspan="6" class="text-end"><strong>Total</strong></td>
        <td><strong><?php echo e(number_format($totalInvoice,2)); ?></strong></td>
        <td><strong><?php echo e(number_format($totalPaid,2)); ?></strong></td>
        <td class="text-danger"><strong><?php echo e(number_format($totalDue,2)); ?></strong></td>
        <td></td>
    </tr>
        </tbody>
    </table>
<?php endif; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('click', function(e) {

    let btn = e.target.closest('.btn-print-invoice');
    if (!btn) return;

    e.preventDefault();

    let invoiceNo = btn.getAttribute('data-invoice');

    // Laravel route অনুযায়ী URL
    let url = '/sales/print/' + invoiceNo;

    // Hidden iframe তৈরি
    let iframe = document.createElement('iframe');
    iframe.style.position = "fixed";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "0";
    iframe.src = url;

    document.body.appendChild(iframe);

    iframe.onload = function() {
        setTimeout(function() {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };

});
</script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/due_invoice_list.blade.php ENDPATH**/ ?>