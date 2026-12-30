{{-- Top of your Blade view --}}
@php
    use Carbon\Carbon;
@endphp

<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table > :not(caption) > * > * { padding: 0.3rem 0.4rem !important; }
        .sub-label { font-size: 10px; color: #888; display: block; font-weight: 400; }
        .row-date-header td { background: #2c2c2a !important; color: #d3d1c7 !important; font-weight: 600; }
        .row-invoice-header td { background: #E6F1FB !important; color: #0C447C !important; font-weight: 600; }
        .row-inv-total td { background: #EAF3DE !important; font-weight: 600; }
        .row-date-total td { background: #FAEEDA !important; font-weight: 600; color: #633806 !important; }
        .row-grand-total td { background: #D3D1C7 !important; font-weight: 700; color: #2C2C2A !important; }
        .row-spacer td { padding: 3px !important; border: none !important; background: transparent !important; }
        .text-disc { color: #A32D2D !important; }
        .text-profit { color: #27500A !important; }
        .text-due { color: #854F0B !important; }
        .text-paid { color: #185FA5 !important; }
        .text-final { color: #27500A !important; font-weight: 600; }
        .dim { color: #aaa !important; }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Sales Details Report</h4>
                        <a href="{{ route('sales.details.pdf', array_map(fn ($v) => $v ?? '', request()->all())) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Filter Form --}}
                    @unless (request()->has('from_date'))
                        <div class="mb-3 text-muted">এখন শুধু আজকের sales দেখাচ্ছে। আগের data দেখতে date দিয়ে, অথবা date ফাঁকা রেখে Search করুন।</div>
                    @endunless
                    <form method="GET" action="{{ route('report.sales.details') }}" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                            <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                                <option value="">All Sales</option>
                                @foreach($customer_types as $cust_type)
                                    <option value="{{ $cust_type->id }}" {{ request('type_id') == $cust_type->id ? 'selected' : '' }}>
                                        {{ $cust_type->type_name }}
                                    </option>
                                @endforeach
                                <!-- <option value="supplier" {{ request('type_id') == 'supplier' ? 'selected' : '' }}>Supplier</option> -->
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                            <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                @if(request('type_id') == 'supplier')
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->ac_id }}" {{ request('customer_id') == $sup->ac_id ? 'selected' : '' }}>
                                            {{ $sup->supplier_name }} ( {{ $sup->supplier_address }})
                                        </option>
                                    @endforeach
                                @else
                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->ac_id }}" {{ request('customer_id') == $cust->ac_id ? 'selected' : '' }}>
                                            {{ $cust->customer_name }} ( {{ $cust->customer_address }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Supplier</label>
                            <select data-control="select2" name="supplier_id" id="supplier_id" class="form-select form-select-sm">
                                <option value="">All</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->ac_id }}" {{ request('supplier_id') == $sup->ac_id ? 'selected' : '' }}>
                                        {{ $sup->supplier_name }} ( {{ $sup->supplier_address }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Category</label>
                            <select name="category_id" id="categoryDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Sub Category</label>
                            <select name="sub_category_id" id="subCategoryDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                @foreach($subCategories as $sub)
                                    <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->sub_category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Brand</label>
                            <select name="brand_id" id="brandDropdown" class="form-control form-select-sm" data-control="select2">
                                <option value="">All</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Item</label>
                            <select name="product_id" class="form-select form-select-sm" data-control="select2" data-hide-search="false">
                                <option value="">All Item</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-select form-select-sm"
                                   value="{{ request('from_date') }}">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-select form-select-sm"
                                   value="{{ request('to_date') }}">
                        </div>

                        <div class="col-md-2 d-flex align-items-end ms-auto">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </form>

                    {{-- Table --}}
                    <div class="table-responsive py-3">
                        <table class="table table-bordered align-middle fs-7 mb-0" style="min-width:1100px;">
                            <thead class="text-center">
                                <tr class="table-secondary">
                                    <th class="min-w-90px">Invoice No</th>
                                    <th class="min-w-220px text-start">Customer / Product</th>
                                    <th class="min-w-60px">Qty</th>
                                    <th class="min-w-90px">Pur. Price</th>
                                    <th class="min-w-90px">Unit Price</th>
                                    <th class="min-w-100px">Total</th>
                                    <th class="min-w-90px">Paid</th>
                                    <th class="min-w-90px">Due</th>
                                    <th class="min-w-100px">Payment Type</th>
                                    <th class="min-w-90px">Profit</th>
                                </tr>
                            </thead>
                            <tbody>

@php
    $grouped = collect($sales)->groupBy(function ($item) {
        return Carbon::parse($item->date)->format('Y-m-d');
    });

    $grandQty     = 0;
    $grandTotal   = 0;
    $grandPaid    = 0;
    $grandDue     = 0;
    $grandProfit  = 0;
@endphp

@forelse($grouped as $date => $dateRows)

    {{-- DATE HEADER --}}
    <tr class="row-date-header">
        <td colspan="10" class="ps-3">Date : {{ $date }}</td>
    </tr>

    @php
        $invoiceGroups = $dateRows->groupBy('invoice_no');
        $dateQty       = 0;
        $dateTotal     = 0;
        $datePaid      = 0;
        $dateDue       = 0;
        $dateProfit    = 0;
    @endphp

    @foreach($invoiceGroups as $invoiceNo => $invoiceRows)

        @php
            $first     = $invoiceRows->first();
            $invQty    = $invoiceRows->sum('quantity');
            $invTotal  = $invoiceRows->sum('total_amount');
            $invPaid   = $first->paid_amount ?? 0;
            $invDue    = $invTotal - $invPaid;
            $invProfit = $invoiceRows->sum('profit');
        @endphp

        {{-- INVOICE HEADER --}}
        <tr class="row-invoice-header">
            <td><strong>{{ $invoiceNo }}</strong></td>
            <td><strong>{{ $first->party_name }}</strong></td>
            <td colspan="8" class="dim" style="font-size:10px;">
                {{ $invoiceRows->count() }} product(s)
            </td>
        </tr>

        {{-- PRODUCT ROWS --}}
        @foreach($invoiceRows as $row)
            <tr>
                <td class="dim text-center" style="font-size:10px;">—</td>
                <td style="padding-left:16px !important;">{{ $row->product_name }}</td>
                <td class="text-end">{{ number_format($row->quantity, 2) }}</td>
                <td class="text-end dim">{{ number_format($row->purchase_price, 2) }}</td>
                <td class="text-end">{{ number_format($row->unit_price, 2) }}</td>
                <td class="text-end text-final">{{ number_format($row->total_amount, 2) }}</td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
                <td class="text-end dim">—</td>
                <td class="text-end text-profit">{{ number_format($row->profit, 2) }}</td>
            </tr>
        @endforeach

        {{-- INVOICE TOTAL --}}
        <tr class="row-inv-total">
            <td colspan="2" class="text-end" style="font-size:11px; color:#27500A;">
                Invoice Total :
            </td>
            <td class="text-end">{{ number_format($invQty, 2) }}</td>
            <td class="text-end dim">—</td>
            <td class="text-end dim">—</td>
            <td class="text-end text-final" style="font-size:13px;">
                {{ number_format($invTotal, 2) }}
            </td>
            <td class="text-end text-paid">
                {{ number_format($invPaid, 2) }}
                <span class="sub-label">Paid</span>
            </td>
            <td class="text-end text-due">
                {{ number_format($invDue, 2) }}
                <span class="sub-label">Due</span>
            </td>
            <td class="text-end" style="font-size:10px;">
                {{ $first->payment_type }}
            </td>
            <td class="text-end text-profit">
                {{ number_format($invProfit, 2) }}
                <span class="sub-label">Profit</span>
            </td>
        </tr>

        <tr class="row-spacer"><td colspan="10"></td></tr>

        @php
            $dateQty    += $invQty;
            $dateTotal  += $invTotal;
            $datePaid   += $invPaid;
            $dateDue    += $invDue;
            $dateProfit += $invProfit;
        @endphp

    @endforeach

    {{-- DATE TOTAL --}}
    <tr class="row-date-total">
        <td colspan="2" class="text-end" style="font-size:11px;">Date Total :</td>
        <td class="text-end">{{ number_format($dateQty, 2) }}</td>
        <td class="text-end">—</td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateTotal, 2) }}</td>
        <td class="text-end">{{ number_format($datePaid, 2) }}</td>
        <td class="text-end">{{ number_format($dateDue, 2) }}</td>
        <td class="text-end">—</td>
        <td class="text-end">{{ number_format($dateProfit, 2) }}</td>
    </tr>

    <tr class="row-spacer"><td colspan="10"></td></tr>

    @php
        $grandQty    += $dateQty;
        $grandTotal  += $dateTotal;
        $grandPaid   += $datePaid;
        $grandDue    += $dateDue;
        $grandProfit += $dateProfit;
    @endphp

@empty
    <tr>
        <td colspan="10" class="text-center text-danger py-4">No sales data found.</td>
    </tr>
@endforelse

                                {{-- GRAND TOTAL --}}
                                <tr class="row-grand-total">
                                    <td colspan="2" class="text-end">Grand Total :</td>
                                    <td class="text-end">{{ number_format($grandQty, 2) }}</td>
                                    <td class="text-end">—</td>
                                    <td class="text-end">—</td>
                                    <td class="text-end text-final" style="font-size:13px;">{{ number_format($grandTotal, 2) }}</td>
                                    <td class="text-end text-paid">{{ number_format($grandPaid, 2) }}</td>
                                    <td class="text-end text-due">{{ number_format($grandDue, 2) }}</td>
                                    <td class="text-end">—</td>
                                    <td class="text-end text-profit">{{ number_format($grandProfit, 2) }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script>
$(document).ready(function(){

    $('#type_id').on('change', function(){

        let type_id = $(this).val();

        $.ajax({
            url: "{{ route('get.party.list') }}",
            type: "GET",
            data: { type_id: type_id },
            success: function(response){

                let customerSelect = $('#customer_id');
                customerSelect.empty();
                customerSelect.append('<option value="">All</option>');

                $.each(response, function(index, item){
                    customerSelect.append(
                         `<option value="${item.id}">
                            ${item.name} (${item.address ?? ''})
                        </option>`
                    );
                });

            }
        });

    });

});
</script>