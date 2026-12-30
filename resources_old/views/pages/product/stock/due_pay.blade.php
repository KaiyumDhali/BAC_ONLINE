<x-default-layout>
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5>Due Payment</h5>
        </div>

        <div class="card-body">

            @php
                $account = $stocks[0]->customer_finance_account 
                           ?? $stocks[0]->supplier_finance_account 
                           ?? null;

                $type = $stocks[0]->customer_id ? 'Customer' : 'Supplier';
            @endphp

            {{-- Invoice Info --}}
            <div class="mb-3">
                <b>Invoice No:</b> {{ $invoiceNo }} <br>
                <b>Type:</b> {{ $type }} <br>
                <b>Name:</b> {{ $account->account_name ?? '' }} <br>
                <b>Mobile:</b> {{ $account->account_mobile ?? '' }} <br>
                <b>Address:</b> {{ $account->account_address ?? '' }}
            </div>

            <hr>

            {{-- Amount Info --}}
            <div class="mb-3">
                <b>Total Due Amount:</b>
                <span class="text-danger fw-bold">
                    {{ number_format($dueAmount, 2) }}
                </span>
            </div>

            {{-- Payment Form --}}
            <form action="{{ route('due.invoice.submit', $invoiceNo) }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Pay Amount</label>
                    <input type="number"
                           step="0.01"
                           name="pay_amount"
                           class="form-control"
                           max="{{ $dueAmount }}"
                           required>
                </div>

                <button type="submit" class="btn btn-success">
                    Receive Payment
                </button>

                <a href="{{ route('due.invoices.index') }}" class="btn btn-secondary">
                    Back
                </a>
            </form>

        </div>
    </div>
</div>
</x-default-layout>