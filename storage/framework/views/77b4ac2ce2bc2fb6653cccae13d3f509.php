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
                        <h3 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            General Ledger</h3>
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


                    <!--begin::Main column-->
                    <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                        <!--begin::General options-->
                        <div class="card card-flush py-4">
                            <!--begin::Card header-->
                            
                            <!--end::Card header-->
                            <div class="row">
                            <div class="col-12 col-md-3">
                                <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                <label class="form-label">Select Group</label>
                            <select id="group_id" class="form-select form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">--Select Group--</option>

                                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($group->id); ?>">
                                        <?php echo e($group->group_name == 'Account Payable'
                                                ? 'Supplier'
                                                : ($group->group_name == 'Account Receivable'
                                                    ? 'Customer'
                                                    : $group->group_name)); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            </div>
                            </div>
                            </div>
                            <div class="col-12 col-md-3">
    <div class="card-body pt-0 pb-3">
        <div class="fv-row fv-plugins-icon-container">
            <label class="form-label">Customer Type</label>
            <select id="customer_type" class="form-select form-select-sm"
        data-control="select2" data-hide-search="true">
    <option value="">--All Types--</option>
    <?php $__currentLoopData = $customerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($type->id); ?>"><?php echo e($type->type_name); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
        </div>
    </div>
</div>
                                <div class="col-12 col-md-3">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class=" form-label">Select Account Head</label>
                                            <select class="form-select form-select-sm" id="account_head"
                                                name="account_head" data-control="select2" data-hide-search="false">
                                                <option value="" data-group="">--Select Account Head--</option>
                                               <?php $__currentLoopData = $accountList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option
                                                    value="<?php echo e($account->id); ?>"
                                                    data-group="<?php echo e($account->financegroup_id); ?>"
                                                >
                                                    <?php echo e($account->account_name); ?>(<?php echo e($account->account_address); ?>)
                                                </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class=" form-label">Start Date</label>
                                            <input type="date" id="start_date" name="start_date"
                                                class="form-control form-control-sm mb-2" placeholder="Group Name"
                                                value="">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <label class=" form-label">End Date</label>
                                            <input type="date" id="end_date" name="end_date"
                                                class="form-control form-control-sm mb-2" placeholder="end_date"
                                                value="">
                                            <div class="fv-plugins-message-container invalid-feedback"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2">
                                    <div class="card-body pt-0 pb-3">
                                        <div class="fv-row fv-plugins-icon-container">
                                            <button type="submit" id="viewBtn"
                                                class="btn btn-sm btn-primary me-5 mt-8"><?php echo e(__('View')); ?></button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <!--end::General options-->
                        <div class="d-flex justify-content-end">
                            <!--begin::Button-->
                            
                            <!--end::Button-->
                            <!--begin::Button-->
                            <!--                                <button type="submit" id="kt_ecommerce_add_category_submit" class="btn btn-sm btn-primary">
                                                                <span class="indicator-label">View</span>
                                                                <span class="indicator-progress">Please wait...
                                                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                            </button>-->



                            <!--end::Button-->





                        </div>
                    </div>
                    <!--end::Main column-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->

    </div>

    <!--======================================================================-->



    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->

    

        <div id="summarySection">
                    <div class="d-flex justify-content-end mb-3">
            <a href="<?php echo e(route('general_ledger_summary_pdf', ['group_id' => ''])); ?>"
               id="summaryPdfBtn"
               target="_blank"
               class="btn btn-sm btn-light-primary">
                PDF Download
            </a>
        </div>
            

<table class="table table-bordered" id="summary_table">
    <thead>
        <tr>
            <th width="60">SL</th>
            <th width="80">Account ID</th>
            <th>Account</th>
            <th class="text-end">Total Debit</th>
            <th class="text-end">Total Credit</th>
            <th class="text-end">Balance</th>
        </tr>
    </thead>

    <tbody>
        <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

           

            <tr data-group="<?php echo e($row->financegroup_id); ?>">
                <td><?php echo e($key + 1); ?></td>
                <td><?php echo e($row->id); ?></td>
                <td><?php echo e($row->account_name); ?> <span class="text-success">(<?php echo e($row->account_address); ?>)</span></td>

                <td class="text-end"><?php echo e(number_format($row->total_debit, 2)); ?></td>
                <td class="text-end"><?php echo e(number_format($row->total_credit, 2)); ?></td>

                <td class="text-end">
                    <?php echo e(number_format(abs($row->balance), 2)); ?>

                    <?php echo e($row->balance >= 0 ? 'Dr' : 'Cr'); ?>

                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>

   
