<x-default-layout>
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
                <div class="card-header align-items-center py-2 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Finish Goods Stock Report</h3>
                    </div>
                </div>
                <!--begin::Card body-->
                <div class="card-body">
                    <div class="row d-flex">
                        <div class="col-md-2 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                <label for="order">{{ __('Start Date') }}</label>
                                <input id="start_date" type="date" value="{{ date('Y-m-d', strtotime($startDate)) }}"
                                    class="form-control form-control-sm form-control-solid" name="start_date" />
                            </div>
                        </div>
                        <div class="col-md-2 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container">
                                <label for="order">{{ __('End Date') }}</label>
                                <input id="end_date" type="date" value="{{ date('Y-m-d', strtotime($endDate)) }}"
                                    class="form-control form-control-sm form-control-solid" id=""
                                    name="end_date" />
                            </div>
                        </div>
                        <div class="col-md-2 py-2">
                            <div class="form-groupmy-3">
                                <label>{{ __('Select Warehouse') }}</label>
                                <select id="warehouseId" class="form-select form-select-sm" name="warehouse_id"
                                    data-control="select2" data-hide-search="false">
                                    <option selected value="0">ALL Warehouse</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 py-2">
                            <div class="form-groupmy-3">
                                <label>{{ __('Select Product') }}</label>
                                <select id="productId" class="form-select form-select-sm" name="product_id"
                                    data-control="select2" data-hide-search="false">
                                    <option selected value="0">ALL Product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        <div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Category') }}</label>
        <select id="categoryId" class="form-select form-select-sm" name="category_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Sub Category') }}</label>
        <select id="subCategoryId" class="form-select form-select-sm" name="sub_category_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Sub Category</option>
            @foreach ($subCategories as $subCategory)
                <option value="{{ $subCategory->id }}">
                    {{ $subCategory->sub_category_name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('Select Brand') }}</label>
        <select id="brandId" class="form-select form-select-sm" name="brand_id"
            data-control="select2" data-hide-search="false">
            <option selected value="0">ALL Brand</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}">
                    {{ $brand->brand_name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('BAL QTY (Min)') }}</label>
        <input type="number" id="balQtyMin" class="form-control form-control-sm"
            placeholder="Min" step="any">
    </div>
</div>
<div class="col-md-2 py-2">
    <div class="form-groupmy-3">
        <label>{{ __('BAL QTY (Max)') }}</label>
        <input type="number" id="balQtyMax" class="form-control form-control-sm"
            placeholder="Max" step="any">
    </div>
</div>

                        <div class="col-md-1 py-2">
                            <div class="fv-row mb-0 fv-plugins-icon-container pt-0 pt-md-3">
                                <button type="submit" id="searchBtn"
                                    class="btn btn-sm btn-primary px-5 mt-0 mt-md-3">{{ __('Search') }}</button>
                            </div>
                        </div>
                        <div class="col-md-2 ms-auto py-2">
                            <div class="d-flex flex-row-reverse pt-0 pt-md-5">
                                <a href="" id="downloadPdf" name="downloadPdf" type="button"
                                    class="btn btn-sm btn-light-primary mt-0 mt-md-3" target="_blank">
                                    PDF Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="finish_good_wise_sales_report">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="min-w-50px text-center">SL</th>
                                <th class="min-w-50px text-center">P.ID</th>
                                <th class="min-w-50px text-center">Warehouse</th>
                                <th class="min-w-100px text-center">Product Name</th>
                                <th class="min-w-50px text-center">Unit</th>
                                <th class="min-w-50px text-center">Previous Qty</th>
                                <th class="min-w-100px text-center">In Qty</th>
                                <th class="min-w-100px text-center">Total Qty</th>
                                <th class="min-w-100px text-center">Out Qty</th>
                                <th class="min-w-100px text-center">BAL QTY</th>
                                <th class="min-w-100px text-center">Production Cost</th>
                                <th class="min-w-100px text-center">Total Balance Value</th>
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
    name += `\n Finish Good Wise Sales Report`;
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
    var table = $('#finish_good_wise_sales_report').DataTable(dataTableOptions);


    // BAL QTY column index (0-based): SL=0, P.ID=1, Warehouse=2, Product=3, Unit=4,
