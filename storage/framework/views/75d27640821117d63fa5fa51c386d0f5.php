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
                            Retail Due Collection List</h3>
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
                        <h3>Retail Due Collection List</h3>
                    </div>
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-3">
                            <label for="order"><?php echo e(__('Start Date')); ?></label>
                            <input id="start_date" type="date" value="<?php echo e(date('Y-m-d', strtotime($startDate))); ?>"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="order"><?php echo e(__('End Date')); ?></label>
                            <input id="end_date" type="date" value="<?php echo e(date('Y-m-d', strtotime($endDate))); ?>"
                                class="form-control form-control-sm form-control-solid" id=""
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
                                <th class="text-center min-w-80px">Voucher Date</th>
                                <th class="text-center min-w-80px">Voucher NO</th>
                                <th class="text-center min-w-80px">Invoice NO</th>
                                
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
                <div class="modal-body row g-3">
                <input type="hidden" name="voucher_no" id="edit_voucher_no">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" id="edit_date" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
            <label class="form-label">Payment Type</label>
            <select name="payment_type" id="edit_payment_type" data-control="select2" class="form-select form-select-sm" required>
                <option value="">Select Payment Type</option>
                <option value="Cash">Cash</option>
                <option value="Bank">Bank</option>
                <option value="mBank">Mobile Bank</option>
                <option value="DiscountAllowed">Discount Allowed</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">To Account</label>
            <select data-control="select2" name="accounts_name" id="edit_accounts_name" class="form-select form-select-sm" required></select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Group</label>
            <select data-control="select2" id="edit_received_group" class="form-select form-select-sm">
                <option value="">Select Group</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Received From</label>
            <select data-control="select2" name="received_from" id="edit_received_from" class="form-select form-select-sm" required></select>
        </div>
          <div class="col-md-3">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" id="edit_amount" class="form-control form-control-sm" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Commission Amount</label>
            <input type="number" step="0.01" name="commission_amount" id="edit_commission_amount" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label">Remarks</label>
            <input type="text" name="remarks" id="edit_remarks" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
            <label class="form-label">Cheque No</label>
            <input type="text" name="cheque_no" id="edit_cheque_no" class="form-control form-control-sm">
          </div>
          <div class="col-md-3">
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



    $(document).ready(function() {
        var accountNameListData;

        function CallBack() {
    let url = '<?php echo e(route('account_name_list')); ?>';

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function(response) {

            allAccounts = response.accountNameList;
            allGroups = response.groups;

            // fill group dropdown
            $('#receivedGroup').empty().append('<option value="">Select Group</option>');

            $.each(allGroups, function(i, g) {
                $('#receivedGroup').append(
                    `<option value="${g.id}">${g.group_name}</option>`
                );
            });

            // default load
            loadAccounts(allAccounts);
        }
    });
}

