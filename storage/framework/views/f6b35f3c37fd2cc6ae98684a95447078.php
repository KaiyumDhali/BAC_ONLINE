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
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card-title">
                        <h3>Invoice Wise Sales Report</h3>
                    </div>
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-1">
                        <div class="form-group col-md-2 pt-0 pb-2">
                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <label class="required">Customer Type</label>
                                    <select id="customerType" class="form-control form-control-sm" name="customer_type" data-control="select2" required>
                                        <option value="">Select Customer Type</option>
                                        <?php $__currentLoopData = $customerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($id); ?>"><?php echo e($type); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <option value="supplier">Supplier</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-4 pt-0 pb-2">
                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <label class="required"><?php echo e(__('Select Customer')); ?></label>
                                                    <select id="changeCustomer" class="form-control form-control-sm"
                                                        name="customer_id" data-control="select2"
                                                        data-placeholder="Select Customer" required>
                                                        <option></option>
                                                        <?php $__currentLoopData = $customerAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customerAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($customerAccount->id); ?>">
                                                                <?php echo e($customerAccount->account_name); ?>  (<?php echo e($customerAccount->account_address); ?>)
                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                </div>
                            </div>
                        </div>

                        

                        <div class="form-group col-md-3">
                            <label for="order"><?php echo e(__('Start Date')); ?></label>
                            <input id="start_date" type="date" value="<?php echo e(date('Y-m-d')); ?>"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="order"><?php echo e(__('End Date')); ?></label>
                            <input id="end_date" type="date" value="<?php echo e(date('Y-m-d')); ?>"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="end_date" />
                        </div>
                    </div>
                    <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                        <button type="submit" id="searchBtn"
                            class="btn btn-sm btn-primary px-5 mt-0 mt-md-3"><?php echo e(__('Search')); ?></button>
                    </div>
                    <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                        <a href="" id="downloadPdf" name="downloadPdf" type="button"
                            class="btn btn-sm btn-light-primary mt-0 mt-md-3" target="_blank">
                            PDF Download
                        </a>
                    </div>
                </div>

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="invoice_wise_sales_report">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-20px">SL</th>
                                <th class="min-w-50px">Sales Date</th>
                                <th class="min-w-50px">Invoice</th>
                                <th class="min-w-50px">Customer Name</th>
                                <th>Customer Type</th>
                                <th class="min-w-20px">Total Amount</th>
                                <th class="min-w-20px">Discount</th>
                                <th class="min-w-20px">Net Sales</th>
                                <th class="min-w-20px">Paid</th>
                                <th class="min-w-20px">Due</th>
                                <th class="min-w-300px text-center">Action</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="fw-semibold text-gray-700">

                        </tbody>
                        <!--end::Table body-->
                        <tfoot>
    <tr>
        <th colspan="5" class="text-end">Total</th>
        <th id="totalAmount">0</th>
        <th id="totalDiscount">0</th>
        <th id="totalNetSales">0</th>
        <th id="totalPaid">0</th>
        <th id="totalDue">0</th>
        <th></th>
    </tr>
