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
                        <h4 class="mb-0">Party Wise Replace Report</h4>
                        <a href="{{ route('replace.customer.wise.details.pdf', request()->all()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                            <i class="fa fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('report.replace.details.customer.wise') }}" class="row g-3 mb-4">
                        <div class="col-md-2">
                            <label>Customer Type</label>
                         <select data-control="select2" name="type_id" id="type_id" class="form-select form-select-sm">
                            <option value="">All Type</option>

                            @foreach($customer_types as $cust_type)
                                <option value="{{ $cust_type->id }}"
                                    {{ request('type_id') == $cust_type->id ? 'selected' : '' }}>
                                    {{ $cust_type->type_name }}
                                </option>
                            @endforeach

                            <option value="supplier"
                                {{ request('type_id') == 'supplier' ? 'selected' : '' }}>
                                Supplier
                            </option>
                        </select>
                        </div>

                        <div class="col-md-3">
                            <label>Customer</label>
                           <select data-control="select2" name="customer_id" id="customer_id" class="form-select form-select-sm">
                                <option value="">All Customer</option>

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
                                            {{ $cust->customer_name }} ( {{ $cust->customer_name }})
                                        </option>
                                    @endforeach

                                @endif
                            </select>
                        </div>
                        <!-- <div class="col-md-3">
                            <label>Supplier</label>
                           <select data-control="select2" name="supplier_id" id="supplier_id" class="form-select form-select-sm">
                                <option value="">All</option>

                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->ac_id }}"
                                            {{ request('supplier_id') == $sup->ac_id ? 'selected' : '' }}>
                                            {{ $sup->supplier_name }}
                                        </option>
                                    @endforeach

                               
                            </select>
                        </div> -->

        <!-- <div class="col-md-2">
            <label>Category</label>
            <select name="category_id" id="categoryDropdown" class="form-control form-select-sm" data-control="select2">
                <option value="">All</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
        </div> -->

        <!-- <div class="col-md-2">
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
        </div> -->
                        <div class="col-md-2">
    <label>Size</label>
    <select name="size_id[]" multiple class="form-control form-select-sm" data-control="select2">
    @foreach($sizes as $size)
        <option value="{{ $size->id }}" 
            {{ (collect(request('size_id'))->contains($size->id)) ? 'selected' : '' }}>
            {{ $size->size_name }}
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
                        <div class="col-md-2 pt-6">
                            
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa fa-search"></i> Search
                        </button>
                        </div>
                   

                   <div class="col-md-4 d-flex align-items-end ms-auto gap-2">

   
    <button type="button" id="filterPending" class="btn btn-warning btn-sm">
        Pending
    </button>

    <button type="button" id="filterApproved" class="btn btn-success btn-sm">
        Approved
    </button>

    <button type="button" id="filterAll" class="btn btn-secondary btn-sm">
        All
    </button>