CallBack();// Call the AJAX function when the document is ready

        // on change AccountsName 
        $('#changeAccountsName').on('change', function() {

            var AccountsNameID = $(this).val();
            $('#receivedFrom').empty();

            $('#receivedFrom').append(
                '<option value="" selected>Select Received From</option>'
            );

            if (accountNameListData) {
                $.each(accountNameListData, function(index, item) {

                    if (AccountsNameID != item.id) {
                        $('#receivedFrom').append(
            `<option value="${item.id}">
                ${item.account_name}${item.account_address ? ' (' + item.account_address + ')' : ''}
            </option>`
                );
            }

        });
    } else {
        $('#jsdataerror').text('Not Found');
    }
});
    });

    // paymentType
    $('#paymentType').on('change', function() {
        var paymentType = $(this).val();
        var acListData;
        let url;
        // Show the appropriate element based on the selected option
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>";
            url = url.replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>";
            url = url.replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>";
            url = url.replace(':code', 100020002);
       } else if (paymentType === 'DiscountAllowed') {
    // Discount Allowed হলে শুধু id = 1012 এর account টাই দেখাবে
    $('#bankDetails').addClass('d-none');
    $('#mobileBankDetails').addClass('d-none');

    $('#changeAccountsName').empty();
    $('#changeAccountsName').append(
        '<option value="" selected>Select Account Name</option>');

    let discountAcc = allAccounts.find(acc => acc.id == 1012);

    if (discountAcc) {
        let address = discountAcc.account_address ? ` (${discountAcc.account_address})` : '';
        $('#changeAccountsName').append(
            `<option value="${discountAcc.id}">${discountAcc.account_name}${address}</option>`
        );
    } else {
        $('#jsdataerror').text('Discount Allowed account (id 1012) not found.');
    }

    return; // এই ক্ষেত্রে AJAX কল করার দরকার নেই
}
        // console.log(url);
        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "<?php echo e(csrf_token()); ?>"
            },
            dataType: "json",
            success: function(response) {
                acListData = response.acList;
                // console.log(acListData);
                // Populate options in changeAccountsName select
                $('#changeAccountsName').empty();

                $('#changeAccountsName').append(
                    '<option value="" selected>Select Account Name</option>');
                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $('#changeAccountsName').append(
                            `<option value="${id}">${accountName}</option>`);
                    });
                } else {
                    $('#jsdataerror').text('Account names not found or empty.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
                $('#jsdataerror').text('Error fetching account names.');
            }
        });

    })

    // get startDate and endDate
   var startDate = $('#start_date').val();
var endDate = $('#end_date').val();

    // start_date on change action
    $('#start_date').on('change', function() {
        $("#voucher_list").empty();
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);
        // Check if the start date is after the end date
        if (start_date > end_date) {
            alert('The start date cannot be after the end date.');
            $('#start_date').val(endDate);
            startDate = $('#start_date').val();
        }
        // InvoiceList Call Data
        InvoiceList(startDate, endDate, 'list');
    });

    // end_date on change action
    $('#end_date').on('change', function() {
        $("#voucher_list").empty();
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);
        // Check if the start date is after the end date
        if (start_date > end_date) {
            alert('The end date cannot be before the start date.');
            $('#end_date').val(startDate);
            endDate = $('#start_date').val();
        }
        // InvoiceList Call Data
        InvoiceList(startDate, endDate, 'list');
    });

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

    ajax: function (data, callback, settings) {
        let url = '<?php echo e(route("reatail_due_collection_list_search", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => "list"])); ?>';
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
            success: function (res) {
                callback({
                    draw: res.draw,
                    recordsTotal: res.recordsTotal,
                    recordsFiltered: res.recordsFiltered,
                    data: res.data
                });
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                callback({ draw: data.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
            }
        });
    },

    columns: [
        { data: null, render: function (data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
        { data: null, render: function (data) { return formatDate(data.voucher_date); } },
        { data: 'voucher_no' },
        { data: 'invoice_no' },
        { data: 'to_acc_name' },
        { data: 'acid_name' },
        { data: null, render: function (data) {
            return '<div style="text-align: right;">' + formatCurrency(data.amount) + '</div>';
        }},
        { data: null, render: function (data) {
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

    function InvoiceList(startDate, endDate, pdfdata) {
        let url;
        url =
            "<?php echo e(route('reatail_due_collection_list_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => ':pdf'])); ?>";
        url = url.replace(':startDate', startDate);
        url = url.replace(':endDate', endDate);
        url = url.replace(':pdf', pdfdata);
        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                dataType: "json",
                success: function(data) {
    table.clear();
    $('#voucher_list').empty();
    $('#voucher_list').append('<option selected disabled>Select Invoice</option>');

    if (data && data.length > 0) {
        $('#jsdataerror').text('');
        
        let rows = []; // ✅ সব row আগে array-তে জমা করুন

        $.each(data, function(key, value) {
            let voucherNo = value.voucher_no;
            let voucherDate = value.voucher_date;
            let to_acc_name = value.to_acc_name;
            let to_acc_name_2 = value.acid_name;
            let amount = formatCurrency(value.amount);
            
            $('#voucher_list').append(`<option value="${voucherNo}">${voucherNo}</option>`);
            
            let receivedVoucherUrl = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'receivedVoucher', 'id' => '_id_'])); ?>`
                .replace('_voucherNo_', voucherNo).replace('_id_', value.id);
            let creditVoucherUrl = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'creditVoucher', 'id' => '_id_'])); ?>`
                .replace('_voucherNo_', voucherNo);
            let receivedJournalVoucher = `<?php echo e(route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'receivedJournalVoucher', 'id' => '_id_'])); ?>`
                .replace('_voucherNo_', voucherNo);

            let view = `
                <td class="d-flex flex-row">
                    <a href="${receivedVoucherUrl}" class="btn btn-sm btn-success hover-scale m-1" target="_blank">Money Receipt</a>
                    <a href="${creditVoucherUrl}" class="btn btn-sm btn-info hover-scale m-1" target="_blank">Credit Voucher</a>
                    <a href="${receivedJournalVoucher}" class="btn btn-sm btn-primary hover-scale m-1" target="_blank">Journal Voucher</a>
                    <button type="button" class="btn btn-sm btn-warning hover-scale m-1 editVoucherBtn" data-voucher="${voucherNo}">Edit</button>
                </td>
            `;
            
            let rowIndex = key + 1;
            let amountCell = '<div style="text-align: right;">' + amount + '</div>';
            let viewCell = '<div class="d-flex flex-row" style="text-align: center;">' + view + '</div>';

            // ✅ শুধু array-তে push করুন, draw() করবেন না এখনই
            rows.push([rowIndex, voucherNo, formatDate(voucherDate), to_acc_name, to_acc_name_2, amountCell, viewCell]);
        });

        // ✅ একবারে সব row যোগ করে শেষে একবারই draw() কল করুন
        table.rows.add(rows).draw(false);

        table.buttons().enable();
    } else {
        $('#jsdataerror').text('No records found');
    }
},
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    $('#jsdataerror').text('Error occurred while fetching data');
                }
            });
        } else if (pdfdata == 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
        }
    }
    InvoiceList(startDate, endDate, 'list');

    $('#downloadPdf').on('click', function() {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();
        InvoiceList(startDate, endDate, "pdfurl");
    });

