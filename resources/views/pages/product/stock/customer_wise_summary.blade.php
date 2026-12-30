@php
    use Carbon\Carbon;
@endphp
<x-default-layout>

<style>
    .card .card-header {
        min-height: 40px;
    }
    .table> :not(caption)>*>* {
        padding: 0.4rem !important;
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
        margin-top: 10px;
    }
</style>

<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container">

        <div class="card card-flush">

            {{-- Header --}}
            <div class="card-header align-items-center py-5">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h4 class="mb-0">Customer Wise Sales Summary Report</h4>

                    <a href="{{ route('report.customer.wise.summary.pdf', request()->query()) }}"
                       target="_blank"
                       class="btn btn-sm btn-light-danger">
                        <i class="fa fa-file-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('report.customer.wise.summary') }}" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label>Customer Type</label>
                        <select name="customer_type" id="customerType" class="form-select form-select-sm" data-control="select2">
                            <option value="">All Types</option>
                            @foreach($customerTypes as $id => $type)
                                <option value="{{ $id }}" {{ request('customer_type') == $id ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Select Customer</label>
                        <select name="customer_id" id="changeCustomer" class="form-select form-select-sm" data-control="select2">
                            <option value="">All Customers</option>
                            @foreach($customerAccounts as $customerAccount)
                                <option value="{{ $customerAccount->id }}" {{ request('customer_id') == $customerAccount->id ? 'selected' : '' }}>
                                    {{ $customerAccount->account_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control form-control-sm"
                               value="{{ request('from_date') ?? Carbon::now()->startOfMonth()->toDateString() }}">
                    </div>

                    <div class="col-md-2">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control form-control-sm"
                               value="{{ request('to_date') ?? Carbon::now()->toDateString() }}">
                    </div>

                   <div class="col-auto ms-auto d-flex align-items-end">
    <button type="submit" class="btn btn-primary btn-sm px-4">
        <i class="fa fa-search"></i> Search
    </button>
</div>
                </form>

                {{-- Report Table --}}
                <div class="table-responsive">
                    <table id="customer_wise_summary_table"
                           class="table table-bordered table-striped align-middle fs-7 mb-0">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th class="min-w-50px">SL</th>
                                <th class="min-w-250px">Customer</th>
                                <th class="min-w-125px">Phone Number</th>
                                <th class="text-end min-w-125px">Total Sale</th>
                                <th class="text-end min-w-125px">Total Cash Paid</th>
                                <th class="text-end min-w-125px">Total Bank Paid</th>
                                <th class="text-end min-w-125px">Total Discount</th>
                                <th class="text-end min-w-125px">Total Sale Return</th>
                                <th class="text-end min-w-125px">Total Replace</th>
                                <th class="text-end min-w-125px">Total Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $row->party_name }} ({{ $row->address }})</td>
                                    <td>{{ $row->phone }}</td>
                                    <td class="text-end">{{ number_format($row->total_sale, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_cash, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_bank, 2) }}</td>
                                    <td class="text-end text-success">{{ number_format($row->total_discount, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_return, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_replace, 2) }}</td>
                                    <td class="text-end {{ $row->total_due > 0 ? 'text-danger' : '' }}">
                                        {{ number_format($row->total_due, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <th></th>
                                <th class="text-end">Total</th>
                                <th></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end text-success"></th>
                                <th class="text-end"></th>
                                <th class="text-end"></th>
                                <th class="text-end text-danger"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>



</x-default-layout>


<script type="text/javascript">
    $(document).ready(function () {

        // ---------- Customer type -> customer dropdown ----------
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

        // ---------- DataTable (search + export + pagination) ----------
        var reportTitle = 'Perfume PLC\n Customer Wise Sales Summary Report';

        function toNum(v) {
            return parseFloat(String(v).replace(/<[^>]*>/g, '').replace(/,/g, '')) || 0;
        }
        function fmt(n) {
            return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        var table = $('#customer_wise_summary_table').DataTable({
            dom: '<"top"fB>rt<"bottom"lip>',
            buttons: [{
                extend: 'collection',
                text: 'Export',
                className: 'btn btn-sm btn-light-primary',
                buttons: [
                    { extend: 'excel', text: 'Excel', title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'copy',  text: 'Copy',  title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'csv',   text: 'CSV',   title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' },
                    { extend: 'pdf',   text: 'PDF',   title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary', orientation: 'landscape' },
                    { extend: 'print', text: 'Print', title: reportTitle, footer: true, className: 'btn btn-sm btn-light-primary' }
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
                emptyTable: 'No Data Found',
                paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' }
            },
            footerCallback: function () {
                var api = this.api();
                [3, 4, 5, 6, 7, 8, 9].forEach(function (col) {
                    var sum = api.column(col, { search: 'applied' }).data()
                                 .reduce(function (a, b) { return a + toNum(b); }, 0);
                    $(api.column(col).footer()).html(fmt(sum));
                });
            }
        });

    });
</script>