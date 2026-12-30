<x-default-layout>
    <style>
        .card .card-header {
            min-height: 40px;
        }

        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>
    <div class="container-fluid">
        <!-- Page Heading -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="row ">
            <!-- Product Add to card Content Row -->
            <div class="col-md-8">
                <div class="row">
                    {{-- select product --}}
                    <div class="col-md-12 card shadow">
                        <div class="card-header px-2 mx-0">
                            <div class="d-sm-flex align-items-center justify-content-between">
                                <h1 class="h3 mb-0 text-gray-800">{{ __('Sales Update') }}</h1>
                            </div>
                        </div>
                        <div class="card-body py-3 px-2 mx-0">
                            <div class="col-md-12 pb-3">
                                <div class="row">
                                    <div class="form-group col-md-4 my-3">
                                        <label>{{ __('Select Warehouse') }}</label>
                                        <select id="warehouseId" class="form-select form-select-sm" name="warehouse_id"
                                            data-control="select2" data-hide-search="false">
                                            <option value="" disabled selected>Select Warehouse</option>
                                            @foreach ($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}"
                                                    @if ($stocks && isset($stocks[0]->warehouse_id) && $warehouse->id == $stocks[0]->warehouse_id) selected @endif>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6 my-3">
                                        <label>{{ __('Select Product') }}</label>
                                        <select id="changeProduct" class="form-select form-select-sm" name="product_id"
                                            data-control="select2" data-hide-search="false">
                                            <option value="" selected disabled>Select Product</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}">
                                                    {{ $product->product_name }}
                                                    (Code: {{ $product->product_code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <input type="hidden" id="purchase_price_hidden" value="0">
                                    <div class="form-group col-md-2 my-3">
                                        <label>Type</label>
                                        <select id="entryType" class="form-select form-select-sm">
                                            <option value="sale" selected>Sale</option>
                                            <option value="return">Return</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4 my-3">
                                        <label for="order">{{ __('Product Name') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="product_name" name="product_name " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Code') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="product_code" name="product_code " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Unit Name') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            readonly id="sales_unit" name="sales_unit " />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Price (Per Unit)') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="sales_price" name="sales_price"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Present Stock') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="present_stock" name="present_stock" readonly />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Quantity') }}</label>
                                        <input type="text" class="form-control form-control-sm" id="productQuantity"
                                            name="quantity"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label for="order">{{ __('Amount') }}</label>
                                        <input type="text" class="form-control form-control-sm form-control-solid"
                                            id="quantityAmount" name="Amount" value=0 readonly />
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <label class="">Discount Type</label>
                                        <select class="form-select form-select-sm" data-control="select2" name="type"
                                            id="percentageType">
                                            <option value="">--Select Type--</option>
                                            <option value="1" selected>Fixed</option>
                                            <option value="2">Percentage</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2 d-none my-3" id="percentageInputContainer">
                                        <label class=""><span class="">Percentage </span></label>
                                        <input type="text" class="form-control form-control-sm" name="percentage"
                                            id="percentageInput"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3" id="amountInputContainer">
                                        <label class=""><span>Discount </span> </label>
                                        <input type="text" class="form-control form-control-sm" id="discount"
                                            name="discount"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                    </div>
                                    <div class="form-group col-md-2 my-3">
                                        <button type="button" id="addProduct"
                                            class="btn btn-sm btn-primary px-5 mt-6">{{ __('Add to Cart') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form class="px-0" id="salesform" method="POST"
                        action="{{ route('sales_invoice_update', $invoiceNo) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        {{-- add to product --}}
                        <div class="col-12 card shadow my-5 px-5">
                            <div id="cart_product">
                                <table id="product_add" class="table table-bordered mt-4">
                                   <tr class="text-center">
                                    <th>SL</th>
                                    <th>Type</th> <!-- ✅ NEW -->
                                    <th>WH.ID</th>
                                    <th>P.ID</th>
                                    <th>Product Name</th>
                                    <th>Unit</th>
                                    <th>Quantity</th>
                                    <th>Sales Price</th>
                                    <th>Discount</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                                </table>
                            </div>
                        </div>
                </div>
            </div>
            {{-- @foreach ($collection as $item)
            @endforeach --}}
            <!--  sales Summary Content Row -->
            <div class="col-md-4">
                <div class="card shadow px-10 pb-8 ms-0 ms-md-5">
                    <div class="card-header my-3 mx-0 px-2">
                        <div class="d-sm-flex align-items-center justify-content-between">
                            <h1 class="h3 mb-0 text-gray-800">{{ __('Sales Summary') }}</h1>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Sale Subtotal</label>
                        <input type="number" id="saleSubtotal" class="form-control form-control-sm" readonly>
                    </div>

                    <div class="form-group mt-2">
                        <label>Return Subtotal</label>
                        <input type="number" id="returnSubtotal" class="form-control form-control-sm" readonly>
                    </div>
                                        <div class="form-group">
                        <label for="order">{{ __('Net Total Amount') }}</label>
                        <input type="number" class="form-control form-control-sm form-control-solid"
                            id="netTotalAmount" name="netTotalAmount" value=0 readonly />
                        <input type="hidden" class="form-control form-control-sm form-control-solid" id="created_at"
                            name="created_at" value="{{ $stocks[0]->created_at }}" />
                        <input type="hidden" class="form-control form-control-sm form-control-solid" id="voucher_no"
                            name="voucher_no" value="{{ $customerFinance->voucher_no }}" />
                        <input type="hidden" class="form-control form-control-sm form-control-solid"
                            id="delivery_challan_no" name="delivery_challan_no"
                            value="{{ $customerFinance->delivery_challan_no }}" />
                    </div>
                    <div class="form-group">
                    <label for="invDiscount">{{ __('Invoice Discount') }}</label>
                    <input type="number" class="form-control form-control-sm" id="invDiscount"
                        name="invDiscount" value="{{ $invDiscount ?? 0 }}" oninput="calculateSummary()">
                </div>
                    <div class="form-group">
                        <label for="order">{{ __('Sales Date') }}</label>
                        
                        @can('change sales edit date')
                        <input type="date" class="form-control form-control-sm form-control-solid"
                            id="voucher_date" name="voucher_date" value="{{ $customerFinance->voucher_date }}" />
                            
                            @else
                            
                             <input type="date" class="form-control form-control-sm form-control-solid"
                            id="voucher_date" name="voucher_date" value="{{ $customerFinance->voucher_date }}" readonly />
                            
                            @endcan 
                            
                    </div>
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
                    <div class="card-body px-0 pt-0 pb-2 d-flex align-items-center">
                        <div class="flex-grow-1 pt-2">
                            <label>{{ __('Select Customer') }}</label>
                            <select id="changeCustomer" class="form-control form-control-sm"
                                                            name="customer_id" data-control="select2" required>
                                                        <option value="{{ $invoiceInfo->customer_id ?? $invoiceInfo->supplier_id }}" selected>
                                                            {{ $invoiceInfo->customer->customer_name ?? $invoiceInfo->supplier_finance_account->account_name }}
                                                        </option>
                                                    </select>
                        </div>
                        <a href="#" class="btn btn-sm btn-flex btn-light-primary ms-2 mt-8"
                            data-bs-toggle="modal" data-bs-target="#add_customer_modal">
                            Add
                        </a>
                    </div>
                    <input type="hidden" id="invoice_no" value="{{ $invoiceInfo->invoice_no ?? '' }}">
                    
                    <div class="card p-5 mb-4 d-none" id="customerInfo">
                        <label for="" id="customerAdd4"></label>
                        <label for="" id="customerAdd5"></label>
                        <label for="" id="customerAdd"></label>
                        <label for="" id="customerAdd2"></label>
                        <label for="" id="customerAdd3"></label>
                    </div>
                    <div class="card card-flush h-xl-100 my-3">
                    <div class="card-header py-0">
                        <h3 class="card-title">
                            <span class="fw-bold">Payment Method</span>
                        </h3>
                    </div>

                    <div class="card-body pt-0">

                        <!-- Payment Tabs -->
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
        <option value="{{ $toAccount->id }}"
            {{ isset($Paymentid) && $Paymentid == $toAccount->id ? 'selected' : '' }}>
            {{ $toAccount->account_name }}
        </option>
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
        <!-- Hidden input -->
        <input type="hidden" name="payment_type" id="payment_type" value="Cash">
                    <div class="form-group">
                        <label for="givenAmount">{{ __('Received Amount') }}</label>
                        <input type="text" class="form-control form-control-sm" id="givenAmount"
                            name="givenAmount" value="{{ $customerPayment->amount ?? 0 }}"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                    </div>
                     <div class="form-group mt-2 d-none" id="payToCustomerBox">
                                        <label>Pay to Customer Amount</label>
                                        <input type="text" class="form-control form-control-sm"
                                            id="payToCustomerAmount" name="payToCustomerAmount" value="{{ $payback->amount ?? 0 }}"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g,'').replace(/(\..*?)\..*/g,'$1');">
                                    </div>
                    <div class="form-group">
                        <label for="returnAmount"><span id="dueOrReturn"></span> Amount</label>
                        <input type="number" class="form-control form-control-sm form-control-solid"
                            id="returnAmount" name="returnAmount" value="0" readonly />
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                                        <span class="fw-semibold">Customer Current Net Balance</span>
                                        <span class="fw-bold" id="currentNetBalanceText">0.00</span>
                                    </div>
                                     <div class="d-flex justify-content-between">
                                        <span class="fw-semibold">After This Invoice Balance</span>
                                        <span class="fw-bolder fs-5" id="afterInvoiceBalanceText">0.00</span>
                                    </div>
                    <div class="form-group col-md-12 pt-0 pb-2">
                        <label class="required">{{ __('Commitment Date') }}</label>
                        <input type="date" class="form-control form-control-sm form-control-solid"
                            id="commitment_date" name="commitment_date"
                            value="{{ $commitmentDate ?? '' }}" />
                    </div>
                                        <div class="form-group">
                        <label for="remarks">{{ __('Remarks') }}</label>
                        <input type="text" class="form-control form-control-sm" id="remarks" name="remarks"
                            value="{{ $stocks[0]->remarks }}" />
                    </div>
                    <button type="submit" id="submitBtn"
                        class="btn btn-sm btn-success px-5 mt-5">{{ __('Sales update') }}</button>
                </div>
            </div>
            </form>
        </div>
    </div>
    {{-- add new customer modal --}}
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
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="customer_type" required>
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
                                        <select class="form-select form-select-sm" data-control="select2" name="customer_gender">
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
                                        <label class="required form-label">Cell Number</label>
                                        <input type="text" name="customer_mobile"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Mobile"
                                            value="" required>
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
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="status">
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
    <!--end::Unit Modal - Create App-->
</x-default-layout>
<script type="text/javascript">
    document.getElementById("salesform").addEventListener("keydown", function(event) {
        // Check if the pressed key is Enter
        if (event.key === "Enter") {
            // Prevent default form submission
            event.preventDefault();
        }
    });
    document.getElementById("submitBtn").addEventListener("click", function(event) {
        event.preventDefault(); // Stop the form from submitting immediately
        // Get the elements for validation
        var voucherDate = document.getElementById("voucher_date");
        var customerSelect = document.getElementById("changeCustomer");
        var productInputs = document.querySelectorAll('input[name="table_product_id[]"]');
        var givenAmount = parseFloat(document.getElementById("givenAmount").value) || 0;
       
        // 1st check: Voucher Date
        if (voucherDate.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Voucher Date Selected',
                text: 'Please select a voucher date before submitting the form.'
            });
        }
        // 2nd check: Customer
        else if (customerSelect.value === "") {
            Swal.fire({
                icon: 'error',
                title: 'No Customer Selected',
                text: 'Please select a customer before submitting the form.'
            });
        }
        // 3rd check: Product selection (ensure at least one product is selected)
        else if (productInputs.length === 0 || Array.from(productInputs).every(input => input.value === "")) {
            Swal.fire({
                icon: 'error',
                title: 'No Products Selected',
                text: 'Please select at least one product before submitting the form.'
            });
        }
        // 4th check: Given Amount > 0

        // 5th check: Account Name must be selected
        // else if (accountsName.value === "") {
        //     Swal.fire({
        //         icon: 'error',
        //         title: 'No Account Selected',
        //         text: 'Please select an account name before submitting the form.'
        //     });
        // } 
        else {
            // All checks passed: Show SweetAlert2 confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to submit the form?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, submit it!',
                cancelButtonText: 'No, cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If Yes is clicked, submit the form
                    document.getElementById("salesform").submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // If No is clicked, do nothing
                    Swal.fire(
                        'Cancelled',
                        'Your form submission has been cancelled.',
                        'error'
                    );
                }
            });
        }
    });
   $('#changeProduct').on('change', function() {
    var productID = $(this).val();
    var url = '{{ route('productDetails', ':productID') }}';
    url = url.replace(':productID', productID);
    if (productID) {
        $.ajax({
            url: url,
            type: "GET",
            data: { "_token": "{{ csrf_token() }}" },
            dataType: "json",
            success: function(data) {
                if (data) {
                    $('#quantityAmount').val('');
                    $('#productQuantity').val('');
                    $('#discount').val('');
                    $.each(data, function(key, value) {
                        var product_name = value.product_name;
                        var product_code = value.product_code;
                        var unit = value.unit.unit_name;
                        var price = value.sales_price;
                        var purchase_price = value.avg_purchase_price || 0; // ✅ ধরে রাখুন
                        var present_stock = (value.product_stock_sum_stock_in_quantity - value.product_stock_sum_stock_out_quantity).toFixed(2);

                        $('#product_name').val(product_name);
                        $('#product_code').val(product_code);
                        $('#sales_unit').val(unit);
                        $('#present_stock').val(present_stock);
                        $('#purchase_price_hidden').val(purchase_price); // ✅ hidden field-এ সেভ

                        var customerId = $('#changeCustomer').val();
                        fetchCustomerWisePrice(customerId, productID, price);

                        $('#productQuantity').focus();
                    });
                }
            }
        });
    }
});
    // Event handler for changing the #productQuantity, #sales_price
    function onChangeCalculateTotalAmount() {
        let quantity = $('#productQuantity').val();
        let sales_price = $('#sales_price').val();
        if (quantity && sales_price) {
            let totalAmount = quantity * sales_price;
            totalAmount = (totalAmount).toFixed(3);
            // totalAmount = Math.round(totalAmount); // Round to nearest integer
            $('#quantityAmount').val(totalAmount);
        } else {
            $('#quantityAmount').val(0);
        }
    }
    $('#productQuantity, #sales_price').on('keyup', onChangeCalculateTotalAmount);
    $('#percentageType').on('change', function() {
        if ($(this).val() === '2') {
            $('#percentageInputContainer').removeClass('d-none');
            $('#discount').prop('readonly', true);
        } else {
            $('#percentageInputContainer').addClass('d-none');
            $('#discount').prop('readonly', false);
        }
    });
    $('#percentageInput').on('keyup', function() {
        const percentageValue = $(this).val();
        var quantityAmount = $('#quantityAmount').val();
        const totalAmount = parseFloat(quantityAmount);
        const discountAmount = (percentageValue / 100) * totalAmount;
        // console.log(percentageValue, employeeSalaryAmount, calculatedAmount);
        $('#discount').val(discountAmount.toFixed(2));
    });
    // Trigger the addProduct function on Enter key press
    $('input').on('keypress', function(event) {
        if (event.key === "Enter") {
            $('#addProduct').click();
        }
    });
    // getData array is from your backend PHP data
    var getData = @json($stocks);
    console.log('getData', getData);
    let id = 1;

    function addProductRow(product) {

    let entryType = product.entry_type || 'sale';

    let cartAmount = product.quantity_amount - product.discount;
    cartAmount = Math.round(cartAmount);

    let originalQty = product.stock_id ? (parseFloat(product.quantity) || 0) : 0;

    // ✅ NEW: present stock সেভ করে রাখা হচ্ছে (এই মুহূর্তের available stock)
    let rowStock = parseFloat(product.present_stock) || 0;

    let row = `
        <tr class="each_row" data-id="${id}" data-original-qty="${originalQty}" data-stock="${rowStock}">
            <td class="text-center">${id}</td>

            <input type="hidden" name="table_stock_id[]" value="${product.stock_id ?? ''}">

            <td class="text-center">${entryType.toUpperCase()}
                <input type="hidden" name="table_entry_type[]" value="${entryType}">
            </td>

            <td class="text-center d-none">${product.warehouse_id}
                <input type="hidden" name="table_warehouse_id[]" value="${product.warehouse_id}">
            </td>

            <td class="text-center d-none">${product.product_id}</td>

            <td>
                ${product.product_name}
                <input type="hidden" name="table_product_id[]" value="${product.product_id}">
            </td>

            <td class="text-center">${product.sales_unit}</td>

            <td class="text-center">
                <input type="number" class="form-control form-control-sm qty-input text-center"
                    name="table_product_quantity[]"
                    value="${product.quantity}"
                    min="0">
            </td>

            <td class="text-end">
                <input type="number" class="form-control form-control-sm price-input text-end"
                    name="table_product_price[]"
                    value="${product.sales_price}"
                    min="0">
            </td>

            <td class="text-end">
                ${product.discount}
                <input type="hidden" name="table_product_discount[]" value="${product.discount}">
            </td>

           <td class="text-end">
                <span class="row-amount">${cartAmount}</span>
                <input type="hidden" class="table_cart_amount" name="table_product_cart_amount[]" value="${cartAmount}">
                <input type="hidden" name="table_purchase_price[]" value="${product.purchase_price ?? 0}">
            </td>

            <td class="text-center">
                <button type="button" data-id="${id}" class="add_product_delete btn btn-sm btn-danger">X</button>
            </td>
        </tr>
    `;

    $('#product_add').append(row);
    id++;
    calculateSummary();
}
    $('#addProduct').on('click', function() {
    let product_name = $('#changeProduct option:selected').text();
    let product_id = $('#changeProduct option:selected').val();
    let warehouse_id = $('#warehouseId option:selected').val();
    let sales_unit = $('#sales_unit').val();
    let quantity = parseFloat($('#productQuantity').val()) || 0;
    let sales_price = parseFloat($('#sales_price').val()) || 0;
    let entryType = $('#entryType').val();
    let discount = parseFloat($('#discount').val()) || 0;
    let quantity_amount = $('#quantityAmount').val() || 0;
    let purchase_price = parseFloat($('#purchase_price_hidden').val()) || 0; // CHANGED
 
    if (!warehouse_id) {
        Swal.fire({ icon:'error', title:'No Warehouse Selected', text:'Please select a warehouse.' });
        return;
    }
    if (product_id <= 0) {
        Swal.fire({ icon:'error', title:'No Product Selected', text:'Please select a product.' });
        return;
    }
    if (!sales_price || sales_price <= 0) {
        Swal.fire({ icon:'error', title:'Invalid Sales Price.', text:'Please enter a valid sales price.' });
        return;
    }
    if (quantity <= 0) {
        Swal.fire({ icon:'error', title:'Invalid Quantity.', text:'Please input a quantity number.' });
        return;
    }
 
    // CHANGED: sale হলে purchase price এর চেয়ে কম sale price দেওয়া যাবে না
    if (entryType === 'sale' && sales_price < purchase_price) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Sale Price',
            text: `Sale price (${sales_price.toFixed(2)}) cannot be lower than purchase price (${purchase_price.toFixed(2)}).`
        });
        $('#sales_price').focus();
        return;
    }
 
    if (entryType === 'sale') {
        let stockVal = parseFloat($('#present_stock').val()) || 0;
 
        if (stockVal <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Out of Stock',
                text: 'This product is currently out of stock. Sale is not possible.'
            });
            return;
        }
 
        let alreadyInCartQty = 0;
        $('#product_add tr.each_row').each(function () {
            let rEntryType = $(this).find('input[name="table_entry_type[]"]').val();
            let rWarehouse = $(this).find('input[name="table_warehouse_id[]"]').val();
            let rProductId = $(this).find('td.text-center.d-none').eq(1).text().trim();
 
            if (rEntryType === 'sale' && String(rWarehouse) === String(warehouse_id) && String(rProductId) === String(product_id)) {
                alreadyInCartQty += parseFloat($(this).find('.qty-input').val()) || 0;
            }
        });
 
        let totalWantedQty = alreadyInCartQty + quantity;
 
        if (totalWantedQty > stockVal) {
            Swal.fire({
                icon: 'error',
                title: 'Stock Limit Exceeded',
                text: `Present stock is ${stockVal}. You already have ${alreadyInCartQty} in cart, cannot add ${quantity} more.`
            });
            return;
        }
    }
 
    let duplicate_found = false;
    $('#product_add tr').each(function() {
        if ($(this).find('input[name="table_product_id[]"]').val() === product_id) {
            duplicate_found = true;
            return false;
        }
    });
 
    if (duplicate_found) {
        Swal.fire({ icon:'error', title:'Duplicate Product.', text:'This product has already been added to the list.' });
    } else {
        let product = {
            product_name: product_name,
            product_id: product_id,
            warehouse_id: warehouse_id,
            sales_unit: sales_unit,
            quantity: quantity,
            sales_price: sales_price,
            discount: discount,
            quantity_amount: quantity_amount,
            entry_type: entryType,
            present_stock: parseFloat($('#present_stock').val()) || 0,
            purchase_price: purchase_price
        };
        addProductRow(product);
    }
});