</table>
        </div>
            <div id="ledgerSection" style="display:none;">
            <div class="card card-flush">

                <!--begin::Card header-->
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1 ">
                            <div class="card-body p-2">
                                <div class="product fv-row fv-plugins-icon-container">
                                    <h3>Ledger Details</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5 d-none" id="PDFDownloadDiv">

                        <a href="" id="downloadPdf" name="downloadPdf" type="button"
                            class="btn btn-sm btn-light-primary" target="_blank">
                            PDF Download
                        </a>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create attendance')): ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="ledger_table">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-100px">Voucher Date</th>
                                <th class="min-w-100px">Voucher No </th>
                                <th class="min-w-100px">Voucher Type</th>
                                <th class="min-w-100px">Narration</th>
                                <th class="min-w-100px">Debit (BDT)</th>
                                <th class="min-w-100px">Credit (BDT)</th>
                                <th class="min-w-100px">Balance (BDT)</th>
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
    const allAccounts = <?php echo json_encode($accountList, 15, 512) ?>;
</script>
<script type="text/javascript">

$('#viewBtn').on('click', function() {

    let accountHead = $('#account_head').val();

    if (!accountHead) {

        $('#summarySection').show();
        $('#ledgerSection').hide();
        $('#PDFDownloadDiv').addClass('d-none');

        loadSummary();

        return;
    }

    $('#summarySection').hide();
    $('#ledgerSection').show();

    CallBack("list");
});
    var name = 'Global shoes Ltd';
    name += `\n Employee List`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',

            buttons: [{
                    extend: 'excel',
                    text: 'Excel',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'copy',
                    text: 'Copy',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'pdf',
                    text: 'PDF',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                }
            ]
        }],
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    };
    var table = $('#ledger_table').DataTable(dataTableOptions);

    function CallBack(pdfdata) {

    let url;
    var accountHead = $('#account_head').val() || 0;
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();

    url = '<?php echo e(route('general_ledger_search', ['accountHead' => ':accountHead', 'startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => ':pdf'])); ?>';

    url = url.replace(':accountHead', accountHead);
    url = url.replace(':startDate', startDate);
    url = url.replace(':endDate', endDate);
    url = url.replace(':pdf', pdfdata);

    if (pdfdata == 'list') {

        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",

            success: function(data) {

                $('#PDFDownloadDiv').removeClass('d-none');

                table.clear().draw();

                if (!data || data.length == 0) {
                    $('#jsdataerror').text('No records found');
                    return;
                }

                $('#jsdataerror').text('');

                /* ===============================
                   ALL ACCOUNT SUMMARY MODE
                =============================== */

                if (accountHead == 0 || accountHead == '') {

                    $('#ledger_table thead').html(`
                        <tr>
                            <th>Account Name</th>
                            <th>Total Debit</th>
                            <th>Total Credit</th>
                            <th>Balance</th>
                        </tr>
                    `);

                    $.each(data, function(key, d) {

                        let balanceText = '';

                        if (parseFloat(d.balance) >= 0) {
                            balanceText = formatCurrency(Math.abs(d.balance)) + ' Dr';
                        } else {
                            balanceText = formatCurrency(Math.abs(d.balance)) + ' Cr';
                        }

                        table.row.add([
                            d.account_name,
                            formatCurrency(d.total_debit),
                            formatCurrency(d.total_credit),
                            balanceText
                        ]);
                    });

                    table.draw();

                    return;
                }

                /* ===============================
                   SINGLE ACCOUNT LEDGER MODE
                =============================== */

                $('#ledger_table thead').html(`
                    <tr>
                        <th>Voucher Date</th>
                        <th>Voucher No</th>
                        <th>Voucher Type</th>
                        <th>Narration</th>
                        <th>Debit (BDT)</th>
                        <th>Credit (BDT)</th>
                        <th>Balance (BDT)</th>
                    </tr>
                `);

                let balance = 0;

                $.each(data, function(key, d) {

                    let type = '';

                    if (d.type === 'SV') {

                        if (d.balance_type === 'Dr') {
                            type = 'Sales';
                        } else if (d.balance_type === 'Cr') {
                            type = 'Received';
                        }

                    } else if (d.type === 'PV') {

                        if (d.balance_type === 'Cr') {
                            type = 'Purchase';
                        } else if (d.balance_type === 'Dr') {
                            type = 'Payment';
                        }

                    } else if (d.type === 'CR') {

                        type = 'Received';

                    } else if (d.type === 'CP') {

                        type = 'Payment';

                    } else {

                        type = d.type ?? '';
                    }

                    type =
                        `<span style="font-size:14px;font-style:italic;font-weight:bold">${type}</span><br>${d.to_acc_name ?? ''}`;

                    let debit = d.balance_type === 'Dr'
                        ? parseFloat(d.amount)
                        : 0;

                    let credit = d.balance_type === 'Cr'
                        ? parseFloat(d.amount)
                        : 0;

                    balance += (debit - credit);

                    let balanceFormat =
                        balance >= 0
                        ? formatCurrency(balance) + ' Dr'
                        : formatCurrency(Math.abs(balance)) + ' Cr';

                    let narration = d.narration ?? '';

// ✅ created_at এবং updated_at তুলনা করে সঠিক label + data দেখানো
let isEdited = d.created_at && d.updated_at && d.created_at !== d.updated_at;

if (isEdited) {
    // ✅ Edit হয়েছে — Updated By + Updated Date দেখাবে
    narration += `
        <br>
        <small style="color:#666;">
            Updated By:
            ${d.updated_by ?? d.done_by ?? ''}
            ${d.updated_at ? ' | ' + d.updated_at : ''}
        </small>
    `;
} else if (d.done_by || d.created_at) {
    // ✅ Edit হয়নি — Created By + Created Date দেখাবে
    narration += `
        <br>
        <small style="color:#666;">
            Created By:
            ${d.done_by ?? ''}
            ${d.created_at ? ' | ' + d.created_at : ''}
        </small>
    `;
}

                    table.row.add([
                        d.date,
                        d.voucher_no,
                        type,
                        narration,
                        formatCurrency(debit),
                        formatCurrency(credit),
                        balanceFormat
                    ]);
                });

                table.draw();
            }
        });

    } else if (pdfdata == 'pdfurl') {

        $('#downloadPdf').attr('href', url);

    } else {

        $('#jsdataerror').text('Please select a date');
    }
}
    CallBack("list");

    $('#viewBtn').on('click', function() {
        CallBack("list");
    });

    $('#downloadPdf').on('click', function() {
        CallBack("pdfurl");
    });