function loadAccounts(accounts) {
    $('#receivedFrom').empty();
    $('#receivedFrom').append('<option value="">Select Account Name</option>');

    $.each(accounts, function(i, item) {
        let address = item.account_address ? ` (${item.account_address})` : '';

        $('#receivedFrom').append(
            `<option value="${item.id}">
                ${item.account_name}${address}
            </option>`
        );
    });

}$('#receivedGroup').on('change', function () {

    let groupId = $(this).val();

    if (!groupId) {
        loadAccounts(allAccounts);
        return;
    }

    let filtered = allAccounts.filter(acc => acc.financegroup_id == groupId);

    loadAccounts(filtered);
});


// helper: filter & load accounts into Received From (edit modal) — like main loadAccounts()
function loadEditAccounts(accounts, selectedId) {
    $('#edit_received_from').empty();
    $('#edit_received_from').append('<option value="">Select Account Name</option>');
    $.each(accounts, function (i, item) {
        let address = item.account_address ? ` (${item.account_address})` : '';
        $('#edit_received_from').append(
            `<option value="${item.id}">${item.account_name}${address}</option>`
        );
    });
    if (selectedId) {
        $('#edit_received_from').val(selectedId);
    }
}

// helper: payment type -> account code mapping (same as create form)
function getPaymentTypeCode(paymentType) {
    if (paymentType === 'Bank') return 100020004;
    if (paymentType === 'mBank') return 100020003;
    if (paymentType === 'Cash') return 100020002;
    return null;
}

