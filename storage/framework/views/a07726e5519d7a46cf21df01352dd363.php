<!--begin::Table widget 14-->
<div class="card card-flush h-md-100">
    <!--begin::Header-->
    <div class="card-header pt-7">
        <!--begin::Title-->
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-gray-800">Product Order List</span>
            
        </h3>
        <!--end::Title-->
        <!--begin::Toolbar-->
        <div class="card-toolbar">
            <a href="<?php echo e(route('order.index')); ?>" class="btn btn-sm btn-light-primary">View All History</a>
        </div>
        <!--end::Toolbar-->
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-6">
        <!--begin::Table container-->
        <div class="table-responsive">
            <!--begin::Table-->
            <table class="table table-row-dashed align-middle gs-0 gy-3 my-0" id="product_order_report">
                <!--begin::Table head-->
                <thead>
                    <tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
                        <th class="min-w-20px">ID</th>
                        <th class="min-w-140px">Customer Name</th>
                        <th class="min-w-70px">Order No</th>
                        <th class="min-w-20px">Order Date</th>
                        <th class="min-w-20px">Delivery Date</th>
                        
                        <th class="min-w-60px">Status</th>
                        <th class="min-w-60px">Done By</th>
                        <th class="text-end min-w-100px">VIEW</th>
                    </tr>
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody>
                    <?php $__currentLoopData = $orderList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productOrder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <a><?php echo e($productOrder->id); ?></a>
                            </td>
                            <td>
                                <a class="badge badge-light-primary" style="font-size: 13px;"><?php echo e($productOrder->account_name); ?></a>
                            </td>
                            <td><?php echo e($productOrder->order_no); ?></td>
                            <td>
                                <a><?php echo e($productOrder->order_date); ?></a>
                            </td>
                            <td>
                                <a><?php echo e($productOrder->delivery_date); ?></a>
                            </td>
                            

                            <td>
                                <div class="badge badge-light-<?php echo e($productOrder->status == 1 ? 'success' : 'danger'); ?>">
                                    <?php echo e($productOrder->status == 1 ? 'Approved' : 'Pending'); ?>

                                </div>
                            </td>

                            <td>
                                <a class="badge badge-light-warning "><?php echo e($productOrder->done_by); ?></a>
                            </td>

                            <td class="text-end">
								<a href="<?php echo e(route('order.show', $productOrder->id)); ?>"
									class="btn btn-sm btn-info hover-scale p-2" data-bs-toggle="tooltip"
									data-bs-placement="top" title="Show" target="_blank">
									View <i class="bi bi-eye fs-2 ms-1"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <!--end::Table body-->
            </table>
        </div>
        <!--end::Table-->
    </div>
    <!--end: Card Body-->
</div>
<!--end::Table widget 14-->

<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/partials/widgets/tables/product_order_list.blade.php ENDPATH**/ ?>