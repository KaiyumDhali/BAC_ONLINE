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
    </style>
   
    <?php if($stocks): ?>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="">
            <!--begin::Order details page-->
            <div class="d-flex flex-column gap-5 gap-lg-5">
                <!--begin::Tab content-->
                <div class="tab-content">
                    <!--begin::Tab pane-->
                    <div class="tab-pane fade show active" id="kt_ecommerce_sales_order_summary" role="tab-panel">
                        <!--begin::Orders-->
                        <div class="d-flex flex-column gap-5 gap-lg-5">
                            <div class="d-flex flex-column flex-xl-row gap-5 gap-lg-5">
                                <!--begin::Payment address-->
                                <div class="card card-flush flex-row-fluid overflow-hidden pt-3" style="text-align: left">
                                    <!--begin::Card header-->
                                    <div class="card-header">
                                        <div class="card-title">
                                            <h2>Customer Details </h2>
                                        </div>
                                    </div>
                                    <!--end::Card header-->
                                    <!--begin::Card body-->
                                    <div class="card-body py-0 pt-2">
                                        <b>
                                                                            <?php
                                        $account = $stocks[0]->customer_finance_account
                                            ?? $stocks[0]->supplier_finance_account
                                            ?? null;
                                    ?>

                                    Customer ID : <?php echo e($account->id ?? 'N/A'); ?> <br>
                                    Name : <?php echo e($account->account_name ?? 'N/A'); ?> <br>
                                    Address : <?php echo e($account->account_address ?? 'N/A'); ?> <br>
                                    Mobile No : <?php echo e($account->account_mobile ?? 'N/A'); ?>

                                        </b>
                                    </div>
                                    <!--end::Card body-->
                                </div>
                                <!--end::Payment address-->
                                <!--begin::Shipping address-->
                                <div class="card card-flush py-0 flex-row-fluid overflow-hidden"
                                     style="text-align: right">
                                    <!--begin::Card body-->
                                    <div class="card-body pt-5">
                                        
                                        <a href="<?php echo e(route('sales_challan_details_pdf',$stocks[0]->delivery_challan_no)); ?>" class="btn btn-sm btn-primary px-5 my-3" target="_blank"><?php echo e(__('PDF Download')); ?></a>
                                        <h5> Invoice No (#<?php echo e($stocks[0]->invoice_no); ?>) </h5>
                                        <h5> Delivery Challan No (#<?php echo e($stocks[0]->delivery_challan_no); ?>) </h5>
                                        <h5>Invoice Date : <?php echo e($stocks[0]->stock_date); ?></h5>
                                        <!-- <br>Prepared By : admin  -->
                                    </div>
                                    <!--end::Card body-->
                                </div>
                                <!--end::Shipping address-->
                            </div>
                            <!--begin::Product List-->
                            <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                <div class="card-body py-0">
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-6 gy-5 mb-0">
                                            <!--begin::Table head-->
                                            <thead>
                                                <tr class="text-start text-uppercase text-center">
                                                    <th class="min-w-50px">SL</th>
                                                    <th class="max-w-50px">Product ID</th>
                                                    <th class="min-w-175px">Product Name</th>
                                                    <th class="min-w-70px">Unit</th>
                                                    <th class="min-w-70px">Quantity</th>
                                                </tr>
                                            </thead>
                                            <!--end::Table head-->
                                            <!--begin::Table body-->
                                            <tbody class="fw-semibold text-gray-600">
                                                <!--begin::Products-->
                                                <?php $__currentLoopData = $stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr class="text-center">
                                                        <td class=""><?php echo e($loop->iteration); ?></td>
                                                        <td class=""><?php echo e($stock->product_id); ?></td>
                                                        <td class="text-start"><?php echo e($stock->product->product_name); ?></td>
                                                        <td class="text-center"><?php echo e($stock->product->unit->unit_name); ?></td>
                                                        <td class=""><?php echo e($stock->stock_out_quantity ?? $stock->stock_in_quantity); ?></td>
                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <!--end::Products-->
                                            </tbody>
                                            <!--end::Table head-->
                                        </table>
                                        <!--end::Table-->
                                    </div>
                                    <div class="pt-5 mt-5" style="font-size: 16px">
                                        <?php if($stock->remarks): ?>
                                            <p><b>Remarks:</b> <?php echo e($stock->remarks); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Product List-->
                        </div>
                        <!--end::Orders-->
                    </div>
                    <!--end::Tab pane-->
                </div>
                <!--end::Tab content-->
            </div>
            <!--end::Order details page-->
        </div>
        <!--end::Content container-->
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
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/sales_report_challan_details.blade.php ENDPATH**/ ?>