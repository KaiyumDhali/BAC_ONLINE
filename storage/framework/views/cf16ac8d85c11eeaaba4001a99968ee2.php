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
        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>
    <style>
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
    
    

    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Add
                    Product</h1>
                <!--end::Title-->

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
            <!--begin::Products-->
            <div class="card card-flush">
                <!--begin::Card header-->
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <input type="text" data-kt-ecommerce-order-filter="search"
                                class="form-control form-control-solid w-250px ps-14 p-2" placeholder="Search Report" />
                        </div>
                        <!--end::Search-->
                        <!--begin::Export buttons-->
                        <div id="kt_ecommerce_report_customer_orders_export" class="d-none"></div>
                        <!--end::Export buttons-->
                    </div>
                    <!--end::Card title-->
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <!--begin::Daterangepicker-->
                        
                        <!--end::Daterangepicker-->
                        <!--begin::Filter-->
                        <div class="w-150px">
                            <select class="form-select p-2 form-select-solid" data-control="select2"
                                data-hide-search="true" data-placeholder="Status"
                                data-kt-ecommerce-order-filter="status">
                                <option value="all"> Status</option>
                                <option value="Active">Active</option>
                                <option value="Disabled">Disabled</option>
                            </select>
                        </div>
                        <!--end::Filter-->
                        <!--begin::Export dropdown-->
                        
                        <!--end::Menu-->
                        <!--end::Export dropdown-->
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create product')): ?>
                            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-sm btn-primary">Add Product</a>
                        <?php endif; ?>
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-bordered align-middle table-row-dashed fs-6 gy-5"
                        id="kt_ecommerce_report_customer_orders_table">
                        <!--begin::Table head-->
                        <thead class="bg-gray-200">
                            <!--begin::Table row-->
                            <tr class="text-start fw-bold fs-7 text-uppercase gs-0 ">
                                <th style="width: 20px">ID</th>
                                <th class="min-w-100px">Product Name</th>
                                <th style="width: 60px">Status</th>
                                <th class="w-100px">Code</th>
                                <th style="width: 50px">Unit</th>
                                <th class="min-w-100px">Product Type</th>
                                <th class="min-w-100px">Category</th>
                                <th style="width: 110px">Purchase Price</th>
                                <th style="width: 110px">Sales Price</th>
                                <th class="text-end" style="width: 300px">Actions</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="fw-semibold text-gray-600">
                            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <a><?php echo e($product->id); ?></a>
                                    </td>
                                    <td>
                                        <a class="text-dark text-hover-primary"><?php echo e($product->product_name); ?></a>
                                    </td>
                                    <td>
                                        <div class="badge badge-light-<?php echo e($product->status == 1 ? 'success' : 'info'); ?>">
                                            <?php echo e($product->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                    </td>
                                    <td>
                                        <?php if(!is_null($product) && !is_null($product->product_code)): ?>
                                            <span class="">
                                                <span class=""><?php echo e($product->product_code); ?></span>
                                                <?php echo DNS1D::getBarcodeHTML($product->product_code, 'C128', 1.5, 30, 'black'); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($product->unit_name); ?></td>
                                    <td><?php echo e($product->type_name); ?></td>
                                    <td><?php echo e($product->category_name); ?></td>
                                    <td><?php echo e($product->purchase_price); ?></td>
                                    <td><?php echo e($product->sales_price); ?></td>

                                    <td class="text-end">
                                        <div class="d-flex flex-row-reverse">
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('barcode print')): ?>
                                                <a class="btn btn-sm btn-primary py-2 mx-1" target="_blank"
                                                    href="<?php echo e(route('barcode_pdf', $product->id)); ?>"
                                                    class="menu-link px-3">Barcode Print</a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product')): ?>
                                                <a class="btn btn-sm btn-info py-2 mx-1"
                                                    href="<?php echo e(route('products.show', $product->id)); ?>"
                                                    class="menu-link px-3">View</a>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write product')): ?>
                                                <a class="btn btn-sm btn-success py-2 mx-1"
                                                    href="<?php echo e(route('products.edit', $product->id)); ?>"
                                                    class="menu-link px-3">Edit</a>
                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <!--end::Table body-->
                    </table>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->



    

    <div class="modal fade" id="productPrintQuantity" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Barcode QRCode Print Quantity</h2>
                </div>
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <form class="add-product__form" id="productPrintQuantityForm" action="" method="POST"
                        enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="modal__body">
                            <div class="modal__container">
                                <div class="row">
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label form-label--sm">Product Serial</label>
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="product_serial"
                                                value="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label form-label--sm">Print Quantity</label>
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="quantity"
                                                value="" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <div class="modal__container">
                                <div class="modal__footer-buttons">
                                    <div class="modal__footer-button"></div>
                                    <div class="modal__footer-button d-flex">
                                        <!-- Add a hidden input field to store the selected value -->
                                        <input type="hidden" name="print_type" id="printType" value="1">

                                        <!-- Modify the buttons to set the value when clicked -->
                                        <button type="submit" class="button button--primary button--block"
                                            onclick="setPrintType(1)">
                                            <span class="button__text">Barcode & QR</span>
                                        </button>
                                        <button type="submit" class="button button--primary button--block mx-3"
                                            onclick="setPrintType(2)">
                                            <span class="button__text">Barcode</span>
                                        </button>
                                        <button type="submit" class="button button--primary button--block"
                                            onclick="setPrintType(3)">
                                            <span class="button__text">QR</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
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
    // Show success message after form submission
    // document.addEventListener('DOMContentLoaded', function() {
    //     <?php if(session('message')): ?>
    //         Swal.fire({
    //             title: '<?php echo e(session('alert-type') === 'success' ? 'Saved!' : 'Error!'); ?>',
    //             text: '<?php echo e(session('message')); ?>',
    //             icon: '<?php echo e(session('alert-type')); ?>',
    //             confirmButtonColor: '#3085d6',
    //             confirmButtonText: 'OK'
    //         });
    //     <?php endif; ?>

    //     <?php if($errors->any()): ?>
    //         Swal.fire({
    //             title: 'Error!',
    //             html: '<ul>' +
    //                 <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    //                     '<li><?php echo e($error); ?></li>' +
    //                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    //             '</ul>',
    //             icon: 'error',
    //             confirmButtonColor: '#3085d6',
    //             confirmButtonText: 'OK'
    //         });
    //     <?php endif; ?>
    // });
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/products/index.blade.php ENDPATH**/ ?>