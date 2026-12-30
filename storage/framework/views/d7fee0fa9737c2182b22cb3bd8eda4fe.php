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
    <div class="col-xl-12 px-5">
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if(session('message')): ?>
            <div class="alert alert-<?php echo e(session('alert-type')); ?>">
                <?php echo e(session('message')); ?>

            </div>
        <?php endif; ?>
    </div>
    <!--end::Message Content-->
    
    <div class="col-md-12 col-12 pb-15">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="px-5">
                <!--begin::Products-->
                <div class="card card-flush">
                    <!--begin::Card header-->
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <h3>Payroll Head</h3>
                        </div>
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create payroll head')): ?>
                                <a href="#" class="btn btn-sm btn-flex btn-light-primary" data-bs-toggle="modal"
                                    data-bs-target="#payrollHead_card">
                                    Add New
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                            <thead>
                                <!--begin::Table row-->
                                <tr class="text-start fs-7 text-uppercase gs-0">
                                    <th class="min-w-30px"> SL</th>
                                    <th class="min-w-110px"> Name</th>
                                    <th class="min-w-110px"> Type</th>
                                    <th class="min-w-50px"> Status</th>
                                    <th class="min-w-50px"> Created By</th>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write payroll head')): ?>
                                        <th class="text-end min-w-50px">Action</th>
                                    <?php endif; ?>
                                </tr>
                                <!--end::Table row-->
                            </thead>
                            <tbody class="fw-semibold text-gray-700">
                                <?php $__currentLoopData = $payrollHeads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payrollHead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <?php echo e($loop->iteration); ?>

                                        </td>
                                        <td>
                                            <?php echo e($payrollHead->name); ?>

                                        </td>
                                        <td>
                                            <div
                                                class="badge badge-light-<?php echo e($payrollHead->type == 'Income' ? 'success' : 'info'); ?>">
                                                <?php echo e($payrollHead->type == 'Income' ? 'Income' : 'Deduction'); ?></div>
                                        </td>
                                        <td>
                                            <div
                                                class="badge badge-light-<?php echo e($payrollHead->status == 1 ? 'success' : 'info'); ?>">
                                                <?php echo e($payrollHead->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                        </td>
                                        <td>
                                            <?php echo e($payrollHead->created_by); ?>

                                        </td>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write payroll head')): ?>
                                            <td class="text-end">
                                                <form method="POST"
                                                    action="<?php echo e(route('payroll_head.destroy', $payrollHead->id)); ?>">
                                                    <?php echo e(csrf_field()); ?>

                                                    <?php echo e(method_field('DELETE')); ?>

                                                    <button type="button" class="btn btn-sm btn-success p-2"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                                        data-payrollHead="<?php echo e(json_encode($payrollHead)); ?>"
                                                        onclick="openEditModalpayrollHeadId(this)">
                                                        <i class="fa fa-pencil text-white px-2"></i>
                                                    </button>
                                                    <button type="submit" class="btn btn-sm btn-danger p-2"
                                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Delete">
                                                        <i class="fa fa-trash text-white px-2"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Products-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
        <!--begin:: New Add Modal - Create App-->
        <div class="modal fade" id="payrollHead_card" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Add Payroll Head </h2>
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <i style="font-size: 20px" class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                        <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                            action="<?php echo e(route('payroll_head.store')); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span class="required">Name</span>
                                </label>
                                <input type="text" class="form-control form-control-sm" name="name" required>
                            </div>
                            
                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span>Type</span>
                                </label>
                                <select class="form-select form-select-sm" data-control="select2" name="type">
                                    <option value="">Select Type </option>
                                    <option value="Income" selected>Income</option>
                                    <option value="Deduction">Deduction</option>
                                </select>
                            </div>

                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span>Status</span>
                                </label>
                                <select class="form-select form-select-sm" data-control="select2" name="status">
                                    <option value="">Select Status</option>
                                    <option value="1" selected>Active</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>

                            <div class="text-center pt-5">
                                <a href="<?php echo e(route('payroll_head.index')); ?>" id="new_card_cancel"
                                    class="btn btn-sm btn-success me-5">Cancel</a>

                                <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                    <span class="indicator-label">Submit</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
        </div>
        <!--end::Modal - Create App-->
        <!--begin:: Edit Modal - Create App-->
        <div class="modal fade" id="payrollHead_edit_card" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Edit Payroll Head</h2>
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <i style="font-size: 20px" class="fas fa-times"></i>
                        </div>
                    </div>
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                        <form id="payrollHead_edit_card_form"
                            class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                            action="<?php echo e(route('payroll_head.update', ':payrollHeadId')); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span class="required">Name</span>
                                </label>
                                <input type="text" class="form-control form-control-sm" name="name" required>
                            </div>
                            
                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span>Type</span>
                                </label>
                                <select class="form-select form-select-sm" data-control="select2" name="type">
                                    <option selected disabled>Select Type</option>
                                    <option value="Income">Income</option>
                                    <option value="Deduction">Deduction</option>
                                </select>
                            </div>

                            <!--begin::Input group-->
                            <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                    <span>Status</span>
                                </label>
                                <select class="form-select form-select-sm" data-control="select2" name="status">
                                    <option selected disabled>Select Status</option>
                                    <option value="1" selected>Active</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>

                            <div class="text-center pt-5">
                                <a href="<?php echo e(route('payroll_head.index')); ?>" id="edit_card_cancel"
                                    class="btn btn-sm btn-success me-5">Cancel</a>

                                <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                    <span class="indicator-label">Submit</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
        </div>
        <!--end::Modal - Create App-->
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
    // Employee Type Edit Modal Start
    function openEditModalpayrollHeadId(button) {
        const payrollHeadData = JSON.parse(button.getAttribute('data-payrollHead'));
        // consol.log(payrollHeadData);
        const formAction = $('#payrollHead_edit_card').find('#payrollHead_edit_card_form').attr('action');
        const payrollHeadId = payrollHeadData.id;
        const updatedFormAction = formAction.replace(':payrollHeadId', payrollHeadId);
        $('#payrollHead_edit_card').find('#payrollHead_edit_card_form').attr('action', updatedFormAction);

        $('#payrollHead_edit_card').find('input[name="name"]').val(payrollHeadData.name);
        $('#payrollHead_edit_card').find('select[name="type"]').val(payrollHeadData.type);
        $('#payrollHead_edit_card').find('select[name="status"]').val(payrollHeadData.status);

        $('#payrollHead_edit_card').modal('show');
    }
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/payroll/payroll_head/index.blade.php ENDPATH**/ ?>