// helper: load "To Account" dropdown (edit modal) filtered by payment type — like main paymentType change
function loadEditAccountsName(paymentType, selectedId) {
    if (paymentType === 'DiscountAllowed') {
        $('#edit_accounts_name').empty();
        $('#edit_accounts_name').append('<option value="">Select Account Name</option>');

        let discountAcc = allAccounts.find(acc => acc.id == 597);

        if (discountAcc) {
            let address = discountAcc.account_address ? ` (${discountAcc.account_address})` : '';
            $('#edit_accounts_name').append(
                `<option value="${discountAcc.id}">${discountAcc.account_name}${address}</option>`
            );
        }

        if (selectedId) {
            $('#edit_accounts_name').val(selectedId);
        }
        $('#edit_accounts_name').trigger('change'); // <-- select2 UI রিফ্রেশ করার জন্য জরুরি
        return;
    }

    let code = getPaymentTypeCode(paymentType);
    if (!code) {
        $('#edit_accounts_name').empty().append('<option value="">Select Account Name</option>');
        $('#edit_accounts_name').trigger('change');
        return;
    }

    let url = "<?php echo e(route('account_list', ['code' => ':code'])); ?>".replace(':code', code);

    $.ajax({
        url: url,
        type: "GET",
        data: { "_token": "<?php echo e(csrf_token()); ?>" },
        dataType: "json",
        success: function (response) {
            let acListData = response.acList;
            $('#edit_accounts_name').empty();
            $('#edit_accounts_name').append('<option value="">Select Account Name</option>');

            if (acListData && Object.keys(acListData).length > 0) {
                $.each(acListData, function (id, accountName) {
                    $('#edit_accounts_name').append(`<option value="${id}">${accountName}</option>`);
                });
            }

            if (selectedId) {
                $('#edit_accounts_name').val(selectedId);
            }
            $('#edit_accounts_name').trigger('change'); // <-- এইটা যোগ করুন
        },
        error: function (xhr) {
            console.error('Error fetching edit account names:', xhr.responseText);
        }
    });
}

// Edit বাটন ক্লিক
$(document).on('click', '.editVoucherBtn', function () {
    let voucherNo = $(this).data('voucher');
    let editUrl = "<?php echo e(route('received_voucher_edit', ['voucher_no' => ':voucherNo'])); ?>".replace(':voucherNo', voucherNo);

    $.get(editUrl, function (data) {
        if (data.error) {
            alert(data.error);
            return;
        }

        $('#edit_voucher_no').val(data.voucher_no);
        $('#editVoucherNoLabel').text(data.voucher_no);
        $('#edit_date').val(data.date);
        $('#edit_amount').val(data.amount);
        $('#edit_commission_amount').val(data.commission_amount);
        $('#edit_cheque_no').val(data.cheque_no);
        $('#edit_cheque_date').val(data.cheque_date);

        $('#edit_main_cr_id').val(data.main_cr_id);
        $('#edit_main_dr_id').val(data.main_dr_id);
        $('#edit_commission_cr_id').val(data.commission_cr_id);
        $('#edit_commission_dr_id').val(data.commission_dr_id);

        let mappedPaymentType =
    data.payment_type === 'Bank Account' ? 'Bank' :
    (data.payment_type === 'Mobile Bank' ? 'mBank' :
    (data.payment_type === 'Expenses' ? 'DiscountAllowed' : 'Cash'));
     // fallback এখন খালি রাখা হলো, 'Cash' জোর করে বসানো হলো না

$('#edit_payment_type').val(mappedPaymentType).trigger('change.select2select');
        // ⚠️ নিচে ব্যাখ্যা দেখুন কেন সরাসরি .trigger('change') না করে এটা করছি

        // ---- Payment Type অনুযায়ী "To Account" filter করে load + selected set ----
        loadEditAccountsName(mappedPaymentType, data.accounts_name);

        // ---- Group dropdown পপুলেট ও Received From filter ----
        $('#edit_received_group').empty().append('<option value="">Select Group</option>');
        $.each(allGroups, function (i, g) {
            $('#edit_received_group').append(`<option value="${g.id}">${g.group_name}</option>`);
        });

        let receivedAcc = allAccounts.find(acc => acc.id == data.received_from);
        if (receivedAcc && receivedAcc.financegroup_id) {
            $('#edit_received_group').val(receivedAcc.financegroup_id).trigger('change.select2select');
            let filtered = allAccounts.filter(acc => acc.financegroup_id == receivedAcc.financegroup_id);
            loadEditAccounts(filtered, data.received_from);
        } else {
            $('#edit_received_group').trigger('change.select2select');
            loadEditAccounts(allAccounts, data.received_from);
        }

        $('#editVoucherModal').modal('show');
    }, 'json').fail(function (xhr) {
        console.error('Status:', xhr.status, 'Response:', xhr.responseText);
        alert('Voucher data load করা যায়নি (Status: ' + xhr.status + ')');
    });
});

