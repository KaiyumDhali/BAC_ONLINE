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

    {{-- message show --}}
    <div class="col-xl-12 px-10">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h3 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                            Payment Voucher</h3>
                        <!--end::Title-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container">
                    <form id="paymentVoucherform"
                        class="form d-flex flex-column flex-lg-row fv-plugins-bootstrap5 fv-plugins-framework"
                        method="POST" action="{{ route('payment_voucher_store') }}" enctype="multipart/form-data">
                        @csrf
                        <!--begin::Main column-->
                        <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                            <!--begin::General options-->
                            <div class="card card-flush py-4">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>Voucher Entry</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Date</label>
                                                <input type="date" name="date"
                                                    class="form-control form-control-sm mb-2" placeholder="Date"
                                                    value="" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Payment Type --}}
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">{{ __('Payment Type') }}</label>
                                                <select id="paymentType" class="form-select form-select-sm"
                                                    name="payment_type" data-control="select2"
                                                    data-placeholder="Select Payment Type" required>
                                                    <option value="">Select Payment Type</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Bank">Bank</option>
                                                    <option value="mBank">Mobile Bank</option>
                                                    <option value="DiscountAllowed">Discount Received</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Account Name</label>
                                                <select id="changeAccountsName" class="form-select form-select-sm"
                                                    name="accounts_name" data-control="select2" data-hide-search="false"
                                                    required>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Payment To Group</label>
                                                <select id="receivedToGropu" class="form-select form-select-sm"
                                                    name="received_to_group" data-control="select2" data-hide-search="false"
                                                    required>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-2">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Payment To Account</label>
                                                <select id="receivedTo" class="form-select form-select-sm"
                                                    name="received_to" data-control="select2" data-hide-search="false"
                                                    required>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- bankDetails --}}
                                    <div id="bankDetails" class="bankDetails row p-0 m-0 d-none">
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label class="">{{ __('Select Type') }}</label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="cheque_type" data-control="select2"
                                                        data-placeholder="Select Type">
                                                        <option value="">Select Type</option>
                                                        <option value="Cheque">Cheque </option>
                                                        <option value="Cash Deposit">Cash Deposit </option>
                                                        <option value="Online">Online</option>
                                                        <option value="CHT">CHT</option>
                                                        <option value="RTGS">RTGS</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="returnAmount">Cheque No</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="cheque_no" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Cheque Date</label>
                                                    <input type="date" class="form-control form-control-sm"
                                                        name="cheque_date" />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label>{{ __('Select Bank') }}</label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="bank_name" data-control="select2"
                                                        data-placeholder="Select Bank">
                                                        <option value="">Select Bank</option>
                                                        <option value="Shahjalal Islami Bank Limited">Shahjalal Islami
                                                            Bank Limited</option>
                                                        <option value="Islami Bank Bangladesh Ltd">Islami Bank
                                                            Bangladesh Ltd</option>
                                                        <option value="Dutch Bangla Bank">Dutch Bangla Bank</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label>{{ __('Select Branch') }}</label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="branch_name" data-control="select2"
                                                        data-placeholder="Select Branch">
                                                        <option value="">Select Branch</option>
                                                        <option value="Gulshan Branch">Gulshan Branch</option>
                                                        <option value="Dhanmondi Branch">Dhanmondi Branch</option>
                                                        <option value="Banani Branch">Banani Branch</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="returnAmount">A/C No</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="ac_no" value="0"
                                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>
                                    {{-- Mobile Bank Details --}}
                                    <div id="mobileBankDetails" class="mobileBankDetails row p-0 m-0 d-none">
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label>{{ __('Select Mobile Bank') }}</label>
                                                    <select id="" class="form-control form-control-sm"
                                                        name="mobile_bank_name" data-control="select2"
                                                        data-placeholder="Select Mobile Bank">
                                                        <option value="">Select Mobile Bank</option>
                                                        <option value="bKash">bKash</option>
                                                        <option value="Nagad">Nagad</option>
                                                        <option value="Rocket">Rocket</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Mobile Number</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="mobile_number" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="card-body pt-0 pb-2">
                                                <div class="fv-row fv-plugins-icon-container">
                                                    <label for="">Transaction ID</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="transaction_id" value="0" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="required form-label">Amount</label>
                                                <input type="number" name="amount"
                                                    class="form-control form-control-sm mb-2" placeholder="Amount"
                                                    value="" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label">Commission Amount</label>
                                                <input type="number" name="commission_amount"
                                                    id="commissionAmount"
                                                    class="form-control form-control-sm mb-2" 
                                                    placeholder="Commission Amount"
                                                    value="0" step="0.01">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-12 col-md-3">
                                        <div class="card-body pt-0 pb-3">
                                            <div class="fv-row fv-plugins-icon-container">
                                                <label class="form-label">Remarks</label>
                                                <input type="text" name="remarks" class="form-control form-control-sm mb-2" placeholder="narration"
                                                    value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-12 text-right">
                                        <div class="card-body pt-0 pb-2">
                                            <div
                                                class="fv-row fv-plugins-icon-container d-flex justify-content-end mt-8">
                                                <!--begin::Button-->
                                                <button type="submit" id="kt_ecommerce_add_category_submit"
                                                    class="btn btn-sm btn-success">
                                                    <span class="indicator-label">Save Voucher Entry</span>
                                                    <span class="indicator-progress">Please wait...
                                                        <span
                                                            class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                </button>
                                                <!--end::Button-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Main column-->
                    </form>
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
    </div>

    <!--begin:: List Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid my-5">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container">
            <!--begin::Products-->
            <div class="card card-flush">
                <div class="card-header align-items-center py-0 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        <h3>Payment Voucher List</h3>
                    </div>
                    <!--begin::Card toolbar-->
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        <div class="form-group col-md-3">
                            <label for="order">{{ __('Start Date') }}</label>
                            <input id="start_date" type="date" value="{{ date('Y-m-d', strtotime($startDate)) }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="start_date" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="order">{{ __('End Date') }}</label>
                            <input id="end_date" type="date" value="{{ date('Y-m-d', strtotime($endDate)) }}"
                                class="form-control form-control-sm form-control-solid" id=""
                                name="end_date" />
                        </div>
                    </div>
                    <a href="" id="downloadPdf" name="downloadPdf" type="button"
                        class="btn btn-sm btn-light-primary" target="_blank">
                        PDF Download
                    </a>
                </div>

                <!--begin::Card body-->
                <div class="card-body pt-0" id="payment_voucher_table_div">
                    <!--begin::Table-->
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="payment_voucher_table">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                <th class="text-center min-w-20px">SL</th>
                                <th class="text-center min-w-80px">Voucher NO</th>
                                <th class="text-center min-w-80px">Voucher Date</th>
                                <th class="text-center min-w-150px">Account Name</th>
                                <th class="text-center min-w-150px">Payment To</th>
                                <th class="text-center min-w-80px">Amount</th>
                                <th class="text-center min-w-20px">View</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="fw-semibold text-gray-700">

                        </tbody>
                        <!--end::Table body-->
                    </table>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <div class="modal fade" id="editPaymentVoucherModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Payment Voucher - <span id="editPaymentVoucherNoLabel"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editPaymentVoucherForm">
        @csrf

        <input type="hidden" name="main_dr_id" id="edit_pv_main_dr_id">
        <input type="hidden" name="main_cr_id" id="edit_pv_main_cr_id">
        <input type="hidden" name="commission_dr_id" id="edit_pv_commission_dr_id">
        <input type="hidden" name="commission_cr_id" id="edit_pv_commission_cr_id">

        <div class="modal-body row g-3">
            <input type="hidden" name="voucher_no" id="edit_pv_voucher_no">

            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" id="edit_pv_date" class="form-control form-control-sm" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Payment Type</label>
                <select name="payment_type" id="edit_pv_payment_type" data-control="select2" class="form-select form-select-sm" required>
                    <option value="">Select Payment Type</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank">Bank</option>
                    <option value="mBank">Mobile Bank</option>
                    <option value="DiscountAllowed">Discount Received</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Account Name</label>
                <select data-control="select2" name="accounts_name" id="edit_pv_accounts_name" class="form-select form-select-sm" required></select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Payment To Group</label>
                <select data-control="select2" id="edit_pv_received_to_group" class="form-select form-select-sm">
                    <option value="">Select Group</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Payment To Account</label>
                <select data-control="select2" name="received_to" id="edit_pv_received_to" class="form-select form-select-sm" required></select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" id="edit_pv_amount" class="form-control form-control-sm" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Commission Amount</label>
                <input type="number" step="0.01" name="commission_amount" id="edit_pv_commission_amount" class="form-control form-control-sm">
            </div>

            <div class="col-md-3">
                <label class="form-label">Remarks</label>
                <input type="text" name="remarks" id="edit_pv_remarks" class="form-control form-control-sm">
            </div>

            <div class="col-md-3">
                <label class="form-label">Cheque No</label>
                <input type="text" name="cheque_no" id="edit_pv_cheque_no" class="form-control form-control-sm">
            </div>

            <div class="col-md-3">
                <label class="form-label">Cheque Date</label>
                <input type="date" name="cheque_date" id="edit_pv_cheque_date" class="form-control form-control-sm">
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-sm btn-success">Update Voucher</button>
        </div>
      </form>
    </div>
  </div>
