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
</style>

<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container">

        <div class="card card-flush">

            {{-- Header --}}
            <div class="card-header align-items-center py-5">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h4 class="mb-0">Customer Wise Sales Summary Report</h4>
                </div>
            </div>

            <div class="card-body">

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('report.customer.wise.summary') }}" class="row g-3 mb-4">
                    <div class="col-md-4">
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

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="fa fa-search"></i> Search
                        </button>
                    </div>
                </form>

                {{-- Report Table --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle fs-7 mb-0">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th class="min-w-250px">Customer</th>
                                <th class="text-end min-w-150px">Total Sale</th>
                                <th class="text-end min-w-150px">Total Discount</th>
                                <th class="text-end min-w-150px">Total Paid</th>
                                <th class="text-end min-w-150px">Total Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $sum_sale = 0;
                                $sum_paid = 0;
                                $sum_due = 0;
                                $sum_discount = 0;
                            @endphp

                            @forelse($report as $row)
                                <tr>
                                    <td>{{ $row->party_name }}</td>
                                    <td class="text-end">{{ number_format($row->total_sale, 2) }}</td>
                                    <td class="text-end text-success">{{ number_format($row->total_invoice_discount, 2) }}</td>
                                    <td class="text-end">{{ number_format($row->total_paid, 2) }}</td>
                                    <td class="text-end text-danger">{{ number_format($row->total_due, 2) }}</td>
                                </tr>

                                @php
                                    $sum_sale += $row->total_sale;
                                    $sum_paid += $row->total_paid;
                                    $sum_due += $row->total_due;
                                    $sum_discount += $row->total_invoice_discount;
                                @endphp
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-danger">No Data Found</td>
                                </tr>
                            @endforelse

                            {{-- Grand Total --}}
                            <tr class="table-secondary fw-bold">
                                <td class="text-end">Grand Total</td>
                                <td class="text-end">{{ number_format($sum_sale, 2) }}</td>
                                <td class="text-end text-success">{{ number_format($sum_discount, 2) }}</td>
                                <td class="text-end">{{ number_format($sum_paid, 2) }}</td>
                                <td class="text-end text-danger">{{ number_format($sum_due, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                </div>

            </div>
        </div>

    </div>
</div>

<script type="text/javascript">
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
</script>

</x-default-layout>