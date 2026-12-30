<x-default-layout>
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
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">
                {{ session('message') }}
            </div>
        @endif
    </div>
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Invoice Wise Sales Report</h3>
                    </div>
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-4 pt-0 pb-2">
    <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
        <div class="flex-grow-1">
            <label class="required">Customer Type</label>
            <select id="customerType" class="form-control form-control-sm" name="customer_type" data-control="select2" required>
                <option value="">Select Customer Type</option>
                @foreach ($customerTypes as $id => $type)
                    <option value="{{ $id }}">{{ $type }}</option>
                @endforeach
                <option value="supplier">Supplier</option>
            </select>
        </div>
    </div>
</div>


                        <div class="form-group col-md-3">
                            <label for="order">{{ __('Start Date') }}</label>
                            <input id="start_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="order">{{ __('End Date') }}</label>
                            <input id="end_date" type="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="end_date" />
                        </div>
                    </div>
                    <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                        <button type="submit" id="searchBtn"
                            class="btn btn-sm btn-primary px-5 mt-0 mt-md-3">{{ __('Search') }}</button>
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
                                <th class="min-w-20px">Total Amount</th>
                                <th class="min-w-20px">Discount</th>
                                <th class="min-w-20px">Net Sales</th>
                                <th class="min-w-20px">Paid</th>
                                <th class="min-w-20px">Due</th>
                                <th class="min-w-300px text-end">Action</th>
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

</x-default-layout>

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
        columnDefs: [{
            targets: -1, // Target the last column (Actions)
            className: 'text-end', // Apply the text-end class for alignment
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
            $customerSelect.append(
                `<option value="${item.id}">${item.account_name}</option>`
            );
        });

        // select2 refresh
        $customerSelect.trigger('change.select2');
    });
});

function InvoiceList(pdfdata) {
    let startDate = $('#start_date').val();
    let endDate = $('#end_date').val();
    let customerType = $('#customerType').val(); // 🔹 add customer type

    let url = '{{ route("sales_invoice_date_search", ["startDate" => ":startDate", "endDate" => ":endDate", "pdf" => ":pdf", "customerType" => ":customerType"]) }}';
    url = url.replace(':startDate', startDate)
             .replace(':endDate', endDate)
             .replace(':pdf', pdfdata)
             .replace(':customerType', customerType || 'all');

    if (pdfdata == 'list') {
        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            success: function(data) {
                table.clear().draw();
                if (data && data.length > 0) {
                    $.each(data, function(key, value) {
                        let invoiceNo = value.invoice_no;
                        let stockDate = value.stock_date;
                        let customer = value.account_name;
                        let totalAmount = value.total_amount;
                        let discountAmount = value.invoice_total_discount ? parseFloat(value.invoice_total_discount) : 0.00;
                        let invoicediscountAmount = value.invoice_total_discount ? parseFloat(value.invoice_total_discount) : 0.00;
                        let salesAmount = parseFloat(totalAmount);
                        let netSales = totalAmount - discountAmount;
                        salesAmount = salesAmount.toFixed(2);

                        let dateObj = new Date(stockDate);
                        let formattedStockDate = formatDateAMPM(dateObj);

                        let returnUrl = `{{ route('sales_invoice_return', ['invoiceNo' => '_invoiceNo_']) }}`.replace('_invoiceNo_', invoiceNo);
                        let editUrl = `{{ route('sales_invoice_edit', ['invoiceNo' => '_invoiceNo_']) }}`.replace('_invoiceNo_', invoiceNo);
                        let showUrl = `{{ route('sales_invoice_details', ['invoiceNo' => '_invoiceNo_']) }}`.replace('_invoiceNo_', invoiceNo);
                        let pdfUrl = `{{ route('sales_invoice_details_pdf', ['data' => '_invoiceNo_']) }}`.replace('_invoiceNo_', invoiceNo);

                        let buttons = `
                            <td class="text-end">
                                <a href="${returnUrl}" class="btn btn-sm btn-warning mx-1">Return</a>
                                <a href="${editUrl}" class="btn btn-sm btn-primary mx-1">Edit</a>
                                <a href="${showUrl}" class="btn btn-sm btn-info mx-1">Show</a>
                                <a href="${pdfUrl}" class="btn btn-sm btn-success mx-1" target="_blank">PDF</a>
                            </td>
                        `;

                        let rowIndex = table.rows().count() + 1;
                        let paidAmount = parseFloat(value.paid_amount || 0).toFixed(2);
                        let dueamount = salesAmount - paidAmount - discountAmount;
                        table.row.add([rowIndex, formattedStockDate, invoiceNo, customer,
                            formatCurrency(salesAmount), formatCurrency(discountAmount),
                            formatCurrency(netSales),formatCurrency(paidAmount),formatCurrency(dueamount), buttons
                        ]).draw();
                    });
                    table.buttons().enable();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    } else if (pdfdata == 'pdfurl') {
        $('#downloadPdf').attr('href', url);
    }
}

$('#searchBtn').on('click', function() { InvoiceList('list'); });
$('#downloadPdf').on('click', function() { InvoiceList('pdfurl'); });
$(document).ready(function() {
    // Page load এ আজকের date দিয়ে সব customer এর data auto load
    InvoiceList('list');
});
</script>
