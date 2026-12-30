@php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));

    // Totals
    $salesTotal = 0;
    $returnTotal = 0;

    foreach($saleStocks as $s){
        $salesTotal += (float)($s->stock_out_total_amount ?? 0);
    }
    foreach($returnStocks as $r){
        $returnTotal += (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0);
    }

    $netTotal = $salesTotal - $returnTotal;

    $paidAmount = (float)($customerPayment ?? 0);
    $dueAmount  = $netTotal - $paidAmount;

    $advanceAmount = 0;
    if($dueAmount < 0){
        $advanceAmount = abs($dueAmount);
        $dueAmount = 0;
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['company_name'] }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        .double-underline { border-bottom: 4px double; }
        footer { position: fixed; bottom: 0; left: 0; width: 100%; text-align: left; padding-top: 10px; font-size: 12px; }
        .footer-signature { display: flex; justify-content: space-between; padding: 0 20px; }
        .footer-signature p { width: 130px; border-top: 1px solid #000; text-align: center; font-weight: bold; }
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
        .section-title{ font-weight:bold; font-size:12px; padding:6px 0; }
        .summary-table td{ font-size:10px; }
    </style>
</head>

<body style="font-size:10px">
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center py-0 my-0">
        @if ($productServiceDetail)
            <h5 class="py-0 my-0 pdf_title">Service Invoice</h5>
        @else
            <h5 class="py-0 my-0 pdf_title">Sales Invoice</h5>
        @endif
    </div>

    <table style="width: 100%">
        <tr>
            <td style="width: 50%">
                <h6 class="my-0">Customer Details</h6>
                <table style="font-size: 10px;">
                    <tr><td>Customer ID</td><td>:</td><td>{{ $stocks[0]->customer_finance_account->id }}</td></tr>
                    <tr><td>Customer Name</td><td>:</td><td>{{ $stocks[0]->customer_finance_account->account_name }}</td></tr>
                    <tr><td>Address</td><td>:</td><td>{{ $stocks[0]->customer_finance_account->account_address }}</td></tr>
                    <tr><td>Mobile No</td><td>:</td><td>{{ $stocks[0]->customer_finance_account->account_mobile }}</td></tr>
                </table>
            </td>

            <td style="width: 50%">
                <table style="font-size: 10px;" align="right">
                    <tr><td style="text-align:right;">Invoice No : ({{ $stocks[0]->invoice_no }})</td></tr>
                    <tr><td style="text-align:right;">Delivery Challan : ({{ $stocks[0]->delivery_challan_no }})</td></tr>
                    <tr><td style="text-align:right; font-weight:bold;">Invoice Date : {{ $stocks[0]->stock_date }}</td></tr>

                    @if ($productServiceDetail)
                        <tr><td style="text-align:right; font-weight:bold;">Service Product : {{ $productServiceDetail->product_name }}</td></tr>
                        <tr><td style="text-align:right; font-weight:bold;">Service Location : {{ $productServiceDetail->service_location }}</td></tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    {{-- ✅ 1) SALES PRODUCTS --}}
    <div class="section-title">Sales Products (SALE)</div>
    <table class="table table-bordered table-striped table-sm table-hover">
        <thead>
            <tr class="text-center report-header">
                <th>SL</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Unit</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Discount</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($saleStocks as $stock)
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $stock->product_id }}</td>
                    <td class="text-left">{{ $stock->product->product_name ?? '' }}</td>
                    <td>{{ $stock->product->unit->unit_name ?? '' }}</td>
                    <td>{{ $stock->stock_out_quantity ?? 0 }}</td>
                    <td class="text-right">{{ formatCurrency($stock->stock_out_unit_price ?? 0) }}</td>
                    <td class="text-right">{{ formatCurrency($stock->stock_out_discount ?? 0) }}</td>
                    <td class="text-right">{{ formatCurrency($stock->stock_out_total_amount ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No sales items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ✅ 2) RETURN PRODUCTS --}}
    <div class="section-title">Sales Return Products (RETURN)</div>
    <table class="table table-bordered table-striped table-sm table-hover">
        <thead>
            <tr class="text-center report-header">
                <th>SL</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Unit</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Discount</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($returnStocks as $rStock)
                @php
                    $rQty   = $rStock->stock_in_quantity ?? 0;
                    $rPrice = $rStock->stock_in_unit_price ?? $rStock->stock_out_unit_price ?? 0;
                    $rDisc  = $rStock->stock_in_discount ?? $rStock->stock_out_discount ?? 0;
                    $rTotal = $rStock->stock_in_total_amount ?? $rStock->stock_out_total_amount ?? 0;
                @endphp
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $rStock->product_id }}</td>
                    <td class="text-left">{{ $rStock->product->product_name ?? '' }}</td>
                    <td>{{ $rStock->product->unit->unit_name ?? '' }}</td>
                    <td>{{ $rQty }}</td>
                    <td class="text-right">{{ formatCurrency($rPrice) }}</td>
                    <td class="text-right">{{ formatCurrency($rDisc) }}</td>
                    <td class="text-right">{{ formatCurrency($rTotal) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No return items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ✅ 3) SUMMARY ORDER --}}
    <table class="table table-bordered summary-table">
        <tr>
            <td style="text-align:right; font-weight:bold;">Sales Total</td>
            <td style="text-align:right; font-weight:bold;">{{ formatCurrency($salesTotal) }}</td>
        </tr>
        <tr>
            <td style="text-align:right; font-weight:bold;">Return Total</td>
            <td style="text-align:right; font-weight:bold;">{{ formatCurrency($returnTotal) }}</td>
        </tr>
        <tr>
            <td style="text-align:right; font-weight:bold;">Net Total (Sales - Return)</td>
            <td style="text-align:right; font-weight:bold;">{{ formatCurrency($netTotal) }}</td>
        </tr>
       
        <tr class="d-none">
            <td style="text-align:right; font-weight:bold;">Due Amount</td>
            <td style="text-align:right; font-weight:bold;">
                <span class="double-underline">{{ formatCurrency($dueAmount) }}</span>
            </td>
        </tr>