</div>
    <!--end:: List Content-->
</x-default-layout>

<script>
 var allAccounts = [];
    var allGroups = [];

    document.getElementById("paymentVoucherform").addEventListener("keydown", function(event) {
        // Check if the pressed key is Enter
        if (event.key === "Enter") {
            // Prevent default form submission
            event.preventDefault();
        }
    });

    $(document).ready(function () {

   
   function CallBack() {
    let url = '{{ route('account_name_list') }}';

    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function (response) {

            allAccounts = response.accountNameList;
            allGroups = response.groups;

            let groupSelect = $('#receivedToGropu');

            groupSelect.empty();
            groupSelect.append('<option value="">-- Select Group --</option>');

            $.each(allGroups, function (i, g) {
                groupSelect.append(
                    `<option value="${g.id}">${g.group_name}</option>`
                );
            });

            // 🔥 select2 refresh fix
            groupSelect.trigger('change');
            loadAccounts(allAccounts);
        }
    });
}

    CallBack();

    // 🔥 FIXED change handler
    $('#changeAccountsName').on('change', function () {

        let selectedId = $(this).val();

        $('#receivedTo').empty();
        $('#receivedTo').append('<option value="">-- Select Received To --</option>');

        $.each(allAccounts, function (i, item) {

            if (selectedId != item.id) {
                $('#receivedTo').append(
                    `<option value="${item.id}">
                        ${item.account_name}${item.account_address ? ' (' + item.account_address + ')' : ''}
                    </option>`
                );
            }
        });
    });

});

    // paymentType
    $('#paymentType').on('change', function() {
        var paymentType = $(this).val();
        var acListData;
        let url;
        // Show the appropriate element based on the selected option
        if (paymentType === 'Bank') {
            $('#bankDetails').removeClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020004);
        } else if (paymentType === 'mBank') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').removeClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020003);
        } else if (paymentType === 'Cash') {
            $('#bankDetails').addClass('d-none');
            $('#mobileBankDetails').addClass('d-none');
            url = "{{ route('account_list', ['code' => ':code']) }}";
            url = url.replace(':code', 100020002);
        }
        else if (paymentType === 'DiscountAllowed') {
    // Discount Allowed হলে শুধু id = 1012 এর account টাই দেখাবে
    $('#bankDetails').addClass('d-none');
    $('#mobileBankDetails').addClass('d-none');

    $('#changeAccountsName').empty();
    $('#changeAccountsName').append(
        '<option value="" selected>Select Account Name</option>');

    let discountAcc = allAccounts.find(acc => acc.id == 1013);

    if (discountAcc) {
        let address = discountAcc.account_address ? ` (${discountAcc.account_address})` : '';
        $('#changeAccountsName').append(
            `<option value="${discountAcc.id}">${discountAcc.account_name}${address}</option>`
        );
    } else {
        $('#jsdataerror').text('Discount Allowed account (id 1012) not found.');
    }

    return; // এই ক্ষেত্রে AJAX কল করার দরকার নেই
}
        // console.log(url);
        $.ajax({
            url: url,
            type: "GET",
            data: {
                "_token": "{{ csrf_token() }}"
            },
            dataType: "json",
            success: function(response) {
                acListData = response.acList;
                // console.log(acListData);
                // Populate options in changeAccountsName select
                $('#changeAccountsName').empty();

                $('#changeAccountsName').append(
                    '<option value="" selected>Select Account Name</option>');
                if (acListData && Object.keys(acListData).length > 0) {
                    $.each(acListData, function(id, accountName) {
                        $('#changeAccountsName').append(
                            `<option value="${id}">${accountName}</option>`);
                    });
                } else {
                    $('#jsdataerror').text('Account names not found or empty.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching account names:', error);
                $('#jsdataerror').text('Error fetching account names.');
            }
        });

    })

    // get startDate and endDate
    var startDate = 0;
    var endDate = 0;

    // start_date on change action
    $('#start_date').on('change', function() {
        $("#voucher_list").empty();
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);
        // Check if the start date is after the end date
        if (start_date > end_date) {
            alert('The start date cannot be after the end date.');
            $('#start_date').val(endDate);
            startDate = $('#start_date').val();
        }
        // InvoiceList Call Data
        InvoiceList(startDate, endDate, 'list');
    });

    // end_date on change action
    $('#end_date').on('change', function() {
        $("#voucher_list").empty();
        // get on change date
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();

        const start_date = new Date(startDate);
        const end_date = new Date(endDate);
        // Check if the start date is after the end date
        if (start_date > end_date) {
            alert('The end date cannot be before the start date.');
            $('#end_date').val(startDate);
            endDate = $('#start_date').val();
        }
        // InvoiceList Call Data
        InvoiceList(startDate, endDate, 'list');
    });

    var name = 'Global shoes Ltd.';
    name += `\n Payment Voucher`;
    var reportTittle = name;

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',

            buttons: [{
                    extend: 'excel',
                    text: 'Excel',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'copy',
                    text: 'Copy',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'pdf',
                    text: 'PDF',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                }
            ]
        }],
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    };
    var table = $('#payment_voucher_table').DataTable(dataTableOptions);

    // received startDate and endDate then InvoiceList get data 
    function InvoiceList(startDate, endDate, pdfdata) {
        let url;
        url =
            "{{ route('payment_voucher_date_search', ['startDate' => ':startDate', 'endDate' => ':endDate', 'pdf' => ':pdf']) }}";
        url = url.replace(':startDate', startDate);
        url = url.replace(':endDate', endDate);
        url = url.replace(':pdf', pdfdata);
        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(data) {
                    console.log(data);
                    table.clear().draw();
                    $('#voucher_list').empty(); // Clear previous options
                    $('#voucher_list').append('<option selected disabled>Select Invoice</option>');

                    if (data) {
                        $('#jsdataerror').text('');
                        $.each(data, function(key, value) {
                            let voucherNo = value.voucher_no;
                            let voucherDate = value.voucher_date;
                            let to_acc_name = value.to_acc_name;
                            let to_acc_name_2 = value.acid_name;
                            let amount = formatCurrency(value.amount);
                            $('#voucher_list').append(
                                `<option value="${voucherNo}">${voucherNo}</option>`);
                            let paymentVoucherUrl =
                                `{{ route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'paymentVoucher', 'id' => '_id_']) }}`
                                .replace('_voucherNo_', voucherNo)
                                .replace('_id_', value.id);
                            let debitVoucherUrl =
                                `{{ route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'debitVoucher', 'id' => '_id_']) }}`
                                .replace('_voucherNo_', voucherNo);
                            let paymentJournalVoucherUrl =
                                `{{ route('voucher_report_pdf', ['voucherNo' => '_voucherNo_', 'voucherType' => 'paymentJournalVoucher', 'id' => '_id_']) }}`
                                .replace('_voucherNo_', voucherNo);

                            let view = `
                                <td class="d-flex flex-row">
                                    <a href="${paymentVoucherUrl}" class="btn btn-sm btn-success hover-scale m-1" data-bs-toggle="tooltip" data-bs-placement="top" title="View" target="_blank">
                                        Payment Voucher
                                    </a>
                                    <a href="${debitVoucherUrl}" class="btn btn-sm btn-info hover-scale m-1" data-bs-toggle="tooltip" data-bs-placement="top" title="View" target="_blank">
                                        Debit Voucher
                                    </a>
                                    <a href="${paymentJournalVoucherUrl}" class="btn btn-sm btn-primary hover-scale m-1" data-bs-toggle="tooltip" data-bs-placement="top" title="View" target="_blank">
                                        Journal Voucher
                                    </a>
                                    <button type="button" class="btn btn-sm btn-warning hover-scale m-1 editPaymentVoucherBtn" data-voucher="${voucherNo}">Edit</button>
                                </td>
                                `;

                            let rowIndex = table.rows().count() + 1;
                            // Add row to DataTable

                            let amountCell = '<div style="text-align: right;">' + amount + '</div>';
                            let viewCell =
                                '<div class="d-flex flex-row" style="text-align: center;">' + view +
                                '</div>';

                            table.row.add([rowIndex, voucherNo, formatDate(voucherDate),
                                to_acc_name, to_acc_name_2, amountCell, viewCell
                            ]).draw();
                        });

                        // Enable DataTable buttons
                        table.buttons().enable();
                    } else {
                        $('#jsdataerror').text('No records found');
                        console.log('No records found');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    $('#jsdataerror').text('Error occurred while fetching data');
                }
            });
        } else if (pdfdata == 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
        }
    }
    InvoiceList(startDate, endDate, 'list');
    $('#downloadPdf').on('click', function() {
        startDate = $('#start_date').val();
        endDate = $('#end_date').val();
        InvoiceList(startDate, endDate, "pdfurl");
    });

