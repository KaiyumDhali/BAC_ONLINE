<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
        .summary-table td { font-size: 16px; }
        .summary-table .label { font-weight: 600; }
    </style>

    @if (!empty($stocks) && count($stocks) > 0)

        @php
    // Sales totals
    $salesTotal = 0;
    $salesDiscount = 0;

    // Return totals
    $returnTotal = 0;
    $returnDiscount = 0;

    if(!empty($saleStocks)){
        foreach($saleStocks as $s){
            $salesTotal += (float)($s->stock_out_total_amount ?? 0);
            $salesDiscount += (float)($s->stock_out_discount ?? 0);
        }
    }

    if(!empty($returnStocks)){
        foreach($returnStocks as $r){
            $returnTotal += (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0);
            $returnDiscount += (float)($r->stock_in_discount ?? $r->stock_out_discount ?? 0);
        }
    }

    // NET = Sales - Return (invoice net amount)
    $netTotal = $salesTotal - $returnTotal;

    // Paid & Due
    $paidAmount = (float)($customerPayment ?? 0);
    $dueAmount  = $netTotal - $paidAmount;

    $advanceAmount = 0;
    if($dueAmount < 0){
        $advanceAmount = abs($dueAmount);
        $dueAmount = 0;
    }

   
@endphp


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
                                            <b>
                                                Customer ID : {{ $stocks[0]->customer_finance_account->id ?? '' }}
                                                <br>Name : {{ $stocks[0]->customer_finance_account->account_name ?? '' }}
                                                <br>Address : {{ $stocks[0]->customer_finance_account->account_address ?? '' }}
                                                <br>Mobile No : {{ $stocks[0]->customer_finance_account->account_mobile ?? '' }}
                                            </b>
                                        </div>
                                    </div>

                                    {{-- Invoice Info --}}
                                    <div class="card card-flush py-0 flex-row-fluid overflow-hidden" style="text-align:right">
                                        <div class="card-body pt-5">
                                            <a href="{{ route('sales_invoice_details_pdf', $stocks[0]->invoice_no) }}"
                                                class="btn btn-sm btn-primary px-5 my-3" target="_blank">
                                                {{ __('PDF Download') }}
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
                                            <table class="table table-striped table-bordered align-middle table-row-dashed fs-6 gy-5 mb-0">
                                                <thead>
                                                    <tr class="text-start text-uppercase text-center">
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
                                                            <td>{{ $stock->stock_out_quantity ?? 0 }}</td>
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
                                            <table class="table table-striped table-bordered align-middle table-row-dashed fs-6 gy-5 mb-0">
                                                <thead>
                                                    <tr class="text-start text-uppercase text-center">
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
                                                            <td>{{ $rQty }}</td>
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

                                {{-- 3) SUMMARY (Sales Total -> Return Total -> Net -> Paid -> Due) --}}
                                <div class="card card-flush py-4 flex-row-fluid overflow-hidden">
                                    <div class="card-header">
                                        <h3 class="card-title">Summary</h3>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered summary-table mb-0">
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
                                                
                                                <tr class="d-none">
                                                    <td class="label text-end">Due Amount</td>
                                                    <td class="text-end">{{ formatCurrency($dueAmount) }}</td>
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
                                                    <td class="label text-end">Paid Amount</td>
                                                    <td class="text-end">{{ formatCurrency($paidAmount) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="label text-end">After Paid Balance</td>
                                                    <td class="text-end">{{ formatCurrency($afterPaidBalance) }}</td>
                                                </tr>


                                                @if($advanceAmount > 0)
                                                    <tr>
                                                        <td class="label text-end text-success">Advance Amount</td>
                                                        <td class="text-end text-success">{{ formatCurrency($advanceAmount) }}</td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>

                                        <div class="pt-4" style="font-size: 16px">
                                           
                                            @if (!empty($customerPayment))
                                                <p><b>Narration:</b> {{ $paymentNarration }}</p>
                                            @else
                                                @if (!empty($stocks[0]->remarks))
                                                    <p><b>Remarks:</b> {{ $stocks[0]->remarks }}</p>
                                                @endif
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
