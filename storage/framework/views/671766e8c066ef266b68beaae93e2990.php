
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
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Replace Details Report</h4>
                        <a href="<?php echo e(route('sales.details.pdf', request()->all())); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    
                    <form method="GET" action="<?php echo e(route('report.replace.details')); ?>" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                         <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                            <option value="">All Sales</option>

                            <?php $__currentLoopData = $customer_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cust_type->id); ?>"
                                    <?php echo e(request('type_id') == $cust_type->id ? 'selected' : ''); ?>>
                                    <?php echo e($cust_type->type_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <!-- <option value="supplier"
                                <?php echo e(request('type_id') == 'supplier' ? 'selected' : ''); ?>>
                                Supplier
                            </option> -->
                        </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                           <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                <?php if(request('type_id') == 'supplier'): ?>

                                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sup->ac_id); ?>"
                                            <?php echo e(request('customer_id') == $sup->ac_id ? 'selected' : ''); ?>>
                                            <?php echo e($sup->supplier_name); ?> ( <?php echo e($sup->supplier_address); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <?php else: ?>

                                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cust->ac_id); ?>"
                                            <?php echo e(request('customer_id') == $cust->ac_id ? 'selected' : ''); ?>>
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
                                        <option value="<?php echo e($sup->ac_id); ?>"
                                            <?php echo e(request('supplier_id') == $sup->ac_id ? 'selected' : ''); ?>>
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
                        <div class="col-md-3">
                            <label>Replace Type</label>
                            <select name="replace_type" class="form-select form-select-sm" data-control="select2">
                                    <option value="">All Type</option>

                                    <option value="CLIENTRECEIVED"
                                        <?php echo e(request('replace_type') == 'CLIENTRECEIVED' ? 'selected' : ''); ?>>
                                        Replace Received
                                    </option>

                                    <option value="CLIENTDELEVERY"
                                        <?php echo e(request('replace_type') == 'CLIENTDELEVERY' ? 'selected' : ''); ?>>
                                        Replace Delivery
                                    </option>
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
                        <div class="align-items-end ms-auto">
                          <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-search"></i>Search</button>
                        </div>
  
                    </div>

                        
                    </form>

                    
                    <div class="table-responsive py-5">
                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0" id="invoice_wise_sales_report">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th class="min-w-100px">Date</th>
                                    <th class="min-w-100px">Invoice No</th>
                                    <th class="min-w-150px">Replace Type</th>
                                    <th class="min-w-100px">Product Type</th>
                                    <th class="min-w-300px">Customer</th>
                                    
                                    <th class="min-w-300px">Product</th>
                                    <th class="text-end min-w-100px">Qty</th>
                                    <th class="text-end min-w-100px">Pur Price</th>
                                    <th class="text-end min-w-100px">Unit Price</th>
                                    <th class="text-end min-w-150px">Total</th>
                                    <th class="text-end min-w-100px">Paid</th>
                                    <!-- <th class="text-end min-w-100px">Profit</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sum_total_qty = 0;
                                    $sum_total_pur = 0;
                                    $sum_total_up = 0;
                                    $sum_total_amount = 0;
                                    $sum_total_paid = 0;
                                    $sum_total_profit = 0;
                                ?>

                                <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e(\Carbon\Carbon::parse($row->date)->format('Y-m-d')); ?></td>
                                        <td><?php echo e($row->invoice_no); ?></td>
                                        <td><?php echo e($row->invoice_type == 'CLIENTRECEIVED' ? 'Replace Received' : 'Replace Delevery'); ?></td>
                                         <td><?php echo e($row->stock_status == 1 ? 'Wrong Product' : 'New Product'); ?></td>
                                        <td><?php echo e($row->party_name); ?></td>
                                       
                                        <td><?php echo e($row->product_name); ?></td>
                                       <td class="text-end">
                                            <?php echo e($row->quantity > 0 ? $row->quantity : $row->inquantity); ?>

                                        </td>
                                        <td class="text-end"><?php echo e(number_format($row->purchase_price, 2)); ?></td>
                                        <td class="text-end"><?php echo e(number_format($row->unit_price?? $row->inunit_price, 2)); ?></td>
                                        <td class="text-end"><?php echo e(number_format($row->total_amount, 2)); ?></td>
                                        <td class="text-end"><?php echo e(number_format($row->paid_amount, 2)); ?></td>
                                        <!-- <td class="text-end text-success"><?php echo e(number_format($row->profit, 2)); ?></td> -->
                                    </tr>
                                    <?php
                                        $qty = $row->quantity > 0 ? $row->quantity : $row->inquantity;

                                        $sum_total_qty    += $qty;
                                        $sum_total_pur    += $row->purchase_price;
                                        $sum_total_up     += $row->unit_price ?? $row->inunit_price;
                                        $sum_total_amount += $row->total_amount;
                                        $sum_total_paid   += $row->paid_amount;
                                        $sum_total_profit += $row->profit;
                                    ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">No sales data found.</td>
                                    </tr>
                                <?php endif; ?>

                                <tr class="table-secondary fw-bold">
                                    <td colspan="6" class="text-end">Total</td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_qty, 2)); ?></td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_pur, 2)); ?></td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_up, 2)); ?></td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_amount, 2)); ?></td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_paid, 2)); ?></td>
                                    <!-- <td class="text-end text-success"><?php echo e(number_format($sum_total_profit, 2)); ?></td> -->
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
</script><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/replace_details_report.blade.php ENDPATH**/ ?>