function loadAccounts(accounts) {
    $('#receivedTo').empty();
    $('#receivedTo').append('<option value="">-- Select Account --</option>');

    $.each(accounts, function(i, item) {

        let address = item.account_address ? ` (${item.account_address})` : '';

        $('#receivedTo').append(
            `<option value="${item.id}">
                ${item.account_name}${address}
            </option>`
        );
    });
}

$('#receivedToGropu').on('change', function () {

    let groupId = $(this).val();

    if (!groupId) {
        loadAccounts(allAccounts);
        return;
    }

    let filtered = allAccounts.filter(acc => acc.financegroup_id == groupId);

    loadAccounts(filtered);
});


// helper: filter & load accounts into "Payment To" (edit modal)
function loadEditPaymentAccounts(accounts, selectedId) {
    $('#edit_pv_received_to').empty();
    $('#edit_pv_received_to').append('<option value="">Select Account Name</option>');
    $.each(accounts, function (i, item) {
        let address = item.account_address ? ` (${item.account_address})` : '';
        $('#edit_pv_received_to').append(
            `<option value="${item.id}">${item.account_name}${address}</option>`
        );
    });
    if (selectedId) {
        $('#edit_pv_received_to').val(selectedId);
    }
}

// helper: payment type -> account code mapping
function getPaymentTypeCodePV(paymentType) {
    if (paymentType === 'Bank') return 100020004;
    if (paymentType === 'mBank') return 100020003;
    if (paymentType === 'Cash') return 100020002;
    return null;
}