$('#product_add').on('change blur', '.price-input', function() {
    let row = $(this).closest('tr');
    let entryType = row.find('input[name="table_entry_type[]"]').val();
 
    // CHANGED: এই row-এর জন্য সেভ করা purchase price hidden input থেকে পড়া হচ্ছে
    let purchasePrice = parseFloat(row.find('input[name="table_purchase_price[]"]').val()) || 0;
    let salePrice = parseFloat($(this).val()) || 0;
 
    if (entryType === 'sale' && salePrice < purchasePrice) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Sale Price',
            text: `Sale price cannot be lower than purchase price (${purchasePrice.toFixed(2)}).`
        });
        // CHANGED: auto-correct করে purchase price বসিয়ে দেওয়া হচ্ছে যাতে ভুল দাম সেভ না হয়
        $(this).val(purchasePrice.toFixed(2));
    }
 
    // amount recalc করার জন্য existing input event ট্রিগার করা
    $(this).trigger('input');
});
    // // Function to loop through getData array and dynamically add rows
    // function loadProductsFromData() {
    //     getData.forEach(product => {
    //         const stock_out_total_amount = parseFloat(product.stock_out_total_amount) ||
    //             0; // Convert to number, default to 0 if NaN
    //         const discount = parseFloat(product.stock_out_discount) ||
    //             0; // Convert to number, default to 0 if NaN
    //         addProductRow({
    //             product_id: product.product_id || 0, // If product_id is null, use 0
    //             warehouse_id: product.warehouse_id || 0, // If warehouse_id is null, use 0
    //             product_name: product.product?.product_name ||
    //                 'Unknown Product', // Handle null product or product_name
    //             sales_unit: product.unit?.unit_name || 'N/A', // Handle null unit or unit_name
    //             quantity: product.stock_out_quantity || 0, // If quantity is null, use 0
    //             sales_price: product.stock_out_unit_price || 0, // If sales_price is null, use 0
    //             discount: discount, // If discount is null, use 0
    //             quantity_amount: stock_out_total_amount + discount, // Add total amount and discount
    //         });
    //     });
    // }
    // // Call this function if you want to load products dynamically from getData on page load
    // loadProductsFromData();


