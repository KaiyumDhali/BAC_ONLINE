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

    
    <div class="col-xl-12 px-10">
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
                        <h3 class="page-heading d-flex text-dark fs-1 flex-column justify-content-center my-0">
                            Received Voucher</h3>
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
                    <form id="receivedVoucherform"
                        class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="<?php echo e(route('received_voucher_store')); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Voucher Entry</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Date</label>
                                                <input type="date" name="date"
                                                    class="form-control form-control-sm mb-2" placeholder="Date"
                                                    value="" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label"><?php echo e(__('Payment Type')); ?></label>
                                                <select id="paymentType" class="form-select form-select-sm"
                                                    name="payment_type" data-control="select2"
                                                    data-placeholder="Select Payment Type" required>
                                                    <option value="">Select Payment Type</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Bank">Bank</option>
                                                    <option value="mBank">Mobile Bank</option>
                                                    <option value="DiscountAllowed">Discount Allowed</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">To Account Name</label>
                                                <select id="changeAccountsName" class="form-select form-select-sm"
                                                    name="accounts_name" data-control="select2" data-hide-search="false"
                                                    required>
                                                    <option value="" selected>Select Account Name</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <label class="form-label">Group</label>
                                            <select id="receivedGroup" class="form-select form-select-sm" data-control="select2" data-hide-search="false">
                                                <option value="">Select Group</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Received From</label>
                                                <select id="receivedFrom" class="form-select form-select-sm"
                                                    name="received_from" data-control="select2" data-hide-search="false"
                                                    required>
                                                    <option value="" selected>Select Account Name</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div id="bankDetails" class="bankDetails row p-0 m-0 d-none">

                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label><?php echo e(__('From Bank Name')); ?></label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="from_bank_name" data-control="select2"
                                                        data-placeholder="Select Type">
                                                        <option value="">Select Bank</option>
                                                        <option value="AB Bank PLC">AB Bank PLC</option>
                                                        <option value="Agrani Bank PLC">Agrani Bank PLC</option>
                                                        <option value="Al-Arafah Islami Bank PLC">Al-Arafah Islami Bank PLC</option>
                                                        <option value="Bangladesh Commerce Bank Limited">Bangladesh Commerce Bank Limited</option>
                                                        <option value="Bangladesh Development Bank PLC">Bangladesh Development Bank PLC</option>
                                                        <option value="Bangladesh Krishi Bank">Bangladesh Krishi Bank</option>
                                                        <option value="Bank Asia PLC">Bank Asia PLC</option>
                                                        <option value="BASIC Bank PLC">BASIC Bank PLC</option>
                                                        <option value="BRAC Bank PLC">BRAC Bank PLC</option>
                                                        <option value="Citibank N.A.">Citibank N.A.</option>
                                                        <option value="City Bank PLC">City Bank PLC</option>
                                                        <option value="Community Bank Bangladesh PLC">Community Bank Bangladesh PLC</option>
                                                        <option value="Dhaka Bank PLC">Dhaka Bank PLC</option>
                                                        <option value="Dutch-Bangla Bank PLC">Dutch-Bangla Bank PLC</option>
                                                        <option value="Eastern Bank PLC">Eastern Bank PLC</option>
                                                        <option value="EXIM Bank PLC">EXIM Bank PLC</option>
                                                        <option value="First Security Islami Bank PLC">First Security Islami Bank PLC</option>
                                                        <option value="Global Islami Bank PLC">Global Islami Bank PLC</option>
                                                        <option value="Habib Bank Limited">Habib Bank Limited</option>
                                                        <option value="HSBC">HSBC</option>
                                                        <option value="ICB Islamic Bank PLC">ICB Islamic Bank PLC</option>
                                                        <option value="IFIC Bank PLC">IFIC Bank PLC</option>
                                                        <option value="Islami Bank Bangladesh PLC">Islami Bank Bangladesh PLC</option>
                                                        <option value="Jamuna Bank Limited">Jamuna Bank Limited</option>
                                                        <option value="Janata Bank PLC">Janata Bank PLC</option>
                                                        <option value="Meghna Bank PLC">Meghna Bank PLC</option>
                                                        <option value="Mercantile Bank PLC">Mercantile Bank PLC</option>
                                                        <option value="Midland Bank Limited">Midland Bank Limited</option>
                                                        <option value="Modhumoti Bank Limited">Modhumoti Bank Limited</option>
                                                        <option value="Mutual Trust Bank PLC">Mutual Trust Bank PLC</option>
                                                        <option value="National Bank Limited">National Bank Limited</option>
                                                        <option value="National Credit & Commerce Bank PLC">National Credit & Commerce Bank PLC</option>
                                                        <option value="NRB Bank Limited">NRB Bank Limited</option>
                                                        <option value="NRB Commercial Bank PLC">NRB Commercial Bank PLC</option>
                                                        <option value="ONE Bank PLC">ONE Bank PLC</option>
                                                        <option value="Premier Bank PLC">Premier Bank PLC</option>
                                                        <option value="Prime Bank PLC">Prime Bank PLC</option>
                                                        <option value="Pubali Bank PLC">Pubali Bank PLC</option>
                                                        <option value="Rupali Bank PLC">Rupali Bank PLC</option>
                                                        <option value="Shahjalal Islami Bank PLC">Shahjalal Islami Bank PLC</option>
                                                        <option value="Shimanto Bank Limited">Shimanto Bank Limited</option>
                                                        <option value="Social Islami Bank PLC">Social Islami Bank PLC</option>
                                                        <option value="Sonali Bank PLC">Sonali Bank PLC</option>
                                                        <option value="Southeast Bank Limited">Southeast Bank Limited</option>
                                                        <option value="South Bangla Agriculture and Commerce Bank Limited">South Bangla Agriculture and Commerce Bank Limited</option>
                                                        <option value="Standard Bank PLC">Standard Bank PLC</option>
                                                        <option value="Standard Chartered Bank">Standard Chartered Bank</option>
                                                        <option value="State Bank of India">State Bank of India</option>
                                                        <option value="Trust Bank PLC">Trust Bank PLC</option>
                                                        <option value="Union Bank PLC">Union Bank PLC</option>
                                                        <option value="United Commercial Bank PLC">United Commercial Bank PLC</option>
                                                        <option value="Uttara Bank PLC">Uttara Bank PLC</option>
                                                        <option value="Woori Bank">Woori Bank</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="FromBranchName">From Branch Name</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="from_branch_name" value="" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label><?php echo e(__('Select Type')); ?></label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="cheque_type" data-control="select2"
                                                        data-placeholder="Select Type">
                                                        <option value="">Select Type</option>
                                                        <option value="Cheque">Cheque </option>
                                                        <option value="Cash Deposit">Cash Deposit </option>
                                                        <option value="Online">Online</option>
                                                        <option value="CHT">CHT</option>
                                                        <option value="RTGS">RTGS</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="returnAmount">Cheque No</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="cheque_no" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Cheque Date</label>
                                                    <input type="date" class="form-control form-control-sm"
                                                        name="cheque_date" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div id="mobileBankDetails" class="mobileBankDetails row p-0 m-0 d-none">
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label><?php echo e(__('Select Mobile Bank')); ?></label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="mobile_bank_name" data-control="select2"
                                                        data-placeholder="Select Mobile Bank">
                                                        <option value="">Select Mobile Bank</option>
                                                        <option value="bKash">bKash</option>
                                                        <option value="Nagad">Nagad</option>
                                                        <option value="Rocket">Rocket</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Mobile Number</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="mobile_number" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Transaction ID</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="transaction_id" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Amount</label>
                                                <input type="number" name="amount"
                                                    class="form-control form-control-sm mb-2" placeholder="Amount"
                                                    value="" step="0.01" required>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-12 col-md-3" id="commissionAmountWrapper">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label">Commission Amount</label>
                                                <input type="number" name="commission_amount"
                                                    id="commissionAmount"
                                                    class="form-control form-control-sm mb-2"
                                                    placeholder="Commission Amount"
                                                    value="0" step="0.01">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label">Remarks</label>
                                                <input type="text" name="remarks"
                                                    class="form-control form-control-sm mb-2" placeholder="narration"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-12 text-right">
                                        <div class="card-body pt-0 pb-2">
                                            <div
                                                class="fv-row fv-plugins-icon-container d-flex justify-content-end mt-8">
                                                <!--begin::Button-->
                                                <button type="submit" id="kt_ecommerce_add_category_submit"
                                                    class="btn btn-sm btn-success">
                                                    <span class="indicator-label">Save Voucher Entry</span>
                                                    <span class="indicator-progress">Please wait...
                                                        <span
                                                            class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                    </span>
                                                </button>
                                                <!--end::Button-->
                                            </div>
                                        </div>
                                    </div>

                                </div>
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

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid my-5">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">
                <div class="card-header align-items-center py-0 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Received Voucher List</h3>
                    </div>
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-3">
                            <label for="start_date"><?php echo e(__('Start Date')); ?></label>
                            <input id="start_date" type="date" value="<?php echo e(date('Y-m-d', strtotime($startDate))); ?>"
                                class="form-control form-control-sm form-control-solid"
                                name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="end_date"><?php echo e(__('End Date')); ?></label>
                            <input id="end_date" type="date" value="<?php echo e(date('Y-m-d', strtotime($endDate))); ?>"
                                class="form-control form-control-sm form-control-solid"
                                name="end_date" />
                        </div>
                    </div>
                    <a href="" id="downloadPdf" name="downloadPdf" type="button"
                        class="btn btn-sm btn-light-primary" target="_blank">
                        PDF Download
                    </a>
                </div>

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="received_voucher_table">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="text-center min-w-20px ">SL</th>
                                <th class="text-center min-w-80px">Voucher NO</th>
                                <th class="text-center min-w-80px">Voucher Date</th>
                                <th class="text-center min-w-150px">Account Name</th>
                                <th class="text-center min-w-150px">Received From</th>
                                <th class="text-center min-w-80px">Amount</th>
                                <th class="text-center">Action</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="fw-semibold text-gray-700">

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

    
    <div class="modal fade" id="editVoucherModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Received Voucher - <span id="editVoucherNoLabel"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editVoucherForm">
                    <?php echo csrf_field(); ?>

                    <input type="hidden" name="main_cr_id" id="edit_main_cr_id">
                    <input type="hidden" name="main_dr_id" id="edit_main_dr_id">
                    <input type="hidden" name="commission_cr_id" id="edit_commission_cr_id">
                    <input type="hidden" name="commission_dr_id" id="edit_commission_dr_id">
                    <input type="hidden" name="voucher_no" id="edit_voucher_no">

                    <div class="modal-body row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" id="edit_date" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Payment Type</label>
                            <select name="payment_type" id="edit_payment_type" class="form-select form-select-sm" required>
                                <option value="">Select Payment Type</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>
                                <option value="mBank">Mobile Bank</option>
                                <option value="DiscountAllowed">Discount Allowed</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">To Account</label>
                            <select name="accounts_name" id="edit_accounts_name" class="form-select form-select-sm" required></select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Group</label>
                            <select id="edit_received_group" class="form-select form-select-sm">
                                <option value="">Select Group</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Received From</label>
                            <select name="received_from" id="edit_received_from" class="form-select form-select-sm" required></select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" name="amount" id="edit_amount" class="form-control form-control-sm" required>
                        </div>

                        
                        <div class="col-md-3" id="editCommissionAmountWrapper">
                            <label class="form-label">Commission Amount</label>
                            <input type="number" step="0.01" name="commission_amount" id="edit_commission_amount" class="form-control form-control-sm" value="0">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Remarks</label>
                            <input type="text" name="remarks" id="edit_remarks" class="form-control form-control-sm">
                        </div>

                        
                        <div class="col-md-3 edit-bank-field d-none">
                            <label class="form-label">From Bank Name</label>
                            <select name="from_bank_name" id="edit_from_bank_name" class="form-select form-select-sm"></select>
                        </div>

                        <div class="col-md-3 edit-bank-field d-none">
                            <label class="form-label">From Branch Name</label>
                            <input type="text" name="from_branch_name" id="edit_from_branch_name" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-3 edit-bank-field d-none">
                            <label class="form-label">Select Type</label>
                            <select name="cheque_type" id="edit_cheque_type" class="form-select form-select-sm"></select>
                        </div>

                        <div class="col-md-3 edit-bank-field d-none">
                            <label class="form-label">Cheque No</label>
                            <input type="text" name="cheque_no" id="edit_cheque_no" class="form-control form-control-sm" value="0">
                        </div>

                        <div class="col-md-3 edit-bank-field d-none">
                            <label class="form-label">Cheque Date</label>
                            <input type="date" name="cheque_date" id="edit_cheque_date" class="form-control form-control-sm">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-success">Update Voucher</button>
                    </div>
                </form>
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
    var allAccounts = [];
    var allGroups = [];
    var DISCOUNT_ACCOUNT_NAME = 'Discount Allowed';

    // Enter chaple form submit hobe na
    document.getElementById("receivedVoucherform").addEventListener("keydown", function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
        }
    });

    // select2 UI refresh (amader nijer change handler trigger korbe na)
    function refreshSelect2(selector) {
        $(selector).trigger('change.select2');
    }

    // =====================================================================
    //  CREATE FORM
    // =====================================================================

    // Received From dropdown load
    function loadAccounts(accounts, selectedId) {
        let $sel = $('#receivedFrom');
        $sel.empty().append('<option value="">Select Account Name</option>');

        $.each(accounts, function(i, item) {
            let address = item.account_address ? ` (${item.account_address})` : '';
            $sel.append(`<option value="${item.id}">${item.account_name}${address}</option>`);
        });

        if (selectedId) {
            $sel.val(selectedId);
        }
    }

    // Group + To Account onujayi Received From refresh (To Account-ke list theke bad dibe)
    function refreshReceivedFrom() {
        let groupId = $('#receivedGroup').val();
        let toId = $('#changeAccountsName').val();
        let current = $('#receivedFrom').val();

        let list = groupId ? allAccounts.filter(acc => acc.financegroup_id == groupId) : allAccounts;
        if (toId) {
            list = list.filter(acc => acc.id != toId);
        }
        loadAccounts(list, current);
    }

    $(document).ready(function() {
        $.ajax({
            url: '<?php echo e(route('account_name_list')); ?>',
            type: "GET",
            dataType: "json",
            success: function(response) {
                allAccounts = response.accountNameList;
                allGroups = response.groups;

                // fill group dropdown
                $('#receivedGroup').empty().append('<option value="">Select Group</option>');
                $.each(allGroups, function(i, g) {
                    $('#receivedGroup').append(`<option value="${g.id}">${g.group_name}</option>`);
                });

                // default load
                loadAccounts(allAccounts);
            }
        });
    });

    // To Account change -> Received From refresh
    $('#changeAccountsName').on('change', function() {
        refreshReceivedFrom();
    });

    // Group change -> Received From refresh
    $('#receivedGroup').on('change', function() {
        refreshReceivedFrom();
    });

    // paymentType
    $('#paymentType').on('change', function() {
        var paymentType = $(this).val();
        let url;

        // ===== Commission Amount show/hide =====
        if (paymentType === 'DiscountAllowed') {
            $('#commissionAmountWrapper').addClass('d-none');
            $('#commissionAmount').val(0); // hide hole value 0
        } else {
            $('#commissionAmountWrapper').removeClass('d-none');
        }

        // Show the appropriate element based on the selected option
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>".replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>".replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>".replace(':code', 100020002);
        } else if (paymentType === 'DiscountAllowed') {
            // Discount Allowed hole shudhu 'Discount Allowed' account dekhabe (name diye khuje)
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');

            $('#changeAccountsName').empty();
            $('#changeAccountsName').append('<option value="" selected>Select Account Name</option>');

            let discountAccs = allAccounts.filter(acc => acc.account_name === DISCOUNT_ACCOUNT_NAME);

            if (discountAccs.length > 0) {
                $.each(discountAccs, function(i, acc) {
                    let address = acc.account_address ? ` (${acc.account_address})` : '';
                    $('#changeAccountsName').append(
                        `<option value="${acc.id}">${acc.account_name}${address}</option>`
                    );
                });
                if (discountAccs.length === 1) {
                    $('#changeAccountsName').val(discountAccs[0].id);
                }
            } else {
                console.warn('Discount Allowed account not found.');
            }

            $('#changeAccountsName').trigger('change');
            return; // AJAX call lagbe na
        } else {
            // kono type select kora nai
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            return;
        }

        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: "json",
            success: function(response) {
                let acListData = response.acList;

                $('#changeAccountsName').empty();
                $('#changeAccountsName').append('<option value="" selected>Select Account Name</option>');

                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $('#changeAccountsName').append(`<option value="${id}">${accountName}</option>`);
                    });
                } else {
                    console.warn('Account names not found or empty.');
                }

                $('#changeAccountsName').trigger('change');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
            }
        });
    });

    // =====================================================================
    //  LIST (DataTable, server-side)
    // =====================================================================
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();

    var name = 'Perfume PLC.';
    name += `\n Received Voucher`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',
            buttons: [
                { extend: 'excel', text: 'Excel', title: reportTittle, className: 'btn btn-sm btn-light-primary' },
                { extend: 'copy',  text: 'Copy',  title: reportTittle, className: 'btn btn-sm btn-light-primary' },
                { extend: 'csv',   text: 'CSV',   title: reportTittle, className: 'btn btn-sm btn-light-primary' },
                { extend: 'pdf',   text: 'PDF',   title: reportTittle, className: 'btn btn-sm btn-light-primary' },
                { extend: 'print', text: 'Print', title: reportTittle, className: 'btn btn-sm btn-light-primary' }
            ]
        }],

        serverSide: true,
        processing: true,
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,

        ajax: function(data, callback, settings) {
            let url = '<?php echo e(route('received_voucher_date_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => 'list'])); ?>';
            url = url.replace(':startDate', startDate).replace(':endDate', endDate);

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    draw: data.draw,
                    start: data.start,
                    length: data.length,
                    search: data.search
                },
                success: function(res) {
                    callback({
                        draw: res.draw,
                        recordsTotal: res.recordsTotal,
                        recordsFiltered: res.recordsFiltered,
                        data: res.data
                    });
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    callback({ draw: data.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
                }
            });
        },

        columns: [
            { data: null, render: function(data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
            { data: 'voucher_no' },
            { data: null, render: function(data) { return formatDate(data.voucher_date); } },
            { data: 'to_acc_name' },
            { data: 'acid_name' },
            { data: null, render: function(data) {
                return '<div style="text-align: right;">' + formatCurrency(data.amount) + '</div>';
            }},
            { data: null, render: function(data) {
                let voucherNo = data.voucher_no;
                let receivedVoucherUrl = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'receivedVoucher', 'id' => '_id_'])); ?>`
                    .replace('_voucherNo_', voucherNo).replace('_id_', data.id);
                let creditVoucherUrl = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'creditVoucher', 'id' => '_id_'])); ?>`
                    .replace('_voucherNo_', voucherNo);
                let receivedJournalVoucher = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'receivedJournalVoucher', 'id' => '_id_'])); ?>`
                    .replace('_voucherNo_', voucherNo);

                return `
                    <div class="d-flex flex-row">
                        <a href="${receivedVoucherUrl}" class="btn btn-sm btn-success hover-scale m-1" target="_blank">Money Receipt</a>
                        <a href="${creditVoucherUrl}" class="btn btn-sm btn-info hover-scale m-1" target="_blank">Credit Voucher</a>
                        <a href="${receivedJournalVoucher}" class="btn btn-sm btn-primary hover-scale m-1" target="_blank">Journal Voucher</a>
                        <button type="button" class="btn btn-sm btn-warning hover-scale m-1 editVoucherBtn" data-voucher="${voucherNo}">Edit</button>
                    </div>
                `;
            }}
        ],

        language: {
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
        }
    };

    var table = $('#received_voucher_table').DataTable(dataTableOptions);

    // Date filter change -> table reload
    function onDateChange(changed) {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        if (new Date(startDate) > new Date(endDate)) {
            if (changed === 'start') {
                alert('The start date cannot be after the end date.');
                $('#start_date').val(endDate);
                startDate = endDate;
            } else {
                alert('The end date cannot be before the start date.');
                $('#end_date').val(startDate);
                endDate = startDate;
            }
        }
        table.ajax.reload();
    }

    $('#start_date').on('change', function() { onDateChange('start'); });
    $('#end_date').on('change', function() { onDateChange('end'); });

    // PDF download url
    $('#downloadPdf').on('click', function() {
        let sd = $('#start_date').val();
        let ed = $('#end_date').val();

        let url = "<?php echo e(route('received_voucher_date_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => ':pdf'])); ?>";
        url = url.replace(':startDate', sd).replace(':endDate', ed).replace(':pdf', 'pdfurl');
        $(this).attr('href', url);
    });

    // =====================================================================
    //  EDIT MODAL
    // =====================================================================

    // Payment Type = DiscountAllowed hole Commission field hide
    function toggleEditCommission(paymentType) {
        if (paymentType === 'DiscountAllowed') {
            $('#editCommissionAmountWrapper').addClass('d-none');
            $('#edit_commission_amount').val(0);
        } else {
            $('#editCommissionAmountWrapper').removeClass('d-none');
        }
    }

    // Payment Type = Bank hole bank field dekhabe
    function toggleEditBank(paymentType) {
        if (paymentType === 'Bank') {
            $('.edit-bank-field').removeClass('d-none');
        } else {
            $('.edit-bank-field').addClass('d-none');
        }
    }

    // Received From dropdown load (edit modal)
    function loadEditAccounts(accounts, selectedId) {
        let $sel = $('#edit_received_from');
        $sel.empty().append('<option value="">Select Account Name</option>');

        $.each(accounts, function(i, item) {
            let address = item.account_address ? ` (${item.account_address})` : '';
            $sel.append(`<option value="${item.id}">${item.account_name}${address}</option>`);
        });

        if (selectedId) {
            $sel.val(selectedId);
        }
        refreshSelect2('#edit_received_from');
    }

    // payment type -> account code
    function getPaymentTypeCode(paymentType) {
        if (paymentType === 'Bank') return 100020004;
        if (paymentType === 'mBank') return 100020003;
        if (paymentType === 'Cash') return 100020002;
        return null;
    }

    // To Account dropdown load (edit modal, payment type onujayi)
    function loadEditAccountsName(paymentType, selectedId) {
        let $sel = $('#edit_accounts_name');

        // ---------- Discount Allowed ----------
        if (paymentType === 'DiscountAllowed') {
            $sel.empty().append('<option value="">Select Account Name</option>');

            // id hardcode na kore name diye khuje
            let discountAccs = allAccounts.filter(acc => acc.account_name === DISCOUNT_ACCOUNT_NAME);

            // voucher-e save thaka account list-e na thakleo dekhabe
            if (selectedId && !discountAccs.some(acc => acc.id == selectedId)) {
                let saved = allAccounts.find(acc => acc.id == selectedId);
                if (saved) discountAccs.push(saved);
            }

            $.each(discountAccs, function(i, acc) {
                let address = acc.account_address ? ` (${acc.account_address})` : '';
                $sel.append(`<option value="${acc.id}">${acc.account_name}${address}</option>`);
            });

            if (selectedId) {
                $sel.val(selectedId);
            } else if (discountAccs.length === 1) {
                $sel.val(discountAccs[0].id); // ekta-i thakle auto select
            }

            refreshSelect2('#edit_accounts_name');
            return;
        }

        // ---------- Cash / Bank / mBank ----------
        let code = getPaymentTypeCode(paymentType);
        if (!code) {
            $sel.empty().append('<option value="">Select Account Name</option>');
            refreshSelect2('#edit_accounts_name');
            return;
        }

        let url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>".replace(':code', code);

        $.ajax({
            url: url,
            type: "GET",
            data: { "_token": "<?php echo e(csrf_token()); ?>" },
            dataType: "json",
            success: function(response) {
                let acListData = response.acList;
                $sel.empty().append('<option value="">Select Account Name</option>');

                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $sel.append(`<option value="${id}">${accountName}</option>`);
                    });
                }

                if (selectedId) {
                    $sel.val(selectedId);
                }
                refreshSelect2('#edit_accounts_name');
            },
            error: function(xhr) {
                console.error('Error fetching edit account names:', xhr.responseText);
            }
        });
    }

    // ---- Edit button click ----
    $(document).on('click', '.editVoucherBtn', function() {
        let voucherNo = $(this).data('voucher');
        let editUrl = "<?php echo e(route('received_voucher_edit', ['voucher_no' => ':voucherNo'])); ?>".replace(':voucherNo', voucherNo);

        $.get(editUrl, function(data) {
            if (data.error) {
                alert(data.error);
                return;
            }

            // ---- basic fields ----
            $('#edit_voucher_no').val(data.voucher_no);
            $('#editVoucherNoLabel').text(data.voucher_no);
            $('#edit_date').val(data.date);
            $('#edit_amount').val(data.amount);
            $('#edit_commission_amount').val(data.commission_amount || 0);
            $('#edit_remarks').val(data.remarks || '');

            // ---- hidden row ids ----
            $('#edit_main_cr_id').val(data.main_cr_id);
            $('#edit_main_dr_id').val(data.main_dr_id);
            $('#edit_commission_cr_id').val(data.commission_cr_id || '');
            $('#edit_commission_dr_id').val(data.commission_dr_id || '');

            // ---- payment type (controller theke ready key ashe) ----
            let paymentType = data.payment_type_key || 'Cash';
            $('#edit_payment_type').val(paymentType);
            refreshSelect2('#edit_payment_type');

            toggleEditCommission(paymentType);
            toggleEditBank(paymentType);

            // ---- bank fields ----
            $('#edit_from_bank_name').val(data.from_bank_name || '');
            refreshSelect2('#edit_from_bank_name');
            $('#edit_from_branch_name').val(data.from_branch_name || '');
            $('#edit_cheque_type').val(data.cheque_type || '');
            refreshSelect2('#edit_cheque_type');
            $('#edit_cheque_no').val(data.cheque_no || 0);
            $('#edit_cheque_date').val(data.cheque_date || '');

            // ---- To Account ----
            loadEditAccountsName(paymentType, data.accounts_name);

            // ---- Group + Received From ----
            $('#edit_received_group').empty().append('<option value="">Select Group</option>');
            $.each(allGroups, function(i, g) {
                $('#edit_received_group').append(`<option value="${g.id}">${g.group_name}</option>`);
            });

            let receivedAcc = allAccounts.find(acc => acc.id == data.received_from);
            if (receivedAcc && receivedAcc.financegroup_id) {
                $('#edit_received_group').val(receivedAcc.financegroup_id);
                refreshSelect2('#edit_received_group');
                let filtered = allAccounts.filter(acc => acc.financegroup_id == receivedAcc.financegroup_id);
                loadEditAccounts(filtered, data.received_from);
            } else {
                $('#edit_received_group').val('');
                refreshSelect2('#edit_received_group');
                loadEditAccounts(allAccounts, data.received_from);
            }

            $('#editVoucherModal').modal('show');
        }, 'json').fail(function(xhr) {
            console.error('Status:', xhr.status, 'Response:', xhr.responseText);
            alert('Voucher data load করা যায়নি (Status: ' + xhr.status + ')');
        });
    });

    // ---- Payment Type change (modal-er vitore) ----
    $(document).on('change', '#edit_payment_type', function() {
        let paymentType = $(this).val();
        toggleEditCommission(paymentType);
        toggleEditBank(paymentType);
        loadEditAccountsName(paymentType, null);
    });

    // ---- Group change (modal-er vitore) — age select kora Received From thakle rakhbe ----
    $(document).on('change', '#edit_received_group', function() {
        let groupId = $(this).val();
        let current = $('#edit_received_from').val();

        if (!groupId) {
            loadEditAccounts(allAccounts, current);
            return;
        }
        let filtered = allAccounts.filter(acc => acc.financegroup_id == groupId);
        loadEditAccounts(filtered, current);
    });

    // ---- Update submit ----
    $('#editVoucherForm').on('submit', function(e) {
        e.preventDefault();

        let voucherNo = $('#edit_voucher_no').val();
        let updateUrl = "<?php echo e(route('received_voucher_update', ['voucher_no' => ':voucherNo'])); ?>".replace(':voucherNo', voucherNo);
        let $btn = $(this).find('button[type="submit"]');

        $btn.prop('disabled', true);

        $.ajax({
            url: updateUrl,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function() {
                $('#editVoucherModal').modal('hide');

                // DataTable server-side, tai ajax.reload
                table.ajax.reload(null, false);

                Swal.fire({
                    icon: 'success',
                    title: 'Updated Successfully!',
                    text: 'Voucher Updated Successfully!',
                    confirmButtonColor: '#198754',
                    confirmButtonText: 'OK'
                });
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                let msg = 'Update failed (Status: ' + xhr.status + ')';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: msg,
                    confirmButtonColor: '#dc3545'
                });
            },
            complete: function() {
                $btn.prop('disabled', false);
            }
        });
    });

    // ---- Select2 init (modal-er vitore) ----
    $(document).ready(function() {

        // Bank list ar Cheque type create form theke copy (dubar likhte hobe na)
        $('#edit_from_bank_name').html($('#receivedVoucherform select[name="from_bank_name"]').html());
        $('#edit_cheque_type').html($('#receivedVoucherform select[name="cheque_type"]').html());

        [
            '#edit_payment_type',
            '#edit_accounts_name',
            '#edit_received_group',
            '#edit_received_from',
            '#edit_from_bank_name',
            '#edit_cheque_type'
        ].forEach(function(sel) {
            $(sel).select2({
                dropdownParent: $('#editVoucherModal'),
                width: '100%'
            });
        });
    });
</script><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/finance/voucher/received_voucher.blade.php ENDPATH**/ ?>