// helper: load "Account Name" dropdown (edit modal) filtered by payment type
function loadEditAccountsNamePV(paymentType, selectedId) {

    // ---- Discount Received হলে সরাসরি fixed account বসানো হবে (create form-এর মতোই) ----
    if (paymentType === 'DiscountAllowed') {
        $('#edit_pv_accounts_name').empty();
        $('#edit_pv_accounts_name').append('<option value="">Select Account Name</option>');

        let discountAcc = allAccounts.find(acc => acc.id == 1013);

        if (discountAcc) {
            let address = discountAcc.account_address ? ` (${discountAcc.account_address})` : '';
            $('#edit_pv_accounts_name').append(
                `<option value="${discountAcc.id}">${discountAcc.account_name}${address}</option>`
            );
        }

        if (selectedId) {
            $('#edit_pv_accounts_name').val(selectedId);
        }
        $('#edit_pv_accounts_name').trigger('change'); // ✅ select2 UI রিফ্রেশ
        return;
    }

    let code = getPaymentTypeCodePV(paymentType);
    if (!code) {
        $('#edit_pv_accounts_name').empty().append('<option value="">Select Account Name</option>');
        $('#edit_pv_accounts_name').trigger('change'); // ✅
        return;
    }

    let url = "{{ route('account_list', ['code' => ':code']) }}".replace(':code', code);

    $.ajax({
        url: url,
        type: "GET",
        data: { "_token": "{{ csrf_token() }}" },
        dataType: "json",
        success: function (response) {
            let acListData = response.acList;
            $('#edit_pv_accounts_name').empty();
            $('#edit_pv_accounts_name').append('<option value="">Select Account Name</option>');

            if (acListData && Object.keys(acListData).length > 0) {
                $.each(acListData, function (id, accountName) {
                    $('#edit_pv_accounts_name').append(`<option value="${id}">${accountName}</option>`);
                });
            }

            if (selectedId) {
                $('#edit_pv_accounts_name').val(selectedId);
            }
            $('#edit_pv_accounts_name').trigger('change'); // ✅
        },
        error: function (xhr) {
            console.error('Error fetching edit account names:', xhr.responseText);
        }
    });
}