function loadProductsFromData() {

    $('#product_add').html(`
        <tr class="text-center">
            <th>SL</th>
            <th>Type</th>
            <th class="d-none">WH.ID</th>
            <th class="d-none">P.ID</th>
            <th>Product Name</th>
            <th>Unit</th>
            <th>Quantity</th>
            <th>Sales Price</th>
            <th>Discount</th>
            <th>Amount</th>
            <th></th>
        </tr>
    `);

    getData.forEach(product => {

        let entryType = product.invoice_type === 'RETURN' ? 'return' : 'sale';

        let quantity = 0, price = 0, discount = 0, total = 0;

        if (entryType === 'return') {
            quantity = parseFloat(product.stock_in_quantity) || 0;
            price = parseFloat(product.stock_in_unit_price) || 0;
            discount = parseFloat(product.stock_in_discount) || 0;
            total = parseFloat(product.stock_in_total_amount) || 0;
        } else {
            quantity = parseFloat(product.stock_out_quantity) || 0;
            price = parseFloat(product.stock_out_unit_price) || 0;
            discount = parseFloat(product.stock_out_discount) || 0;
            total = parseFloat(product.stock_out_total_amount) || 0;
        }

        addProductRow({
            stock_id: product.id,
            product_id: product.product_id,
            warehouse_id: product.warehouse_id,
            product_name: product.product?.product_name,
            sales_unit: product.unit?.unit_name,
            quantity: quantity,
            sales_price: price,
            discount: discount,
            quantity_amount: total + discount,
            entry_type: entryType,
            present_stock: 0,   // temporary, নিচের কোড এটা ঠিক করে দেবে
            purchase_price: product.purchase_price || 0
        });
    });

    calculateSummary();

    // ✅ NEW: প্রতিটা DB row-এর জন্য আসল present stock এনে data-stock ঠিক করা
    refreshStockForExistingRows();
}