<tr>
    <td style="text-align:right; font-weight:bold;">Customer Previous Balance</td>
    <td style="text-align:right; font-weight:bold;">{{ $previousBalanceText ?? formatCurrency($previousBalance ?? 0) }}</td>
</tr>
<tr>
    <td style="text-align:right; font-weight:bold;">After This Invoice Balance</td>
    <td style="text-align:right; font-weight:bold;">{{ $afterInvoiceBalanceText ?? formatCurrency($afterInvoiceBalance ?? 0) }}</td>
</tr>
 <tr>
            <td style="text-align:right; font-weight:bold;">Paid Amount</td>
            <td style="text-align:right; font-weight:bold;">{{ formatCurrency($paidAmount) }}</td>
        </tr>
<tr>
    <td style="text-align:right; font-weight:bold;">After Paid Balance</td>
    <td style="text-align:right; font-weight:bold;">{{ $afterPaidBalanceText ?? formatCurrency($afterPaidBalance ?? 0) }}</td>
</tr>

        @if($advanceAmount > 0)
            <tr>
                <td style="text-align:right; font-weight:bold;">Advance Amount</td>
                <td style="text-align:right; font-weight:bold;">{{ formatCurrency($advanceAmount) }}</td>
            </tr>
        @endif
    </table>

    

    @if ($customerPayment)
        <p><b>Narration:</b> {{ $paymentNarration }}</p>
    @else
        @if ($stocks[0]->remarks)
            <p><b>Remarks:</b> {{ $stocks[0]->remarks }}</p>
        @endif
    @endif

    <footer>
        <p class="text-capitalize"><b style="text-transform: uppercase;">for {{ $data['company_name'] }}</b></p>
        <br><br>
        <div class="footer-signature pb-1">
            <p>Authorised Signature</p>
            <p style="float:right;">Customer Signature</p>
        </div>
    </footer>

    @include('pages.pdf.partials.footer_pdf')
</body>
</html>