// Edit বাটন ক্লিক
$(document).on('click', '.editPaymentVoucherBtn', function () {
    let voucherNo = $(this).data('voucher');
    let editUrl = "{{ route('payment_voucher_edit', ['voucher_no' => ':voucherNo']) }}".replace(':voucherNo', voucherNo);

    $.get(editUrl, function (data) {
        if (data.error) {
            alert(data.error);
            return;
        }

        $('#edit_pv_voucher_no').val(data.voucher_no);
        $('#editPaymentVoucherNoLabel').text(data.voucher_no);
        $('#edit_pv_date').val(data.date);
        $('#edit_pv_amount').val(data.amount);
        $('#edit_pv_commission_amount').val(data.commission_amount);
        $('#edit_pv_cheque_no').val(data.cheque_no);
        $('#edit_pv_cheque_date').val(data.cheque_date);

        $('#edit_pv_main_dr_id').val(data.main_dr_id);
        $('#edit_pv_main_cr_id').val(data.main_cr_id);
        $('#edit_pv_commission_dr_id').val(data.commission_dr_id);
        $('#edit_pv_commission_cr_id').val(data.commission_cr_id);

        let mappedPaymentType =
            data.payment_type === 'Bank Account' ? 'Bank' :
            (data.payment_type === 'Mobile Bank' ? 'mBank' :
            (data.commission_amount > 0 && data.accounts_name == 1013 ? 'DiscountAllowed' : 'Cash'));
            // ⚠️ নিচে ব্যাখ্যা দেখুন কেন এই শর্তটা যোগ করা হলো

        $('#edit_pv_payment_type').val(mappedPaymentType).trigger('change'); // ✅ ফিক্স

        // ---- Payment Type অনুযায়ী "Account Name" filter করে load + selected set ----
        loadEditAccountsNamePV(mappedPaymentType, data.accounts_name);

        // ---- Group dropdown পপুলেট ও "Payment To" filter ----
        $('#edit_pv_received_to_group').empty().append('<option value="">Select Group</option>');
        $.each(allGroups, function (i, g) {
            $('#edit_pv_received_to_group').append(`<option value="${g.id}">${g.group_name}</option>`);
        });

        let paidAcc = allAccounts.find(acc => acc.id == data.received_to);
        if (paidAcc && paidAcc.financegroup_id) {
            $('#edit_pv_received_to_group').val(paidAcc.financegroup_id).trigger('change'); // ✅ ফিক্স
            let filtered = allAccounts.filter(acc => acc.financegroup_id == paidAcc.financegroup_id);
            loadEditPaymentAccounts(filtered, data.received_to);
        } else {
            $('#edit_pv_received_to_group').trigger('change'); // ✅ ফিক্স
            loadEditPaymentAccounts(allAccounts, data.received_to);
        }

        $('#editPaymentVoucherModal').modal('show');
    }, 'json').fail(function (xhr) {
        console.error('Status:', xhr.status, 'Response:', xhr.responseText);
        alert('Voucher data load করা যায়নি (Status: ' + xhr.status + ')');
    });
});