// ✅ NEW FUNCTION
function refreshStockForExistingRows() {
    $('#product_add tr.each_row').each(function () {
        let row = $(this);
        let productId = row.find('td.text-center.d-none').eq(1).text().trim();

        if (!productId) return;

        var url = '{{ route('productDetails', ':productID') }}';
        url = url.replace(':productID', productId);

        $.ajax({
            url: url,
            type: 'GET',
            data: { "_token": "{{ csrf_token() }}" },
            dataType: 'json',
            success: function (data) {
                if (!data || !data[0]) return;

                let p = data[0];
                let presentStock = (parseFloat(p.product_stock_sum_stock_in_quantity) || 0)
                                  - (parseFloat(p.product_stock_sum_stock_out_quantity) || 0);

                // ✅ আসল stock বসিয়ে দেওয়া হলো
                row.attr('data-stock', presentStock);
                row.data('stock', presentStock);
            },
            error: function (xhr) {
                console.log('Stock refresh error:', xhr.responseText);
            }
        });
    });
}
    // Call function on page load
    loadProductsFromData();



    $('#product_add').on('click', '.add_product_delete', function () {
    $(this).closest('tr').remove();
    calculateSummary();
});
$('#invDiscount').on('keyup', function () {
    calculateSummary();
});
$('#givenAmount').on('keyup', function () {
    calculateDue();
});
    // Event handler for changing the customer and updating customer details
    
    $('#givenAmount').on('keyup', function() {
        var quantity = $('#givenAmount').val();
        var netTotalAmount = $('#netTotalAmount').val();
        var givenAmount = $('#givenAmount').val();
        let returnAmount = (netTotalAmount - givenAmount).toFixed(2);
        if (returnAmount >= 0) {
            $('#dueOrReturn').text('Due');
        } else {
            $('#dueOrReturn').text('Return');
        }
        $('#returnAmount').val(returnAmount);
    });
    // sales success after pdf open 
    var sessionInvoice = {!! json_encode(session('invoice')) !!};
    var sessionDeliveryChallan = {!! json_encode(session('delivery_challan')) !!};
    if (sessionInvoice) {
        window.open("{{ route('sales_invoice_details_pdf', '') }}/" + sessionInvoice, '_blank');
    }
    if (sessionDeliveryChallan) {
        window.open("{{ route('sales_challan_details_pdf', '') }}/" + sessionDeliveryChallan, '_blank');
    }
  $('.paymentType').on('click', function () {

    let paymentType = $(this).data('value');

    $('#payment_type').val(paymentType); // ✅ FIX HERE

    let url = "{{ route('account_list', ['code' => ':code']) }}";

    let codeMap = {
        'Bank': 100020004,
        'mBank': 100020003,
        'Cash': 100020002
    };

    let code = codeMap[paymentType] || 100020002;
    url = url.replace(':code', code);

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function (response) {

            let $accountSelect = $('#changeAccountsName');
            $accountSelect.empty();
            $accountSelect.append('<option value="">Select Account Name</option>');

            $.each(response.acList || {}, function (id, name) {
                $accountSelect.append(`<option value="${id}">${name}</option>`);
            });
        }
    });
});
$('#chequeType').on('change', function () {
    let type = $(this).val();

    if (type === 'Cheque') {
        $('#bankInfo').removeClass('d-none');
    } else {
        $('#bankInfo').addClass('d-none');

        $('input[name="cheque_no"]').val('');
        $('input[name="cheque_date"]').val('');
    }
});
function calculateSummary() {

    let saleSubtotal = 0;
    let returnSubtotal = 0;

    $('#product_add tr.each_row').each(function () {

        let entryType = $(this).find('input[name="table_entry_type[]"]').val();
        let amount = parseFloat($(this).find('.table_cart_amount').val()) || 0;

        if (entryType === 'sale') {
            saleSubtotal += amount;
        } else {
            returnSubtotal += amount;
        }
    });

    let netTotal = saleSubtotal - returnSubtotal;

    let invDiscount = parseFloat($('#invDiscount').val()) || 0;
    netTotal = netTotal - invDiscount;

    $('#saleSubtotal').val(saleSubtotal.toFixed(2));
    $('#returnSubtotal').val(returnSubtotal.toFixed(2));
    $('#netTotalAmount').val(netTotal.toFixed(2));

    calculateDue();

    // 🔥 ADD THIS (IMPORTANT FIX)
    updateCustomerBalanceBox();
}
$('#payToCustomerAmount').on('input', function () {
    calculateDue();
});
function calculateDue() {

    let netTotal = parseFloat($('#netTotalAmount').val()) || 0;
    let givenAmount = parseFloat($('#givenAmount').val()) || 0;
    let payToCustomer = parseFloat($('#payToCustomerAmount').val()) || 0;

    let result = netTotal - givenAmount;

    // যদি customer এর কাছে return থাকে
    if (result < 0) {

        let returnAmount = Math.abs(result) - payToCustomer;

        if (returnAmount < 0) returnAmount = 0;

        $('#dueOrReturn').text('Return');
        $('#payToCustomerBox').removeClass('d-none');
        $('#returnAmount').val(returnAmount.toFixed(2));

    } else {

        $('#dueOrReturn').text('Due');
        $('#payToCustomerBox').addClass('d-none');
        $('#returnAmount').val(result.toFixed(2));
    }
}
function loadCustomerData(customerID){
    if (!customerID) return;

    let invoiceNo = $('#invoice_no').val();

    $.ajax({
        url: "{{ route('customerBaseBalance', ['id' => '__ID__', 'invoiceNo' => '__INV__']) }}"
            .replace('__ID__', customerID)
            .replace('__INV__', invoiceNo ? invoiceNo : ''),
        type: "GET",
        dataType: "json",
        success: function(data) {

            if (!data) return;

            // 🔥 FIX: force float conversion
            window.customer_current_balance = parseFloat(data.net_balance || 0);

            // show UI
            $('#customerInfo').removeClass('d-none');

            $('#customerAdd3').text('Net Balance: ' + window.customer_current_balance);
            $('#customerAdd4').text('Mobile: ' + (data.account_mobile ?? '-'));
            $('#customerAdd5').text('Address: ' + (data.account_address ?? '-'));

            updateCustomerBalanceBox();
        }
    });
}
$('#changeCustomer').on('change', function () {
    let customerID = $(this).val();
    loadCustomerData(customerID);
});
function updateCustomerBalanceBox(){

    let current     = parseFloat(window.customer_current_balance || 0);
    let invoiceNet  = parseFloat($('#netTotalAmount').val() || 0);
    let receivedNow = parseFloat($('#givenAmount').val() || 0);
    let paidToCust  = parseFloat($('#payToCustomerAmount').val() || 0);

    let transection = 0;
    if ($('#transportCost').length) {
        transection = parseFloat($('#transportCost').val() || 0);
    }

    let after = current + invoiceNet + transection - receivedNow + paidToCust;

    $('#currentNetBalanceText').text(current.toFixed(2));
    $('#afterInvoiceBalanceText').text(after.toFixed(2));
}

