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
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Customer Details </h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
<!--                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            begin::Item
                            <li class="breadcrumb-item text-muted">
                                <a href="../../demo1/dist/index.html" class="text-muted text-hover-primary">Home</a>
                            </li>
                            end::Item
                            begin::Item
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            end::Item
                            begin::Item
                            <li class="breadcrumb-item text-muted">eCommerce</li>
                            end::Item
                            begin::Item
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            end::Item
                            begin::Item
                            <li class="breadcrumb-item text-muted">Catalog</li>
                            end::Item
                        </ul>-->
                        <!--end::Breadcrumb-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container">
                    <!--begin::Main column-->
                    <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                        <!-- Content Row -->
                        <div class="card shadow">
                    
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-hover table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Type:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->type_name); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Code:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->customer_code); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Name:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->customer_name); ?></td>
                                                </tr>
                                                
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Mobile:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->customer_mobile); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Email:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->customer_email); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Customer Address:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->customer_address); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Shipping Address:</strong></th>
                                                    <td class="w-50"><?php echo e($customer->shipping_address); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row" class="w-50"><strong>Status:</strong></th>
                                                    <td class="w-50">
                                                        <?php echo e($customer->status==1?'Active':'Disabled'); ?>


                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-hover table-bordered">
                                            <tbody>
                                                
                                                
                                                
                                                
                                                
                                                
                                                

                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <!--begin::Button-->
                            <a class="btn btn-sm btn-success" href="<?php echo e(route('customers.index')); ?>"
                               id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">Back</a>
                            <!--end::Button-->
                        </div>
                        <!-- Content Row -->
                    </div>
                    <!--end::Main column-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->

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
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/customer/customers/_customer-show.blade.php ENDPATH**/ ?>