</tfoot>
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
    columnDefs: [{ targets: -1, className: 'text-end' }],

    // ---- 🔹 Server-side pagination চালু ----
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

        let url = '<?php echo e(route("sales_invoice_date_search", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => "list", "customerType" => ":customerType", "customerId" => ":customerId"])); ?>';
        url = url.replace(':startDate', startDate)
                 .replace(':endDate', endDate)
                 .replace(':customerType', customerType)
                 .replace(':customerId', customerId);

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                draw:   data.draw,
                start:  data.start,
                length: data.length,
                search: data.search   // { value: "...", regex: false }
            },
            success: function (res) {
                // ---- footer totals পুরো ফিল্টার করা রেঞ্জ থেকে (page না) ----
                $('#totalAmount').text(res.footer_totals.total_amount);
                $('#totalDiscount').text(res.footer_totals.total_discount);
                $('#totalNetSales').text(res.footer_totals.total_net);
                $('#totalPaid').text(res.footer_totals.total_paid);
                $('#totalDue').text(res.footer_totals.total_due);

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

    // ---- প্রতিটা row কেমন দেখাবে সেটা এখানে বলে দিচ্ছি ----
    columns: [
        { data: null, render: function (data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; } },
        { data: null, render: function (data) {
            let d = new Date(data.stock_date);
            return d.toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' });
        }},
        { data: 'invoice_no' },
        { data: 'account_name' },
        { data: null, render: function (data) { return data.customer_type_name ?? 'Supplier'; } },
        { data: null, render: function (data) {
            let amt = parseFloat(data.total_amount || 0).toFixed(2);
            return `<span class="t-amount">${amt}</span>`;
        }},
        { data: null, render: function (data) {
            let disc = parseFloat(data.invoice_total_discount || 0).toFixed(2);
            return `<span class="t-discount">${disc}</span>`;
        }},
        { data: null, render: function (data) {
            let net = (parseFloat(data.total_amount || 0) - parseFloat(data.invoice_total_discount || 0)).toFixed(2);
            return `<span class="t-net">${net}</span>`;
        }},
        { data: null, render: function (data) {
            let paid = parseFloat(data.paid_amount || 0).toFixed(2);
            return `<span class="t-paid">${paid}</span>`;
        }},
        { data: null, render: function (data) {
            let due = (
                parseFloat(data.total_amount || 0)
                - parseFloat(data.paid_amount || 0)
                - parseFloat(data.invoice_total_discount || 0)
            ).toFixed(2);
            return `<span class="t-due">${due}</span>`;
        }},
        { data: null, render: function (data) {
            let invoiceNo = data.invoice_no;
            let returnUrl = `<?php echo e(route('sales_invoice_return', ['invoiceNo' => '_invoiceNo_'])); ?>`.replace('_invoiceNo_', invoiceNo);
            let editUrl   = `<?php echo e(route('sales_invoice_edit', ['invoiceNo' => '_invoiceNo_'])); ?>`.replace('_invoiceNo_', invoiceNo);
            let showUrl   = `<?php echo e(route('sales_invoice_details', ['invoiceNo' => '_invoiceNo_'])); ?>`.replace('_invoiceNo_', invoiceNo);
            let pdfUrl    = `<?php echo e(route('sales_invoice_details_pdf', ['data' => '_invoiceNo_'])); ?>`.replace('_invoiceNo_', invoiceNo);

            return `
                <a href="${returnUrl}" class="btn btn-sm btn-warning mx-1">Return</a>
                <a href="${editUrl}" class="btn btn-sm btn-primary mx-1">Edit</a>
                <a href="${showUrl}" class="btn btn-sm btn-info mx-1">Show</a>
                <a href="${pdfUrl}" class="btn btn-sm btn-success mx-1" target="_blank">PDF</a>
                <button type="button" class="btn btn-sm btn-danger btn-print-invoice" data-invoice="${invoiceNo}">Print</button>
            `;
        }}
    ],

    language: {
        lengthMenu: 'Show _MENU_ entries',
        search: 'Search:',
        paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
    }
};

var table = $('#invoice_wise_sales_report').DataTable(dataTableOptions);

$('#customerType').on('change', function () {
    let type = $(this).val();
    let $customerSelect = $('#changeCustomer');
    $customerSelect.empty().append('<option value="">Select Customer</option>');

    if (!type) return;

    $.get('/filter-customers-by-type/' + type, function (res) {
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
    table.ajax.reload();  // 🔹 পুরনো InvoiceList('list') এর বদলে শুধু reload
});

$('#downloadPdf').on('click', function () {
    let startDate    = $('#start_date').val();
    let endDate      = $('#end_date').val();
    let customerType = $('#customerType').val() || 'all';
    let customerId   = $('#changeCustomer').val() || 'all';

    let url = '<?php echo e(route("sales_invoice_date_search", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => "pdfurl", "customerType" => ":customerType", "customerId" => ":customerId"])); ?>';
    url = url.replace(':startDate', startDate)
             .replace(':endDate', endDate)
             .replace(':customerType', customerType)
             .replace(':customerId', customerId);

    $(this).attr('href', url);
});

$(document).on('click', '.btn-print-invoice', function () {
    let invoiceNo = $(this).data('invoice');
    let url = '<?php echo e(route("sales.print", ["invoice" => ":invoiceNo"])); ?>'.replace(':invoiceNo', invoiceNo);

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
function calculateTotals() {
    let totalAmount = 0;
    let totalDiscount = 0;
    let totalNet = 0;
    let totalPaid = 0;
    let totalDue = 0;

    $('#invoice_wise_sales_report tbody tr').each(function () {

        totalAmount   += parseFloat($(this).find('td:eq(5)').text()) || 0;
        totalDiscount += parseFloat($(this).find('td:eq(6)').text()) || 0;
        totalNet      += parseFloat($(this).find('td:eq(7)').text()) || 0;
        totalPaid     += parseFloat($(this).find('td:eq(8)').text()) || 0;
        totalDue      += parseFloat($(this).find('td:eq(9)').text()) || 0;
    });

    $('#totalAmount').text(totalAmount.toFixed(2));
    $('#totalDiscount').text(totalDiscount.toFixed(2));
    $('#totalNetSales').text(totalNet.toFixed(2));
    $('#totalPaid').text(totalPaid.toFixed(2));
    $('#totalDue').text(totalDue.toFixed(2));
}
</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/sales_report_invoice_wise.blade.php ENDPATH**/ ?>