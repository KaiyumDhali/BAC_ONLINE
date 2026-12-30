<?php
    use Carbon\Carbon;
?>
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
    <!--======================================================================-->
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
                        <div class="d-flex align-items-center position-relative my-1 ">
                            <div class="card-body p-2">
                                <div class="product fv-row fv-plugins-icon-container">
                                    <h3>Total Customer Receivable List Report</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                     
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5 d-none" id="PDFDownloadDiv">
                        <a href="" id="downloadPdf" name="downloadPdf" type="button"
                            class="btn btn-sm btn-light-primary" target="_blank">
                            PDF Download
                        </a>
                    </div>
                </div>
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <div class="col-md-12">
                    <div class="row">

                    <div class="form-group col-md-2 pt-0 pb-2">
                                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <label class="required">Customer Type</label>
                                                    <select id="customerType" class="form-control form-control-sm"
                                                        name="customer_type" data-control="select2" required>
                                                        <option value="">Select Customer Type</option>
                                                        <?php $__currentLoopData = $customerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($id); ?>"><?php echo e($type); ?></option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="supplier">Supplier</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>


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
                                                                <?php echo e($customerAccount->account_name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                                <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-5"
                                                    data-bs-toggle="modal" data-bs-target="#add_customer_modal">
                                                    Add
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                            <label>From Date</label>
                           <input type="date" name="from_date" class="form-select form-select-sm">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                           <input type="date" name="to_date" class="form-select form-select-sm">
                        </div>
                        <div class="col-md-2 d-flex align-items-end ms-auto">
                        <div class="align-items-end ms-auto">
                          <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-search"></i>Search</button>
                        </div>
  
                    </div>
                                        </div>
                                        </div>
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="customer_receivable_list">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-10px">SL</th>
                                <th class="min-w-100px">Account Name</th>
                                <th class="min-w-100px">Mobile Number</th>
                                <th class="min-w-100px text-end">Amount (BDT)</th>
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

    // ==============================
    // Report Title
    // ==============================
    var name = 'Perfume PLC.';
    name += `\n Customer Receivable List`;
    var reportTittle = name;

    // ==============================
    // DataTable Setup
    // ==============================
    var table = $('#customer_receivable_list').DataTable({
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',
            buttons: [
                { extend: 'excel', text: 'Excel', title: reportTittle },
                { extend: 'copy', text: 'Copy', title: reportTittle },
                { extend: 'csv', text: 'CSV', title: reportTittle },
                { extend: 'print', text: 'Print', title: reportTittle }
            ]
        }],
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25
    });

    // ==============================
    // Currency Formatter
    // ==============================
    function formatCurrency(amount) {
        return parseFloat(amount).toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    // ==============================
    // Main Ajax Function
    // ==============================
    function CallBack(pdfdata) {

        let url = '<?php echo e(route('total_customer_receivable_list_search', ['pdf' => ':pdf'])); ?>';
        url = url.replace(':pdf', pdfdata);

        let customerId = $('#changeCustomer').val();
        let fromDate   = $('input[name="from_date"]').val();
        let toDate     = $('input[name="to_date"]').val();

        if (pdfdata === 'list') {

            $.ajax({
                url: url,
                type: "GET",
                data: {
                    customer_id: customerId,
                    from_date: fromDate,
                    to_date: toDate
                },
                dataType: "json",
                success: function (data) {

                    table.clear().draw();
                    $('#PDFDownloadDiv').removeClass('d-none');

                    if (data.length > 0) {

                        let id = 1;
                        let grandTotal = 0;

                        $.each(data, function (key, d) {

                            let amount = parseFloat(d.due) || 0;
                            grandTotal += amount;

                            table.row.add([
                                id,
                                d.account_name,
                                d.account_mobile ?? '',
                                `<div class="text-end">${formatCurrency(amount)}</div>`
                            ]);

                            id++;
                        });

                        // 🔥 Grand Total Row
                        table.row.add([
                            '',
                            '',
                            '<div class="text-end"><strong>Grand Total</strong></div>',
                            
                            `<div class="text-end"><strong>${formatCurrency(grandTotal)}</strong></div>`
                        ]);

                        table.draw();

                    } else {
                        table.draw();
                    }
                }
            });

        } else if (pdfdata === 'pdfurl') {

            url += `?customer_id=${customerId}&from_date=${fromDate}&to_date=${toDate}`;
            $('#downloadPdf').attr('href', url);
        }
    }

    // ==============================
    // Auto Load on Page Load
    // ==============================
    $(document).ready(function () {
        CallBack("list");
    });

    // ==============================
    // Filter Change Events
    // ==============================
    $('#customerType, #changeCustomer, input[name="from_date"], input[name="to_date"]')
        .on('change', function () {
            CallBack("list");
        });

    // ==============================
    // PDF Download Click
    // ==============================
    $('#downloadPdf').on('click', function () {
        CallBack("pdfurl");
    });

    // ==============================
    // Customer Type → Dynamic Load
    // ==============================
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
                $customerSelect.append(
                    `<option value="${item.id}">${item.account_name}</option>`
                );
            });

            $customerSelect.trigger('change.select2');
        });
    });

</script>

<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/finance/ledger/total_customer_receivable_list.blade.php ENDPATH**/ ?>