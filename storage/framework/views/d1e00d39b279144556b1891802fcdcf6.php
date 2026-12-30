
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
        .card .card-header { min-height: 40px; }
        .table > :not(caption) > * > * { padding: 0.3rem 0.4rem !important; }
        .sub-label { font-size: 10px; color: #888; display: block; font-weight: 400; }
        .row-date-header td { background: #2c2c2a !important; color: #d3d1c7 !important; font-weight: 600; }
        .row-invoice-header td { background: #E6F1FB !important; color: #0C447C !important; font-weight: 600; }
        .row-inv-total td { background: #EAF3DE !important; font-weight: 600; }
        .row-date-total td { background: #FAEEDA !important; font-weight: 600; color: #633806 !important; }
        .row-grand-total td { background: #D3D1C7 !important; font-weight: 700; color: #2C2C2A !important; }
        .row-spacer td { padding: 3px !important; border: none !important; background: transparent !important; }
        .text-disc { color: #A32D2D !important; }
        .text-profit { color: #27500A !important; }
        .text-due { color: #854F0B !important; }
        .text-paid { color: #185FA5 !important; }
        .text-final { color: #27500A !important; font-weight: 600; }
        .dim { color: #aaa !important; }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Sales Details Report</h4>
                        <a href="<?php echo e(route('sales.details.pdf', request()->all())); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    
                    <form method="GET" action="<?php echo e(route('report.sales.details')); ?>" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                            <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                                <option value="">All Sales</option>
                                <?php $__currentLoopData = $customer_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cust_type->id); ?>" <?php echo e(request('type_id') == $cust_type->id ? 'selected' : ''); ?>>
                                        <?php echo e($cust_type->type_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <!-- <option value="supplier" <?php echo e(request('type_id') == 'supplier' ? 'selected' : ''); ?>>Supplier</option> -->
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                            <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                <?php if(request('type_id') == 'supplier'): ?>
                                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sup->ac_id); ?>" <?php echo e(request('customer_id') == $sup->ac_id ? 'selected' : ''); ?>>
                                            <?php echo e($sup->supplier_name); ?> ( <?php echo e($sup->supplier_address); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cust->ac_id); ?>" <?php echo e(request('customer_id') == $cust->ac_id ? 'selected' : ''); ?>>
                                            <?php echo e($cust->customer_name); ?> ( <?php echo e($cust->customer_address); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Supplier</label>
                            <select data-control="select2" name="supplier_id" id="supplier_id" class="form-select form-select-sm">
                                <option value="">All</option>
                                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sup->ac_id); ?>" <?php echo e(request('supplier_id') == $sup->ac_id ? 'selected' : ''); ?>>
                                        <?php echo e($sup->supplier_name); ?> ( <?php echo e($sup->supplier_address); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Category</label>
                            <select name="category_id" id="categoryDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                                        <?php echo e($cat->category_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Sub Category</label>
                            <select name="sub_category_id" id="subCategoryDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($sub->id); ?>" <?php echo e(request('sub_category_id') == $sub->id ? 'selected' : ''); ?>>
                                        <?php echo e($sub->sub_category_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Brand</label>
                            <select name="brand_id" id="brandDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->id); ?>" <?php echo e(request('brand_id') == $brand->id ? 'selected' : ''); ?>>
                                        <?php echo e($brand->brand_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Item</label>
                            <select name="product_id" class="form-select form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All Item</option>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($product->id); ?>" <?php echo e(request('product_id') == $product->id ? 'selected' : ''); ?>>
                                        <?php echo e($product->product_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-select form-select-sm"
                                   value="<?php echo e(request('from_date') ?? Carbon::now()->toDateString()); ?>">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-select form-select-sm"
                                   value="<?php echo e(request('to_date') ?? Carbon::now()->toDateString()); ?>">
                        </div>

                        <div class="col-md-2 d-flex align-items-end ms-auto">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </form>

                    
                    <div class="table-responsive py-3">
                        <table class="table table-bordered align-middle fs-7 mb-0" style="min-width:1100px;">
                            <thead class="text-center">
                                <tr class="table-secondary">
                                    <th class="min-w-90px">Invoice No</th>
                                    <th class="min-w-220px text-start">Customer / Product</th>
                                    <th class="min-w-60px">Qty</th>
                                    <th class="min-w-90px">Pur. Price</th>
                                    <th class="min-w-90px">Unit Price</th>
                                    <th class="min-w-100px">Total</th>
                                    <th class="min-w-90px">Paid</th>
                                    <th class="min-w-90px">Due</th>
                                    <th class="min-w-100px">Payment Type</th>
                                    <th class="min-w-90px">Profit</th>
                                </tr>
                            </thead>
                            <tbody>

<?php
    $grouped = collect($sales)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty     = 0;
    $grandTotal   = 0;
    $grandPaid    = 0;
    $grandDue     = 0;
    $grandProfit  = 0;
?>

<?php $__empty_1 = true; $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $dateRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

    
    <tr class="row-date-header">
        <td colspan="10" class="ps-3">Date : <?php echo e($date); ?></td>
    </tr>

    <?php
        $invoiceGroups = $dateRows->groupBy('invoice_no');
        $dateQty       = 0;
        $dateTotal     = 0;
        $datePaid      = 0;
        $dateDue       = 0;
        $dateProfit    = 0;
    ?>

    <?php $__currentLoopData = $invoiceGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoiceNo => $invoiceRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <?php
            $first     = $invoiceRows->first();
            $invQty    = $invoiceRows->sum('quantity');
            $invTotal  = $invoiceRows->sum('total_amount');
            $invPaid   = $first->paid_amount ?? 0;
            $invDue    = $invTotal - $invPaid;
            $invProfit = $invoiceRows->sum('profit');
        ?>

        
        <tr class="row-invoice-header">
            <td><strong><?php echo e($invoiceNo); ?></strong></td>
            <td><strong><?php echo e($first->party_name); ?></strong></td>
            <td colspan="8" class="dim" style="font-size:10px;">
                <?php echo e($invoiceRows->count()); ?> product(s)
            </td>
        </tr>

        
        <?php $__currentLoopData = $invoiceRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="dim text-center" style="font-size:10px;">—</td>
                <td style="padding-left:16px !important;"><?php echo e($row->product_name); ?></td>
                <td class="text-end"><?php echo e(number_format($row->quantity, 2)); ?></td>
                <td class="text-end dim"><?php echo e(number_format($row->purchase_price, 2)); ?></td>
                <td class="text-end"><?php echo e(number_format($row->unit_price, 2)); ?></td>
                <td class="text-end text-final"><?php echo e(number_format($row->total_amount, 2)); ?></td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
                <td class="text-end text-profit"><?php echo e(number_format($row->profit, 2)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <tr class="row-inv-total">
            <td colspan="2" class="text-end" style="font-size:11px; color:#27500A;">
                Invoice Total :
            </td>
            <td class="text-end"><?php echo e(number_format($invQty, 2)); ?></td>
            <td class="text-end dim">—</td>
            <td class="text-end dim">—</td>
            <td class="text-end text-final" style="font-size:13px;">
                <?php echo e(number_format($invTotal, 2)); ?>

            </td>
            <td class="text-end text-paid">
                <?php echo e(number_format($invPaid, 2)); ?>

                <span class="sub-label">Paid</span>
            </td>
            <td class="text-end text-due">
                <?php echo e(number_format($invDue, 2)); ?>

                <span class="sub-label">Due</span>
            </td>
            <td class="text-end" style="font-size:10px;">
                <?php echo e($first->payment_type); ?>

            </td>
            <td class="text-end text-profit">
                <?php echo e(number_format($invProfit, 2)); ?>

                <span class="sub-label">Profit</span>
            </td>
        </tr>

        <tr class="row-spacer"><td colspan="10"></td></tr>

        <?php
            $dateQty    += $invQty;
            $dateTotal  += $invTotal;
            $datePaid   += $invPaid;
            $dateDue    += $invDue;
            $dateProfit += $invProfit;
        ?>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <tr class="row-date-total">
        <td colspan="2" class="text-end" style="font-size:11px;">Date Total :</td>
        <td class="text-end"><?php echo e(number_format($dateQty, 2)); ?></td>
        <td class="text-end">—</td>
        <td class="text-end">—</td>
        <td class="text-end"><?php echo e(number_format($dateTotal, 2)); ?></td>
        <td class="text-end"><?php echo e(number_format($datePaid, 2)); ?></td>
        <td class="text-end"><?php echo e(number_format($dateDue, 2)); ?></td>
        <td class="text-end">—</td>
        <td class="text-end"><?php echo e(number_format($dateProfit, 2)); ?></td>
    </tr>

    <tr class="row-spacer"><td colspan="10"></td></tr>

    <?php
        $grandQty    += $dateQty;
        $grandTotal  += $dateTotal;
        $grandPaid   += $datePaid;
        $grandDue    += $dateDue;
        $grandProfit += $dateProfit;
    ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="10" class="text-center text-danger py-4">No sales data found.</td>
    </tr>
<?php endif; ?>

                                
                                <tr class="row-grand-total">
                                    <td colspan="2" class="text-end">Grand Total :</td>
                                    <td class="text-end"><?php echo e(number_format($grandQty, 2)); ?></td>
                                    <td class="text-end">—</td>
                                    <td class="text-end">—</td>
                                    <td class="text-end text-final" style="font-size:13px;"><?php echo e(number_format($grandTotal, 2)); ?></td>
                                    <td class="text-end text-paid"><?php echo e(number_format($grandPaid, 2)); ?></td>
                                    <td class="text-end text-due"><?php echo e(number_format($grandDue, 2)); ?></td>
                                    <td class="text-end">—</td>
                                    <td class="text-end text-profit"><?php echo e(number_format($grandProfit, 2)); ?></td>
                                </tr>

                            </tbody>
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
<script>
$(document).ready(function(){

    $('#type_id').on('change', function(){

        let type_id = $(this).val();

        $.ajax({
            url: "<?php echo e(route('get.party.list')); ?>",
            type: "GET",
            data: { type_id: type_id },
            success: function(response){

                let customerSelect = $('#customer_id');
                customerSelect.empty();
                customerSelect.append('<option value="">All</option>');

                $.each(response, function(index, item){
                    customerSelect.append(
                         `<option value="${item.id}">
                            ${item.name} (${item.address ?? ''})
                        </option>`
                    );
                });

            }
        });

    });

});
</script><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/sales_details.blade.php ENDPATH**/ ?>