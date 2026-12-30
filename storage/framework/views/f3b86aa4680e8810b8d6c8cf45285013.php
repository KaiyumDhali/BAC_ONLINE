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
                        <h3 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">Add Company Setting </h3>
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
                    <form id="kt_ecommerce_add_category_form"
                    class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                    action="<?php echo e(route('emp_company.update', $companySetting->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <div class="row">
                                    
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label"> Company Name</label>
                                                <input type="text" name="company_name" class="form-control form-control-sm mb-2"
                                                    placeholder="Company Name" value="<?php echo e($companySetting->company_name); ?>" required>
                                                <div class="fv-plugins-messBranchage-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label"> Company Details</label>
                                                <input type="text" name="company_details" class="form-control form-control-sm mb-2"
                                                    placeholder="Company Details" value="<?php echo e($companySetting->company_details); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label"> Company Address</label>
                                                <input type="text" name="company_address" class="form-control form-control-sm mb-2"
                                                    placeholder="Company Address" value="<?php echo e($companySetting->company_address); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label"> Factory Address</label>
                                                <input type="text" name="factory_address" class="form-control form-control-sm mb-2"
                                                    placeholder="Factory Address" value="<?php echo e($companySetting->factory_address); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Cell Number</label>
                                                <input type="text" name="company_mobile" class="form-control form-control-sm mb-2"
                                                    placeholder=" Cell Number" value="<?php echo e($companySetting->company_mobile); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Phone Number</label>
                                                <input type="text" name="company_phone" class="form-control form-control-sm mb-2"
                                                    placeholder=" Phone Number" value="<?php echo e($companySetting->company_phone); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> E-mail</label>
                                                <input type="text" name="company_email" class="form-control form-control-sm mb-2"
                                                    placeholder=" E-mail" value="<?php echo e($companySetting->company_email); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Website Url</label>
                                                <input type="text" name="website_url" class="form-control form-control-sm mb-2"
                                                    placeholder=" Website Url" value="<?php echo e($companySetting->website_url); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Trade License No</label>
                                                <input type="text" name="trade_license" class="form-control form-control-sm mb-2"
                                                    placeholder=" Trade License No" value="<?php echo e($companySetting->trade_license); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> e-TIN No</label>
                                                <input type="text" name="tin_no" class="form-control form-control-sm mb-2"
                                                    placeholder=" e-TIN No" value="<?php echo e($companySetting->tin_no); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> BIN No</label>
                                                <input type="text" name="bin_no" class="form-control form-control-sm mb-2"
                                                    placeholder=" BIN No" value="<?php echo e($companySetting->bin_no); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Currency</label>
                                                <input type="text" name="currency" class="form-control form-control-sm mb-2"
                                                    placeholder=" Currency" value="<?php echo e($companySetting->currency); ?>">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Default Left Menu Logo (170px X 60px)</label>
                                                <input type="file" name="company_logo_one" class="form-control form-control-sm mb-2"
                                                    placeholder=" Company Logo One" value="" >
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Default Left Small Menu Logo (80px X 70px)</label>
                                                <input type="file" name="company_logo_two" class="form-control form-control-sm mb-2"
                                                    placeholder=" Company Logo Two" value="">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label"> Company Footer Logo (170px X 60px)</label>
                                                <input type="file" name="company_footer_logo" class="form-control form-control-sm mb-2"
                                                    placeholder=" Company Footer Logo " value="">
                                                <div class="fv-plugins-message-container invalid-feedback"></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                   
                                    <div class="col-12 col-md-6">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class=" form-label">Status</label>
                                                <select class="form-select form-select-sm" data-control="select2" name="status" >
                                                    <option value="">--Select Status--</option>
                                                    <option value="1" <?php echo e($companySetting->status==1?'selected':''); ?>>Active</option>
                                                    <option value="0" <?php echo e($companySetting->status==0?'selected':''); ?>>Disable</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
    
                                </div>
                                
                            </div>
                            <!--end::General options-->
                            <div class="d-flex justify-content-end">
                                <!--begin::Button-->
                                <a href="<?php echo e(route('emp_company.index')); ?>"
                                    id="kt_ecommerce_add_product_cancel" class="btn btn-sm btn-success me-5">Cancel</a>
                                <!--end::Button-->
                                <!--begin::Button-->
                                <button type="submit" id="kt_ecommerce_add_category_submit" class="btn btn-sm btn-primary">
                                    <span class="indicator-label">Save</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <!--end::Button-->
                            </div>
                        </div>
                        <!--end::Main column-->
                    </form>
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
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/employee/company/update.blade.php ENDPATH**/ ?>