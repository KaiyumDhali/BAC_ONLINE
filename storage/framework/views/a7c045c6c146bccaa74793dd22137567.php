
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
                        <h4 class="mb-0">Party Wise Replace Report</h4>
                        <a href="<?php echo e(route('replace.customer.wise.details.pdf', request()->all())); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    
                    <form method="GET" action="<?php echo e(route('report.replace.details.customer.wise')); ?>" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                         <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                            <option value="">All Type</option>

                            <?php $__currentLoopData = $customer_types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust_type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cust_type->id); ?>"
                                    <?php echo e(request('type_id') == $cust_type->id ? 'selected' : ''); ?>>
                                    <?php echo e($cust_type->type_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <option value="supplier"
                                <?php echo e(request('type_id') == 'supplier' ? 'selected' : ''); ?>>
                                Supplier
                            </option>
                        </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                           <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All Customer</option>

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
                                            <?php echo e($cust->customer_name); ?> ( <?php echo e($cust->customer_name); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <?php endif; ?>
                            </select>
                        </div>
                        <!-- <div class="col-md-3">
                            <label>Supplier</label>
                           <select data-control="select2" name="supplier_id" id="supplier_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sup->ac_id); ?>"
                                            <?php echo e(request('supplier_id') == $sup->ac_id ? 'selected' : ''); ?>>
                                            <?php echo e($sup->supplier_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                               
                            </select>
                        </div> -->

        <!-- <div class="col-md-2">
            <label>Category</label>
            <select name="category_id" id="categoryDropdown" class="form-control form-select-sm" data-control="select2">
                <option value="">All</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->category_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div> -->

        <!-- <div class="col-md-2">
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
        </div> -->
                        <div class="col-md-2">
    <label>Size</label>
    <select name="size_id[]" multiple class="form-control form-select-sm" data-control="select2">
    <?php $__currentLoopData = $sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($size->id); ?>" 
            <?php echo e((collect(request('size_id'))->contains($size->id)) ? 'selected' : ''); ?>>
            <?php echo e($size->size_name); ?>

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
                        <div class="col-md-2 pt-6">
                            
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-search"></i> Search
                        </button>
                        </div>
                   

                   <div class="col-md-4 d-flex align-items-end ms-auto gap-2">

   
    <button type="button" id="filterPending" class="btn btn-warning btn-sm">
        Pending
    </button>

    <button type="button" id="filterApproved" class="btn btn-success btn-sm">
        Approved
    </button>

    <button type="button" id="filterAll" class="btn btn-secondary btn-sm">
        All
    </button>

</div>

                        
                    </form>

                    
                    <div class="table-responsive py-5">
                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0" id="invoice_wise_sales_report">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th>SL</th>
                                    <th class="min-w-100px">Date</th>
                                    <th class="min-w-100px">Invoice No</th>
                                    <th class="min-w-80px">Replace Type</th>
                                    <!-- <th class="min-w-100px">Product Type</th> -->
                                    <th class="min-w-250px">Customer</th>
                                    <th class="min-w-250px">Address</th>
                                    
                                    <th class="min-w-250px">Product</th>
                                    <th class="min-w-75px">Size</th>
                                    <th class="text-end min-w-100px">Qty</th>
                                    <!-- <th class="text-end min-w-100px">Pur Price</th> -->
                                    <!-- <th class="text-end min-w-100px">Unit Price</th> -->
                                    <th class="text-end min-w-150px">Total</th>
                                    <!-- <th class="text-end min-w-100px">Paid</th> -->
                                    <!-- <th class="text-end min-w-100px">Profit</th> -->
                                     <th class="text-center min-w-100px">Action</th>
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
                                        <td><?php echo e($loop->iteration); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($row->date)->format('Y-m-d')); ?></td>
                                        <td><?php echo e($row->invoice_no); ?></td>
                                        <td>
                                            <?php if($row->invoice_type == 'CLIENTRECEIVED'): ?>
                                                <span class="text-danger fw-bold">Received</span>
                                            <?php else: ?>
                                                <span class="text-success fw-bold">Delivery</span>
                                            <?php endif; ?>
                                        </td>
                                         <!-- <td><?php echo e($row->stock_status == 1 ? 'Wrong Product' : 'New Product'); ?></td> -->
                                        <td><?php echo e($row->party_name); ?></td>
                                        <td><?php echo e($row->party_address); ?></td>
                                       
                                        <td><?php echo e($row->product_name); ?></td>
                                        <td><?php echo e($row->size); ?></td>
                                    <td class="text-end 
                                        <?php echo e($row->invoice_type == 'CLIENTRECEIVED' ? 'text-danger fw-bold' : 'text-success fw-bold'); ?>">
                                        
                                        <?php echo e($row->quantity > 0 ? $row->quantity : $row->inquantity); ?>

                                        
                                    </td>
                                        <!-- <td class="text-end"><?php echo e(number_format($row->purchase_price, 2)); ?></td> -->
                                        <!-- <td class="text-end"><?php echo e(number_format($row->unit_price?? $row->inunit_price, 2)); ?></td> -->
                                        <td class="text-end"><?php echo e(number_format($row->total_amount, 2)); ?></td>
                                        <!-- <td class="text-end"><?php echo e(number_format($row->paid_amount, 2)); ?></td> -->
                                        <!-- <td class="text-end text-success"><?php echo e(number_format($row->profit, 2)); ?></td> -->
                                         <td class="text-center">
                                            <a href="<?php echo e(route('replace_invoice_details1', ['invoiceNo' => $row->invoice_no])); ?>"
                                            target="_blank"
                                            class="btn btn-sm btn-light-primary">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                        $qty = $row->quantity > 0 
                                        ? $row->quantity 
                                        : $row->inquantity;

                                        $sum_total_qty += $qty;
                                        
                                        $sum_total_pur += $row->purchase_price;
                                        $sum_total_up += $row->unit_price;
                                        $sum_total_amount += $row->total_amount;
                                        $sum_total_paid += $row->paid_amount;
                                        $sum_total_profit += $row->profit;
                                    ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">No sales data found.</td>
                                    </tr>
                                <?php endif; ?>

                                <tr class="table-secondary fw-bold">
                                    <td colspan="8" class="text-end">Total</td>
                                    <td class="text-end"><?php echo e(number_format($sum_total_qty, 2)); ?></td>
                                    <!-- <td class="text-end"><?php echo e(number_format($sum_total_pur, 2)); ?></td> -->
                                    <!-- <td class="text-end"><?php echo e(number_format($sum_total_up, 2)); ?></td> -->
                                    <td class="text-end"><?php echo e(number_format($sum_total_amount, 2)); ?></td>
                                    <!-- <td class="text-end"><?php echo e(number_format($sum_total_paid, 2)); ?></td> -->
                                    <!-- <td class="text-end text-success"><?php echo e(number_format($sum_total_profit, 2)); ?></td> -->
                                </tr>
                            </tbody>
                        </table>
                            <div class="d-flex justify-content-center mt-3">
                                <nav>
                                    <?php echo e($sales->links('pagination::bootstrap-5')); ?>

                                </nav>
                            </div>
                      
                       <?php if(request('status') == 11): ?>

    
    <div class="row mb-3 py-3">

        <?php $__currentLoopData = $sizeSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 py-2">
                <div class="card p-3 text-center border-warning">

                    <h6>Size: <?php echo e($item->size_name); ?></h6>
                    <h6>Category: <?php echo e($item->category_name); ?></h6>
                    <p class="mb-1 text-danger">
                        Total Pending Received Qty: <?php echo e($item->pendingRecv); ?>

                    </p>

                    <p class="mb-1 text-warning">
                        Total Pending Delivery Qty: <?php echo e($item->pendingDlv); ?>

                    </p>

                    <p class="mb-0 fw-bold">
                        Total Pending Balance Qty: <?php echo e($item->pendingRecv - $item->pendingDlv); ?>

                    </p>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    
    <div class="row mb-3 py-3">
        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Received Qty</h6>
                <h4 class="text-warning"><?php echo e($pendingReceivedQty); ?></h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Delivery Qty</h6>
                <h4 class="text-warning"><?php echo e($pendingDeliveryQty); ?></h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Balance Qty</h6>
                <h4 class="text-warning"><?php echo e($pendingBalanceQty); ?></h4>
            </div>
        </div>
    </div>

<?php else: ?>

    
    <div class="row mb-3 py-3">

        <?php $__currentLoopData = $sizeSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 py-2">
                <div class="card p-3 text-center border-primary">

                    <h6>Size: <?php echo e($item->size_name); ?></h6>
                    <h6>Category: <?php echo e($item->category_name); ?></h6>

                    <p class="mb-1 text-danger">
                        Total Received: <?php echo e($item->received_qty); ?>

                    </p>

                    <p class="mb-1 text-warning">
                        Pending Delivery: <?php echo e($item->pendingDlv); ?>

                    </p>
                    <p class="mb-1 ">
                        Approve Delevery: <?php echo e($item->approvedDlv); ?>

                    </p>
                    <p class="mb-1 text-success">
                        Approve by Value Adjustment: <?php echo e($item->approved_qty); ?>

                    </p>

                    <p class="mb-0 fw-bold">
                        Blance Quantity: <?php echo e($item->received_qty - ($item->pendingDlv + $item->approvedDlv + $item->approved_qty)); ?>

                    </p>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>


    <div class="row mb-3 py-3">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h6>Total Received Qty</h6>
                <h4><?php echo e($totalReceivedQty); ?></h4>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card p-3 text-center border-success">
                <h6>Pending Delevery Qty</h6>
                <h4 class="text-success"><?php echo e($pendingDeliveryQty); ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center border-success">
                <h6>Approve Delevery Qty</h6>
                <h4 class="text-success"><?php echo e($approvedDeliveryQty); ?></h4>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 text-center border-success">
                <h6>Approve by Value Adjustment</h6>
                <h4 class="text-success"><?php echo e($totalApprovedQty); ?></h4>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card p-3 text-center border-warning">
                <h6>Total Blance Qty</h6>
                <h4 class="text-warning"><?php echo e($blanceQty); ?></h4>
            </div>
        </div>
    </div>

<?php endif; ?>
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

$('#filterPending').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 11);
    window.location.href = url.toString();
});

$('#filterApproved').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 1);
    window.location.href = url.toString();
});

$('#filterAll').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 'all');
    window.location.href = url.toString();
});
</script><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/replace_details_customer_wise_report.blade.php ENDPATH**/ ?>