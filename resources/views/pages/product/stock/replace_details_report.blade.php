{{-- Top of your Blade view --}}
@php
    use Carbon\Carbon;
@endphp

<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }
        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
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
            margin-bottom: 10px;
        }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0">Replace Details Report</h4>
                        <a href="{{ route('sales.details.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('report.replace.details') }}" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                         <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                            <option value="">All Sales</option>

                            @foreach($customer_types as $cust_type)
                                <option value="{{ $cust_type->id }}"
                                    {{ request('type_id') == $cust_type->id ? 'selected' : '' }}>
                                    {{ $cust_type->type_name }}
                                </option>
                            @endforeach

                            <!-- <option value="supplier"
                                {{ request('type_id') == 'supplier' ? 'selected' : '' }}>
                                Supplier
                            </option> -->
                        </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                           <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                @if(request('type_id') == 'supplier')

                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->ac_id }}"
                                            {{ request('customer_id') == $sup->ac_id ? 'selected' : '' }}>
                                            {{ $sup->supplier_name }} ( {{ $sup->supplier_address }})
                                        </option>
                                    @endforeach

                                @else

                                    @foreach($customers as $cust)
                                        <option value="{{ $cust->ac_id }}"
                                            {{ request('customer_id') == $cust->ac_id ? 'selected' : '' }}>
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
                                        <option value="{{ $sup->ac_id }}"
                                            {{ request('supplier_id') == $sup->ac_id ? 'selected' : '' }}>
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
                        <div class="col-md-3">
                            <label>Replace Type</label>
                            <select name="replace_type" class="form-select form-select-sm" data-control="select2">
                                    <option value="">All Type</option>

                                    <option value="CLIENTRECEIVED"
                                        {{ request('replace_type') == 'CLIENTRECEIVED' ? 'selected' : '' }}>
                                        Replace Received
                                    </option>

                                    <option value="CLIENTDELEVERY"
                                        {{ request('replace_type') == 'CLIENTDELEVERY' ? 'selected' : '' }}>
                                        Replace Delivery
                                    </option>
                                </select>
                        </div>

                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-select form-select-sm"
                                   value="{{ request('from_date') ?? Carbon::now()->toDateString() }}">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-select form-select-sm"
                                   value="{{ request('to_date') ?? Carbon::now()->toDateString() }}">
                        </div>

                      <div class="col-md-2 d-flex align-items-end ms-auto">
                        <div class="align-items-end ms-auto">
                          <button type="submit" class="btn btn-primary btn-sm "><i class="fa fa-search"></i>Search</button>
                        </div>
  
                    </div>

                        
                    </form>

                    {{-- Table --}}
                    <div class="table-responsive py-5">
                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0" id="invoice_wise_sales_report">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th class="min-w-100px">Date</th>
                                    <th class="min-w-100px">Invoice No</th>
                                    <th class="min-w-150px">Replace Type</th>
                                    <th class="min-w-100px">Product Type</th>
                                    <th class="min-w-300px">Customer</th>
                                    
                                    <th class="min-w-300px">Product</th>
                                    <th class="text-end min-w-100px">Qty</th>
                                    <th class="text-end min-w-100px">Pur Price</th>
                                    <th class="text-end min-w-100px">Unit Price</th>
                                    <th class="text-end min-w-150px">Total</th>
                                    <th class="text-end min-w-100px">Paid</th>
                                    <!-- <th class="text-end min-w-100px">Profit</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sum_total_qty = 0;
                                    $sum_total_pur = 0;
                                    $sum_total_up = 0;
                                    $sum_total_amount = 0;
                                    $sum_total_paid = 0;
                                    $sum_total_profit = 0;
                                @endphp

                                @forelse ($sales as $row)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($row->date)->format('Y-m-d') }}</td>
                                        <td>{{ $row->invoice_no }}</td>
                                        <td>{{ $row->invoice_type == 'CLIENTRECEIVED' ? 'Replace Received' : 'Replace Delevery'}}</td>
                                         <td>{{ $row->stock_status == 1 ? 'Wrong Product' : 'New Product' }}</td>
                                        <td>{{ $row->party_name }}</td>
                                       
                                        <td>{{ $row->product_name }}</td>
                                       <td class="text-end">
                                            {{ $row->quantity > 0 ? $row->quantity : $row->inquantity }}
                                        </td>
                                        <td class="text-end">{{ number_format($row->purchase_price, 2) }}</td>
                                        <td class="text-end">{{ number_format($row->unit_price?? $row->inunit_price, 2) }}</td>
                                        <td class="text-end">{{ number_format($row->total_amount, 2) }}</td>
                                        <td class="text-end">{{ number_format($row->paid_amount, 2) }}</td>
                                        <!-- <td class="text-end text-success">{{ number_format($row->profit, 2) }}</td> -->
                                    </tr>
                                    @php
                                        $qty = $row->quantity > 0 ? $row->quantity : $row->inquantity;

                                        $sum_total_qty    += $qty;
                                        $sum_total_pur    += $row->purchase_price;
                                        $sum_total_up     += $row->unit_price ?? $row->inunit_price;
                                        $sum_total_amount += $row->total_amount;
                                        $sum_total_paid   += $row->paid_amount;
                                        $sum_total_profit += $row->profit;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">No sales data found.</td>
                                    </tr>
                                @endforelse

                                <tr class="table-secondary fw-bold">
                                    <td colspan="6" class="text-end">Total</td>
                                    <td class="text-end">{{ number_format($sum_total_qty, 2) }}</td>
                                    <td class="text-end">{{ number_format($sum_total_pur, 2) }}</td>
                                    <td class="text-end">{{ number_format($sum_total_up, 2) }}</td>
                                    <td class="text-end">{{ number_format($sum_total_amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($sum_total_paid, 2) }}</td>
                                    <!-- <td class="text-end text-success">{{ number_format($sum_total_profit, 2) }}</td> -->
                                </tr>
                            </tbody>
                        </table>
                    </div> {{-- table-responsive --}}
                </div> {{-- card-body --}}
            </div> {{-- card --}}
        </div> {{-- app-content-container --}}
    </div> {{-- app-content --}}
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