</div>

                        
                    </form>

                    {{-- Table --}}
                    <div class="table-responsive py-5">
                        <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0" id="invoice_wise_sales_report">
                            <thead class="table-secondary text-center">
                                <tr>
                                    <th>SL</th>
                                    <th class="min-w-100px">Date</th>
                                    <th class="min-w-100px">Invoice No</th>
                                    <th class="min-w-80px">Replace Type</th>
                                    <!-- <th class="min-w-100px">Product Type</th> -->
                                    <th class="min-w-250px">Customer</th>
                                    <th class="min-w-250px">Address</th>
                                    
                                    <th class="min-w-250px">Product</th>
                                    <th class="min-w-75px">Size</th>
                                    <th class="text-end min-w-100px">Qty</th>
                                    <!-- <th class="text-end min-w-100px">Pur Price</th> -->
                                    <!-- <th class="text-end min-w-100px">Unit Price</th> -->
                                    <th class="text-end min-w-150px">Total</th>
                                    <!-- <th class="text-end min-w-100px">Paid</th> -->
                                    <!-- <th class="text-end min-w-100px">Profit</th> -->
                                     <th class="text-center min-w-100px">Action</th>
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
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->date)->format('Y-m-d') }}</td>
                                        <td>{{ $row->invoice_no }}</td>
                                        <td>
                                            @if($row->invoice_type == 'CLIENTRECEIVED')
                                                <span class="text-danger fw-bold">Received</span>
                                            @else
                                                <span class="text-success fw-bold">Delivery</span>
                                            @endif
                                        </td>
                                         <!-- <td>{{ $row->stock_status == 1 ? 'Wrong Product' : 'New Product' }}</td> -->
                                        <td>{{ $row->party_name }}</td>
                                        <td>{{ $row->party_address }}</td>
                                       
                                        <td>{{ $row->product_name }}</td>
                                        <td>{{ $row->size }}</td>
                                    <td class="text-end 
                                        {{ $row->invoice_type == 'CLIENTRECEIVED' ? 'text-danger fw-bold' : 'text-success fw-bold' }}">
                                        
                                        {{ $row->quantity > 0 ? $row->quantity : $row->inquantity }}
                                        
                                    </td>
                                        <!-- <td class="text-end">{{ number_format($row->purchase_price, 2) }}</td> -->
                                        <!-- <td class="text-end">{{ number_format($row->unit_price?? $row->inunit_price, 2) }}</td> -->
                                        <td class="text-end">{{ number_format($row->total_amount, 2) }}</td>
                                        <!-- <td class="text-end">{{ number_format($row->paid_amount, 2) }}</td> -->
                                        <!-- <td class="text-end text-success">{{ number_format($row->profit, 2) }}</td> -->
                                         <td class="text-center">
                                            <a href="{{ route('replace_invoice_details1', ['invoiceNo' => $row->invoice_no]) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-light-primary">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @php
                                        $qty = $row->quantity > 0 
                                        ? $row->quantity 
                                        : $row->inquantity;

                                        $sum_total_qty += $qty;
                                        
                                        $sum_total_pur += $row->purchase_price;
                                        $sum_total_up += $row->unit_price;
                                        $sum_total_amount += $row->total_amount;
                                        $sum_total_paid += $row->paid_amount;
                                        $sum_total_profit += $row->profit;
                                    @endphp
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">No sales data found.</td>
                                    </tr>
                                @endforelse

                                <tr class="table-secondary fw-bold">
                                    <td colspan="8" class="text-end">Total</td>
                                    <td class="text-end">{{ number_format($sum_total_qty, 2) }}</td>
                                    <!-- <td class="text-end">{{ number_format($sum_total_pur, 2) }}</td> -->
                                    <!-- <td class="text-end">{{ number_format($sum_total_up, 2) }}</td> -->
                                    <td class="text-end">{{ number_format($sum_total_amount, 2) }}</td>
                                    <!-- <td class="text-end">{{ number_format($sum_total_paid, 2) }}</td> -->
                                    <!-- <td class="text-end text-success">{{ number_format($sum_total_profit, 2) }}</td> -->
                                </tr>
                            </tbody>
                        </table>
                            <div class="d-flex justify-content-center mt-3">
                                <nav>
                                    {{ $sales->links('pagination::bootstrap-5') }}
                                </nav>
                            </div>
                      
                       @if(request('status') == 11)

    {{-- ================= PENDING VIEW (status = 11) - SIZE WISE ================= --}}
    <div class="row mb-3 py-3">

        @foreach($sizeSummary as $item)
            <div class="col-md-4 py-2">
                <div class="card p-3 text-center border-warning">

                    <h6>Size: {{ $item->size_name }}</h6>
                    <h6>Category: {{ $item->category_name }}</h6>
                    <p class="mb-1 text-danger">
                        Total Pending Received Qty: {{ $item->pendingRecv }}
                    </p>

                    <p class="mb-1 text-warning">
                        Total Pending Delivery Qty: {{ $item->pendingDlv }}
                    </p>

                    <p class="mb-0 fw-bold">
                        Total Pending Balance Qty: {{ $item->pendingRecv - $item->pendingDlv }}
                    </p>

                </div>
            </div>
        @endforeach

    </div>

    {{-- ================= PENDING VIEW (status = 11) - OVERALL ================= --}}
    <div class="row mb-3 py-3">
        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Received Qty</h6>
                <h4 class="text-warning">{{ $pendingReceivedQty }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Delivery Qty</h6>
                <h4 class="text-warning">{{ $pendingDeliveryQty }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center border-warning">
                <h6>Total Pending Balance Qty</h6>
                <h4 class="text-warning">{{ $pendingBalanceQty }}</h4>
            </div>
        </div>
    </div>

@else

    {{-- ================= DEFAULT / APPROVED VIEW ================= --}}
    <div class="row mb-3 py-3">

        @foreach($sizeSummary as $item)
            <div class="col-md-4 py-2">
                <div class="card p-3 text-center border-primary">

                    <h6>Size: {{ $item->size_name }}</h6>
                    <h6>Category: {{ $item->category_name }}</h6>

                    <p class="mb-1 text-danger">
                        Total Received: {{ $item->received_qty }}
                    </p>

                    <p class="mb-1 text-warning">
                        Pending Delivery: {{ $item->pendingDlv }}
                    </p>
                    <p class="mb-1 ">
                        Approve Delevery: {{ $item->approvedDlv }}
                    </p>
                    <p class="mb-1 text-success">
                        Approve by Value Adjustment: {{ $item->approved_qty }}
                    </p>

                    <p class="mb-0 fw-bold">
                        Blance Quantity: {{ $item->received_qty - ($item->pendingDlv + $item->approvedDlv + $item->approved_qty) }}
                    </p>

                </div>
            </div>
        @endforeach

    </div>


    <div class="row mb-3 py-3">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <h6>Total Received Qty</h6>
                <h4>{{ $totalReceivedQty }}</h4>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card p-3 text-center border-success">
                <h6>Pending Delevery Qty</h6>
                <h4 class="text-success">{{ $pendingDeliveryQty }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center border-success">
                <h6>Approve Delevery Qty</h6>
                <h4 class="text-success">{{ $approvedDeliveryQty }}</h4>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-3 text-center border-success">
                <h6>Approve by Value Adjustment</h6>
                <h4 class="text-success">{{ $totalApprovedQty }}</h4>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card p-3 text-center border-warning">
                <h6>Total Blance Qty</h6>
                <h4 class="text-warning">{{ $blanceQty }}</h4>
            </div>
        </div>
    </div>

@endif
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

$('#filterPending').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 11);
    window.location.href = url.toString();
});

$('#filterApproved').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 1);
    window.location.href = url.toString();
});

$('#filterAll').on('click', function () {
    let url = new URL(window.location.href);
    url.searchParams.set('status', 'all');
    window.location.href = url.toString();
});
</script>