$('#netTotalAmount, #givenAmount, #payToCustomerAmount, #transportCost').on('input', function () {
    updateCustomerBalanceBox();
});
$(document).ready(function () {
    let customerID = $('#changeCustomer').val();

    if (customerID) {
        loadCustomerData(customerID);
    }
});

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

// ✅ শুধু amount instantly calculate করার জন্য (typing এর সাথে সাথে চলবে)
$('#product_add').on('input', '.qty-input, .price-input, .discount-input', function () {

    let row = $(this).closest('tr');

    let qty = parseFloat(row.find('.qty-input').val()) || 0;
    let price = parseFloat(row.find('.price-input').val()) || 0;
    let discount = parseFloat(row.find('input[name="table_product_discount[]"]').val()) || 0;

    let amount = (qty * price) - discount;

    if (amount < 0) amount = 0;

    row.find('.table_cart_amount').val(amount);
    row.find('.row-amount').text(amount.toFixed(2));

    calculateSummary();
});

// ✅ NEW: qty পরিবর্তন শেষ হওয়ার পর (focus সরে গেলে/change হলে) stock validate করা
// ✅ Instant clamp — টাইপ করার সাথে সাথেই কাজ করবে, কোনো AJAX লাগবে না
$('#product_add').on('keyup change', '.qty-input', function() {
    let row = $(this).closest('tr');
    let $input = $(this);

    let entryType = row.find('input[name="table_entry_type[]"]').val();

    if (entryType !== 'sale') {
        return; // return row হলে stock limit প্রযোজ্য নয়
    }

    let rowStock = parseFloat(row.data('stock')) || 0;
    let originalQty = parseFloat(row.data('original-qty')) || 0;

    // এই invoice-এ আগে থেকে যা "out" হিসেবে ধরা ছিল সেটাও যোগ হবে (edit করার সময় সেটা ফেরত পাওয়া যাবে)
    let allowedMax = rowStock + originalQty;

    let qty = parseFloat($input.val()) || 0;

    if (allowedMax <= 0) {
        Swal.fire({
            icon: 'error',
            title: 'Out of Stock',
            text: 'This product is out of stock. Sale is not possible.'
        });
        qty = 0;
        $input.val(0);
    } else if (qty > allowedMax) {
        Swal.fire({
            icon: 'error',
            title: 'Stock Limit Exceeded',
            text: `Available stock is ${allowedMax}. Quantity adjusted automatically.`
        });
        qty = allowedMax;
        $input.val(allowedMax);
    }

    // recalc amount
    let price = parseFloat(row.find('.price-input').val()) || 0;
    let discount = parseFloat(row.find('input[name="table_product_discount[]"]').val()) || 0;
    let amount = (qty * price) - discount;
    if (amount < 0) amount = 0;

    row.find('.table_cart_amount').val(amount);
    row.find('.row-amount').text(amount.toFixed(2));

    calculateSummary();
});

function fetchCustomerWisePrice(customerId, productId, fallbackPrice){
    if(!customerId || !productId){
        $('#sales_price').val(parseFloat(fallbackPrice || 0).toFixed(2));
        onChangeCalculateTotalAmount();
        return;
    }

    const partyType = $('#customerType').val() || 'customer'; // এই পেজে select id হলো customerType

    const url = "{{ route('customer_product_price', ['customerId' => '__CID__', 'productId' => '__PID__']) }}"
        .replace('__CID__', customerId)
        .replace('__PID__', productId) + "?partyType=" + encodeURIComponent(partyType);

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function(res){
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
</script>