// Edit Modal-এ Payment Type পরিবর্তন হলে To Account রিফ্রেশ হবে
$(document).on('change', '#edit_payment_type', function () {
    let paymentType = $(this).val();
    loadEditAccountsName(paymentType, null);
});

// Edit Modal-এ Group পরিবর্তন হলে Received From রিফ্রেশ হবে
$(document).on('change', '#edit_received_group', function () {
    let groupId = $(this).val();
    if (!groupId) {
        loadEditAccounts(allAccounts, null);
        return;
    }
    let filtered = allAccounts.filter(acc => acc.financegroup_id == groupId);
    loadEditAccounts(filtered, null);
});
$('#editVoucherForm').on('submit', function (e) {
    e.preventDefault();
    let voucherNo = $('#edit_voucher_no').val();
    let updateUrl = "<?php echo e(route('received_voucher_update', ['voucher_no' => ':voucherNo'])); ?>".replace(':voucherNo', voucherNo);

    $.ajax({
        url: updateUrl,
        type: 'POST',
        data: $(this).serialize(),
        success: function () {

    $('#editVoucherModal').modal('hide');
    InvoiceList(startDate, endDate, 'list');

    Swal.fire({
        icon: 'success',
        title: 'Updated Successfully!',
        text: 'Voucher Updated Successfully!',
        confirmButtonColor: '#198754',
        confirmButtonText: 'OK'
    });

},
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Update failed (Status: ' + xhr.status + ')');
        }
    });
});




$(document).ready(function () {
    $('#edit_payment_type').select2({
        dropdownParent: $('#editVoucherModal'),
        width: '100%'
    });
    $('#edit_accounts_name').select2({
        dropdownParent: $('#editVoucherModal'),
        width: '100%'
    });
    $('#edit_received_group').select2({
        dropdownParent: $('#editVoucherModal'),
        width: '100%'
    });
    $('#edit_received_from').select2({
        dropdownParent: $('#editVoucherModal'),
        width: '100%'
    });

    
});

$('#start_date').on('change', function () {
    startDate = $('#start_date').val();
    endDate = $('#end_date').val();

    const start_date = new Date(startDate);
    const end_date = new Date(endDate);
    if (start_date > end_date) {
        alert('The start date cannot be after the end date.');
        $('#start_date').val(endDate);
        startDate = $('#start_date').val();
    }
    table.ajax.reload();
});

$('#end_date').on('change', function () {
    startDate = $('#start_date').val();
    endDate = $('#end_date').val();

    const start_date = new Date(startDate);
    const end_date = new Date(endDate);
    if (start_date > end_date) {
        alert('The end date cannot be before the start date.');
        $('#end_date').val(startDate);
        endDate = $('#start_date').val();
    }
    table.ajax.reload();
});
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/retail_due_collection_list.blade.php ENDPATH**/ ?>