function rebuildAccounts() {
    let groupId = $('#group_id').val();
    let type    = $('#customer_type').val();

    let filtered = allAccounts.filter(acc =>
        (!groupId || acc.financegroup_id == groupId) &&
        (!type    || acc.customer_type == type)
    );

    let options = `<option value="">--Select Account Head--</option>`;
    filtered.forEach(acc => {
        options += `<option value="${acc.id}" data-group="${acc.financegroup_id}">
                        ${acc.account_name} (${acc.account_address ?? ''})
                    </option>`;
    });

    $('#account_head').html(options).val('').trigger('change.select2');
}

$('#group_id, #customer_type').on('change', function () {
    rebuildAccounts();
    loadSummary();
    updateSummaryPdfUrl();
});


$('#account_head').on('change', function () {
    if (!$(this).val()) {
        $('#summarySection').show();
        $('#ledgerSection').hide();
    }

    loadSummary();
    updateSummaryPdfUrl(); // ✅ ADD THIS
});

$(document).ready(function () {
    $('#account_head').select2();
    updateSummaryPdfUrl();
});

function loadSummary()
{
    $.ajax({
        url: "<?php echo e(url('finance/general_ledger_summary')); ?>",
        type: "GET",
        data: {
            group_id:      $('#group_id').val(),
            account_id:    $('#account_head').val(),
            customer_type: $('#customer_type').val()
        },
        success: function(data){
            let html = '';
            $.each(data, function(index, row){
                html += `
                <tr data-group="${row.financegroup_id}">
                    <td>${index + 1}</td>
                    <td>${row.id}</td>
                    <td>${row.account_name}
                        <span class="text-success">(${row.account_address ?? ''})</span></td>
                    <td class="text-end">${formatCurrency(row.total_debit)}</td>
                    <td class="text-end">${formatCurrency(row.total_credit)}</td>
                    <td class="text-end">${formatCurrency(Math.abs(row.balance))}
                        ${row.balance >= 0 ? 'Dr' : 'Cr'}</td>
                </tr>`;
            });
            $('#summary_table tbody').html(html);
        }
    });
}

function updateSummaryPdfUrl()
{
    let params = [];
    let groupId = $('#group_id').val();
    let accountId = $('#account_head').val();
    let type = $('#customer_type').val();

    if (groupId)   params.push('group_id=' + groupId);
    if (accountId) params.push('account_id=' + accountId);
    if (type)      params.push('customer_type=' + type);

    let url = "<?php echo e(route('general_ledger_summary_pdf')); ?>";
    if (params.length) url += '?' + params.join('&');

    $('#summaryPdfBtn').attr('href', url);
}
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/finance/ledger/index.blade.php ENDPATH**/ ?>