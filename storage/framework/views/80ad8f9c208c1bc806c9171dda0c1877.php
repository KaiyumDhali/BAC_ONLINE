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
<style>
.nav-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 5px;
    transition: 0.3s;
    text-decoration: none;
}

.nav-option h4 {
    margin: 0;
    font-size: 15px;
}

.nav-option:hover {
    background: #f1f5f9;
}

.nav-option.active {
    background: #155F96;
}

.nav-option.active h4 {
    color: #fff;
}

.nav-option.active img {
    filter: brightness(0) invert(1);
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
    <!--begin::Content-->
   <div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container">

        <div class="card shadow-sm">

            <!-- Header -->
            <div class="card-header border-0 pt-5 pb-2">
                <h3 class="fw-bold text-dark mb-0">Invoice Wise Replacement Report</h3>
            </div>

            <!-- Filter Section -->
            <div class="card-body pt-3 pb-2">
                <div class="row g-3 align-items-end">

                    <!-- Customer Type -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Customer Type</label>
                        <select id="customerType" class="form-select form-select-sm" data-control="select2">
                            <option value="">All</option>
                            <?php $__currentLoopData = $customerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($id); ?>"><?php echo e($type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <option value="supplier">Supplier</option>
                        </select>
                    </div>

                    <!-- Customer -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Customer</label>
                        <select id="changeCustomer" class="form-select form-select-sm" data-control="select2">
                            <option value="">All</option>
                            <?php $__currentLoopData = $customerAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customerAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($customerAccount->id); ?>">
                                    <?php echo e($customerAccount->account_name); ?> (<?php echo e($customerAccount->account_address); ?> )
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" id="start_date" value="<?php echo e(date('Y-m-d')); ?>"
                            class="form-control form-control-sm">
                    </div>

                    <!-- End Date -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" id="end_date" value="<?php echo e(date('Y-m-d')); ?>"
                            class="form-control form-control-sm">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-2 d-flex gap-2">
                        <button type="button" id="searchBtn" class="btn btn-sm btn-primary w-100">
                            Search
                        </button>
                        <a href="#" id="downloadPdf" target="_blank"
                            class="btn btn-sm btn-light-primary w-100">
                            PDF
                        </a>
                    </div>

                </div>
            </div>

            <!-- Table -->
            <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="invoice_wise_sales_report">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
    <th class="min-w-20px text-center">
        <input type="checkbox" id="selectAllCheckbox">
    </th>
    <th class="min-w-20px">SL</th>
    <th class="min-w-50px">Replacement Date</th>
    <th class="min-w-50px">Invoice</th>
    <th class="min-w-50px">Customer Name</th>
    <th class="min-w-20px">Total Amount</th>
    <th class="min-w-20px">Discount</th>
    <th class="min-w-20px">Net Replace</th>
    <th class="min-w-20px">Paid</th>
    <th class="min-w-20px">Due</th>
    <th>Prev Balance</th>
    <th>After Balance</th>
    <th class="min-w-20px">status</th>
    <th class="min-w-300px text-center">Action</th>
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

        </div>

    </div>
</div>
    <!--end::Content-->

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
  var name = 'Perfume PLC';
name += `\n Invoice Wise Sales Report`;
var reportTittle = name;
var statusFilter = 'all';

var dataTableOptions = {
    dom: '<"top d-flex align-items-center justify-content-between"<"leftPart"B><"middlePart"f><"rightPart statusButtons">>rt<"bottom"lip>',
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
    columnDefs: [{ targets: -1, className: 'text-end' }],

    serverSide: true,
    processing: true,
    paging: true,
    ordering: false,
    searching: true,
    responsive: false,
    lengthMenu: [10, 25, 50, 100],
    pageLength: 25,

    ajax: function (data, callback, settings) {
        let startDate    = $('#start_date').val();
        let endDate      = $('#end_date').val();
        let customerType = $('#customerType').val() || 'all';
        let customerId   = $('#changeCustomer').val() || 'all';

        let url = '<?php echo e(route("sales_invoice_date_search1", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => "list", "customerType" => ":customerType", "customerId" => ":customerId", "status" => ":status"])); ?>';
        url = url.replace(':startDate', startDate)
                 .replace(':endDate', endDate)
                 .replace(':customerType', customerType)
                 .replace(':customerId', customerId)
                 .replace(':status', statusFilter);

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                draw:   data.draw,
                start:  data.start,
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
      { data: null, orderable: false, render: function (data) {
        let checked = selectedInvoices.has(data.invoice_no) ? 'checked' : '';
        return `<input type="checkbox" class="row-checkbox" value="${data.invoice_no}" ${checked}>`;
    }},
        { data: null, render: function (data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
        { data: null, render: function (data) { return formatDateAMPM(new Date(data.stock_date)); } },
        { data: 'invoice_no' },
        { data: 'account_name' },
        { data: null, render: function (data) { return formatCurrency(parseFloat(data.total_amount || 0).toFixed(2)); } },
        { data: null, render: function (data) { return formatCurrency(parseFloat(data.invoice_total_discount || 0).toFixed(2)); } },
        { data: null, render: function (data) {
            let net = (parseFloat(data.total_amount || 0) - parseFloat(data.invoice_total_discount || 0)).toFixed(2);
            return formatCurrency(net);
        }},
        { data: null, render: function (data) { return formatCurrency(parseFloat(data.paid_amount || 0).toFixed(2)); } },
        { data: null, render: function (data) {
            let due = (
                parseFloat(data.total_amount || 0)
                - parseFloat(data.paid_amount || 0)
                - parseFloat(data.invoice_total_discount || 0)
            ).toFixed(2);
            return formatCurrency(due);
        }},
        { data: null, render: function (data) { return formatCurrency(data.previous_balance || 0); } },
        { data: null, render: function (data) { return formatCurrency(data.after_paid_balance || 0); } },
        { data: null, render: function (data) {
            if (data.status == 11) return '<span class="badge badge-warning">Pending</span>';
            if (data.status == 1)  return '<span class="badge badge-success">Approved</span>';
            return '<span class="badge badge-secondary">Unknown</span>';
        }},
        { data: null, render: function (data) {
            let invoiceNo = data.invoice_no;
            let editUrl     = `<?php echo e(route('replace.edit', ':invoice')); ?>`.replace(':invoice', invoiceNo);
            let approvalUrl = `<?php echo e(route('replace.approval', ':invoice')); ?>`.replace(':invoice', invoiceNo);
            let showUrl     = `<?php echo e(route('sales_invoice_details1', ['invoiceNo' => '_invoiceNo_'])); ?>`.replace('_invoiceNo_', invoiceNo);

            return `
                <a href="${approvalUrl}" class="btn btn-sm btn-success mx-1">Approval</a>
                <a href="${editUrl}" class="btn btn-sm btn-primary mx-1">Edit</a>
                <a href="${showUrl}" class="btn btn-sm btn-info mx-1">Show</a>
                <button type="button" class="btn btn-sm btn-danger btn-print-invoice" data-invoice="${invoiceNo}">Print</button>
            `;
        }}
    ],
   drawCallback: function () {
        let allChecked = $('.row-checkbox').length > 0 &&
            $('.row-checkbox:not(:checked)').length === 0;
        $('#selectAllCheckbox').prop('checked', allChecked);
        updateSelectedCount();
    },
    language: {
        lengthMenu: 'Show _MENU_ entries',
        search: 'Search:',
        paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
    }
};


var selectedInvoices = new Set();

function updateSelectedCount() {
    $('#selectedCount').text(selectedInvoices.size);
}
var table = $('#invoice_wise_sales_report').DataTable(dataTableOptions);

$('#customerType').on('change', function () {
    let type = $(this).val();
    let $customerSelect = $('#changeCustomer');
    $customerSelect.empty().append('<option value="">Select Customer</option>');

    let url = '/filter-customers-by-type/' + (type ? type : 'all');

    $.get(url, function (res) {
        if (!res || res.length === 0) {
            $customerSelect.append('<option value="">No data found</option>');
            return;
        }
        $.each(res, function (i, item) {
            $customerSelect.append(`<option value="${item.id}">${item.account_name}</option>`);
        });
        $customerSelect.trigger('change.select2');
    });
});

$('#searchBtn').on('click', function () {
    table.ajax.reload();
});

$('#downloadPdf').on('click', function () {
    let startDate    = $('#start_date').val();
    let endDate      = $('#end_date').val();
    let customerType = $('#customerType').val() || 'all';
    let customerId   = $('#changeCustomer').val() || 'all';

    let url = '<?php echo e(route("sales_invoice_date_search1", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => "pdfurl", "customerType" => ":customerType", "customerId" => ":customerId", "status" => ":status"])); ?>';
    url = url.replace(':startDate', startDate)
             .replace(':endDate', endDate)
             .replace(':customerType', customerType)
             .replace(':customerId', customerId)
             .replace(':status', statusFilter);

    $(this).attr('href', url);
});

$(document).ready(function () {
    $('.statusButtons').html(`
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-warning" id="filterPending">Pending</button>
            <button type="button" class="btn btn-sm btn-success" id="filterApproved">Approved</button>
            <button type="button" class="btn btn-sm btn-secondary" id="filterAll">All</button>
            <button type="button" class="btn btn-sm btn-primary" id="approveSelectedBtn">
                Approve Selected (<span id="selectedCount">0</span>)
            </button>
        </div>
    `);
});

$(document).on('click', '#filterPending', function () { statusFilter = 11; table.ajax.reload(); });
$(document).on('click', '#filterApproved', function () { statusFilter = 1; table.ajax.reload(); });
$(document).on('click', '#filterAll', function () { statusFilter = 'all'; table.ajax.reload(); });

$(document).on('click', '.btn-print-invoice', function () {
    let invoiceNo = $(this).data('invoice');
    let url = '<?php echo e(route("sales.print1", ["invoice" => ":invoiceNo"])); ?>'.replace(':invoiceNo', invoiceNo);

    let iframe = document.createElement('iframe');
    iframe.style.position = "fixed";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "0";
    iframe.src = url;
    document.body.appendChild(iframe);

    iframe.onload = function () {
        setTimeout(function () {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };
});

// Individual row checkbox
$(document).on('change', '.row-checkbox', function () {
    let invoiceNo = $(this).val();
    if ($(this).is(':checked')) {
        selectedInvoices.add(invoiceNo);
    } else {
        selectedInvoices.delete(invoiceNo);
        $('#selectAllCheckbox').prop('checked', false);
    }
    updateSelectedCount();
});

// Select all (current page rows)
$(document).on('change', '#selectAllCheckbox', function () {
    let isChecked = $(this).is(':checked');
    $('.row-checkbox').each(function () {
        let invoiceNo = $(this).val();
        $(this).prop('checked', isChecked);
        if (isChecked) {
            selectedInvoices.add(invoiceNo);
        } else {
            selectedInvoices.delete(invoiceNo);
        }
    });
    updateSelectedCount();
});

// Approve Selected
$(document).on('click', '#approveSelectedBtn', function () {
    if (selectedInvoices.size === 0) {
        alert('অন্তত একটি invoice সিলেক্ট করুন।');
        return;
    }
    if (!confirm(selectedInvoices.size + ' টি invoice approve করতে চান?')) return;
    $.ajax({
        url: '<?php echo e(route("replace.bulk.approve")); ?>',
        type: 'POST',
        data: {
            _token: '<?php echo e(csrf_token()); ?>',
            invoice_nos: Array.from(selectedInvoices)
        },
        success: function (res) {
            alert(res.message);
            selectedInvoices.clear();
            updateSelectedCount();
            table.ajax.reload();
        },
        error: function (xhr) {
            alert('Something went wrong. Console check করুন।');
            console.log(xhr.responseText);
        }
    });
});
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/replace_report_invoice_wise.blade.php ENDPATH**/ ?>