// Edit Modal-এ Payment Type পরিবর্তন হলে Account Name রিফ্রেশ হবে
$(document).on('change', '#edit_pv_payment_type', function () {
    let paymentType = $(this).val();
    loadEditAccountsNamePV(paymentType, null);
});

// Edit Modal-এ Group পরিবর্তন হলে "Payment To" রিফ্রেশ হবে
$(document).on('change', '#edit_pv_received_to_group', function () {
    let groupId = $(this).val();
    if (!groupId) {
        loadEditPaymentAccounts(allAccounts, null);
        return;
    }
    let filtered = allAccounts.filter(acc => acc.financegroup_id == groupId);
    loadEditPaymentAccounts(filtered, null);
});

// Update Submit
$('#editPaymentVoucherForm').on('submit', function (e) {
    e.preventDefault();
    let voucherNo = $('#edit_pv_voucher_no').val();
    let updateUrl = "{{ route('payment_voucher_update', ['voucher_no' => ':voucherNo']) }}".replace(':voucherNo', voucherNo);

    $.ajax({
        url: updateUrl,
        type: 'POST',
        data: $(this).serialize(),
        success: function () {
            $('#editPaymentVoucherModal').modal('hide');
            InvoiceList(startDate, endDate, 'list');

            Swal.fire({
                icon: 'success',
                title: 'Updated Successfully!',
                text: 'Voucher Updated Successfully!',
                confirmButtonColor: '#198754',
                confirmButtonText: 'OK'
            });
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Update failed (Status: ' + xhr.status + ')');
        }
    });
});

// select2 init (edit modal fields)
$(document).ready(function () {
    $('#edit_pv_payment_type').select2({ dropdownParent: $('#editPaymentVoucherModal'), width: '100%' });
    $('#edit_pv_accounts_name').select2({ dropdownParent: $('#editPaymentVoucherModal'), width: '100%' });
    $('#edit_pv_received_to_group').select2({ dropdownParent: $('#editPaymentVoucherModal'), width: '100%' });
    $('#edit_pv_received_to').select2({ dropdownParent: $('#editPaymentVoucherModal'), width: '100%' });
});
</script>