// PreQty=5, InQty=6, TotQty=7, OutQty=8, BAL QTY=9, ProdCost=10, TotalBalanceValue=11
const BAL_QTY_COL_INDEX = 9;

$.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
    // শুধু আমাদের নির্দিষ্ট টেবিলেই এই filter কাজ করবে
    if (settings.nTable.id !== 'finish_good_wise_sales_report') {
        return true;
    }

    var min = parseFloat($('#balQtyMin').val());
    var max = parseFloat($('#balQtyMax').val());

    // cell এ HTML (<div>...) থাকে, তাই text বের করে কমা রিমুভ করে number বানাচ্ছি
    var rawCell = data[BAL_QTY_COL_INDEX] || '0';
    var cellValue = parseFloat(
        $('<div>').html(rawCell).text().replace(/,/g, '').trim()
    ) || 0;

    if (!isNaN(min) && cellValue < min) {
        return false;
    }
    if (!isNaN(max) && cellValue > max) {
        return false;
    }
    return true;
});

// টাইপ করার সাথে সাথেই instant filter
$('#balQtyMin, #balQtyMax').on('keyup change', function() {
    table.draw();
});

    function CallBack(pdfdata) {
    let url;
    var startDate = $('#start_date').val();
    var endDate = $('#end_date').val();
    var warehouseId = $('#warehouseId').val() || 0;
    var productId = $('#productId').val() || 0;
    var categoryId = $('#categoryId').val() || 0;
    var subCategoryId = $('#subCategoryId').val() || 0;
    var brandId = $('#brandId').val() || 0;
    var sl = 1;
    url =
        '{{ route('finish_good_wise_stock_search', [
            'startDate' => ':startDate',
            'endDate' => ':endDate',
            'warehouseId' => ':warehouseId',
            'productId' => ':productId',
            'categoryId' => ':categoryId',
            'subCategoryId' => ':subCategoryId',
            'brandId' => ':brandId',
            'pdf' => ':pdf'
        ]) }}';

    url = url.replace(':startDate', startDate);
    url = url.replace(':endDate', endDate);
    url = url.replace(':pdf', pdfdata);
    url = url.replace(':warehouseId', warehouseId);
    url = url.replace(':productId', productId);
    url = url.replace(':categoryId', categoryId);
    url = url.replace(':subCategoryId', subCategoryId);
    url = url.replace(':brandId', brandId);
    console.log(url);

        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    console.log('data:', data);
                    table.clear().draw();
                    if (data.length > 0) {

                        console.log(data);

                        $('#jsdataerror').text('');
                        $.each(data, function(key, value) {
                            let d = data[key];
                            let balance = d.TotQty;

                            let purchasePrice = d.purchase_price || 0;
                            let balanceValue = balance * purchasePrice;

                            let PreQtyCell = '<div style="text-align: right;">' + formatCurrency(d
                                .PreQty) + '</div>';
                            let InQtyCell = '<div style="text-align: right;">' + formatCurrency(d
                                .InQty) + '</div>';
                            let TotQtyCell = '<div style="text-align: right;">' + formatCurrency(d
                                .TotQty) + '</div>';
                            let OutQtyCell = '<div style="text-align: right;">' + formatCurrency(d
                                .OutQty) + '</div>';
                            let balanceCell = '<div style="text-align: right;">' + formatCurrency(
                                balance) + '</div>';

                            let totalPurchasePrice = '<div style="text-align: right;">' +
                                formatCurrency(purchasePrice) + '</div>';
                            let totalBalanceValue = '<div style="text-align: right;">' +
                                formatCurrency(balanceValue) + '</div>';

                            table.row.add([sl, d.id, d.warehouse_name, d.product_name, d.unit_name,
                                PreQtyCell, InQtyCell, TotQtyCell, OutQtyCell, balanceCell,
                                totalPurchasePrice, totalBalanceValue
                            ]).draw();
                            sl++
                        });
                        table.buttons().enable();
                    } else {
                        $('#jsdataerror').text('No records found');
                        console.log('No records found');
                    }
                }
            });
        } else if (pdfdata == 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
        }
    }
    CallBack("list");

    $('#searchBtn').on('click', function() {
        CallBack("list");
    });

    $('#downloadPdf').on('click', function() {
        CallBack("pdfurl");
    });

    

</script>
