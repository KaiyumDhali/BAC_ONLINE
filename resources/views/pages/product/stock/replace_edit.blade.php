<x-default-layout>
    <style>
        .card .card-header { min-height: 40px; }
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
        .amount-negative { color: #dc3545; font-weight: 600; } /* return দেখাতে */
        .amount-positive { color: #198754; font-weight: 600; } /* sale দেখাতে */
    </style>

    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form class="px-0" id="salesform" method="POST" 
      action="{{ route('replace.update', $invoiceInfo->invoice_no) }}" 
      enctype="multipart/form-data">
    @csrf
<input type="hidden" name="is_update" value="1">
@foreach($stocks as $key => $item)
<tr>

    <input type="hidden" name="table_stock_id[]" value="{{ $item->id }}">
    <input type="hidden" name="previous_stock_date" value="{{ $item->stock_date }}">
    <input type="hidden" id="invoice_no" value="{{ $invoiceInfo->invoice_no ?? '' }}">
    
    <!-- other fields -->
   
    
</tr>
@endforeach
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12 card shadow">
                            <div class="card-header px-2 mx-0">
                                <div class="d-sm-flex align-items-center justify-content-between w-100">
                                    
                                    <h1 class="h3 mb-0 text-gray-800">
                                        {{ __('Replacement Edit') }}
                                    </h1>

                                    <div>
                                        <span class="badge fs-6 px-3 py-2 ">
                                            Invoice No: {{ $invoiceInfo->invoice_no ?? 'N/A' }}
                                        </span>
                                    </div>

                                </div>
                            </div>

                            <div class="card-body py-3 px-2">
                                <div class="col-md-12 pb-3">
                                    <div class="row">
                                        <div class="form-group col-md-2 pt-0 pb-2">
                                        <label class="required">{{ __('Replacement Date') }}</label>
                                        
                                        @can('change replace edit date')
                                        <input type="date" class="form-control form-control-sm form-control-solid"
                                            id="voucher_date" name="voucher_date" 
                                            value="{{ \Carbon\Carbon::parse($invoiceInfo->stock_date)->format('Y-m-d') }}" 
                                            required />
                                            
                                            @else
                                            
                                             <input type="date" class="form-control form-control-sm form-control-solid"
                                            id="voucher_date" name="voucher_date" 
                                            value="{{ \Carbon\Carbon::parse($invoiceInfo->stock_date)->format('Y-m-d') }}" 
                                            required readonly />
                                            
                                            @endcan 
                                    </div>

                                        <div class="form-group col-md-4 pt-0 pb-2">
                                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <label class="required">Customer Type</label>
                                                   <select class="form-select form-select-sm" name="customer_type" id="customerType" required>
    <option value="">Select Customer Type</option>

    @foreach ($customerTypes as $key => $value)
        <option value="{{ $key }}"
            {{ (isset($selectedCustomerType) && $selectedCustomerType == $key) ? 'selected' : '' }}>
            {{ $value }}
        </option>
    @endforeach

    {{-- Supplier option --}}
    <option value="supplier"
        {{ (isset($selectedCustomerType) && $selectedCustomerType == 'supplier') ? 'selected' : '' }}>
        Supplier
    </option>
</select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6 pt-0 pb-2">
                                            <div class="card-body px-0 pb-2 pt-0 d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <label class="required">{{ __('Select Customer') }}</label>
                                                    <select id="changeCustomer" class="form-control form-control-sm"
                                                            name="customer_id" data-control="select2" required>
                                                        <option value="{{ $invoiceInfo->customer_id ?? $invoiceInfo->supplier_id }}" selected>
                                                            {{ $invoiceInfo->customer->customer_name ?? $invoiceInfo->supplier_finance_account->account_name }}
                                                        </option>
                                                    </select>
                                                </div>
                                                <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-5"
                                                    data-bs-toggle="modal" data-bs-target="#add_customer_modal">
                                                    Add
                                                </a>
                                            </div>
                                        </div>
                                        <!-- <div class="form-group col-md-6 pt-0 pb-2">
                                            <div id="customerInfoCard" class="card mt-2 p-2 bg-light" style="display: none;">
                                                <div><strong>Mobile:</strong> <span id="customerMobileText">-</span></div>
                                                <div><strong>Address:</strong> <span id="customerAddressText">-</span></div>
                                            </div>
                                        </div> -->
                                        <div class="form-group col-md-12 d-none customerInfo">
                                        <div class="row">

                                        <!-- <div class="form-group col-md-4">
                                            <label id="customerAdd3"></label>
                                        </div> -->
                                        <div class="form-group col-md-4">
                                           <label class="form-control form-control-sm" id="customerAdd4"></label>
                                        </div>
                                        <div class="form-group col-md-8">
                                            <label class="form-control form-control-sm" id="customerAdd5"></label>
                                        </div>
</div>
</div>
                                  


                                        <!-- <div class="form-group col-md-3 d-none customerInfo">
                                            <div class="card mt-5 p-2">
                                                <label for="" id="customerAdd4"></label>
                                            </div>
                                        </div> -->
                                        <!-- <div class="form-group col-md-3 d-none customerInfo">
                                            <div class="card mt-5 p-2">
                                                <label for="" id="customerAdd3"></label>
                                            </div>
                                        </div> -->
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-4 pt-0 pb-2">
                                            <label>{{ __('Select Warehouse') }}</label>
                                            <select id="warehouseId" class="form-select form-select-sm"
                                                name="warehouse_id" data-control="select2"
                                                data-placeholder="Select Warehouse" required>
                                                <option></option>
                                                @foreach ($warehouses as $warehouse)
                                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 pt-0 pb-2 d-none">
                                            <label>{{ __('Scan Product Code') }}</label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="change_product_2" name="product_code_scan" value="">
                                        </div>
                                        <div class="form-group col-md-2 ">
                                          
                                        <label class="required">{{ __('Product Type') }}</label>
                                        <select class="form-select form-select-sm" 
                                                name="stock_status" 
                                                id="stock_status"
                                                required>
                                            <option value="1">WRONG PRODUCT</option>
                                            <option value="0" selected>NEW PRODUCT</option>
                                        </select>
                                   
                                        </div>
                                        <div class="form-group col-md-4 pt-0 pb-2">
                                            <label>{{ __('Select Product') }}</label>
                                            <select id="changeProduct" class="form-select form-select-sm"
                                                name="product_id" data-control="select2" data-hide-search="false">
                                                <option value="">Select Product</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}">
                                                        Name: {{ $product->product_name }} (Code: {{ $product->product_code }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2 ">
                                            <label class="required">Replace Type</label>
                                            <select id="entryType" class="form-select form-select-sm">
                                                <option value="sale" selected>CLIENT DELIERY </option>
                                                <option value="return">CLIENT RECEIVE</option>
                                                
                                                
                                            </select>
                                        </div>
                                    </div>

                                    {{-- NEW: Entry Type --}}
                                    <div class="row">
                                        
                                    </div>

                                    <div class="row">
                                             
                                        <div class="form-group col-md-4 my-3">
                                            <label>{{ __('Product Name') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid"
                                                id="product_name" name="product_name" value="" />
                                        </div>

                                        <div class="form-group col-md-2 my-3 d-none">
                                            <label>{{ __('Code') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" readonly
                                                id="product_code" name="product_code" />
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label>{{ __('Unit Name') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid" readonly
                                                id="sales_unit" name="sales_unit" />
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label>{{ __('Price (Per Unit)') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid"
                                                id="sales_price" name="sales_price"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">

                                            <input type="hidden" class="form-control form-control-sm"
                                                id="purchase_price" name="purchase_price"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label>{{ __('Present Stock') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid"
                                                id="present_stock" name="present_stock" readonly>
                                        </div>

                                        <div class="form-group col-md-2 my-3 d-none">
                                            <label>{{ __('Product ID') }}</label>
                                            <input type="number" class="form-control form-control-sm form-control-solid"
                                                id="product_id_2" name="product_id_2" value="" />
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label>{{ __('Quantity') }}</label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="productQuantity1" name="quantity"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <label>{{ __('Amount') }}</label>
                                            <input type="text" class="form-control form-control-sm form-control-solid"
                                                id="quantityAmount" name="Amount" value="0" readonly />
                                        </div>

                                        <div class="form-group col-md-2 my-3 d-none">
                                            <label>Discount Type</label>
                                            <select class="form-select form-select-sm" data-control="select2" id="percentageType">
                                                <option value="">--Select Type--</option>
                                                <option value="1" selected>Fixed</option>
                                                <option value="2">Percentage</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-2 d-none my-3" id="percentageInputContainer">
                                            <label>Percentage</label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="percentageInput"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3 d-none" id="amountInputContainer">
                                            <label>Discount</label>
                                            <input type="text" class="form-control form-control-sm"
                                                id="discount"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                        </div>

                                        <div class="form-group col-md-2 my-3">
                                            <button type="button" id="addProduct"
                                                class="btn btn-sm btn-primary px-5 mt-6">Add to Cart</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Cart --}}
                        <div class="col-md-12 card shadow my-5 px-5 mx-0">
                            <div id="cart_product">
                             <table id="product_add" class="table table-bordered mt-4">

                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Type</th>
                                        <th>Product Type</th>
                                        <th class="d-none">WH.ID</th>
                                        <th class="d-none">P.ID</th>
                                        <th>Product Name</th>
                                        <th>Unit</th>
                                        <th>Stock</th>
                                        <th>P. Price</th>
                                        <th>S. Price</th>
                                        <th class="w-100px">Quantity</th>
                                        
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>

                              @foreach($stocks as $key => $item)
                                @php
                                    $entryType = $item->invoice_type == 'CLIENTDELEVERY' ? 'sale' : 'return';
                                    $currentStock = $item->stock_in_quantity - $item->stock_out_quantity;
                                    $originalQty = $item->stock_type == 'Out' ? $item->stock_out_quantity : $item->stock_in_quantity;
                                @endphp
                            <tr class="each_row" data-id="{{ $key+1 }}"
                                data-original-qty="{{ $originalQty }}"
                                data-stock="{{ $currentStock }}"
                                data-dupkey="{{ $item->warehouse_id }}|{{ $item->product_id }}|{{ $item->invoice_type }}|{{ $item->stock_out_unit_price ?: $item->stock_in_unit_price }}">

                                <td class="text-center">
                                    {{ $key+1 }}
                                    <input type="hidden" name="table_entry_type[]" value="{{ $entryType }}">
                                </td>

                                <td>
                                    {{ match($item->invoice_type) {
                                        'SALE' => 'Sale',
                                        'RETURN' => 'Return',
                                        'CLIENTDELEVERY' => 'Client Delivery',
                                        'CLIENTRECEIVED' => 'Client Received',
                                        null, '' => 'N/A',
                                        default => $item->invoice_type
                                    } }}
                                </td>
                                <td class="text-center">
                                    {{ $item->stock_status == 1 ? 'WRONG PRODUCT' : 'NEW PRODUCT' }}
                                    <input type="hidden" name="table_stock_status[]" value="{{ $item->stock_status }}">
                                </td>
                                <td class="d-none">
                                    {{ $item->warehouse_id }}
                                    <input type="hidden" name="table_warehouse_id[]" value="{{ $item->warehouse_id }}">
                                </td>
                                <td class="d-none">
                                    {{ $item->product_id }}
                                    <input type="hidden" name="table_product_id[]" value="{{ $item->product_id }}">
                                </td>

                                <td>{{ $item->product->product_name }}</td>
                                <td>{{ $item->product->unit->unit_name ?? '' }}</td>

                                <td>
                                    <span class="stock_text">{{ $currentStock }}</span>
                                    <!-- ✅ table_stock hidden input আর দরকার নেই, data-attribute ব্যবহার হবে -->
                                </td>

                            @php
                                if ($item->invoice_type == 'CLIENTDELEVERY') {
                                    $purchasePrice = $item->purchase_price ?? 0;
                                    $salePrice = $item->stock_out_unit_price ?? 0;
                                } elseif ($item->invoice_type == 'CLIENTRECEIVED') {
                                    $purchasePrice = $item->purchase_price ?? 0;
                                    $salePrice = $item->stock_in_unit_price ?? 0;
                                } else {
                                    $purchasePrice = 0;
                                    $salePrice = 0;
                                }
                            @endphp

                            <td class="text-end">
                                <span class="purchase_text">{{ number_format($purchasePrice, 2) }}</span>
                                <input type="hidden" class="table_purchase_price" name="table_purchase_price[]" value="{{ $purchasePrice }}">
                            </td>

                            <td class="text-end">
                                <input type="text"
                                    class="form-control form-control-sm text-end table_price_input"
                                    value="{{ number_format($salePrice, 2, '.', '') }}"
                                    style="width:90px; display:inline-block;"
                                    oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                <input type="hidden" class="table_price" name="table_product_price[]" value="{{ $salePrice }}">
                                <input type="hidden" class="table_discount" name="table_product_discount[]" value="0">
                            </td>

                            <td class="text-end">
                                <input type="number"
                                    step="0.01"
                                    class="form-control form-control-sm text-end table_quantity"
                                    name="table_product_quantity[]"
                                    value="{{ $item->stock_type == 'Out' ? $item->stock_out_quantity : $item->stock_in_quantity }}"
                                    style="width:90px; display:inline-block;">
                            </td>

                                <td class="text-end amount_cell">
                                    @php
                                        $qty = $item->stock_out_quantity ?: $item->stock_in_quantity;
                                        $unit_price = $item->stock_out_unit_price ?: $item->stock_in_unit_price;
                                        $line_total = $qty * $unit_price;
                                    @endphp
                                    @if($entryType == 'return')
                                        <span class="amount-negative">- {{ number_format($line_total,2) }}</span>
                                    @else
                                        <span class="amount-positive">{{ number_format($line_total,2) }}</span>
                                    @endif
                                    <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="{{ $line_total }}">
                                </td>

                                <td class="text-center">
                                    <button type="button" data-id="{{ $key+1 }}" class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button>
                                </td>
                            </tr>
                            @endforeach

                                </table>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Summary --}}
                <div class="col-md-4">
                    <div class="card shadow px-10 pb-8 ms-0 ms-md-5">
                        <div class="card-header my-3 mx-0 px-2">
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <h1 class="h3 mb-0 text-gray-800">{{ __('Summary') }}</h1>
                            </div>
                        </div>

                        

                        <div class="card card-flush h-xl-100 my-3">
                            <div class="card-header py-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-gray-800">Payment Method</span>
                                </h3>
                            </div>

                            <div class="card-body pt-0">
                                <ul class="nav nav-pills nav-pills-custom my-0">
                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2 active"
                                            data-bs-toggle="pill" href="#kt_tab_1" data-value="Cash">
                                            <div class="nav-icon">
                                                <i class="fa-solid fa-bangladeshi-taka-sign pb-2" style="font-size:20px;"></i>
                                            </div>
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">Cash</span>
                                            <span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                        </a>
                                    </li>

                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                            data-bs-toggle="pill" href="#kt_tab_2" data-value="Bank">
                                            <div class="nav-icon">
                                                <i class="fa-solid fa-building-columns pb-2" style="font-size:20px;"></i>
                                            </div>
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">Bank</span>
                                            <span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                        </a>
                                    </li>

                                    <li class="nav-item my-3 me-3 me-lg-6">
                                        <a class="paymentType nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-60px h-65px pt-3 pb-2"
                                            data-bs-toggle="pill" href="#kt_tab_3" data-value="mBank">
                                            <i class="fa-solid fa-mobile pb-2" style="font-size:20px;"></i>
                                            <span class="nav-text text-gray-800 fw-bold fs-7 lh-1">mBank</span>
                                            <span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="form-group">
                                        <label>Receive Account</label>
                                        <select id="changeAccountsName" class="form-control form-control-sm"
                                            name="receive_account" data-control="select2">
                                            <option value="">Select Payment Account</option>
                                            @foreach ($toAccounts as $toAccount)
                                                <option value="{{ $toAccount->id }}">{{ $toAccount->account_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="tab-pane fade" id="kt_tab_2">
                                        <div class="form-group">
                                            <label>Select Type</label>
                                            <select id="chequeType" class="form-control form-control-sm" name="cheque_type"
                                                data-control="select2" data-placeholder="Select Cheque Type">
                                                <option value="">Select Type</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Cash Deposit">Cash Deposit</option>
                                                <option value="Online">Online</option>
                                                <option value="CHT">CHT</option>
                                                <option value="RTGS">RTGS</option>
                                            </select>
                                        </div>

                                        <div id="bankInfo" class="d-none">
                                            <div class="form-group">
                                                <label>Cheque No</label>
                                                <input type="text" class="form-control form-control-sm" name="cheque_no" value="0" />
                                            </div>
                                            <div class="form-group">
                                                <label>Cheque Date</label>
                                                <input type="date" class="form-control form-control-sm" name="cheque_date" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="kt_tab_3">
                                        <div class="form-group">
                                            <label>Select Mobile Bank</label>
                                            <select class="form-control form-control-sm" name="mobile_bank_name" data-control="select2">
                                                <option value="">Select Mobile Bank</option>
                                                <option value="bKash">bKash</option>
                                                <option value="Nagad">Nagad</option>
                                                <option value="Rocket">Rocket</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Mobile Number</label>
                                            <input type="text" class="form-control form-control-sm" name="mobile_number" value="0" />
                                        </div>
                                        <div class="form-group">
                                            <label>Transaction ID</label>
                                            <input type="text" class="form-control form-control-sm" name="transaction_id" value="0" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Sale Subtotal</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="saleSubtotal" value="0" readonly />
                                    </div>

                                    <div class="form-group mt-2">
                                        <label>Return Subtotal</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="returnSubtotal" value="0" readonly />
                                    </div>

                                    <div class="form-group mt-2">
                                        <label>{{ __('Net Total Amount') }}</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="netTotalAmount" name="netTotalAmount" value="0" readonly />
                                    </div>
                                    <div class="form-group">
                                        <label for="transportCost">{{ __('Transport Cost') }}</label>
                                        <input type="number"
                                            class="form-control form-control-sm"
                                            id="transportCost"
                                            name="transport_cost"
                                            value="{{ $invoiceInfo->other_cost ?? 0 }}"
                                            min="0"
                                            oninput="calculateVAT()">
                                    </div>
                                                                        <div class="form-group mt-2">
                                        <label>Grand Total</label>
                                        <input type="number"
                                            class="form-control form-control-sm form-control-solid"
                                            id="grandTotalAmount"
                                            name="grand_total"
                                            value="0"
                                            readonly />
                                    </div>
                                        <div class="form-group d-none">
                                        <label for="invDiscount">{{ __('Invoice Discount') }}</label>
                                        <input type="number" class="form-control form-control-sm" id="invDiscount"
                                            name="invDiscount" value="0" oninput="calculateVAT()">
                                    </div>
                                    <div class="form-group mt-2 ">
                                        <label>Receive Amount</label>
                                        <input type="text"
                                    class="form-control form-control-sm"
                                    id="givenAmount"
                                    name="givenAmount"
                                    value="{{ $receiveAmount ?? 0 }}">
                                    </div>
                                    <div class="form-group mt-2 d-none" id="payToCustomerBox">
                                        <label>Pay to Customer Amount</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="payToCustomerAmount" name="payToCustomerAmount" value="0"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                    </div>

                                    <div class="form-group mt-2 ">
                                        <label><span id="dueOrReturn">Due/Return</span> Amount</label>
                                        <input type="number" class="form-control form-control-sm form-control-solid"
                                            id="returnAmount" name="returnAmount" value="0" readonly />
                                    </div>
                                    <div class="form-group col-md-12 pt-0 pb-2 d-none">
                                            <label class="required">{{ __('Commitment Date') }}</label>
                                            <input type="date" class="form-control form-control-sm form-control-solid"
                                                id="commitment_date" name="commitment_date" value="" />
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="fw-semibold">Customer Current Net Balance</span>
                                        <span class="fw-bold" id="currentNetBalanceText">0.00</span>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="fw-semibold">After This Invoice Balance</span>
                                        <span class="fw-bolder fs-5" id="afterInvoiceBalanceText">0.00</span>
                                    </div>
                                         
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                                        <label class="required form-label">Select Status</label>
                                        <select class="form-select form-select-sm" name="status" required>
                                           
                                                <option value="1">Approve</option>
                                                <option value="11">Pending</option>
                                           
                                        </select>
                                    </div>

                        <div class="form-group">
                            <label>Remarks</label>
                            <input type="text" class="form-control form-control-sm" id="remarks" name="remarks" />
                        </div>

                                    
                              
                        <button type="submit" id="submitBtn"
                            class="btn btn-sm btn-success px-5 mt-5">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- modal unchanged: আপনার আগের modal 그대로 রাখুন -->
    {{-- ... add_customer_modal ... --}}
<div class="modal fade" id="add_customer_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Customer</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                    <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('customers.store') }}" enctype="multipart/form-data">
                        @csrf

                      <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Type</label>
                                        <select class="form-select form-select-sm" name="customer_type" required>
                                            <option value="">Select Customer Type</option>
                                            @foreach ($customerTypes as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Code</label>
                                        <input type="text" name="customer_code"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Code"
                                            value="" required>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Name</label>
                                        <input type="text" name="customer_name"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Name"
                                            value="" required>
                                        <input type="text" class="form-control form-control-sm" name="sumite_type"
                                            value="1" hidden>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select form-select-sm" name="customer_gender">
                                            <option value="" selected>--Select Gender--</option>
                                            <option value="1">Male</option>
                                            <option value="0">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="form-label">Cell Number</label>
                                        <input type="text" name="customer_mobile"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Mobile"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> E-mail </label>
                                        <input type="text" name="customer_email"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Email"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">DOB</label>
                                        <input type="date" name="customer_DOB"
                                            class="form-control form-control-sm mb-2" placeholder="Customer DOB"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">NID Number</label>
                                        <input type="text" name="nid_number"
                                            class="form-control form-control-sm mb-2" placeholder="NID Number"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Vat Reg No</label>
                                        <input type="text" name="vat_reg_no"
                                            class="form-control form-control-sm mb-2" placeholder="Vat Reg No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> e-TIN No </label>
                                        <input type="text" name="tin_no"
                                            class="form-control form-control-sm mb-2" placeholder="Tin No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Trade License</label>
                                        <input type="text" name="trade_license"
                                            class="form-control form-control-sm mb-2" placeholder="Trade License"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Commission Rate</label>
                                        <input type="text" name="discount_rate"
                                            class="form-control form-control-sm mb-2" placeholder="Discount Rate"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Customer Address</label>
                                        <input type="text" name="customer_address"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Shipping Address</label>
                                        <input type="text" name="shipping_address"
                                            class="form-control form-control-sm mb-2" placeholder="Shipping Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Previous Due</label>
                                        <input type="text" name="is_previous_due"
                                            class="form-control form-control-sm mb-2" placeholder="Previous Due"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Status</label>
                                        <select class="form-select form-select-sm" name="status">
                                            <option value="">--Select Status--</option>
                                            <option value="1" selected>Active</option>
                                            <option value="0">Disable</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="text-center pt-5">
                            <button class="btn btn-sm btn-success me-5" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                <span class="indicator-label">Submit</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
    </div>
</x-default-layout>

<script type="text/javascript">
/** =============================
 *  Prevent submit on Enter
 * ============================== */
document.getElementById("salesform").addEventListener("keydown", function(event) {
    if (event.key === "Enter") event.preventDefault();
});

/** =============================
 *  Submit validation
 * ============================== */
document.getElementById("submitBtn").addEventListener("click", function(event) {
    event.preventDefault();

    var voucherDate = document.getElementById("voucher_date");
    var commitmentDate = document.getElementById("commitment_date");
    var customerSelect = document.getElementById("changeCustomer");
    var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
    var givenAmount = parseFloat(document.getElementById("givenAmount").value) || 0;
    var accountsName = document.getElementById("changeAccountsName");
    var payToCustomer = parseFloat($('#payToCustomerAmount').val()) || 0;
    if (voucherDate.value === "") {
        Swal.fire({ icon:'error', title:'No Voucher Date Selected', text:'Please select a voucher date.' });
    } else if (customerSelect.value === "") {
        Swal.fire({ icon:'error', title:'No Customer Selected', text:'Please select a customer.' });
    } else if (productInputs.length === 0) {
        Swal.fire({ icon:'error', title:'No Products Selected', text:'Please add at least one item.' });
    } else if (givenAmount > 0 && accountsName.value === "") {
        Swal.fire({ icon:'error', title:'No Account Selected', text:'Please select receive account.' });
    } 
     else if (payToCustomer > 0 && accountsName.value === "") {
        Swal.fire({ icon:'error', title:'No Account Selected', text:'Please select payment account.' });

    }else {
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to submit the form?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'No, cancel',
        }).then((result) => {
            if (result.isConfirmed) document.getElementById("salesform").submit();
            else Swal.fire('Cancelled', 'Your form submission has been cancelled.', 'error');
        });
    }
});

/** ============================================================
 *  GLOBALS
 * ============================================================ */
let id = 1;
window.customer_current_balance = 0;

// Toggle this: true করলে price edit করলে সাথে সাথে save হবে
const ENABLE_PRICE_AUTOSAVE = true;

/** =============================
 * Helpers
 * ============================== */
function n2(num){
    num = parseFloat(num);
    if(isNaN(num)) num = 0;
    return Number(num.toFixed(2));
}
function onlyNumberDot(v){
    return String(v).replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');
}

/** =============================
 *  Due/Return + Balance box
 * ============================== */
function updateDueReturn(){
    let net = parseFloat($('#grandTotalAmount').val()) || 0;
    let given = parseFloat($('#givenAmount').val()) || 0;
    let payToCustomer = parseFloat($('#payToCustomerAmount').val()) || 0;

    // ✅ Pay box শুধুই net<0 হলে show হবে (balance দিয়ে নয়)
    if(net < 0){
        $('#payToCustomerBox').removeClass('d-none');
    }else{
        $('#payToCustomerBox').addClass('d-none');
        // ✅ net>=0 হলে payToCustomer force 0
        if(payToCustomer > 0){
            $('#payToCustomerAmount').val('0');
            payToCustomer = 0;
        }
    }

    // ✅ Remaining due/return after receive & pay
    let remaining = net - given + payToCustomer; // + payToCustomer => return reduce towards 0

    if (remaining > 0) {
        $('#dueOrReturn').text('Due');
        $('#returnAmount').val(remaining.toFixed(2));
    } else if (remaining < 0) {
        $('#dueOrReturn').text('Return');
        $('#returnAmount').val(Math.abs(remaining).toFixed(2));
    } else {
        $('#dueOrReturn').text('Due/Return');
        $('#returnAmount').val('0.00');
    }
}



// current + invoiceNet - paidNow
function updateCustomerBalanceBox(){
    let current     = parseFloat(window.customer_current_balance) || 0;
    let invoiceNet  = parseFloat($('#netTotalAmount').val()) || 0;   // sale-return
    let receivedNow = parseFloat($('#givenAmount').val()) || 0;      // customer pays us
    let paidToCust  = parseFloat($('#payToCustomerAmount').val()) || 0; // we pay customer
    let transection  = parseFloat($('#transportCost').val()) || 0; // we pay customer

    // after = current + invoiceNet - receivedNow + paidToCust
    // কারণ: paidToCust দিলে customer balance বাড়বে (আমরা customer কে টাকা দিলাম)
    let after = n2(current + invoiceNet + transection - receivedNow + paidToCust);

    $('#currentNetBalanceText').text(n2(current).toFixed(2));
    $('#afterInvoiceBalanceText').text(after.toFixed(2));
}


/** =============================
 *  Summary calc
 * ============================== */
function recalcSummary() {
    let sale = 0, ret = 0;

    $('#product_add tr.each_row').each(function(){
        let entryType = $(this).find('input[name="table_entry_type[]"]').val();
        let qty = parseFloat($(this).find('input.table_quantity').val()) || 0;
        let price = parseFloat($(this).find('input.table_price').val()) || 0;
        let line = qty * price;

        // ✅ FIX: correct condition
        if(entryType === 'sale'){
            sale += line;
        } else if(entryType === 'return'){
            ret += line;
        }

        $(this).find('input.table_cart_amount').val(line);

        let signed = (entryType === 'return') ? -line : line;

        $(this).find('td.amount_cell span').text(signed.toFixed(2));
    });

    let invDiscount = parseFloat($('#invDiscount').val()) || 0;
    let transport = parseFloat($('#transportCost').val()) || 0;

    if(invDiscount > sale) invDiscount = sale;

    let net = sale - invDiscount - ret;
    let grandTotal = net + transport;

    $('#saleSubtotal').val(sale.toFixed(2));
    $('#returnSubtotal').val(ret.toFixed(2));
    $('#netTotalAmount').val(net.toFixed(2));
    $('#grandTotalAmount').val(grandTotal.toFixed(2));

    updateDueReturn();
    updateCustomerBalanceBox();
}

$('#transportCost').on('keyup change', function(){
    recalcSummary();
});


/** ============================================================
 *  ✅ Page load হওয়ার পর প্রতিটা পুরনো row-এর জন্য
 *  আসল present stock এনে data-stock আপডেট করা (Sales Update page-এর মতোই)
 * ============================================================ */
function refreshStockForExistingRows() {
    $('#product_add tr.each_row').each(function () {
        let row = $(this);
        let productId = row.find('input[name="table_product_id[]"]').val();
        let stockStatus = row.find('input[name="table_stock_status[]"]').val();

        if (!productId) return;

        $.ajax({
            url: "{{ route('productDetailsByStatus', ['id' => '__ID__', 'status' => '__STATUS__']) }}"
                .replace('__ID__', productId)
                .replace('__STATUS__', stockStatus),
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                if (!data || data.length === 0) return;

                let product = data[0];
                let presentStock = parseFloat(product.present_stock || 0);

                // ✅ .attr() এবং .data() দুটোই sync রাখা হচ্ছে
                row.attr('data-stock', presentStock);
                row.data('stock', presentStock);

                // ✅ Visible Stock টেক্সটও আপডেট (top form present stock এর সাথে match করার জন্য)
                row.find('span.stock_text').text(presentStock.toFixed(2));
            },
            error: function (xhr) {
                console.log('Stock refresh error:', xhr.responseText);
            }
        });
    });
}
/** =============================
 *  UI Amount format
 * ============================== */
function makeAmountHtml(entryType, signedAmount){
    const abs = Math.abs(signedAmount).toFixed(2);
    if(entryType === 'return'){
        return `<span class="amount-negative">- ${abs}</span>`;
    }
    return `<span class="amount-positive">${abs}</span>`;
}

/** =============================
 *  Duplicate key (merge condition)
 *  NOTE: price included so diff price won't merge
 * ============================== */
function keyForDuplicate(warehouseId, productId, entryType, price, stockStatus){
    return `${warehouseId}|${productId}|${entryType}|${Number(price).toFixed(2)}|${stockStatus}`;
}

/** =============================
 *  Insert row by type
 * ============================== */
function insertRowByType(entryType, rowHtml){
    if(entryType === 'sale'){
        let firstReturn = $('#product_add tr.each_row').filter(function(){
            return $(this).find('input[name="table_entry_type[]"]').val() === 'return';
        }).first();

        if(firstReturn.length){
            firstReturn.before(rowHtml);
        }else{
            $('#product_add').append(rowHtml);
        }
    }else{
        $('#product_add').append(rowHtml);
    }
}
function moveRowByType($row){
    let entryType = $row.find('input[name="table_entry_type[]"]').val();
    if(entryType === 'sale'){
        let firstReturn = $('#product_add tr.each_row').not($row).filter(function(){
            return $(this).find('input[name="table_entry_type[]"]').val() === 'return';
        }).first();

        if(firstReturn.length){
            $row.insertBefore(firstReturn);
        }else{
            $row.appendTo('#product_add');
        }
    }else{
        $row.appendTo('#product_add');
    }
}

/** =============================
 *  Reset fields
 * ============================== */
function resetFields() {
    $('#changeProduct').val('').trigger('change').select2('open');
    $('#product_name').val('');
    $('#sales_unit').val('');
    $('#sales_price').val('');
    $('#purchase_price').val('');
    $('#present_stock').val('');
    $('#productQuantity1').val('');
    $('#quantityAmount').val('');
    $('#discount').val('');
    $('#percentageInput').val('');
    $('#percentageType').val('1');
    $('#percentageInputContainer').addClass('d-none');
    $('#discount').prop('readonly', false);
}

/** ============================================================
 *  Product details fetch (default price) + Customer wise price apply
 * ============================================================ */
function fetchCustomerWisePrice(customerId, productId, fallbackPrice){
    if(!customerId || !productId){
        $('#sales_price').val(parseFloat(fallbackPrice || 0).toFixed(2));
        onChangeCalculateTotalAmount();
        return;
    }

    // ✅ correct route url (Laravel route helper)
    const url = "{{ route('customer_product_price', ['customerId' => '__CID__', 'productId' => '__PID__']) }}"
        .replace('__CID__', customerId)
        .replace('__PID__', productId);

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function(res){
            // যদি customer wise price থাকে সেটাই বসবে, না থাকলে fallback (product table price)
            if(res && res.price !== null && res.price !== undefined && res.price !== ''){
                $('#sales_price').val(parseFloat(res.price).toFixed(2));
            }else{
                $('#sales_price').val(parseFloat(fallbackPrice || 0).toFixed(2));
            }
            onChangeCalculateTotalAmount();
        },
        error: function(xhr){
            console.log('Customer price fetch error:', xhr.responseText);
            $('#sales_price').val(parseFloat(fallbackPrice || 0).toFixed(2));
            onChangeCalculateTotalAmount();
        }
    });
}


function fetchProductDetails(productID) {

    let stockStatus = $('select[name="stock_status"]').val();

    $.ajax({
        url: "{{ route('productDetailsByStatus', ['id' => '__ID__', 'status' => '__STATUS__']) }}"
            .replace('__ID__', productID)
            .replace('__STATUS__', stockStatus),

        type: "GET",
        dataType: "json",

        success: function(data) {

            if (!data || data.length === 0) return;

            let product = data[0];

            $('#discount').val('');
            $('#percentageInput').val('');
            $('#percentageType').val('1');

            let present_stock = parseFloat(product.present_stock || 0).toFixed(2);

            $('#product_id_2').val(product.id);
            $('#product_name').val(product.product_name);
            $('#product_code').val(product.product_code);
            $('#sales_unit').val(product.unit.unit_name);

            let defaultPrice = parseFloat(product.sales_price || 0);

            let customerId = $('#changeCustomer').val();

            fetchCustomerWisePrice(customerId, product.id, defaultPrice);

            let avgPrice = parseFloat(product.avg_purchase_price) || 0;

            $('#purchase_price').val(avgPrice.toFixed(2));

            // ✅ filtered stock
            $('#present_stock').val(present_stock);

            onChangeCalculateTotalAmount();

            $('#productQuantity1').val('').focus();
        }
    });
}
$('select[name="stock_status"]').on('change', function () {

    let productID = $('#changeProduct').val();

    if(productID){
        fetchProductDetails(productID);
    }
});
$('#changeProduct').on('change', function() {
    let productID = $(this).val();
    if (productID) fetchProductDetails(productID);
});

/** =============================
 *  On qty/price change in top input
 * ============================== */
function onChangeCalculateTotalAmount() {
    let quantity = parseFloat($('#productQuantity1').val()) || 0;
    let sales_price = parseFloat($('#sales_price').val()) || 0;
    if (quantity > 0 && sales_price > 0) {
        let totalAmount = (quantity * sales_price).toFixed(2);
        $('#quantityAmount').val(totalAmount);
    } else {
        $('#quantityAmount').val(0);
    }
}
$('#productQuantity1, #sales_price').on('keyup change', onChangeCalculateTotalAmount);

/** =============================
 * Discount type
 * ============================== */
$('#percentageType').on('change', function() {
    $('#discount').val('');
    if ($(this).val() === '2') {
        $('#percentageInputContainer').removeClass('d-none');
        $('#discount').prop('readonly', true);
    } else {
        $('#percentageInputContainer').addClass('d-none');
        $('#discount').prop('readonly', false);
    }
});

$('#percentageInput').on('keyup change', function() {
    let percentageValue = parseFloat($(this).val()) || 0;
    let totalAmount = parseFloat($('#quantityAmount').val()) || 0;
    let discountAmount = (percentageValue / 100) * totalAmount;
    $('#discount').val(discountAmount.toFixed(2));
});

/** =============================
 * Enter triggers add
 * ============================== */
$('input').on('keypress', function(event) {
    if (event.key === "Enter") $('#addProduct').click();
});

/** ============================================================
 *  Add Product To Cart
 * ============================================================ */
$('#addProduct').on('click', function() {
    var voucherDate = $('#voucher_date').val();
    var customer = $('#changeCustomer').val();
    var warehouseId = $('#warehouseId').val();
    var stock_status = $('select[name="stock_status"]').val();
    var present_stock = $('#present_stock').val();

    var entryType = $('#entryType').val(); // sale/return

    var product_id = $('#changeProduct').val();
    var product_name = $('#product_name').val();
    var sales_unit = $('#sales_unit').val();

    var quantity = parseFloat($('#productQuantity1').val());
    var sales_price = parseFloat($('#sales_price').val()) || 0;
    var purchase_price = parseFloat($('#purchase_price').val()) || 0;
    var discount = parseFloat($('#discount').val()) || 0;

    if (!voucherDate) {
        Swal.fire({ icon:'error', title:'No Voucher Date Selected', text:'Please select a voucher date.' });
        return;
    }
    if (!customer) {
        Swal.fire({ icon:'error', title:'No Customer Selected', text:'Please select a customer.' });
        return;
    }
    if (!warehouseId) {
        Swal.fire({ icon:'error', title:'No Warehouse Selected', text:'Please select a warehouse.' });
        return;
    }
    if (!product_id) {
        Swal.fire({ icon:'error', title:'No Product Selected', text:'Please select a product.' });
        return;
    }
    if (!quantity || quantity <= 0) {
        Swal.fire({ icon:'error', title:'Invalid Quantity', text:'Please enter a valid quantity.' });
        $('#productQuantity1').focus();
        return;
    }

    if (!quantity || quantity <= 0) {
        Swal.fire({ icon:'error', title:'Invalid Quantity', text:'Please enter a valid quantity.' });
        $('#productQuantity1').focus();
        return;
    }

    // ✅ NEW: Stock limit check
    if (entryType === 'sale') {
    var availableStock = parseFloat(present_stock) || 0;
    if (quantity > availableStock) {
        Swal.fire({
            icon: 'error',
            title: 'Stock Limit Exceeded',
            text: 'Present Stock এর চেয়ে বেশি Quantity দেওয়া যাবে না। Available Stock: ' + availableStock
        });
        $('#productQuantity1').focus();
        return;
    }
}


    let gross = quantity * sales_price;
    let lineTotal = gross - discount;
    lineTotal = Number(lineTotal.toFixed(2));

    let signedForUI = (entryType === 'return') ? -lineTotal : lineTotal;

    // ✅ merge key includes price
    let dupKey = keyForDuplicate(
    warehouseId,
    product_id,
    entryType,
    sales_price,
    stock_status
);

    let duplicate_found = false;
    let existingRow = null;

    $('#product_add tr.each_row').each(function() {
        let k = $(this).data('dupkey');
        if (String(k) === String(dupKey)) {
            duplicate_found = true;
            existingRow = $(this);
            return false;
        }
    });

    if (duplicate_found) {
    let oldQty = parseFloat(existingRow.find('input.table_quantity').val()) || 0;
    let newQty = oldQty + quantity;

    // ✅ শুধু 'sale' এর জন্যই stock limit check হবে
    if (entryType === 'sale') {
        let rowStock = parseFloat(existingRow.data('stock')) || 0;
        let originalQty = parseFloat(existingRow.data('original-qty')) || 0;
        let maxStock = rowStock + originalQty;

        if (maxStock > 0 && newQty > maxStock) {
            Swal.fire({
                icon: 'error',
                title: 'Stock Limit Exceeded',
                text: 'Present Stock এর চেয়ে বেশি Quantity যোগ করা যাবে না। Available Stock: ' + maxStock
            });
            return;
        }
    }

    let oldDiscount = parseFloat(existingRow.find('input.table_discount').val()) || 0;
    let newDiscount = oldDiscount + discount;

    let rowPrice = parseFloat(existingRow.find('input.table_price').val()) || sales_price;

    let mergedGross = newQty * rowPrice;
    let mergedLine = mergedGross - newDiscount;
    mergedLine = Number(mergedLine.toFixed(2));

    existingRow.find('input.table_quantity').val(newQty);
    existingRow.find('input.table_discount').val(newDiscount);
    existingRow.find('span.discount_text').text(newDiscount.toFixed(2));
    existingRow.find('input.table_cart_amount').val(mergedLine);

    let signedMergedUI = (entryType === 'return') ? -mergedLine : mergedLine;

    existingRow.find('td.amount_cell').find('span').remove();
    existingRow.find('td.amount_cell').prepend(makeAmountHtml(entryType, signedMergedUI));

    moveRowByType(existingRow);
    recalcSummary();
} else {

        let rowHtml = `
    <tr class="each_row" data-id="${id}" data-dupkey="${dupKey}"
        data-original-qty="0" data-stock="${availableStock}">
        <td class="text-center">${id}
            <input type="hidden" name="table_purchase_price[]" value="${purchase_price}">
            <input type="hidden" name="table_stock_status[]" value="${$('select[name="stock_status"]').val()}">
            <input type="hidden" name="table_entry_type[]" value="${entryType}">
        </td>

        <td class="text-center">
        ${entryType === 'return' ? 'Client Received' : entryType === 'sale' ? 'Client Delivery' : entryType}
        </td>

        <td class="text-center">
          ${stock_status == 1 ? 'WRONG PRODUCT' : 'NEW PRODUCT'}
        </td>

        <td class="text-center d-none">
            ${warehouseId}
            <input type="hidden" name="table_warehouse_id[]" value="${warehouseId}">
        </td>

        <td class="text-center d-none">${product_id}</td>

        <td>
            ${product_name}
            <input type="hidden" name="table_product_id[]" value="${product_id}">
        </td>

        <td class="text-center">${sales_unit}</td>

        <td class="text-end">
            <span class="stock_text">${availableStock}</span>
        </td>

        <td class="text-end">
            <span class="discount_text">${purchase_price.toFixed(2)}</span>
            <input type="hidden" class="table_discount" name="table_product_discount[]" value="">
        </td>

        <td class="text-end">
            <input type="text"
                class="form-control form-control-sm text-end table_price_input"
                value="${sales_price.toFixed(2)}"
                style="width:90px; display:inline-block;"
                oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\\..*?)\\..*/g,'$1');">
            <input type="hidden" class="table_price" name="table_product_price[]" value="${sales_price}">
        </td>

        <td class="text-end">
            <input type="text" class="table_quantity form-control form-control-sm text-end"
                name="table_product_quantity[]"
                style="width:90px; display:inline-block;"
                value="${quantity}"
                oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\\..*?)\\..*/g,'$1');">
        </td>

        <td class="text-end amount_cell">
            ${makeAmountHtml(entryType, signedForUI)}
            <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="${lineTotal}">
        </td>

        <td class="text-center">
            <button type="button" data-id="${id}" class="add_product_delete btn btn-sm btn-danger py-1 px-3">X</button>
        </td>
    </tr>
`;

        insertRowByType(entryType, rowHtml);

        id++;
        recalcSummary();
    }

    resetFields();
});

/** =============================
 * Delete row
 * ============================== */
$(document).on('click', '.add_product_delete', function() {
    let rowId = $(this).data('id');
    $(`tr[data-id="${rowId}"]`).remove();
    recalcSummary();
});

/** ============================================================
 *  Qty change in cart row => update line
 * ============================================================ */
$('#cart_product').on('keyup change', 'input.table_quantity', function() {
    let row = $(this).closest('.each_row');
    let $input = $(this);

    let entryType = row.find('input[name="table_entry_type[]"]').val();

    let qty = parseFloat($input.val()) || 0;

    // ✅ শুধু 'sale' (Client Delivery / stock OUT) এর জন্যই stock limit check হবে
    if (entryType === 'sale') {
        let rowStock = parseFloat(row.data('stock')) || 0;
        let originalQty = parseFloat(row.data('original-qty')) || 0;
        let allowedMax = rowStock + originalQty;

        if (allowedMax > 0 && qty > allowedMax) {
            Swal.fire({
                icon: 'error',
                title: 'Stock Limit Exceeded',
                text: 'Present Stock এর চেয়ে বেশি Quantity দেওয়া যাবে না। Available Stock: ' + allowedMax
            });
            qty = allowedMax;
            $input.val(allowedMax);
        }
    }
    // ✅ entryType === 'return' হলে কোনো stock limit check হবে না

    let price = parseFloat(row.find('input.table_price').val()) || 0;
    let discount = parseFloat(row.find('input.table_discount').val()) || 0;

    let gross = qty * price;
    let line = gross - discount;
    line = Number(line.toFixed(2));

    row.find('input.table_cart_amount').val(line);

    let signedUI = (entryType === 'return') ? -line : line;
    row.find('td.amount_cell').find('span').remove();
    row.find('td.amount_cell').prepend(makeAmountHtml(entryType, signedUI));

    recalcSummary();
});
$('#cart_product').on('blur', 'input.table_quantity', function() {
    let row = $(this).closest('.each_row');
    moveRowByType(row);
});
/** ============================================================
 *  ✅ PRICE change in cart row => update line + optional autosave
 * ============================================================ */
function saveCustomerWisePrice(customerId, productId, price){
    if(!customerId || !productId) return;

    $.ajax({
        url: 'customerProductPriceSave',
        type: 'POST',
        dataType: 'json',
        data: {
            _token: "{{ csrf_token() }}",
            customer_id: customerId,
            product_id: productId,
            price: price
        }
    });
}

$('#cart_product').on('keyup change', '.table_price_input', function() {
    let row = $(this).closest('.each_row');

    let qty = parseFloat(row.find('input.table_quantity').val()) || 0;
    let price = parseFloat($(this).val()) || 0;
    let discount = parseFloat(row.find('input.table_discount').val()) || 0;
    let entryType = row.find('input[name="table_entry_type[]"]').val();

    // update hidden price (backend)
    row.find('input.table_price').val(price);

    let gross = qty * price;
    let line = gross - discount;
    line = Number(line.toFixed(2));

    row.find('input.table_cart_amount').val(line);

    let signedUI = (entryType === 'return') ? -line : line;
    row.find('td.amount_cell').find('span').remove();
    row.find('td.amount_cell').prepend(makeAmountHtml(entryType, signedUI));

    recalcSummary();

    // ✅ optional autosave customer wise price
    if(ENABLE_PRICE_AUTOSAVE){
        let customerId = $('#changeCustomer').val();
        let productId = row.find('input[name="table_product_id[]"]').val();
        saveCustomerWisePrice(customerId, productId, price);
    }
});

/** =============================
 * Given amount change
 * ============================== */
$('#givenAmount').on('keyup change', function(){
    updateDueReturn();
    updateCustomerBalanceBox();
});
$('#payToCustomerAmount').on('keyup change', function(){
    updateDueReturn();
    updateCustomerBalanceBox();
});


/** ============================================================
 *  Customer details => get net balance
 * ============================================================ */
$('#changeCustomer').on('change', function() {
    let customerID = $(this).val();
    loadCustomerData(customerID);
});


/** ============================================================
 *  Payment type -> load accounts list
 * ============================================================ */
$('.paymentType').on('click', function() {
    var paymentType = $(this).data('value');
    let url;

    if (paymentType === 'Bank') {
        url = "{{ route('account_list', ['code' => ':code']) }}".replace(':code', 100020004);
    } else if (paymentType === 'mBank') {
        url = "{{ route('account_list', ['code' => ':code']) }}".replace(':code', 100020003);
    } else {
        url = "{{ route('account_list', ['code' => ':code']) }}".replace(':code', 100020002);
    }

    $.ajax({
        url: url,
        type: "GET",
        data: { "_token": "{{ csrf_token() }}" },
        dataType: "json",
        success: function(response) {
            let acListData = response.acList;

            $('#changeAccountsName').empty();
            $('#changeAccountsName').append('<option value="" selected>Select Account Name</option>');

            if (acListData && Object.keys(acListData).length > 0) {
                $.each(acListData, function(id, accountName) {
                    $('#changeAccountsName').append(`<option value="${id}">${accountName}</option>`);
                });
            }
        }
    });
});

/** =============================
 * Cheque info toggle
 * ============================== */
$('#chequeType').on('change', function() {
    let chequeType = $(this).val();
    if (chequeType === 'Cheque') $('#bankInfo').removeClass('d-none');
    else $('#bankInfo').addClass('d-none');
});

/** =============================
 * Customer filter by type
 * ============================== */
$('#customerType').on('change', function () {
    let type = $(this).val();

    let $customerSelect = $('#changeCustomer');
    $customerSelect.empty().append('<option value="">Select Customer</option>');

    if (!type) return;

    // 🔹 URL param হিসেবে type পাঠাও
    $.get('/filter-customers-by-type/' + type, function (res) {

        if (!res || res.length === 0) {
            $customerSelect.append('<option value="">No data found</option>');
            return;
        }

        $.each(res, function (i, item) {
            $customerSelect.append(
                `<option value="${item.id}">${item.account_name}</option>`
            );
        });

        // select2 refresh
        $customerSelect.trigger('change.select2');
    });
});

function loadCustomerData(customerID){
    if (!customerID) return;

    let invoiceNo = $('#invoice_no').val(); // 👈 new

    $.ajax({
        url: "{{ route('customerBaseBalance', ['id' => '__ID__', 'invoiceNo' => '__INV__']) }}"
            .replace('__ID__', customerID)
            .replace('__INV__', invoiceNo ? invoiceNo : ''),
        type: "GET",
        dataType: "json",
        success: function(data) {
            if (!data) return;

            $('.customerInfo').removeClass('d-none');

            $('#customerAdd3').text('Net Balance: ' + (data.net_balance ?? 0));
            $('#customerAdd4').text('Mobile: ' + (data.account_mobile ?? '-'));
            $('#customerAdd5').text('Address: ' + (data.account_address ?? '-'));

            window.customer_current_balance = parseFloat(data.net_balance) || 0;

            updateCustomerBalanceBox();
        }
    });
}
function fillCustomer(data) {
    $.each(data, function (i, item) {
        $('#customerId').append(
            `<option value="${item.id}">${item.account_name}</option>`
        );
    });
}


$('#changeCustomer').on('change', function(){
    let pid = $('#changeProduct').val();
    if(pid){
        fetchProductDetails(pid);
    }
});


$('#invDiscount').on('keyup change', function(){
    let sale = parseFloat($('#saleSubtotal').val()) || 0;
    let disc = parseFloat($(this).val()) || 0;

    if(disc < 0){
        $(this).val(0);
        disc = 0;
    }

    if(disc > sale){
        Swal.fire({
            icon: 'error',
            title: 'Invalid Invoice Discount',
            text: 'Invoice discount cannot be greater than Sale Subtotal'
        });
        $(this).val(sale.toFixed(2));
    }

    recalcSummary(); // recompute everything
});

$('#new_card_form').on('submit', function(e){
    e.preventDefault();

    let form = $(this);
    let formData = form.serialize();

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
      success: function(res){

    let newOption = new Option(res.name, res.id, true, true);

    $('#changeCustomer').append(newOption).trigger('change');

    // ✅ Show mobile & address
    $('#customerMobileText').text(res.mobile || '-');
    $('#customerAddressText').text(res.address || '-');

    // 🔥 Show the card
    $('#customerInfoCard').show();

    $('#add_customer_modal').modal('hide');
    form[0].reset();

    Swal.fire({
    icon: 'success',
    title: 'Customer Added Successfully',
    text: 'New customer has been created.',
    timer: 500,
    timerProgressBar: true,
    showConfirmButton: false
});
},


        error: function(xhr){
            let errors = xhr.responseJSON?.errors;
            let message = 'Something went wrong';

            if(errors){
                message = Object.values(errors)[0][0];
            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message
            });
        }
    });
});

document.addEventListener("DOMContentLoaded", function() {
    recalcSummary(); // already selected products er summary update korbe
    refreshStockForExistingRows();

});

document.addEventListener("DOMContentLoaded", function() {
    let customerID = $('#changeCustomer').val();

    if(customerID){
        loadCustomerData(customerID);
    }
});
/** =============================
 * Sales success open pdf
 * ============================== */
var sessionInvoice = {!! json_encode(session('invoice')) !!};
var sessionDeliveryChallan = {!! json_encode(session('delivery_challan')) !!};
if (sessionInvoice) window.open("{{ route('sales_invoice_details_pdf', '') }}/" + sessionInvoice, '_blank');
if (sessionDeliveryChallan) window.open("{{ route('sales_challan_details_pdf', '') }}/" + sessionDeliveryChallan, '_blank');

</script>

@if(session('print_invoice'))
<script>
document.addEventListener("DOMContentLoaded", function() {

    let invoice = "{{ session('print_invoice') }}";

    let iframe = document.createElement('iframe');
    iframe.style.position = "fixed";
    iframe.style.right = "0";
    iframe.style.bottom = "0";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "0";

    iframe.src = "/sales/print/" + invoice;

    document.body.appendChild(iframe);

    iframe.onload = function() {
        setTimeout(function() {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };
});
</script>
@endif
@if(session('print_invoice1'))
<script>
document.addEventListener("DOMContentLoaded", function() {

    let invoice = "{{ session('print_invoice1') }}";

    let iframe = document.createElement('iframe');
    iframe.style.position = "fixed";
    iframe.style.right = "0";
    iframe.style.bottom = "0";
    iframe.style.width = "0";
    iframe.style.height = "0";
    iframe.style.border = "0";

    iframe.src = "/sales1/print/" + invoice;

    document.body.appendChild(iframe);

    iframe.onload = function() {
        setTimeout(function() {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 500);
    };
});



</script>
@endif
