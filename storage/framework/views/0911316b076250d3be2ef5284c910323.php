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

    <div class="row">
        <!--begin::Message Content-->
        <div class="col-xl-12 px-5">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger mx-2">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if(session('message')): ?>
                <div class="alert alert-<?php echo e(session('alert-type')); ?> mx-2">
                    <?php echo e(session('message')); ?>

                </div>
            <?php endif; ?>
        </div>
        <!--end::Message Content-->
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Employee Types</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary" data-bs-toggle="modal"
                                        data-bs-target="#employee_type_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empType->type_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empType->type_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empType->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empType->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('employee_type.destroy', $empType->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                                            data-empType="<?php echo e(json_encode($empType)); ?>"
                                                            onclick="openEditModalempTypeId(this)">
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
            <div class="modal fade" id="employee_type_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Employee Type</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('employee_type.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="type_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="type_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_type_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Employee Type</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_type_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('employee_type.update', ':empTypeId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="type_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="type_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Section</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary"
                                        data-bs-toggle="modal" data-bs-target="#section_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empSection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empSection->section_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empSection->section_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empSection->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empSection->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_section.destroy', $empSection->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit"
                                                            data-empSection="<?php echo e(json_encode($empSection)); ?>"
                                                            onclick="openEditModalempSectionId(this)">
                                                            <i class="fa fa-pencil text-white px-2"></i>
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-danger p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Delete">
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
            <div class="modal fade" id="section_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Section</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_section.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="section_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="section_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_section_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Employee Type</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_section_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_section.update', ':empSectionId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="section_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="section_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Department</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary" data-bs-toggle="modal"
                                        data-bs-target="#department_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empDepartment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empDepartment->department_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empDepartment->department_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empDepartment->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empDepartment->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_department.destroy', $empDepartment->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                                            data-empDepartment="<?php echo e(json_encode($empDepartment)); ?>"
                                                            onclick="openEditModalempDepartmentId(this)">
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
            <div class="modal fade" id="department_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Department</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_department.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="department_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="department_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_empDepartment_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Department</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_empDepartment_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_department.update', ':empDepartmentId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="department_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="department_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Designation</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary" data-bs-toggle="modal"
                                        data-bs-target="#designation_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empDesignations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empDesignation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empDesignation->designation_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empDesignation->designation_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empDesignation->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empDesignation->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_designation.destroy', $empDesignation->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"
                                                            data-empDesignations="<?php echo e(json_encode($empDesignation)); ?>"
                                                            onclick="openEditModalempDesignationsId(this)">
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
            <div class="modal fade" id="designation_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Designation</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_designation.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="designation_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="designation_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_empDesignations_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Department</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_empDesignations_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_designation.update', ':empDesignationId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="designation_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="designation_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Line</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary"
                                        data-bs-toggle="modal" data-bs-target="#line_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empLine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empLine->line_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empLine->line_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empLine->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empLine->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_line.destroy', $empLine->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit" data-empLine="<?php echo e(json_encode($empLine)); ?>"
                                                            onclick="openEditModalempLineId(this)">
                                                            <i class="fa fa-pencil text-white px-2"></i>
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-danger p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Delete">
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
            <div class="modal fade" id="line_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Line</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_line.store')); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="line_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="line_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_line_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Line</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_line_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_line.update', ':empLineId')); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="line_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="line_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Grade</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary"
                                        data-bs-toggle="modal" data-bs-target="#grade_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empGrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empGrade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empGrade->grade_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empGrade->grade_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empGrade->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empGrade->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_grade.destroy', $empGrade->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit" data-empGrade="<?php echo e(json_encode($empGrade)); ?>"
                                                            onclick="openEditModalempGradeId(this)">
                                                            <i class="fa fa-pencil text-white px-2"></i>
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-danger p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Delete">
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
            <div class="modal fade" id="grade_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Grade</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_grade.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="grade_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="grade_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_grade_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Grade</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_grade_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_grade.update', ':empGradeId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="grade_name"
                                        required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="grade_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Salary Section</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary"
                                        data-bs-toggle="modal" data-bs-target="#salary_sections_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empSalarySections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empSalarySection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empSalarySection->salary_section_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empSalarySection->salary_section_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div class="badge badge-light-<?php echo e($empSalarySection->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empSalarySection->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_salary_section.destroy', $empSalarySection->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit"
                                                            data-empSalarySection="<?php echo e(json_encode($empSalarySection)); ?>"
                                                            onclick="openEditModalempSalarySectionId(this)">
                                                            <i class="fa fa-pencil text-white px-2"></i>
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-danger p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Delete">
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
            <div class="modal fade" id="salary_sections_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Salary Section</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_salary_section.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="salary_section_name" required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="salary_section_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_salary_sections_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Salary Section</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_salary_sections_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_salary_section.update', ':empSalarySectionId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="salary_section_name" required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="salary_section_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
        
        <div class="col-md-6 col-12 pb-15">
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
                                <h3>Quit Type</h3>
                            </div>
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create timetable')): ?>
                                    <a href="#" class="btn btn-sm btn-flex btn-light-primary"
                                        data-bs-toggle="modal" data-bs-target="#quite_type_card">
                                        Add New
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <table
                                class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0">
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="text-start fs-7 text-uppercase gs-0">
                                        <th class="min-w-30px"> SL</th>
                                        <th class="min-w-110px"> English Name</th>
                                        <th class="min-w-110px"> Bangla Name</th>
                                        <th class="min-w-50px"> Status</th>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                            <th class="text-end min-w-50px">Action</th>
                                        <?php endif; ?>
                                    </tr>
                                    <!--end::Table row-->
                                </thead>
                                <tbody class="fw-semibold text-gray-700">
                                    <?php $__currentLoopData = $empQuiteTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empQuiteType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <?php echo e($loop->iteration); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empQuiteType->quite_type_name); ?>

                                            </td>
                                            <td>
                                                <?php echo e($empQuiteType->quite_type_name_bangla); ?>

                                            </td>
                                            <td>
                                                <div
                                                    class="badge badge-light-<?php echo e($empQuiteType->status == 1 ? 'success' : 'info'); ?>">
                                                    <?php echo e($empQuiteType->status == 1 ? 'Active' : 'Disabled'); ?></div>
                                            </td>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write timetable')): ?>
                                                <td class="text-end">
                                                    <form method="POST"
                                                        action="<?php echo e(route('emp_quite_type.destroy', $empQuiteType->id)); ?>">
                                                        <?php echo e(csrf_field()); ?>

                                                        <?php echo e(method_field('DELETE')); ?>

                                                        <button type="button" class="btn btn-sm btn-success p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit"
                                                            data-empQuiteType="<?php echo e(json_encode($empQuiteType)); ?>"
                                                            onclick="openEditModalempQuiteTypeId(this)">
                                                            <i class="fa fa-pencil text-white px-2"></i>
                                                        </button>
                                                        <button type="submit" class="btn btn-sm btn-danger p-2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Delete">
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
            <div class="modal fade" id="quite_type_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Add Quit Type</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework"
                                method="POST" action="<?php echo e(route('emp_quite_type.store')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="quite_type_name" required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="quite_type_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="new_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
            <div class="modal fade" id="employee_quite_type_edit_card" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Edit Quit Type</h2>
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <i style="font-size: 20px" class="fas fa-times"></i>
                            </div>
                        </div>
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <form id="employee_quite_type_edit_card_form"
                                class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                                action="<?php echo e(route('emp_quite_type.update', ':empQuiteTypeId')); ?>"
                                enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Name English</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="quite_type_name" required>
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="">Name Bangla</span>
                                    </label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="quite_type_name_bangla">
                                </div>
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row fv-plugins-icon-container">
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span>Status</span>
                                    </label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option selected disabled>--Select Status--</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disable</option>
                                    </select>
                                </div>

                                <div class="text-center pt-5">
                                    <a href="<?php echo e(route('employee_type.index')); ?>" id="edit_card_cancel"
                                        class="btn btn-sm btn-success me-5">Cancel</a>

                                    <button type="submit" id="edit_card_submit" class="btn btn-sm btn-primary">
                                        <span class="indicator-label">Submit</span>
                                        <span class="indicator-progress">Please wait...
                                            <span
                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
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
    function openEditModalempTypeId(button) {
        const empTypeData = JSON.parse(button.getAttribute('data-empType'));
        // consol.log(empTypeData);
        const formAction = $('#employee_type_edit_card').find('#employee_type_edit_card_form').attr('action');
        const empTypeId = empTypeData.id;
        const updatedFormAction = formAction.replace(':empTypeId', empTypeId);
        $('#employee_type_edit_card').find('#employee_type_edit_card_form').attr('action', updatedFormAction);

        $('#employee_type_edit_card').find('input[name="type_name"]').val(empTypeData.type_name);
        $('#employee_type_edit_card').find('input[name="type_name_bangla"]').val(empTypeData.type_name_bangla);
        $('#employee_type_edit_card').find('select[name="status"]').val(empTypeData.status);

        $('#employee_type_edit_card').modal('show');
    }
    // Employee empDepartment Edit Modal Start
    function openEditModalempDepartmentId(button) {
        const empDepartmentData = JSON.parse(button.getAttribute('data-empDepartment'));
        // consol.log(empDepartmentData);
        const formAction = $('#employee_empDepartment_edit_card').find('#employee_empDepartment_edit_card_form').attr('action');
        const empDepartmentId = empDepartmentData.id;
        const updatedFormAction = formAction.replace(':empDepartmentId', empDepartmentId);
        $('#employee_empDepartment_edit_card').find('#employee_empDepartment_edit_card_form').attr('action', updatedFormAction);

        $('#employee_empDepartment_edit_card').find('input[name="department_name"]').val(empDepartmentData.department_name);
        $('#employee_empDepartment_edit_card').find('input[name="department_name_bangla"]').val(empDepartmentData.department_name_bangla);
        $('#employee_empDepartment_edit_card').find('select[name="status"]').val(empDepartmentData.status);

        $('#employee_empDepartment_edit_card').modal('show');
    }
    // Employee empDesignations Edit Modal Start
    function openEditModalempDesignationsId(button) {
        const empDesignationsData = JSON.parse(button.getAttribute('data-empDesignations'));
        // consol.log(empDesignationsData);
        const formAction = $('#employee_empDesignations_edit_card').find('#employee_empDesignations_edit_card_form').attr('action');
        const empDesignationId = empDesignationsData.id;
        const updatedFormAction = formAction.replace(':empDesignationId', empDesignationId);
        $('#employee_empDesignations_edit_card').find('#employee_empDesignations_edit_card_form').attr('action', updatedFormAction);

        $('#employee_empDesignations_edit_card').find('input[name="designation_name"]').val(empDesignationsData.designation_name);
        $('#employee_empDesignations_edit_card').find('input[name="designation_name_bangla"]').val(empDesignationsData.designation_name_bangla);
        $('#employee_empDesignations_edit_card').find('select[name="status"]').val(empDesignationsData.status);

        $('#employee_empDesignations_edit_card').modal('show');
    }
    // Employee Section Edit Modal Start
    function openEditModalempSectionId(button) {
        const empSectionData = JSON.parse(button.getAttribute('data-empSection'));
        // consol.log(empTypeData);
        const formAction = $('#employee_section_edit_card').find('#employee_section_edit_card_form').attr('action');
        const empSectionId = empSectionData.id;
        const updatedFormAction = formAction.replace(':empSectionId', empSectionId);
        $('#employee_section_edit_card').find('#employee_section_edit_card_form').attr('action', updatedFormAction);

        $('#employee_section_edit_card').find('input[name="section_name"]').val(empSectionData.section_name);
        $('#employee_section_edit_card').find('input[name="section_name_bangla"]').val(empSectionData
            .section_name_bangla);
        $('#employee_section_edit_card').find('select[name="status"]').val(empSectionData.status);

        $('#employee_section_edit_card').modal('show');
    }
    // Employee Line Edit Modal Start
    function openEditModalempLineId(button) {
        const empLineData = JSON.parse(button.getAttribute('data-empLine'));
        // consol.log(empTypeData);
        const formAction = $('#employee_line_edit_card').find('#employee_line_edit_card_form').attr('action');
        const empLineId = empLineData.id;
        const updatedFormAction = formAction.replace(':empLineId', empLineId);
        $('#employee_line_edit_card').find('#employee_line_edit_card_form').attr('action', updatedFormAction);

        $('#employee_line_edit_card').find('input[name="line_name"]').val(empLineData.line_name);
        $('#employee_line_edit_card').find('input[name="line_name_bangla"]').val(empLineData.line_name_bangla);
        $('#employee_line_edit_card').find('select[name="status"]').val(empLineData.status);

        $('#employee_line_edit_card').modal('show');
    }
    // Employee Grade Edit Modal Start
    function openEditModalempGradeId(button) {
        const empGradeData = JSON.parse(button.getAttribute('data-empGrade'));
        // consol.log(empTypeData);
        const formAction = $('#employee_grade_edit_card').find('#employee_grade_edit_card_form').attr('action');
        const empGradeId = empGradeData.id;
        const updatedFormAction = formAction.replace(':empGradeId', empGradeId);
        $('#employee_grade_edit_card').find('#employee_grade_edit_card_form').attr('action', updatedFormAction);

        $('#employee_grade_edit_card').find('input[name="grade_name"]').val(empGradeData.grade_name);
        $('#employee_grade_edit_card').find('input[name="grade_name_bangla"]').val(empGradeData.grade_name_bangla);
        $('#employee_grade_edit_card').find('select[name="status"]').val(empGradeData.status);

        $('#employee_grade_edit_card').modal('show');
    }
    // Employee Salary Section Edit Modal Start
    function openEditModalempSalarySectionId(button) {
        const empSalarySectionData = JSON.parse(button.getAttribute('data-empSalarySection'));
        const formAction = $('#employee_salary_sections_edit_card').find('#employee_salary_sections_edit_card_form')
            .attr('action');
        const empSalarySectionId = empSalarySectionData.id;
        const updatedFormAction = formAction.replace(':empSalarySectionId', empSalarySectionId);
        $('#employee_salary_sections_edit_card').find('#employee_salary_sections_edit_card_form').attr('action',
            updatedFormAction);

        $('#employee_salary_sections_edit_card').find('input[name="salary_section_name"]').val(empSalarySectionData
            .salary_section_name);
        $('#employee_salary_sections_edit_card').find('input[name="salary_section_name_bangla"]').val(
            empSalarySectionData.salary_section_name_bangla);
        $('#employee_salary_sections_edit_card').find('select[name="status"]').val(empSalarySectionData.status);

        $('#employee_salary_sections_edit_card').modal('show');
    }
    // Employee Salary Section Edit Modal Start
    function openEditModalempQuiteTypeId(button) {
        const empQuiteTypeData = JSON.parse(button.getAttribute('data-empQuiteType'));
        const formAction = $('#employee_quite_type_edit_card').find('#employee_quite_type_edit_card_form').attr('action');
        const empQuiteTypeId = empQuiteTypeData.id;
        const updatedFormAction = formAction.replace(':empQuiteTypeId', empQuiteTypeId);
        $('#employee_quite_type_edit_card').find('#employee_quite_type_edit_card_form').attr('action',updatedFormAction);

        $('#employee_quite_type_edit_card').find('input[name="quite_type_name"]').val(empQuiteTypeData.quite_type_name);
        $('#employee_quite_type_edit_card').find('input[name="quite_type_name_bangla"]').val(empQuiteTypeData.quite_type_name_bangla);
        $('#employee_quite_type_edit_card').find('select[name="status"]').val(empQuiteTypeData.status);

        $('#employee_quite_type_edit_card').modal('show');
    }
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/employee/employee_master_setting/index.blade.php ENDPATH**/ ?>