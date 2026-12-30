<x-default-layout>
<h3>Due Invoices</h3>

@if($dueInvoices->isEmpty())
    <div>No due invoices found.</div>
@else
<form method="GET" class="mb-3">

    <div class="row">

        <!-- Customer Filter -->
        <div class="col-md-3">
            <select name="customer_id" class="form-control" data-control="select2">
                <option value="">All Customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->customer_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- From Date -->
        <div class="col-md-2">
            <input type="date" name="from_date"
                   value="{{ request('from_date') }}"
                   class="form-control">
        </div>

        <!-- To Date -->
        <div class="col-md-2">
            <input type="date" name="to_date"
                   value="{{ request('to_date') }}"
                   class="form-control">
        </div>

        <!-- Filter Button -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Filter
            </button>
        </div>

        <!-- Reset -->
        <div class="col-md-2">
            <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                Reset
            </a>
        </div>

    </div>

</form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Sales Date</th>
                <th>Commitment Date</th>
                <th>Invoice No</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Invoice Amount</th>
                <th>Paid</th>
                <th>Due</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dueInvoices as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($row['stock_date'])->format('d-m-Y') }}</td>
                <td class="text-danger">
                    {{ $row['commitment_date'] 
                        ? \Carbon\Carbon::parse($row['commitment_date'])->format('d-m-Y') 
                        : '' 
                    }}
                </td>
                <td>{{ $row['invoice_no'] }}</td>
              <td>
    <strong>{{ $row['account_name'] }}</strong><br>
    <small class="text-muted">{{ $row['account_address'] }}</small>
</td>
                <td>{{ $row['account_mobile'] }}</td>
                <td>{{ number_format($row['invoice_amount'], 2) }}</td>
                <td>{{ number_format($row['paid_amount'],2) }}</td>
                <td class="text-danger">{{ number_format($row['due_amount'],2) }}</td>
            <td class="text-center">
                <a href="{{ route('due.invoice.pay', [
                    'invoiceNo' => $row['invoice_no'],
                    'acid'      => $row['acid']
                ]) }}" class="btn btn-sm btn-primary">Pay Due</a>

                <a href="{{ route('sales_invoice_details_pdf', [
                    'data' => $row['invoice_no']
                ]) }}" class="btn btn-sm btn-success" target="_blank">PDF</a>

                <!-- Print Button -->
<a href="javascript:void(0);" 
   class="btn btn-sm btn-warning btn-print-invoice"
   data-invoice="{{ $row['invoice_no'] }}">
   Print
</a>
            </td>
            <tfoot>
    @php
        $totalInvoice = 0;
        $totalPaid = 0;
        $totalDue = 0;
    @endphp

    @foreach($dueInvoices as $row)
        @php
            $totalInvoice += $row['invoice_amount'];
            $totalPaid += $row['paid_amount'];
            $totalDue += $row['due_amount'];
        @endphp
    @endforeach

    
</tfoot>
            </tr>
            @endforeach
            <tr class="font-weight-bold bg-light">
        <td colspan="6" class="text-end"><strong>Total</strong></td>
        <td><strong>{{ number_format($totalInvoice,2) }}</strong></td>
        <td><strong>{{ number_format($totalPaid,2) }}</strong></td>
        <td class="text-danger"><strong>{{ number_format($totalDue,2) }}</strong></td>
        <td></td>
    </tr>
        </tbody>
    </table>
@endif
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
document.addEventListener('click', function(e) {

    let btn = e.target.closest('.btn-print-invoice');
    if (!btn) return;

    e.preventDefault();

    let invoiceNo = btn.getAttribute('data-invoice');

    // Laravel route অনুযায়ী URL
    let url = '/sales/print/' + invoiceNo;

    // Hidden iframe তৈরি
    let iframe = document.createElement('iframe');
    iframe.style.position = "fixed";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "0";
    iframe.src = url;

    document.body.appendChild(iframe);

    iframe.onload = function() {
        setTimeout(function() {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };

});
</script>

</x-default-layout>