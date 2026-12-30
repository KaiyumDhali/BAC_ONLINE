@php
$transprot = $stocks[0]->other_cost ?? null;
@endphp
<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
        .summary-table td { font-size: 16px; }
        .summary-table .label { font-weight: 600; }
    </style>
<style>
/* ===== A4 PAGE SETUP ===== */
@page {
    size: A4;
    margin: 15mm;
}

body {
    font-family: "Segoe UI", sans-serif;
    font-size: 13px;
    color: #000;
}

/* ===== PRINT FIX ===== */
@media print {
    body {
        background: #fff;
    }

    .no-print {
        display: none !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    table {
        page-break-inside: avoid;
    }

    tr {
        page-break-inside: avoid;
    }

    thead {
        display: table-header-group;
    }

    tfoot {
        display: table-footer-group;
    }
}

/* ===== LAYOUT ===== */
.a4-container {
    width: 210mm;
    min-height: 297mm;
    margin: auto;
    background: #fff;
    padding: 10mm;
}

/* ===== HEADER ===== */
.invoice-header {
    display: flex;
    justify-content: space-between;
    border-bottom: 2px solid #000;
    margin-bottom: 10px;
    padding-bottom: 10px;
}

.invoice-title {
    font-size: 20px;
    font-weight: bold;
}

/* ===== TABLE ===== */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table th, .table td {
    border: 1px solid #000;
    padding: 5px;
}

.table th {
    background: #f2f2f2;
}

/* ===== SUMMARY ===== */
.summary-table td {
    padding: 6px;
}

.summary-table .label {
    font-weight: bold;
}

/* ===== TEXT ALIGN ===== */
.text-end { text-align: right; }
.text-center { text-align: center; }
.text-start { text-align: left; }
</style>
    @if (!empty($stocks) && count($stocks) > 0)

        @php
 

            // Received (PAYMENT) & Payback
            $receivedAmount = (float)($receivedAmount ?? 0);
            $paidToCustomerAmount = (float)($paidToCustomerAmount ?? 0);
            $netReceived = (float)($netReceived ?? ($receivedAmount - $paidToCustomerAmount));

            // Balances (from controller)
            $previousBalance = (float)($previousBalance ?? 0);
            $afterInvoiceBalance = (float)($afterInvoiceBalance ?? ($previousBalance + $netTotal));
            $afterPaidBalance = (float)($afterPaidBalance ?? ($afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount));

            $absAfterPaid = abs($afterPaidBalance);

            // If you still want "Paid/Due" basic view:
            $paidAmount = $receivedAmount; // PAYMENT only
        @endphp
<div class="">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="">
                <div class="d-flex flex-column gap-5 gap-lg-5">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="kt_ecommerce_sales_order_summary" role="tab-panel">
                            <div class="d-flex flex-column gap-5 gap-lg-5">

                                {{-- Header Row --}}
                                <div class="d-flex flex-column flex-xl-row gap-5 gap-lg-5">

                                    {{-- Customer Details --}}
                                    <div class="card card-flush flex-row-fluid overflow-hidden pt-3" style="text-align:left">
                                        <div class="card-header">
                                            <div class="card-title"><h2>Customer Details</h2></div>
                                        </div>
                                        <div class="card-body py-0 pt-2">
                                                                        @php
                                            // Fallback: customer first, then supplier
                                            $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;

                                            if($stocks[0]->customer_finance_account) {
                                                $type = 'Customer';
                                            } elseif($stocks[0]->supplier_finance_account) {
                                                $type = 'Supplier';
                                            } else {
                                                $type = '';
                                            }
                                        @endphp

                                        <b>
                                            Customer Type : {{ $type }} <br>
                                            Customer ID : {{ $account->id ?? '' }} <br>
                                            Name : {{ $account->account_name ?? '' }} <br>
                                            Address : {{ $account->account_address ?? '' }} <br>
                                            Mobile No : {{ $account->account_mobile ?? '' }}
                                        </b>


                                        </div>
                                    </div>

                                    {{-- Invoice Info --}}
                                    <div class="card card-flush py-0 flex-row-fluid overflow-hidden" style="text-align:right">
                                        <div class="card-body pt-5">
                                            <a href="{{ route('sales.print1', $stocks[0]->invoice_no) }}"
                                               class="btn btn-sm btn-danger px-5 my-3" target="_blank">
                                                {{ __('Print') }}
                                            </a>

                                            <h5>Invoice No (#{{ $stocks[0]->invoice_no }})</h5>
                                            <h5>Delivery Challan No (#{{ $stocks[0]->delivery_challan_no }})</h5>
                                            <h5>Invoice Date : {{ $stocks[0]->stock_date }}</h5>

                                            @if (!empty($productServiceDetail))
                                                <h5>Service Product : {{ $productServiceDetail->product_name }}</h5>
                                                <h5>Service Location : {{ $productServiceDetail->service_location }}</h5>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- 1) SALES PRODUCT LIST --}}
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            Sales Products <span class="badge bg-success ms-2">SALE</span>
                                        </h3>
                                    </div>

                                    <div class="card-body py-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th class="min-w-50px">SL</th>
                                                        <th class="min-w-175px">Product ID</th>
                                                        <th class="min-w-175px">Product Name</th>
                                                        <th class="min-w-70px">Unit</th>
                                                        <th class="min-w-70px">Qty</th>
                                                        <th class="min-w-100px">Unit Price</th>
                                                        <th class="min-w-100px">Discount</th>
                                                        <th class="min-w-100px">Total (BDT)</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="fw-semibold text-gray-600">
                                                    @forelse ($saleStocks as $stock)
                                                        <tr class="text-center">
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $stock->product_id }}</td>
                                                            <td class="text-start">{{ $stock->product->product_name ?? '' }}</td>
                                                            <td class="text-center">{{ $stock->product->unit->unit_name ?? '' }}</td>
                                                            <td>{{ number_format((float)($stock->stock_out_quantity ?? 0), 2) }}</td>
                                                            <td class="text-end">{{ formatCurrency($stock->stock_out_unit_price ?? 0) }}</td>
                                                            <td class="text-end">{{ formatCurrency($stock->stock_out_discount ?? 0) }}</td>
                                                            <td class="text-end">{{ formatCurrency($stock->stock_out_total_amount ?? 0) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4">No sales items found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- 2) SALES RETURN PRODUCT LIST --}}
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            Sales Return Products <span class="badge bg-warning text-dark ms-2">RETURN</span>
                                        </h3>
                                    </div>

                                    <div class="card-body py-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th class="min-w-50px">SL</th>
                                                        <th class="min-w-175px">Product ID</th>
                                                        <th class="min-w-175px">Product Name</th>
                                                        <th class="min-w-70px">Unit</th>
                                                        <th class="min-w-70px">Qty</th>
                                                        <th class="min-w-100px">Unit Price</th>
                                                        <th class="min-w-100px">Discount</th>
                                                        <th class="min-w-100px">Total (BDT)</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="fw-semibold text-gray-600">
                                                    @forelse ($returnStocks as $rStock)
                                                        @php
                                                            $rQty = $rStock->stock_in_quantity ?? 0;
                                                            $rPrice = $rStock->stock_in_unit_price ?? $rStock->stock_out_unit_price ?? 0;
                                                            $rDisc = $rStock->stock_in_discount ?? $rStock->stock_out_discount ?? 0;
                                                            $rTotal = $rStock->stock_in_total_amount ?? $rStock->stock_out_total_amount ?? 0;
                                                        @endphp

                                                        <tr class="text-center">
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $rStock->product_id }}</td>
                                                            <td class="text-start">{{ $rStock->product->product_name ?? '' }}</td>
                                                            <td class="text-center">{{ $rStock->product->unit->unit_name ?? '' }}</td>
                                                            <td>{{ number_format((float)$rQty, 2) }}</td>
                                                            <td class="text-end">{{ formatCurrency($rPrice) }}</td>
                                                            <td class="text-end">{{ formatCurrency($rDisc) }}</td>
                                                            <td class="text-end">{{ formatCurrency($rTotal) }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center text-muted py-4">No return items found.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- 3) SUMMARY (PDF SAME) --}}
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">Summary</h3>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table summary-table">
                                                <tr>
                                                    <td class="label text-end" style="width:70%">Sales Total</td>
                                                    <td class="text-end">{{ formatCurrency($salesTotal) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="label text-end">Return Total</td>
                                                    <td class="text-end">{{ formatCurrency($returnTotal) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="label text-end fs-4">Net Total (Sales - Return)</td>
                                                    <td class="text-end fs-4 fw-bolder">{{ formatCurrency($netTotal) }}</td>
                                                </tr>
                                                    <tr>
                                                        <td class="label text-end">Invoice Discount</td>
                                                        <td class="text-end">{{ formatCurrency($invoiceDiscount) }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="label text-end">After Discount Net Total</td>
                                                        <td class="text-end">{{ formatCurrency($netTotal - $invoiceDiscount) }}</td>
                                                    </tr>

                                                    <tr>
                                                        <td class="label text-end">Transport Bill</td>
                                                        <td class="text-end">{{ formatCurrency($transprot) }}</td>
                                                    </tr>
                                                <tr>
                                                    <td class="label text-end">Customer Previous Balance</td>
                                                    <td class="text-end">{{ formatCurrency($previousBalance) }}</td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">After This Invoice Balance</td>
                                                    <td class="text-end">{{ formatCurrency($afterInvoiceBalance) }}</td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Received from Customer (PAYMENT)</td>
                                                    <td class="text-end">{{ formatCurrency($receivedAmount) }}</td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Paid to Customer (PAYBACK)</td>
                                                    <td class="text-end">{{ formatCurrency($paidToCustomerAmount) }}</td>
                                                </tr>

                                                <tr>
                                                    <td class="label text-end">Net Received (PAYMENT - PAYBACK)</td>
                                                    <td class="text-end">{{ formatCurrency($netReceived) }}</td>
                                                </tr>

                                                @if($afterPaidBalance < 0)
                                                    <tr>
                                                        <td class="label text-end text-danger fw-bold">Customer Will Get</td>
                                                        <td class="text-end text-danger fw-bold">{{ formatCurrency($absAfterPaid) }}</td>
                                                    </tr>
                                                @elseif($afterPaidBalance > 0)
                                                    <tr>
                                                        <td class="label text-end text-success fw-bold">Company Will Get</td>
                                                        <td class="text-end text-success fw-bold">{{ formatCurrency($absAfterPaid) }}</td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td class="label text-end fw-bold">Balance</td>
                                                        <td class="text-end fw-bold">{{ formatCurrency(0) }}</td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>

                                        <div class="pt-4" style="font-size: 16px">
                                            @php $netTotalAbs = abs((float)$netTotal); @endphp
                                                    <!-- <p>
                                                        <b>In Word:</b>
                                                        {{ $netTotal < 0 ? 'Minus ' : '' }}{{ numberToWord($netTotalAbs) }}
                                                    </p> -->


                                            @if (!empty($paymentNarration))
                                                <p><b>Narration:</b> {{ $paymentNarration }}</p>
                                            @elseif (!empty($stocks[0]->remarks))
                                                <p><b>Remarks:</b> {{ $stocks[0]->remarks }}</p>
                                            @endif
                                        </div>
                                        @if(!empty($invoicePayments) && $invoicePayments->count())
                                       
                                                <h3 class="card-title">Payment History (Invoice Wise)</h3>
                                           

                                           
                                      
                                      
                                        <table class="table">
                                        <thead class="text-center">
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Dr</th>
                                                <th>Cr</th>
                                                <th>Narration</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($invoicePayments as $p)
                                                <tr>
                                                    <td class="text-center">
                                                        {{ \Carbon\Carbon::parse($p->voucher_date)->format('d-m-Y') }}
                                                    </td>

                                                    <td class="text-center">
                                                        {{ $p->invoice_type }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ $p->balance_type === 'Dr' ? formatCurrency($p->amount) : '' }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ $p->balance_type === 'Cr' ? formatCurrency($p->amount) : '' }}
                                                    </td>

                                                    <td>
                                                        {{ $p->narration }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                      @endif
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    @endif
</x-default-layout>
