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
                        Product Details </h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    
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
                                            <th scope="row" class="w-50"><strong>Type:</strong></th>
                                            <td class="w-50"><?php echo e($product->type_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Category:</strong></th>
                                            <td class="w-50"><?php echo e($product->category_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Sub Category:</strong></th>
                                            <td class="w-50"><?php echo e($product->sub_category_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Brand Name:</strong></th>
                                            <td class="w-50"><?php echo e($product->brand_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Fragrance Name:</strong></th>
                                            <td class="w-50"><?php echo e($product->fragrance_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Color:</strong></th>
                                            <td class="w-50"><?php echo e($product->color_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Size:</strong></th>
                                            <td class="w-50"><?php echo e($product->size_name); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Product Code:</strong></th>
                                            <td class="w-50"><?php echo e($product->product_code); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>HS Code (Raw material):</strong></th>
                                            <td class="w-50"><?php echo e($product->hs_code); ?></td>
                                        </tr>
                                        
                                        
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Pack Size:</strong></th>
                                            <td class="w-50"><?php echo e($product->pack_size); ?></td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-hover table-bordered">
                                    <tbody>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Product Name:</strong></th>
                                            <td class="w-50"><?php echo e($product->product_name); ?></td>
                                        </tr>
                                        <!-- <tr>
                                            <th scope="row" class="w-50"><strong>Product Slug:</strong></th>
                                            <td class="w-50"><?php echo e($product->product_slug); ?></td>
                                        </tr> -->
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Country of Origin:</strong></th>
                                            <td class="w-50"><?php echo e($product->country_Of_origin); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Purchase Price:</strong></th>
                                            <td class="w-50"><?php echo e($product->purchase_price); ?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Sales Price:</strong></th>
                                            <td class="w-50"><?php echo e($product->sales_price); ?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Minimum Alert Quantity:</strong></th>
                                            <td class="w-50"><?php echo e($product->minimum_alert_quantity); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Is Taxable:</strong></th>
                                            <td class="w-50"><?php echo e($product->is_taxable==1?'Yes':'No'); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Tax Rate:</strong></th>
                                            <td class="w-50"><?php echo e($product->tax_rate); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row" class="w-50"><strong>Product Description:</strong></th>
                                            <td class="w-50"><?php echo e($product->product_description); ?></td>
                                        </tr>
                                        
                                        <tr>
                                            <th scope="row"><strong>Serviceable:</strong> </th>
                                            <td><?php echo e($product->is_serviceable==1?'Yes':'No'); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><strong>Status:</strong> </th>
                                            <td><?php echo e($product->status==1?'Active':'Disable'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                        </div>

                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <!--begin::Button-->
                    <a class="btn btn-sm btn-primary" href="<?php echo e(route('products.index')); ?>"
                        id="kt_ecommerce_add_product_cancel" class="btn btn-light me-5">Cancel</a>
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
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/products/_product-show.blade.php ENDPATH**/ ?>