<x-default-layout>
<h3>Due Invoices</h3>

    @if($dueInvoices->isEmpty())
        <div>No due invoices found.</div>
    @else
        <table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Invoice No</th>
            <th>Type</th>
            <th>Name</th>
            <th>Invoice Amount</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dueInvoices as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row['invoice_no'] }}</td>
            <td>{{ $row['type'] }}</td>
            <td>{{ $row['account_name'] }}</td>
            <td>{{ number_format($row['invoice_amount'],2) }}</td>
            <td>{{ number_format($row['paid_amount'],2) }}</td>
            <td class="text-danger">
                {{ number_format($row['due_amount'],2) }}
            </td>
            <td>
                <a href="{{ route('due.invoice.pay',$row['invoice_no']) }}"
                   class="btn btn-sm btn-primary">
                   Pay Due
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

    @endif
</x-default-layout>
