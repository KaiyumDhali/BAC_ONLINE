<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\CustomerType;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Validator;
use Carbon\Carbon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ProductService;
use App\Models\ProductServiceDetail;
use App\Models\CustomerProductPrice;
use Illuminate\Support\Facades\View;
use App\Models\FinanceAccount;
use App\Models\FinanceTransaction;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use NumberFormatter;
use Rmunate\Utilities\SpellNumber;
use Illuminate\Support\Facades\Storage;

use Illuminate\Pagination\LengthAwarePaginator;

class SalesController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read sales|write sales|create sales', ['only' => ['index', 'show']]);
        $this->middleware('permission:create sales', ['only' => ['create', 'store']]);
        $this->middleware('permission:write sales', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:read sales report', ['only' => ['sales_report', 'salesDateSearch', 'salesSearch']]);
        $this->middleware('permission:read item wise profit', ['only' => ['salesProfitItemWise']]);
        $this->middleware('permission:read invoice wise profit', ['only' => ['salesProfitInvoiceWise']]);
    }

    // purchaseInvoiceReturn
    public function salesInvoiceReturn($invoiceNo)
    {
        $stocks = Stock::with(['product', 'unit'])->where('invoice_no', $invoiceNo)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        return view('pages.product.stock.sales_invoice_return', compact('invoiceNo', 'stocks', 'customerAccounts'));
    }

    public function salesInvoiceReturnStore(Request $request, $invoiceNo)
    {
        //  dd($request->all());
        $validator = Validator::make($request->all(), [
            'table_product_id' => 'required',
            'voucher_date' => 'required',
            'customer_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $salesDate = $request->input('voucher_date');
        $salesDate = Carbon::parse($salesDate)
        ->setTimeFrom(Carbon::now());
        $netTotalAmount = $request->input('netTotalAmount');
        $returnNetTotalAmount = $request->input('returnNetTotalAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;
        // customer id and name
        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        // get invoice no
        $getSalesNumber = $invoiceNo;
        $salesNumber = str_replace('INV', 'RTS', $getSalesNumber);

        DB::beginTransaction();
        try {
            // get voucher_no
            $voucher = DB::table('invoiceno')->first('voucher_no');
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            $salesProductData = [];
            
            // foreach ($request->get('table_product_id') as $key => $productId) {
            //     $stockOut = new Stock();

            //     $stockQuantity = $request->input('table_product_quantity')[$key];
            //     $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
            //     $stockPrice = $request->input('table_product_price')[$key];
            //     $stockDiscount = $request->input('table_product_discount')[$key];
            //     $stockTotal = $request->input('table_product_cart_amount')[$key];
            //     $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];

            //     $product = Product::find($productId);
            //     $productName = $product ? $product->product_name : 'Unknown Product';

            //     if ($stockReturnQuantity > 0) {
            //         // $stockOut->warehouse_id = $request->input('warehouse_id');
            //         // $stockOut->delivery_challan_no = $deliveryChallanNumber;
            //         $stockOut->stock_date = $salesDate;
            //         $stockOut->stock_type = 'In';
            //         $stockOut->invoice_no = $salesNumber; // invoice no
            //         $stockOut->product_id = $productId;
            //         $stockOut->customer_id = $customerId;
            //         $stockOut->stock_out_quantity = 0;
            //         $stockOut->stock_in_quantity = $stockReturnQuantity;
            //         $stockOut->stock_in_unit_price = $stockPrice;
            //         $stockOut->stock_in_discount = $stockDiscount;
            //         $stockOut->stock_in_total_amount = $stockReturnTotal;
            //         $stockOut->done_by = $done_by;
            //         $stockOut->status = 1;
            //         $stockOut->remarks = $remarks;
            //         $stockOut->save();
            //         $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
            //     }
            // }


            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockOut = new Stock();
            
                $stockQuantity = $request->input('table_product_quantity')[$key]; // originally sold
                $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];
            
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';
            
                $invoiceSuffix = substr($invoiceNo, 3); // get '0005' from 'INV0005'
                //dd($invoiceSuffix);
                $alreadyReturned = Stock::where('product_id', $productId)
                    ->where('stock_type', 'In')
                    ->where(function ($query) use ($invoiceNo, $invoiceSuffix) {
                        $query->where('invoice_no', 'like', 'RTS' . $invoiceSuffix . '%')
                              ->orWhere('invoice_no', $invoiceNo); // fallback in case someone used INV directly
                    })
                    ->sum('stock_in_quantity');
                
                $soldQty = Stock::where('invoice_no', $invoiceNo)
                    ->where('product_id', $productId)
                    ->sum('stock_out_quantity');
                
                $maxReturnable = $soldQty - $alreadyReturned;
                
                if ($stockReturnQuantity > $maxReturnable) {
                    DB::rollBack();
                    return back()->withErrors([
                        'error' => "You’re trying to return $stockReturnQuantity for '$productName', 
                                    but only $maxReturnable is returnable (already returned: $alreadyReturned of $soldQty)."
                    ])->withInput();
                }
            
                if ($stockReturnQuantity > 0) {
                    $stockOut->stock_date = $salesDate;
                    $stockOut->stock_type = 'In'; // Return
                    $stockOut->invoice_no = $salesNumber;
                    $stockOut->product_id = $productId;
                    $stockOut->customer_id = $customerId;
                    $stockOut->stock_out_quantity = 0;
                    $stockOut->stock_in_quantity = $stockReturnQuantity;
                    $stockOut->stock_in_unit_price = $stockPrice;
                    $stockOut->stock_in_discount = $stockDiscount;
                    $stockOut->stock_in_total_amount = $stockReturnTotal;
                    $stockOut->done_by = $done_by;
                    $stockOut->status = 1;
                    $stockOut->remarks = $remarks;
                    $stockOut->save();
            
                    $salesProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
                }
            }
            
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice No:' . $salesNumber . ', ' . $salesProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo, // $crVoucherNo
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                //'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add sales return history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales Return History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber
        ]);
    }

    public function salesInvoiceReturnList()
    {
        
        return view('pages.product.stock.sales_return_invoice_wise');
    }

    public function salesInvoiceReturnListSearch($startDate, $endDate, $pdf)
    {
        $inv = 'RTS';
        $query = Stock::selectRaw('stocks.invoice_no, stocks.customer_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_in_discount) as total_discount, SUM(stocks.stock_in_total_amount) as total_amount')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '100020001'); // Account Payable code 100020001 use customer
            })
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'DESC')
                ->get();
            return response()->json($salesInvoices);
        }
        if ($pdf == "pdfurl") {
            $salesInvoices = $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_return_report_pdf', array('dateWisePurchaseSearch' => $salesInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-purchase_date_invoice_wise_report_pdf.pdf');
        }
    }

    public function salesReturnInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        //  dd($stocks);
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->whereNull('payment_type')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();
        return view('pages.product.stock.sales_return_invoice_details', compact('stocks'));
    }

    public function purchaseReturnInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoices)->get();
        // dd($stocks);
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.sales_return_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-sales_return_invoice.pdf');
    }



    public function index()
    {

        // $product_code='FG 30';

        // $productDetails_2 = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
        // ->with('unit')
        // ->withSum('productStock', 'stock_in_quantity') 
        // ->withSum('productStock', 'stock_out_quantity')
        // ->where('product_code', $product_code)
        // ->first();

        // dd($productDetails_2);

        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.product.stock._stock-out', compact('products', 'warehouses', 'units', 'customers', 'customerAccounts', 'toAccounts', 'customerTypes'));
    }
    public function index1()
    {

        // $product_code='FG 30';

        // $productDetails_2 = Product::select('products.id', 'products.product_name', 'products.product_code', 'products.unit_id', 'products.purchase_price', 'products.sales_price', 'products.pack_size')
        // ->with('unit')
        // ->withSum('productStock', 'stock_in_quantity') 
        // ->withSum('productStock', 'stock_out_quantity')
        // ->where('product_code', $product_code)
        // ->first();

        // dd($productDetails_2);

        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.product.stock.client_replace', compact('products', 'warehouses', 'units', 'customers', 'customerAccounts', 'toAccounts', 'customerTypes'));
    }

    // customerDetails ----------------------------------------------
  public function customerDetails($id)
{
    // ✅ transport cost এখন TRANSPORT invoice_type হিসেবে সরাসরি
    // finance_transactions এ Dr/Cr entry আকারে থাকে,
    // তাই stocks টেবিল থেকে other_cost টেনে আলাদা হিসাব করার দরকার নেই।
    $balance = DB::table('finance_transactions as sl')
        ->where('sl.acid', $id)
        ->where('sl.status', 0)
        ->selectRaw('
            SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) as total_debits,
            SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) as total_credits
        ')
        ->first();

    $customer = DB::table('finance_accounts')
        ->where('id', $id)
        ->select('id', 'account_name', 'account_mobile', 'account_address')
        ->first();

    if (!$customer) {
        return response()->json(['error' => 'Not Found'], 404);
    }

    $totalDebits  = $balance->total_debits  ?? 0;
    $totalCredits = $balance->total_credits ?? 0;

    return response()->json([
        'id'               => $customer->id,
        'account_name'     => $customer->account_name,
        'account_mobile'   => $customer->account_mobile,
        'account_address'  => $customer->account_address,
        'total_debits'     => $totalDebits,
        'total_credits'    => $totalCredits,
        'net_balance'      => $totalDebits - $totalCredits,
    ]);
}

public function customerBaseBalance($id, $invoiceNo = null)
{
    $query = DB::table('finance_transactions AS ft')
        ->where('ft.status', 0)
        ->where('ft.acid', $id);

    if ($invoiceNo) {

        // এই acid-এর জন্য এই invoice-এর প্রথম entry খুঁজুন (voucher_date/id দিয়ে ordered)
        $currentInvoice = DB::table('finance_transactions')
            ->where('invoice_no', $invoiceNo)
            ->where('acid', $id)
            ->orderBy('voucher_date', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if ($currentInvoice) {
            $query->where(function ($q) use ($currentInvoice) {
                $q->where('ft.voucher_date', '<', $currentInvoice->voucher_date)
                  ->orWhere(function ($q2) use ($currentInvoice) {
                      $q2->where('ft.voucher_date', '=', $currentInvoice->voucher_date)
                         ->where('ft.id', '<', $currentInvoice->id);
                  });
            });
        }
    }

    $result = $query->selectRaw("
        COALESCE(SUM(CASE WHEN ft.balance_type = 'Dr' THEN ft.amount ELSE 0 END),0)
        -
        COALESCE(SUM(CASE WHEN ft.balance_type = 'Cr' THEN ft.amount ELSE 0 END),0) as net_balance
    ")->first();

    return $result;
}
    // Sales Store ----------------------------------------------
  public function store(Request $request)
{
    //dd($request);
    $validator = Validator::make($request->all(), [
        'voucher_date' => 'required',
        'customer_id' => 'required',
        'givenAmount' => 'required',
        'table_product_id' => 'required|array|min:1',
        'table_product_quantity' => 'required|array|min:1',
        'table_product_price' => 'required|array|min:1',
        'table_product_discount' => 'required|array|min:1',
        'table_product_cart_amount' => 'required|array|min:1',
        'table_warehouse_id' => 'required|array|min:1',
        'table_entry_type' => 'required|array|min:1', // sale / return
        'payToCustomerAmount' => 'nullable|numeric|min:0',
        
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $salesDate = $request->input('voucher_date');
    $salesDate = Carbon::parse($salesDate)
        ->setTimeFrom(Carbon::now());
    $commitmentDate = $request->input('commitment_date');
    $givenAmount = (float) $request->input('givenAmount');
    $remarks = $request->input('remarks');
    $done_by = Auth::user()->name;
     $payToCustomerAmount = (float) $request->input('payToCustomerAmount', 0);
    $customerId = (int) $request->input('customer_id');
    $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');

    $payAccountId = $request->input('receive_account');
    $payAccName = $payAccountId
        ? FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name')
        : null;

    $payAccGroupName = $payAccountId
        ? FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name')
        : null;

    $payment_type = $payAccGroupName;

    // payment info
    $cheque_type = $request->input('cheque_type');
    $cheque_no = $request->input('cheque_no');
    $cheque_date = $request->input('cheque_date');
    $mobile_bank_name = $request->input('mobile_bank_name');
    $mobile_number = $request->input('mobile_number');
    $transaction_id = $request->input('transaction_id');

    DB::beginTransaction();
    try {
        // ----------------- voucher / invoice / challan -----------------
        $voucher = DB::table('invoiceno')->lockForUpdate()->first('voucher_no');
        $getCrVoucherNo = $voucher->voucher_no;
        $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
        DB::table('invoiceno')->update(['voucher_no' => $getCrVoucherNo + 1]);

        $salesNo = DB::table('invoiceno')->lockForUpdate()->first('sales_no');
        $getSalesNo = $salesNo->sales_no;
        $salesNumber = 'INV' . str_pad($getSalesNo, 6, '0', STR_PAD_LEFT);
        DB::table('invoiceno')->update(['sales_no' => $getSalesNo + 1]);

        $deliveryChallanNo = DB::table('invoiceno')->lockForUpdate()->first('delivery_challan_no');
        $getDeliveryChallanNo = $deliveryChallanNo->delivery_challan_no;
        $deliveryChallanNumber = 'CHA' . str_pad($getDeliveryChallanNo, 6, '0', STR_PAD_LEFT);
        DB::table('invoiceno')->update(['delivery_challan_no' => $getDeliveryChallanNo + 1]);

        // ----------------- loop items -----------------
        $saleTotal = 0.0;
        $returnTotal = 0.0;

        $salesProductData = [];
        $returnProductData = [];

        $productIds = $request->input('table_product_id');
        $qtys = $request->input('table_product_quantity');
        $prices = $request->input('table_product_price');
        $discounts = $request->input('table_product_discount');
        $amounts = $request->input('table_product_cart_amount'); // positive line amount
        $whIds = $request->input('table_warehouse_id');
        $purchasePrices = $request->input('table_purchase_price');
        $invDiscount = $request->input('invDiscount');
        $types = $request->input('table_entry_type'); // sale / return
        
        $partyType = $request->input('customer_type'); // customer or supplier
$partyId   = (int) $request->input('customer_id'); // same field, alada type use korbo

foreach ($productIds as $key => $productId) {

    $entryType = $types[$key] ?? 'sale';
    $stockQuantity = (float) ($qtys[$key] ?? 0);
    $stockPrice = (float) ($prices[$key] ?? 0);
    $stockDiscount = (float) ($discounts[$key] ?? 0);
    $stockTotal = (float) ($amounts[$key] ?? 0);
    $warehouse_id = (int) ($whIds[$key] ?? 0);
    $purchase_price = (float) ($purchasePrices[$key] ?? 0);

    if ($stockQuantity <= 0 || $stockTotal < 0) continue;

    $product = Product::find($productId);
    $productName = $product ? $product->product_name : 'Unknown Product';

    $stock = new Stock();
    $stock->warehouse_id = $warehouse_id;
    $stock->stock_date = $salesDate;
    $stock->commitment_date = $commitmentDate;
    $stock->delivery_challan_no = $deliveryChallanNumber;
    $stock->invoice_no = $salesNumber;
    $stock->product_id = $productId;
    $stock->purchase_price = $purchase_price;
    $stock->inv_discount = $invDiscount;
    $stock->status = 1;
    $stock->remarks = $remarks;
    $stock->done_by = $done_by;

    // ----------------- Party assignment -----------------
    if ($partyType === 'supplier') {
        $stock->supplier_id = $partyId;
        $stock->customer_id = null;
    } else {
        $stock->customer_id = $partyId;
        $stock->supplier_id = null;
    }

    if ($entryType === 'return') {
        $stock->stock_type = 'In';
        $stock->invoice_type = 'RETURN';
        $stock->stock_in_quantity = $stockQuantity;
        $stock->stock_in_unit_price = $stockPrice;
        $stock->stock_in_discount = $stockDiscount;
        $stock->stock_in_total_amount = $stockTotal;

        $stock->stock_out_quantity = 0;
        $stock->stock_out_unit_price = 0;
        $stock->stock_out_discount = 0;
        $stock->stock_out_total_amount = 0;

        $returnTotal += $stockTotal;
        $returnProductData[] = ucfirst($partyType) . " Return: $productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
    } else {
        $stock->stock_type = 'Out';
        $stock->invoice_type = 'SALE';
        $stock->stock_out_quantity = $stockQuantity;
        $stock->stock_out_unit_price = $stockPrice;
        $stock->stock_out_discount = $stockDiscount;
        $stock->stock_out_total_amount = $stockTotal;

        $stock->stock_in_quantity = 0;
        $stock->stock_in_unit_price = 0;
        $stock->stock_in_discount = 0;
        $stock->stock_in_total_amount = 0;

        $saleTotal += $stockTotal;
        $salesProductData[] = ucfirst($partyType) . " Sale: $productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
    }

    $stock->save();
   
    CustomerProductPrice::updateOrCreate(
        [
            'customer_id' => $partyId,
            'product_id'  => $productId,
        ],
        [
            'price' => $stockPrice,
        ]
    );

}


        // NET = Sale - Return
        $netTotalAmount = round(($saleTotal - $invDiscount) - $returnTotal, 2);
$maxPayableToCustomer = ($netTotalAmount < 0) ? abs($netTotalAmount) : 0;

if ($payToCustomerAmount > 0 && $payToCustomerAmount > $maxPayableToCustomer) {
    throw new \Exception("Pay to customer amount can't exceed return balance (" . number_format($maxPayableToCustomer,2) . ")");
}
        // ----------------- narration -----------------
        $salesNarration = "Invoice:$salesNumber\n"
            . implode("\n", $salesProductData)
            . (count($returnProductData) ? ("\n" . implode("\n", $returnProductData)) : "")
            . ($remarks ? ("\nRemarks: " . $remarks) : "");

        // ----------------- Ledger posting -----------------
        // 1) Sale posting (if > 0)
        if ($saleTotal > 0) {
            // Customer Dr
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'SALE',
            ]);

            // Sales Cr
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'SALE',
            ]);
        }

        // 2) Return posting (if > 0)
        if ($returnTotal > 0) {
            // Customer Cr (we owe customer / reduce receivable)
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'], // or SalesReturn account name
                'type' => 'SV',
                'amount' => $returnTotal,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'RETURN',
            ]);

            // Sales (or Sales Return) Dr
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'], // better: SalesReturnAccountID
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $returnTotal,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'RETURN',
            ]);
        }

        // 3) Payment posting (received from customer)
        if ($givenAmount > 0) {

            if (!$payAccountId) {
                throw new \Exception("Receive account not selected but givenAmount > 0");
            }

            $formatAmount = formatCurrency($givenAmount);

            $narrationParts = [];
            if ($payAccGroupName == 'Bank Account') {
                if ($cheque_type == 'Cheque') {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK";
                } else {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK";
                }
            } else if ($payAccGroupName == 'Mobile Bank') {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK";
            } else {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK";
            }
            if ($remarks) $narrationParts[] = "Remarks:$remarks";

            $payNarration = implode("\n", $narrationParts);

            // Customer Cr
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $payAccName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'balance_type' => 'Cr',
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'PAYMENT',
            ]);

            // Cash/Bank Dr
            FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $payAccountId,
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'balance_type' => 'Dr',
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'invoice_type' => 'PAYMENT',
            ]);
        }

        // 4) Pay to customer (when return > sale)
if ($payToCustomerAmount > 0) {

    if (!$payAccountId) {
        throw new \Exception("Payment account not selected but payToCustomerAmount > 0");
    }

    $formatAmount = formatCurrency($payToCustomerAmount);

    $payBackNarration = "Invoice:$salesNumber, $payAccName Paid To Customer: $customerName, Amount:$formatAmount TK";
    if ($remarks) $payBackNarration .= "\nRemarks:$remarks";

    // ✅ Customer Dr (liability কমবে / credit কমবে)
    FinanceTransaction::create([
        'company_code' => '01',
        'delivery_challan_no' => $deliveryChallanNumber,
        'invoice_no' => $salesNumber,
        'voucher_no' => $voucherNo,
        'voucher_date' => $salesDate,
        'acid' => $customerId,
        'to_acc_name' => $payAccName,
        'type' => 'SV',
        'amount' => $payToCustomerAmount,
        'balance_type' => 'Dr',
        'payment_type' => $payment_type,
        'cheque_no' => $cheque_no,
        'cheque_date' => $cheque_date,
        'cheque_type' => $cheque_type,
        'narration' => $payBackNarration,
        'transaction_date' => $salesDate,
        'transaction_by' => $done_by,
        'done_by' => $done_by,
        'invoice_type' => 'PAYBACK',   // ✅ আলাদা টাইপ রাখুন
    ]);

    // ✅ Cash/Bank Cr (cash কমবে)
    FinanceTransaction::create([
        'company_code' => '01',
        'delivery_challan_no' => $deliveryChallanNumber,
        'invoice_no' => $salesNumber,
        'voucher_no' => $voucherNo,
        'voucher_date' => $salesDate,
        'acid' => $payAccountId,
        'to_acc_name' => $customerName,
        'type' => 'SV',
        'amount' => $payToCustomerAmount,
        'balance_type' => 'Cr',
        'payment_type' => $payment_type,
        'cheque_no' => $cheque_no,
        'cheque_date' => $cheque_date,
        'cheque_type' => $cheque_type,
        'narration' => $payBackNarration,
        'transaction_date' => $salesDate,
        'transaction_by' => $done_by,
        'done_by' => $done_by,
        'invoice_type' => 'PAYBACK',
    ]);
}


        DB::commit();

    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. ' . $e->getMessage()]);
    }


 return back()
    ->with('print_invoice', $salesNumber)
    ->with('print_gatepass', $deliveryChallanNumber);
}
 public function store1(Request $request)
{
    //    dd($request);
    $isUpdate = $request->input('is_update') == 1;
    $validator = Validator::make($request->all(), [
        'voucher_date' => 'required',
        'customer_id' => 'required',
        'givenAmount' => 'required',
        'status' => 'required',
        'table_product_id' => 'required|array|min:1',
        'table_product_quantity' => 'required|array|min:1',
        'table_product_price' => 'required|array|min:1',
        'table_purchase_price' => 'required|array|min:1',
        'table_product_cart_amount' => 'required|array|min:1',
        'table_warehouse_id' => 'required|array|min:1',
        'table_entry_type' => 'required|array|min:1',
        'payToCustomerAmount' => 'nullable|numeric|min:0',
        'transport_cost'       => 'nullable|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $transportCost  = (float) $request->input('transport_cost', 0);

    if ($isUpdate) {
        // $salesDate = $request->input('previous_stock_date');
        $salesDate = $request->input('voucher_date');
    } else {
        $salesDate = $request->input('voucher_date');
        $salesDate = Carbon::parse($salesDate)
        ->setTimeFrom(Carbon::now());
    }

    $commitmentDate = $request->input('commitment_date');
    $status = $request->input('status');

    $givenAmount = (float) $request->input('givenAmount');
    $remarks = $request->input('remarks');
    $done_by = Auth::user()->name;
    $payToCustomerAmount = (float) $request->input('payToCustomerAmount', 0);
    $customerId = (int) $request->input('customer_id');
    $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
    $stockIds = $request->input('table_stock_id', []);
    $replaceApproveStatus = (int) $request->input('replace_approve_status', 0);

    $payAccountId = $request->input('receive_account');
    $payAccName = $payAccountId
        ? FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name')
        : null;

    $payAccGroupName = $payAccountId
        ? FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name')
        : null;

    $payment_type = $payAccGroupName;

    $cheque_type = $request->input('cheque_type');
    $cheque_no = $request->input('cheque_no');
    $cheque_date = $request->input('cheque_date');
    $mobile_bank_name = $request->input('mobile_bank_name');
    $mobile_number = $request->input('mobile_number');
    $transaction_id = $request->input('transaction_id');

    DB::beginTransaction();
    try {
        // ----------------- voucher / invoice / challan -----------------
        $oldKeys = [];
        $newKeys = [];
        $existingStocks = collect();

        if (!$isUpdate) {

            // 👉 NEW CREATE (same as before)
            $voucher = DB::table('invoiceno')->lockForUpdate()->first('voucher_no');
            $getCrVoucherNo = $voucher->voucher_no;
            $voucherNo = '01SV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update(['voucher_no' => $getCrVoucherNo + 1]);

            $salesNo = DB::table('invoiceno')->lockForUpdate()->first('sales_no');
            $getSalesNo = $salesNo->sales_no;
            $salesNumber = 'INV' . str_pad($getSalesNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update(['sales_no' => $getSalesNo + 1]);

            $deliveryChallanNo = DB::table('invoiceno')->lockForUpdate()->first('delivery_challan_no');
            $getDeliveryChallanNo = $deliveryChallanNo->delivery_challan_no;
            $deliveryChallanNumber = 'CHA' . str_pad($getDeliveryChallanNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update(['delivery_challan_no' => $getDeliveryChallanNo + 1]);

        } else {

            $salesNumber = $request->salesNumber;

            // ✅ OLD STOCK LOAD (এখানেই দিবা)
            $oldKeys = Stock::where('invoice_no', $salesNumber)
                ->pluck('id')
                ->toArray();

            $existingStocks = Stock::where('invoice_no', $salesNumber)
                ->get()
                ->keyBy(fn($item) => $item->id);

            $deliveryChallanNumber = Stock::where('invoice_no', $salesNumber)
                ->value('delivery_challan_no');

            // ✅ voucher_no পুরনো থেকেই নেওয়া হচ্ছে, ledger delete করার দরকার নেই আর
            $voucherNo = FinanceTransaction::where('invoice_no', $salesNumber)
                ->value('voucher_no');

            // ❌ আগে এখানে ছিল: FinanceTransaction::where('invoice_no', $salesNumber)->delete();
            // ✅ এখন সরানো হলো — নিচে upsertTxn() helper দিয়ে প্রতিটা এন্ট্রি
            //    আলাদাভাবে খুঁজে update/create/delete করা হবে, পুরো ledger একসাথে মুছে ফেলা হবে না।
        }

        // ----------------- loop items -----------------
        $saleTotal = 0.0;
        $returnTotal = 0.0;

        $salesProductData = [];
        $returnProductData = [];

        $productIds = $request->input('table_product_id');
        $qtys = $request->input('table_product_quantity');
        $prices = $request->input('table_product_price');
        $discounts = $request->input('table_product_discount');
        $amounts = $request->input('table_product_cart_amount');
        $whIds = $request->input('table_warehouse_id');
        $purchasePrices = $request->input('table_purchase_price');
        $invDiscount = $request->input('invDiscount');
        $types = $request->input('table_entry_type');

        $partyType = $request->input('customer_type');
        $partyId   = (int) $request->input('customer_id');

        foreach ($productIds as $key => $productId) {

            $entryType = $types[$key] ?? 'sale';
            $stock_status = $request->table_stock_status[$key];
            $stockQuantity = (float) ($qtys[$key] ?? 0);
            $stockPrice = (float) ($prices[$key] ?? 0);
            $stockDiscount = (float) ($discounts[$key] ?? 0);
            $stockTotal = (float) ($amounts[$key] ?? 0);
            $warehouse_id = (int) ($whIds[$key] ?? 0);
            $purchase_price = (float) ($purchasePrices[$key] ?? 0);

            if ($stockQuantity <= 0 || $stockTotal < 0) continue;

            $product = Product::find($productId);
            $productName = $product ? $product->product_name : 'Unknown Product';

            $stockId = $stockIds[$key] ?? null;

            if ($stockId) {
                $stock = Stock::find($stockId);
            } else {
                $stock = new Stock();
            }

            $newKeys[] = $stockId;

            $stock->invoice_no = $salesNumber;
            $stock->delivery_challan_no = $deliveryChallanNumber;
            $stock->warehouse_id = $warehouse_id;
            $stock->stock_date = $salesDate;
            $stock->commitment_date = $commitmentDate;
            $stock->product_id = $productId;
            $stock->purchase_price = $purchase_price;
            $stock->inv_discount = $invDiscount;
            $stock->other_cost   = $transportCost;
            $stock->status = $status;
            $stock->stock_status = $stock_status;
            $stock->replace_approve_status = $replaceApproveStatus;
            $stock->remarks = $remarks;
            $stock->done_by = $done_by;

            if ($partyType === 'supplier') {
                $stock->supplier_id = $partyId;
                $stock->customer_id = null;
            } else {
                $stock->customer_id = $partyId;
                $stock->supplier_id = null;
            }

            if ($entryType === 'return') {
                $stock->stock_type = 'In';
                $stock->invoice_type = 'CLIENTRECEIVED';
                $stock->stock_in_quantity = $stockQuantity;
                $stock->stock_in_unit_price = $stockPrice;
                $stock->stock_in_discount = $stockDiscount;
                $stock->stock_in_total_amount = $stockTotal;
                $stock->replace_out_unit_price = $purchase_price;

                $stock->stock_out_quantity = 0;
                $stock->stock_out_unit_price = 0;
                $stock->stock_out_discount = 0;
                $stock->stock_out_total_amount = 0;

                $returnTotal += $stockTotal;
                $returnProductData[] = ucfirst($partyType) . " Replace Received: $productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
            } else {
                $stock->stock_type = 'Out';
                $stock->invoice_type = 'CLIENTDELEVERY';
                $stock->stock_out_quantity = $stockQuantity;
                $stock->stock_out_unit_price = $stockPrice;
                $stock->stock_out_discount = $stockDiscount;
                $stock->stock_out_total_amount = $stockTotal;
                $stock->replace_in_unit_price = $purchase_price;

                $stock->stock_in_quantity = 0;
                $stock->stock_in_unit_price = 0;
                $stock->stock_in_discount = 0;
                $stock->stock_in_total_amount = 0;

                $saleTotal += $stockTotal;
                $salesProductData[] = ucfirst($partyType) . " Replace Delevery: $productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
            }

            $stock->save();

            CustomerProductPrice::updateOrCreate(
                [
                    'customer_id' => $partyId,
                    'product_id'  => $productId,
                ],
                [
                    'price' => $stockPrice,
                ]
            );
        }

        if ($isUpdate) {
            $deletedIds = array_diff($oldKeys, array_filter($newKeys));
            if (!empty($deletedIds)) {
                Stock::whereIn('id', $deletedIds)->delete();
            }
        }

        // NET = Sale - Return
        $netTotalAmount = round(($saleTotal - $invDiscount) - $returnTotal, 2);
        $maxPayableToCustomer = ($netTotalAmount < 0) ? abs($netTotalAmount) : 0;

        if ($payToCustomerAmount > 0 && $payToCustomerAmount > $maxPayableToCustomer) {
            throw new \Exception("Pay to customer amount can't exceed return balance (" . number_format($maxPayableToCustomer,2) . ")");
        }

        // ----------------- narration -----------------
        $salesNarration = "Invoice:$salesNumber\n"
            . implode("\n", $salesProductData)
            . (count($returnProductData) ? ("\n" . implode("\n", $returnProductData)) : "")
            . ($remarks ? ("\nRemarks: " . $remarks) : "");

        $status = $request->input('status') == 1 ? 0 : 11;

        // ============================================================
        // ✅ FINANCE TRANSACTION SYNC HELPER
        // (invoice_type + balance_type দিয়ে unique row খুঁজে
        //  থাকলে UPDATE, না থাকলে CREATE — পুরো ledger delete করা হয় না)
        // ============================================================
        $upsertTxn = function (string $invoiceType, string $balanceType, array $data) use ($salesNumber) {
            $txn = FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', $invoiceType)
                ->where('balance_type', $balanceType)
                ->first();

            if (!$txn) {
                $txn = new FinanceTransaction();
                $txn->invoice_no   = $salesNumber;
                $txn->invoice_type = $invoiceType;
                $txn->balance_type = $balanceType;
            }

            $txn->fill($data);
            $txn->save();

            return $txn;
        };

        // ----------------- Ledger posting -----------------

        // 1) Sale posting (if > 0)
        if ($saleTotal > 0) {

            // Customer Dr
            $upsertTxn('CLIENTDELEVERY', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

            // Sales Cr
            $upsertTxn('CLIENTDELEVERY', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'CLIENTDELEVERY')
                ->delete();
        }

        // 2) Return posting (if > 0)
        if ($returnTotal > 0) {

            // Customer Cr (we owe customer / reduce receivable)
            $upsertTxn('CLIENTRECEIVED', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $returnTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

            // Sales (or Sales Return) Dr
            $upsertTxn('CLIENTRECEIVED', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $returnTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'CLIENTRECEIVED')
                ->delete();
        }

        // 1.5) Transport Cost posting (Customer Dr, Company Cr)
if ($transportCost > 0) {

    $transportNarration = "Invoice:$salesNumber, Transport Cost Charged to: $customerName, Amount:" . formatCurrency($transportCost) . " TK";

    // Customer Dr
    $upsertTxn('TRANSPORT', 'Dr', [
        'company_code' => '01',
        'delivery_challan_no' => $deliveryChallanNumber,
        'voucher_no' => $voucherNo,
        'voucher_date' => $salesDate,
        'acid' => $customerId,
        'to_acc_name' => $GLOBALS['SalesAccountName'],
        'type' => 'SV',
        'amount' => $transportCost,
        'narration' => $transportNarration,
        'transaction_date' => $salesDate,
        'transaction_by' => $done_by,
        'done_by' => $done_by,
        'status' => 0,
    ]);

    // Company (Transport Income) Cr
    $upsertTxn('TRANSPORT', 'Cr', [
        'company_code' => '01',
        'delivery_challan_no' => $deliveryChallanNumber,
        'voucher_no' => $voucherNo,
        'voucher_date' => $salesDate,
        'acid' => $GLOBALS['SalesAccountID'],
        'to_acc_name' => $customerName,
        'type' => 'SV',
        'amount' => $transportCost,
        'narration' => $transportNarration,
        'transaction_date' => $salesDate,
        'transaction_by' => $done_by,
        'done_by' => $done_by,
        'status' => 0,
    ]);

} else {
    FinanceTransaction::where('invoice_no', $salesNumber)
        ->where('invoice_type', 'TRANSPORT')
        ->delete();
}
        // 3) Payment posting (received from customer)
        if ($givenAmount > 0) {

            if (!$payAccountId) {
                throw new \Exception("Receive account not selected but givenAmount > 0");
            }

            $formatAmount = formatCurrency($givenAmount);

            $narrationParts = [];
            if ($payAccGroupName == 'Bank Account') {
                if ($cheque_type == 'Cheque') {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK";
                } else {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK";
                }
            } else if ($payAccGroupName == 'Mobile Bank') {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK";
            } else {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK";
            }
            if ($remarks) $narrationParts[] = "Remarks:$remarks";

            $payNarration = implode("\n", $narrationParts);

            // Customer Cr
            $upsertTxn('PAYMENT', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $payAccName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

            // Cash/Bank Dr
            $upsertTxn('PAYMENT', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $payAccountId,
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'PAYMENT')
                ->delete();
        }

        // 4) Pay to customer (when return > sale)
        if ($payToCustomerAmount > 0) {

            if (!$payAccountId) {
                throw new \Exception("Payment account not selected but payToCustomerAmount > 0");
            }

            $formatAmount = formatCurrency($payToCustomerAmount);

            $payBackNarration = "Invoice:$salesNumber, $payAccName Paid To Customer: $customerName, Amount:$formatAmount TK";
            if ($remarks) $payBackNarration .= "\nRemarks:$remarks";

            // Customer Dr (liability কমবে / credit কমবে)
            $upsertTxn('PAYBACK', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $payAccName,
                'type' => 'SV',
                'amount' => $payToCustomerAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payBackNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

            // Cash/Bank Cr (cash কমবে)
            $upsertTxn('PAYBACK', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $payAccountId,
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $payToCustomerAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payBackNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'status' => $status,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'PAYBACK')
                ->delete();
        }

        DB::commit();

    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => $e->getMessage()])->withInput();
    }

    return back()->with('print_invoice1', $salesNumber);
}





public function edit11($invoice)
{
    $stocks = Stock::where('invoice_no', $invoice)->get();

    $invoiceInfo = Stock::where('invoice_no', $invoice)->first();

    if (!$invoiceInfo) {
        return back()->withErrors('Invoice data not found!');
    } 

    // ===============================
    // Receive amount
    // ===============================
    $receiveAmount = FinanceTransaction::where('invoice_no', $invoice)
        ->where('balance_type', 'Cr')
        ->where('invoice_type', 'PAYMENT')
        ->sum('amount');

    // ===============================
    // Party detect (customer / supplier)
    // ===============================
    $partyType = null;
    $partyId = null;
    $selectedCustomerType = null;
// dd($invoiceInfo->supplier_id);
    if ($invoiceInfo->supplier_id) {
        $partyType = 'supplier';
        $partyId = $invoiceInfo->supplier_id;
        $selectedCustomerType = 'supplier';
    } else {
        $partyType = 'customer';
        $partyId = $invoiceInfo->customer_id;

        if ($invoiceInfo->customer && $invoiceInfo->customer->customer_type) {
            $selectedCustomerType = $invoiceInfo->customer->customer_type;
        }
    }

    // ===============================
    // Master data (cleaned)
    // ===============================
    $products = Product::where('is_saleable', 1)
        ->where('status', 1)
        ->get();

    $warehouses = Warehouse::where('status', 1)->get();

    $accounts = FinanceAccount::where('account_status', 1)->get();

    $toAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '100020002')
        ->get();

    $customerTypes = CustomerType::where('status', 1)
        ->pluck('type_name', 'id')
        ->all();

    return view('pages.product.stock.replace_edit', compact(
        'stocks',
        'invoiceInfo',
        'partyType',
        'partyId',
        'products',
        'warehouses',
        'accounts',
        'toAccounts',
        'customerTypes',
        'receiveAmount',
        'selectedCustomerType'
    ));
}
public function edit111($invoice)
{
    $stocks = Stock::where('invoice_no', $invoice)->get();

    $invoiceInfo = Stock::where('invoice_no', $invoice)->first();

    if (!$invoiceInfo) {
        return back()->withErrors('Invoice data not found!');
    }

    // ===============================
    // Party detect (customer / supplier) — আগে বের করে নিতে হবে,
    // কারণ receiveAmount / payToCustomerAmount দুটোতেই partyId লাগবে
    // ===============================
    $partyType = null;
    $partyId = null;
    $selectedCustomerType = null;

    if ($invoiceInfo->supplier_id) {
        $partyType = 'supplier';
        $partyId = $invoiceInfo->supplier_id;
        $selectedCustomerType = 'supplier';
    } else {
        $partyType = 'customer';
        $partyId = $invoiceInfo->customer_id;

        if ($invoiceInfo->customer && $invoiceInfo->customer->customer_type) {
            $selectedCustomerType = $invoiceInfo->customer->customer_type;
        }
    }

    // ===============================
    // Receive amount (customer আমাদের যা দিয়েছে)
    // store1 এ: PAYMENT + Cr + acid = customerId
    // ===============================
    $receiveAmount = FinanceTransaction::where('invoice_no', $invoice)
        ->where('invoice_type', 'PAYMENT')
        ->where('balance_type', 'Cr')
        ->where('acid', $partyId)
        ->sum('amount');

    // ===============================
    // Pay to customer amount (আমরা customer কে যা দিয়েছি)
    // store1 এ: PAYBACK + Dr + acid = customerId  ✅ (Cr না, Dr!)
    // ===============================
    $payToCustomerAmount = FinanceTransaction::where('invoice_no', $invoice)
        ->where('invoice_type', 'PAYBACK')
        ->where('balance_type', 'Dr')
        ->where('acid', $partyId)
        ->sum('amount');

    // ===============================
    // Master data (cleaned)
    // ===============================
    $products = Product::where('is_saleable', 1)
        ->where('status', 1)
        ->get();

    $warehouses = Warehouse::where('status', 1)->get();

    $accounts = FinanceAccount::where('account_status', 1)->get();

    $toAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '100020002')
        ->get();

    $customerTypes = CustomerType::where('status', 1)
        ->pluck('type_name', 'id')
        ->all();

    return view('pages.product.stock.replace_approval', compact(
        'stocks',
        'invoiceInfo',
        'partyType',
        'partyId',
        'products',
        'warehouses',
        'accounts',
        'toAccounts',
        'customerTypes',
        'receiveAmount',
        'payToCustomerAmount',   // 👈 নতুন
        'selectedCustomerType'
    ));
}

public function update11(Request $request, $invoice)
{
    try {
        if (empty($request->table_product_id)) {
            throw new \Exception("Product data missing");
        }

        $request->merge([
            'salesNumber' => $invoice,
            'is_update' => 1
        ]);

        // ✅ আগের মতো এখানে আলাদা করে delete করার দরকার নেই।
        // store1() নিজেই তার transaction-এর ভিতরে ledger sync (update-or-create) করবে।
        // এখানে standalone delete থাকলে store1() fail করলেও এই delete টা rollback হতো না —
        // সেটাই ছিল আসল data-loss ঝুঁকি।

        return $this->store1($request);

    } catch (\Exception $e) {
        return back()->withErrors($e->getMessage());
    }
}
public function update111(Request $request, $invoice)
{
    try {

        if (empty($request->table_product_id)) {
            throw new \Exception("Product data missing");
        }

        $request->merge([
            'salesNumber' => $invoice,
            'is_update' => 1
        ]);

        $response = $this->store1($request);

        // store1() success হলে redirect override করুন
        if (!$response->getSession()->has('error') && !$response->getSession()->has('errors')) {
            return redirect()->route('replace.approval', $invoice)
                ->with('success', 'Approve Successfully (No Data Loss Mode)');
        }

        return $response; // store1() এর error থাকলে সেটাই ফিরিয়ে দিন

    } catch (\Exception $e) {
        return back()->withErrors($e->getMessage());
    }
}


public function printInvoice(Request $request, $invoices)
{
    $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
        'company_phone'    => $companySetting->company_phone,
    ];

    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoices)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No data found for this invoice.']);
    }

    // ✅ Invoice type split
    $saleStocks   = $stocks->where('invoice_type', 'SALE')->values();
    $returnStocks = $stocks->where('invoice_type', 'RETURN')->values();

    $product_service_detail_id = $stocks[0]->product_service_detail_id;

    $productServiceDetail = null;
    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ✅ Determine account (customer or supplier)
    $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;
    $acid = $account->id ?? null;

    // ✅✅ customer_type আগে বের করে নেওয়া হচ্ছে (previous balance লজিকের আগে দরকার)
    $customerTypeId = null;
    if ($account) {
        $customer = \App\Models\Customer::where('ac_id', $account->id)->first();
        $customerTypeId = $customer->customer_type ?? null;
    }

    // =========================
    // Invoice totals
    // =========================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // =========================
    // Paid (invoice_type = PAYMENT)
    // =========================
    $paidAmount = (float) FinanceTransaction::where('invoice_no', $invoices)
        ->where('status', 0)
        ->where('balance_type', 'Dr')
        ->whereNotNull('payment_type')
        ->whereIn('type', ['SV', 'CR'])
        ->sum('amount');

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('invoice_type', 'PAYMENT')
        ->value('narration');

    // =========================
    // Find invoice voucher row
    // =========================
    $invoiceTxn = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('voucher_no', 'like', '%SV%')
        ->orderBy('voucher_date', 'asc')
        ->orderBy('voucher_no', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    $paymenttype = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where(function ($query) {
            $query->where('voucher_no', 'like', '%SV%')
                  ->orWhere('voucher_no', 'like', '01CR%');
        })
        ->whereNotNull('payment_type')
        ->first();

    $invoiceDate      = $invoiceTxn->voucher_date ?? Carbon::parse($stocks[0]->stock_date)->format('Y-m-d');
    $invoiceVoucherNo = $invoiceTxn->voucher_no ?? null;
    $invoiceTxnId     = $invoiceTxn->id ?? null;

    // =========================
    // Previous balance
    // =========================
    // ✅✅ customer_type = 3 হলে previous balance হিসাব হবে না, প্রতিটা invoice আলাদাভাবে ম্যানেজ হবে
    $previousBalance = 0.0;

    if ($customerTypeId != 3 && $invoiceTxn) {

        $prevTxns = FinanceTransaction::where('acid', $acid)
        ->where('status', 0)
            ->where(function ($q) use ($invoiceTxn) {

                $q->whereDate('voucher_date', '<', $invoiceTxn->voucher_date)

                  ->orWhere(function ($q2) use ($invoiceTxn) {
                      $q2->whereDate('voucher_date', '=', $invoiceTxn->voucher_date)
                         ->where('id', '<', $invoiceTxn->id);
                  });

            })
            ->orderBy('voucher_date', 'asc')
            ->orderBy('id', 'asc')
            ->get(['amount', 'balance_type']);

        foreach ($prevTxns as $t) {

            $amount = (float) $t->amount;

            if ($t->balance_type === 'Dr') {
                $previousBalance += $amount;
            }

            if ($t->balance_type === 'Cr') {
                $previousBalance -= $amount;
            }
        }
    }

    // After Invoice / After Paid
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $paidAmount);

    // Helper: show Dr/Cr
    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);

    // =========================
    // Ledger list
    // =========================
    $start_date  = $request->start_date ?? $invoiceDate;
    $end_date    = $request->end_date ?? $invoiceDate;
    $start_date2 = '0001-01-01';
    $end_date2   = Carbon::parse($start_date);

    $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
        $acid, $start_date, $end_date, $start_date2, $end_date2
    ]);

    $running_balance = 0;
    $ledger_with_balance = [];
    foreach ($general_ledger as $entry) {
        $amount = (float) $entry->amount;
        if ($entry->balance_type === 'Dr') $running_balance += $amount;
        if ($entry->balance_type === 'Cr') $running_balance -= $amount;
        $entry->running_balance = $running_balance;
        $ledger_with_balance[] = $entry;
    }

    $customerPayment = $paidAmount;
    $invoicePayments = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type', 'Cr')
        ->whereNull('delivery_challan_no')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'voucher_date',
            'invoice_type',
            'balance_type',
            'payment_type',
            'amount',
            'narration'
        ]);

    $invoicePaymentsnaration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type', 'Cr')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'to_acc_name',
            'amount',
            'remarks'
        ]);

    // ✅ (আগের জায়গা থেকে সরিয়ে উপরে নেওয়া হয়েছে, তাই এখানে দ্বিতীয়বার বের করার দরকার নেই)

    $customerTypeName = \DB::table('customers')
        ->join('customer_types', 'customers.customer_type', '=', 'customer_types.id')
        ->where('customers.ac_id', $account->id)
        ->value('customer_types.type_name');

    // ✅ Render Blade view to HTML
    $html = view('pages.pdf.sales_report_invoice_wise_pdf', [
        'ledger_with_balance'         => $ledger_with_balance,
        'productServiceDetail'        => $productServiceDetail,
        'stocks'                      => $stocks,
        'saleStocks'                  => $saleStocks,
        'returnStocks'                => $returnStocks,
        'invoices'                    => $invoices,
        'customerPayment'             => $customerPayment,
        'paymentNarration'            => $paymentNarration,
        'data'                        => $data,
        'account'                     => $account,
        'salesTotal'                  => $salesTotal,
        'returnTotal'                 => $returnTotal,
        'customerTypeId'              => $customerTypeId,
        'netTotal'                    => $netTotal,
        'paidAmount'                  => $paidAmount,
        'previousBalance'             => $previousBalance,
        'afterInvoiceBalance'         => $afterInvoiceBalance,
        'afterPaidBalance'            => $afterPaidBalance,
        'previousBalanceText'         => $previousBalanceText,
        'afterInvoiceBalanceText'     => $afterInvoiceBalanceText,
        'afterPaidBalanceText'        => $afterPaidBalanceText,
        'invoiceDiscount'             => $invoiceDiscount,
        'invoicePayments'             => $invoicePayments,
        'invoicePaymentsnaration'     => $invoicePaymentsnaration,
        'paymenttype'                 => $paymenttype,
        'customerTypeName'            => $customerTypeName,
    ])->render();

    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'fontDir' => array_merge($fontDirs, [ public_path('fonts') ]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],
        'default_font' => 'kalpurush',
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    /* 🔥 AUTO PRINT ENABLE */
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');

    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-sales_report.pdf';

    return response($mpdf->Output($filename, 'I'), 200)
        ->header('Content-Type', 'application/pdf');
}
public function printInvoice1(Request $request, $invoices)
{
       $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
        'company_phone'   => $companySetting->company_phone,
    ];

    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoices)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No data found for this invoice.']);
    }

    // ✅ Invoice type split
    $saleStocks   = $stocks->where('invoice_type', 'CLIENTDELEVERY')->values();
    $returnStocks = $stocks->where('invoice_type', 'CLIENTRECEIVED')->values();

    $product_service_detail_id = $stocks[0]->product_service_detail_id;

    $productServiceDetail = null;
    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ✅ Determine account (customer or supplier)
    $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;
    $acid = $account->id ?? null;

    // ✅✅ customer_type আগে বের করে নেওয়া হচ্ছে (previous balance লজিকের আগে দরকার)
    $customerTypeId = null;
    if ($account) {
        $customer = \App\Models\Customer::where('ac_id', $account->id)->first();
        $customerTypeId = $customer->customer_type ?? null;
    }

    // =========================
    // Invoice totals
    // =========================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // =========================
    // Paid (invoice_type = PAYMENT)
    // =========================
    $paidAmount = (float) FinanceTransaction::where('invoice_no', $invoices)
        ->where('status', 0)
    ->where('balance_type', 'Dr')
    ->whereNotNull('payment_type')
     ->whereIn('type', ['SV', 'CR'])
    ->sum('amount');

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('invoice_type', 'PAYMENT')
        ->value('narration');

    // =========================
    // Find invoice voucher row
    // =========================
    $invoiceTxn = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('voucher_no', 'like', '%SV%')
        ->orderBy('voucher_date', 'asc')
        ->orderBy('voucher_no', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    $paymenttype = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where(function ($query) {
            $query->where('voucher_no', 'like', '%SV%')
                  ->orWhere('voucher_no', 'like', '01CR%');
        })
        ->whereNotNull('payment_type')
        ->first();

    $invoiceDate      = $invoiceTxn->voucher_date ?? Carbon::parse($stocks[0]->stock_date)->format('Y-m-d');
    $invoiceVoucherNo = $invoiceTxn->voucher_no ?? null;
    $invoiceTxnId     = $invoiceTxn->id ?? null;

    // =========================
    // Previous balance (correct & clean)
    // =========================
    // ✅✅ customer_type = 3 হলে previous balance হিসাব হবে না, প্রতিটা invoice আলাদাভাবে ম্যানেজ হবে
    $previousBalance = 0.0;

    if ($customerTypeId != 3 && $invoiceTxn) {

        $prevTxns = FinanceTransaction::where('acid', $acid)
        ->where('status', 0)
            ->where(function ($q) use ($invoiceTxn) {

                $q->whereDate('voucher_date', '<', $invoiceTxn->voucher_date)

                  ->orWhere(function ($q2) use ($invoiceTxn) {
                      $q2->whereDate('voucher_date', '=', $invoiceTxn->voucher_date)
                         ->where('id', '<', $invoiceTxn->id);
                  });

            })
            ->orderBy('voucher_date', 'asc')
            ->orderBy('id', 'asc')
            ->get(['amount', 'balance_type']);

        foreach ($prevTxns as $t) {

            $amount = (float) $t->amount;

            if ($t->balance_type === 'Dr') {
                $previousBalance += $amount;
            }

            if ($t->balance_type === 'Cr') {
                $previousBalance -= $amount;
            }
        }
    }

    // After Invoice / After Paid
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $paidAmount);

    // Helper: show Dr/Cr
    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);

    // =========================
    // Ledger list
    // =========================
    $start_date  = $request->start_date ?? $invoiceDate;
    $end_date    = $request->end_date ?? $invoiceDate;
    $start_date2 = '0001-01-01';
    $end_date2   = Carbon::parse($start_date);

    $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
        $acid, $start_date, $end_date, $start_date2, $end_date2
    ]);

    $running_balance = 0;
    $ledger_with_balance = [];
    foreach ($general_ledger as $entry) {
        $amount = (float) $entry->amount;
        if ($entry->balance_type === 'Dr') $running_balance += $amount;
        if ($entry->balance_type === 'Cr') $running_balance -= $amount;
        $entry->running_balance = $running_balance;
        $ledger_with_balance[] = $entry;
    }

    $customerPayment = $paidAmount;
    $invoicePayments = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type','Cr')
        ->whereNull('delivery_challan_no')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'voucher_date',
            'invoice_type',
            'balance_type',
            'payment_type',
            'amount',
            'narration'
        ]);

    $invoicePaymentsnaration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type','Cr')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'to_acc_name',
            'amount',
            'remarks',
            'voucher_date'
        ]);

    // ✅ (আগেই উপরে বের করা হয়েছে, তাই এখানে আর দ্বিতীয়বার লাগবে না)

    $customerTypeName = \DB::table('customers')
        ->join('customer_types', 'customers.customer_type', '=', 'customer_types.id')
        ->where('customers.ac_id', $account->id)
        ->value('customer_types.type_name');

    // ✅ Render Blade view to HTML
    $html = view('pages.pdf.replace_report_invoice_wise_pdf', [
        'ledger_with_balance'         => $ledger_with_balance,
        'productServiceDetail'        => $productServiceDetail,
        'stocks'                      => $stocks,
        'saleStocks'                  => $saleStocks,
        'returnStocks'                => $returnStocks,
        'invoices'                    => $invoices,
        'customerPayment'             => $customerPayment,
        'paymentNarration'            => $paymentNarration,
        'data'                        => $data,
        'account'                     => $account,
        'salesTotal'                  => $salesTotal,
        'returnTotal'                 => $returnTotal,
        'customerTypeId'              => $customerTypeId,
        'netTotal'                    => $netTotal,
        'paidAmount'                  => $paidAmount,
        'previousBalance'             => $previousBalance,
        'afterInvoiceBalance'         => $afterInvoiceBalance,
        'afterPaidBalance'            => $afterPaidBalance,
        'previousBalanceText'         => $previousBalanceText,
        'afterInvoiceBalanceText'     => $afterInvoiceBalanceText,
        'afterPaidBalanceText'        => $afterPaidBalanceText,
        'invoiceDiscount'             => $invoiceDiscount,
        'invoicePayments'             => $invoicePayments,
        'invoicePaymentsnaration'     => $invoicePaymentsnaration,
        'paymenttype'                 => $paymenttype,
        'customerTypeName'            => $customerTypeName,
    ])->render();

    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'fontDir' => array_merge($fontDirs, [ public_path('fonts') ]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],
        'default_font' => 'kalpurush',
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
        'tempDir' => storage_path('app/mpdf'),
    ]);

   $mpdf->WriteHTML($html);

/* 🔥 AUTO PRINT ENABLE */
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');

$filename = Carbon::now()->format('Y-m-d_H-i-s') . '-sales_report.pdf';

return response($mpdf->Output($filename, 'I'), 200)
    ->header('Content-Type', 'application/pdf');
}

    // Sales Challan Report ----------------------------------------------
    public function salesChallanReport(Request $request)
    {
        return view('pages.product.stock.sales_report_challan_wise');
    }



      public function replaceChallanReport (Request $request)
    {
        return view('pages.product.stock.replace_report_challan_wise');
    }



    public function salesChallanDateSearch($startDate, $endDate, $pdf)
{
    $query = Stock::selectRaw('
            stocks.delivery_challan_no,
            stocks.invoice_no,
            COALESCE(stocks.customer_id, stocks.supplier_id) as party_id,
            fa.account_name,
            fa.account_address,
            fa.account_mobile,
            MIN(stocks.stock_date) as stock_date
        ')
        ->join('finance_accounts as fa', function ($join) {
            $join->on(function ($q) {
                $q->on('stocks.customer_id', '=', 'fa.id')
                  ->orOn('stocks.supplier_id', '=', 'fa.id');
            })
            ->whereNotIn('stocks.invoice_type', ['CLIENTDELEVERY', 'CLIENTRECEIVED'])
            ->whereIn('fa.account_group_code', ['100020001', '400010001']);
        });

    if ($startDate && $endDate) {
        $query->whereRaw(
            'DATE(stocks.stock_date) BETWEEN ? AND ?',
            [$startDate, $endDate]
        );
    }

    $salesInvoices = $query
        ->groupBy(
            'stocks.delivery_challan_no',
            'stocks.invoice_no',
            'party_id',
            'fa.account_name',
            'fa.account_address',
            'fa.account_mobile'
        )
        ->orderBy('stocks.id', 'DESC')
        ->get();

    if ($pdf == "list") {
        return response()->json($salesInvoices);
    }

    if ($pdf == "pdfurl") {
        $companySetting = CompanySetting::where('status', 1)->latest()->first();

        $data = [
            'company_name'   => $companySetting->company_name,
            'company_address'=> $companySetting->company_address,
            'company_logo_one'=> $companySetting->company_logo_one,
            'company_mobile' => $companySetting->company_mobile,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
        ];

        $pdf = PDF::loadView(
            'pages.pdf.sales_date_challan_wise_report_pdf',
            ['dateWiseSalesSearch' => $salesInvoices, 'data' => $data]
        );

        return $pdf->setPaper('A4', 'portrait')
                   ->stream(Carbon::now() . '-recentstat.pdf');
    }
}
    public function replaceChallanDateSearch($startDate, $endDate, $pdf)
{
    $query = Stock::selectRaw('
            stocks.delivery_challan_no,
            stocks.invoice_no,
            COALESCE(stocks.customer_id, stocks.supplier_id) as party_id,
            fa.account_name,
            fa.account_address,
            fa.account_mobile,
            MIN(stocks.stock_date) as stock_date
        ')
        ->join('finance_accounts as fa', function ($join) {
            $join->on(function ($q) {
                $q->on('stocks.customer_id', '=', 'fa.id')
                  ->orOn('stocks.supplier_id', '=', 'fa.id');
            })
            ->where('stocks.invoice_type', ['CLIENTDELEVERY', 'CLIENTRECEIVED'])
            ->whereIn('fa.account_group_code', ['100020001', '400010001']);
        });

    if ($startDate && $endDate) {
        $query->whereRaw(
            'DATE(stocks.stock_date) BETWEEN ? AND ?',
            [$startDate, $endDate]
        );
    }

    $salesInvoices = $query
        ->groupBy(
            'stocks.delivery_challan_no',
            'stocks.invoice_no',
            'party_id',
            'fa.account_name',
            'fa.account_address',
            'fa.account_mobile'
        )
        ->orderBy('stocks.id', 'DESC')
        ->get();

    if ($pdf == "list") {
        return response()->json($salesInvoices);
    }

    if ($pdf == "pdfurl") {
        $companySetting = CompanySetting::where('status', 1)->latest()->first();

        $data = [
            'company_name'   => $companySetting->company_name,
            'company_address'=> $companySetting->company_address,
            'company_logo_one'=> $companySetting->company_logo_one,
            'company_mobile' => $companySetting->company_mobile,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
        ];

        $pdf = PDF::loadView(
            'pages.pdf.sales_date_challan_wise_report_pdf',
            ['dateWiseSalesSearch' => $salesInvoices, 'data' => $data]
        );

        return $pdf->setPaper('A4', 'portrait')
                   ->stream(Carbon::now() . '-recentstat.pdf');
    }
}

    public function salesChallanDetails($challanNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();
        // $customer_ids = $stocks->pluck('customer_id')->unique();
        // $acid = $customer_ids->first();
        return view('pages.product.stock.sales_report_challan_details', compact('stocks'));
    }
     public function salesChallanDetailsPdf($challanNo)
{
    $companySetting = CompanySetting::where('status', 1)
        ->orderBy('id', 'desc')
        ->first();

    $data['company_name']     = $companySetting->company_name;
    $data['company_address']  = $companySetting->company_address;
    $data['company_logo_one'] = $companySetting->company_logo_one;
    $data['company_mobile']   = $companySetting->company_mobile;

    $stocks = Stock::with(['product', 'customer_finance_account'])
        ->where('delivery_challan_no', $challanNo)
        ->whereNot('invoice_type', 'RETURN')
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors([
            'error' => 'No data found for this challan.'
        ]);
    }

    // ✅ Blade render
    $html = view('pages.pdf.sales_report_challan_wise_pdf', [
        'stocks'   => $stocks,
        'invoices' => $challanNo,
        'data'     => $data
    ])->render();

    // ✅ mPDF Bengali Config
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',

        'fontDir' => array_merge($fontDirs, [
            public_path('fonts')
        ]),

        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],

        'default_font' => 'kalpurush',

        'autoScriptToLang' => true,
        'autoLangToFont' => true,

        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    // ✅ Auto Print
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');

    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-sales_report.pdf';

    return response($mpdf->Output($filename, 'I'), 200)
        ->header('Content-Type', 'application/pdf');
}
    public function salesGatepassDetailsPdf($challanNo)
{
    $companySetting = CompanySetting::where('status', 1)
        ->orderBy('id', 'desc')
        ->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
        'company_phone'    => $companySetting->company_phone,
    ];

    $stocks = Stock::with([
            'product.unit',
            'customer_finance_account',
            'supplier_finance_account'
        ])
        ->where('delivery_challan_no', $challanNo)
        ->whereNot('invoice_type', 'RETURN')
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors([
            'error' => 'No data found for this challan.'
        ]);
    }

    // ✅ Blade render
    $html = view('pages.pdf.sales_report_gatepass_pdf', [
        'stocks'   => $stocks,
        'invoices' => $challanNo,
        'data'     => $data
    ])->render();

    // ✅ mPDF Bengali Config
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',

        'fontDir' => array_merge($fontDirs, [
            public_path('fonts')
        ]),

        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],

        'default_font' => 'kalpurush',

        'autoScriptToLang' => true,
        'autoLangToFont' => true,

        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    // ✅ Auto Print
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');

    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-gatepass.pdf';

    return response($mpdf->Output($filename, 'I'), 200)
        ->header('Content-Type', 'application/pdf');
}

    // Sales Invoice Report ----------------------------------------------
    public function salesInvoiceReport(Request $request)
    {

      $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.product.stock.sales_report_invoice_wise',compact('customerTypes','customerAccounts'));
    }
    public function salesInvoiceReport1(Request $request)
    {

      $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.product.stock.replace_report_invoice_wise',compact('customerTypes','customerAccounts'));
    }

    // $startDate, $endDate, $pdf
public function salesInvoiceDateSearch(Request $request, $startDate, $endDate, $pdf, $customerType = 'all', $customerId = 'all')
{
    $inv = 'INV';

    $buildBaseQuery = function () use ($inv, $startDate, $endDate, $customerType, $customerId) {
        $query = Stock::query()
            ->selectRaw('
    stocks.invoice_no,
    stocks.customer_id,
    stocks.supplier_id,
    customers.customer_type,
    ct.type_name as customer_type_name,
    COALESCE(fa.account_name, sa.account_name) as account_name,
    COALESCE(fa.account_name, sa.account_name) as search_account_name,
    COALESCE(ct.type_name, "Supplier") as search_customer_type_name,
    MIN(stocks.stock_date) as stock_date,
    MAX(stocks.inv_discount) as invoice_total_discount,
    SUM(stocks.stock_out_discount) as total_discount,
    SUM(stocks.stock_out_total_amount) as total_amount
')
            ->leftJoin('customers', 'stocks.customer_id', '=', 'customers.ac_id')
            ->leftJoin('customer_types as ct', 'customers.customer_type', '=', 'ct.id')
            ->leftJoin('finance_accounts as fa', function ($join) {
                $join->on('stocks.customer_id', '=', 'fa.id')
                     ->where('fa.account_group_code', '100020001');
            })
            ->leftJoin('finance_accounts as sa', function ($join) {
                $join->on('stocks.supplier_id', '=', 'sa.id')
                     ->where('sa.account_group_code', '400010001');
            })
            ->where('stocks.invoice_no', 'LIKE', "%$inv%")
            ->whereNotIn('stocks.invoice_type', ['CLIENTDELEVERY', 'CLIENTRECEIVED']);

        if ($startDate && $endDate) {
            $start = \Carbon\Carbon::parse($startDate)->startOfDay();
            $end   = \Carbon\Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('stocks.stock_date', [$start, $end]);
        }

        if ($customerType != 'all') {
            if ($customerType == 'supplier') {
                $query->whereNotNull('stocks.supplier_id');
            } else {
                $query->whereHas('customer', function ($q) use ($customerType) {
                    $q->where('customer_type', $customerType)
                      ->where('status', 1);
                });
            }
        }

        if ($customerId != 'all' && !empty($customerId)) {
            if ($customerType == 'supplier') {
                $query->where('stocks.supplier_id', $customerId);
            } else {
                $query->where('stocks.customer_id', $customerId);
            }
        }

        $query->groupBy(
            'stocks.invoice_no',
            'stocks.customer_id',
            'stocks.supplier_id',
            'fa.account_name',
            'sa.account_name',
            'customers.customer_type',
            'ct.type_name'
        );

        return $query;
    };

    if ($pdf == 'list') {

        $start   = (int) $request->input('start', 0);
        $length  = (int) $request->input('length', 25);
        $draw    = (int) $request->input('draw', 1);
        $search  = $request->input('search.value') ?? $request->input('search')['value'] ?? null;

        // ---- recordsTotal ----
        $countQuery = $buildBaseQuery();
        $recordsTotal = DB::table(DB::raw("({$countQuery->toSql()}) as sub"))
            ->mergeBindings($countQuery->getQuery())
            ->count();

        // ---- keyword search (invoice_no বা account_name-এর উপর) ----
        $dataQuery = $buildBaseQuery();
      if (!empty($search)) {
    $dataQuery->having(function ($q) use ($search) {
        $q->havingRaw('stocks.invoice_no like ?', ["%$search%"])
          ->orHavingRaw('search_account_name like ?', ["%$search%"])
          ->orHavingRaw('search_customer_type_name like ?', ["%$search%"]);
    });
}
        $recordsFiltered = DB::table(DB::raw("({$dataQuery->toSql()}) as sub"))
            ->mergeBindings($dataQuery->getQuery())
            ->count();

        $salesInvoices = $dataQuery
            ->orderBy('stocks.invoice_no', 'ASC')
            ->skip($start)
            ->take($length)
            ->get();

        $invoiceNos = $salesInvoices->pluck('invoice_no')->unique()->values();

        $paymentMap = DB::table('finance_transactions')
            ->whereIn('invoice_no', $invoiceNos)
            ->where('status', 0)
            ->where('balance_type', 'Cr')
            ->whereNotNull('payment_type')
            ->where(function ($q) {
                $q->where('voucher_no', 'like', '01SV%')
                  ->orWhere('voucher_no', 'like', '01CR%');
            })
            ->groupBy('invoice_no')
            ->selectRaw('invoice_no, SUM(amount) as total')
            ->pluck('total', 'invoice_no');

        $salesInvoices->transform(function ($item) use ($paymentMap) {
            $item->paid_amount = $paymentMap[$item->invoice_no] ?? 0;
            return $item;
        });

        // ---- footer totals ----
        $totalsQuery = $buildBaseQuery();
       if (!empty($search)) {
    $totalsQuery->having(function ($q) use ($search) {
        $q->havingRaw('stocks.invoice_no like ?', ["%$search%"])
          ->orHavingRaw('search_account_name like ?', ["%$search%"])
          ->orHavingRaw('search_customer_type_name like ?', ["%$search%"]);
    });
}

        $allFilteredInvoiceNos = DB::table(DB::raw("({$totalsQuery->toSql()}) as sub"))
            ->mergeBindings($totalsQuery->getQuery())
            ->pluck('invoice_no');

        $allPaymentMap = DB::table('finance_transactions')
            ->whereIn('invoice_no', $allFilteredInvoiceNos)
            ->where('status', 0)
            ->where('balance_type', 'Cr')
            ->whereNotNull('payment_type')
            ->where(function ($q) {
                $q->where('voucher_no', 'like', '01SV%')
                  ->orWhere('voucher_no', 'like', '01CR%');
            })
            ->sum('amount');

        $totalsRow = DB::table(DB::raw("({$totalsQuery->toSql()}) as sub"))
            ->mergeBindings($totalsQuery->getQuery())
            ->selectRaw('
                SUM(total_amount) as total_amount,
                SUM(invoice_total_discount) as total_discount
            ')
            ->first();

        $totalAmount   = (float) ($totalsRow->total_amount ?? 0);
        $totalDiscount = (float) ($totalsRow->total_discount ?? 0);
        $totalNet      = $totalAmount - $totalDiscount;
        $totalPaid     = (float) $allPaymentMap;
        $totalDue      = $totalNet - $totalPaid;

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $salesInvoices,
            'footer_totals'   => [
                'total_amount'   => round($totalAmount, 2),
                'total_discount' => round($totalDiscount, 2),
                'total_net'      => round($totalNet, 2),
                'total_paid'     => round($totalPaid, 2),
                'total_due'      => round($totalDue, 2),
            ],
        ]);
    }
    // ---- PDF/Print: এখানে pagination দরকার নেই, সব ডেটা লাগবে ----
    $query = $buildBaseQuery()->orderBy('stocks.invoice_no', 'ASC');
    $salesInvoices = $query->get();

    $invoiceNos = $salesInvoices->pluck('invoice_no')->unique()->values();
    $paymentMap = DB::table('finance_transactions')
        ->whereIn('invoice_no', $invoiceNos)
        ->where('status', 0)
        ->where('balance_type', 'Cr')
        ->whereNotNull('payment_type')
        ->where(function ($q) {
            $q->where('voucher_no', 'like', '01SV%')
              ->orWhere('voucher_no', 'like', '01CR%');
        })
        ->groupBy('invoice_no')
        ->selectRaw('invoice_no, SUM(amount) as total')
        ->pluck('total', 'invoice_no');

    $salesInvoices->transform(function ($item) use ($paymentMap) {
        $item->paid_amount = $paymentMap[$item->invoice_no] ?? 0;
        return $item;
    });

    $companySetting = CompanySetting::where('status', 1)->latest()->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
        'start_date'       => $startDate,
        'end_date'         => $endDate,
    ];

    $pdfFile = PDF::loadView('pages.pdf.sales_date_invoice_wise_report_pdf', [
        'dateWiseSalesSearch' => $salesInvoices,
        'data' => $data
    ]);

    $pdfFile->setPaper('A4', 'portrait');

    if ($pdf == 'print') {
        return response($pdfFile->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="report.pdf"');
    }

    return $pdfFile->stream(Carbon::now() . '-sales_date_invoice_wise_report_pdf.pdf');
}
public function salesInvoiceDateSearch1(Request $request, $startDate, $endDate, $pdf, $customerType = 'all', $customerId = 'all', $status = 'all')
{
    $inv = 'INV';

    $buildBaseQuery = function () use ($inv, $startDate, $endDate, $customerType, $customerId, $status) {
    $query = Stock::query()
        ->selectRaw('
            stocks.invoice_no,
            stocks.customer_id,
            stocks.supplier_id,
            stocks.status,
            ct.type_name as customer_type_name,
            COALESCE(fa.account_name, sa.account_name) as account_name,
            COALESCE(fa.account_name, sa.account_name) as search_account_name,
            COALESCE(ct.type_name, "Supplier") as search_customer_type_name,
            MIN(stocks.stock_date) as stock_date,
            MAX(stocks.inv_discount) as invoice_total_discount,
            SUM(stocks.stock_out_discount) as total_discount,
            SUM(stocks.stock_out_total_amount) as total_amount
        ')
        ->leftJoin('customers', 'stocks.customer_id', '=', 'customers.ac_id')
        ->leftJoin('customer_types as ct', 'customers.customer_type', '=', 'ct.id')
        ->leftJoin('finance_accounts as fa', function ($join) {
            $join->on('stocks.customer_id', '=', 'fa.id')
                 ->where('fa.account_group_code', '100020001');
        })
        ->leftJoin('finance_accounts as sa', function ($join) {
            $join->on('stocks.supplier_id', '=', 'sa.id')
                 ->where('sa.account_group_code', '400010001');
        })
        ->where('stocks.invoice_no', 'LIKE', "%$inv%")
        ->whereIn('stocks.invoice_type', ['CLIENTDELEVERY', 'CLIENTRECEIVED']);

    if ($status != 'all') {
        $query->where('stocks.status', $status);
    }

    if ($startDate && $endDate) {
        $query->whereBetween('stocks.stock_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);
    }

    if (!empty($customerType) && $customerType != 'all') {
    if ($customerType == 'supplier') {
        $query->whereNotNull('stocks.supplier_id');
    } else {
        $query->where('customers.customer_type', $customerType)
              ->where('customers.status', 1);
    }
}

    if ($customerId != 'all') {
        if ($customerType == 'supplier') {
            $query->where('stocks.supplier_id', $customerId);
        } else {
            $query->where('stocks.customer_id', $customerId);
        }
    }

    $query->groupBy(
        'stocks.invoice_no',
        'stocks.customer_id',
        'stocks.supplier_id',
        'stocks.status',
        'fa.account_name',
        'sa.account_name',
        'ct.type_name'
    );

    return $query;
};

    // ---- PDF/Print: সব ডেটা লাগবে, pagination দরকার নেই ----
    if ($pdf == 'pdfurl' || $pdf == 'print') {
        $salesInvoices = $buildBaseQuery()->orderBy('stocks.stock_date', 'ASC')->get();
        $salesInvoices = $this->attachPaidAndBalance($salesInvoices);

        $companySetting = CompanySetting::where('status', 1)->latest()->first();

        $data = [
            'company_name'     => $companySetting->company_name,
            'company_address'  => $companySetting->company_address,
            'company_logo_one' => $companySetting->company_logo_one,
            'company_mobile'   => $companySetting->company_mobile,
            'start_date'       => $startDate,
            'end_date'         => $endDate,
        ];

        $pdfFile = PDF::loadView('pages.pdf.sales_date_invoice_wise_report_pdf', [
            'dateWiseSalesSearch' => $salesInvoices,
            'data' => $data
        ]);
        $pdfFile->setPaper('A4', 'portrait');

        if ($pdf == 'print') {
            return response($pdfFile->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="report.pdf"');
        }
        return $pdfFile->stream(Carbon::now() . '-sales_date_invoice_wise_report_pdf.pdf');
    }

    // ---- List: server-side pagination ----
    $start  = (int) $request->input('start', 0);
    $length = (int) $request->input('length', 25);
    $draw   = (int) $request->input('draw', 1);
    $search = $request->input('search.value') ?? $request->input('search')['value'] ?? null;

    $countQuery = $buildBaseQuery();
    $recordsTotal = DB::table(DB::raw("({$countQuery->toSql()}) as sub"))
        ->mergeBindings($countQuery->getQuery())
        ->count();

    $dataQuery = $buildBaseQuery();
    $dataQuery = $buildBaseQuery();
if (!empty($search)) {
    $dataQuery->having(function ($q) use ($search) {
        $q->havingRaw('stocks.invoice_no like ?', ["%$search%"])
          ->orHavingRaw('search_account_name like ?', ["%$search%"])
          ->orHavingRaw('search_customer_type_name like ?', ["%$search%"])   // ← নতুন
          ->orHavingRaw('total_amount like ?', ["%$search%"])
          ->orHavingRaw('invoice_total_discount like ?', ["%$search%"])
          ->orHavingRaw("DATE_FORMAT(stock_date, '%d-%m-%Y') like ?", ["%$search%"])
          ->orHavingRaw("DATE_FORMAT(stock_date, '%m/%d/%Y') like ?", ["%$search%"])
          ->orHavingRaw("
              CASE 
                  WHEN stocks.status = 11 THEN 'Pending'
                  WHEN stocks.status = 1  THEN 'Approved'
                  ELSE 'Unknown'
              END like ?
          ", ["%$search%"]);
    });
}

    $recordsFiltered = DB::table(DB::raw("({$dataQuery->toSql()}) as sub"))
        ->mergeBindings($dataQuery->getQuery())
        ->count();

    $salesInvoices = $dataQuery
        ->orderBy('stocks.stock_date', 'ASC')
        ->skip($start)
        ->take($length)
        ->get();

    $salesInvoices = $this->attachPaidAndBalance($salesInvoices);

    return response()->json([
        'draw'            => $draw,
        'recordsTotal'    => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data'            => $salesInvoices,
    ]);
}


/**
 * ✅ N+1 ফিক্স: paid_amount + previous/after balance সব একবারে batch করে বসানো হচ্ছে
 */
// private function attachPaidAndBalance($salesInvoices)
// {
//     if ($salesInvoices->isEmpty()) {
//         return $salesInvoices;
//     }

//     $invoiceNos = $salesInvoices->pluck('invoice_no')->unique()->values();
//     $customerIds = $salesInvoices->pluck('customer_id')->filter()->unique()->values();

//     // ---- ১. paid_amount ব্যাচে ----
//     $paymentMap = DB::table('finance_transactions')
//         ->whereIn('invoice_no', $invoiceNos)
//         ->where('status', 0)
//         ->where('balance_type', 'Cr')
//         ->whereNotNull('payment_type')
//         ->groupBy('invoice_no')
//         ->selectRaw('invoice_no, SUM(amount) as total')
//         ->pluck('total', 'invoice_no');

//     // ---- ২. প্রতি কাস্টমারের মোট balance (সব সময়ের সব লেনদেন) ----
//     $totalBalanceMap = DB::table('finance_transactions')
//         ->whereIn('acid', $customerIds)
//         ->groupBy('acid')
//         ->selectRaw("
//             acid,
//             COALESCE(SUM(CASE WHEN balance_type='Dr' THEN amount ELSE 0 END),0)
//             - COALESCE(SUM(CASE WHEN balance_type='Cr' THEN amount ELSE 0 END),0)
//             as balance
//         ")
//         ->pluck('balance', 'acid');

//     // ---- ৩. প্রতি (acid + invoice_no) কম্বিনেশনের নিজস্ব balance ----
//     $ownBalanceRows = DB::table('finance_transactions')
//         ->whereIn('acid', $customerIds)
//         ->whereIn('invoice_no', $invoiceNos)
//         ->groupBy('acid', 'invoice_no')
//         ->selectRaw("
//             acid,
//             invoice_no,
//             COALESCE(SUM(CASE WHEN balance_type='Dr' THEN amount ELSE 0 END),0)
//             - COALESCE(SUM(CASE WHEN balance_type='Cr' THEN amount ELSE 0 END),0)
//             as balance
//         ")
//         ->get();

//     $ownBalanceMap = [];
//     foreach ($ownBalanceRows as $row) {
//         $ownBalanceMap[$row->acid . '|' . $row->invoice_no] = $row->balance;
//     }

//     // ---- ৪. এখন PHP-তে শুধু lookup + বিয়োগ, কোনো নতুন query নেই ----
//     $salesInvoices->transform(function ($item) use ($paymentMap, $totalBalanceMap, $ownBalanceMap) {
//         $payment = $paymentMap[$item->invoice_no] ?? 0;
//         $item->paid_amount = $payment;

//         $customerId = $item->customer_id;
//         $totalBalance = $totalBalanceMap[$customerId] ?? 0;
//         $ownBalance   = $ownBalanceMap[$customerId . '|' . $item->invoice_no] ?? 0;

//         $previousBalance = $totalBalance - $ownBalance;

//         $invoiceAmount = ($item->total_amount ?? 0) - ($item->invoice_total_discount ?? 0);
//         $afterInvoiceBalance = $previousBalance + $invoiceAmount;
//         $afterPaidBalance = $afterInvoiceBalance - $payment;

//         $item->previous_balance = $previousBalance;
//         $item->after_invoice_balance = $afterInvoiceBalance;
//         $item->after_paid_balance = $afterPaidBalance;

//         return $item;
//     });

//     return $salesInvoices;
// }


private function attachPaidAndBalance($salesInvoices)
{
    if ($salesInvoices->isEmpty()) {
        return $salesInvoices;
    }

    $invoiceNos  = $salesInvoices->pluck('invoice_no')->unique()->values();
    $customerIds = $salesInvoices->pluck('customer_id')->filter()->unique()->values();

    // ---- ১. paid_amount ব্যাচে (অপরিবর্তিত) ----
    $paymentMap = DB::table('finance_transactions')
        ->whereIn('invoice_no', $invoiceNos)
        ->where('status', 0)
        ->where('balance_type', 'Cr')
        ->whereNotNull('payment_type')
        ->groupBy('invoice_no')
        ->selectRaw('invoice_no, SUM(amount) as total')
        ->pluck('total', 'invoice_no');

    // ---- ২. প্রতি কাস্টমারের সব transaction, voucher_date+id অনুযায়ী sorted ----
    $allTxns = DB::table('finance_transactions')
        ->whereIn('acid', $customerIds)
        ->where('status', 0)   // ✅ ফিক্স
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get(['acid', 'invoice_no', 'voucher_date', 'id', 'amount', 'balance_type']);

    // ---- ৩. প্রতি acid-এর জন্য cumulative balance ট্র্যাক করে,
    //         প্রতিটা invoice_no প্রথমবার দেখা মাত্র তার "আগের" cumulative balance রেকর্ড করা ----
    $runningBalance = [];      // acid => running balance
    $previousBalanceMap = [];  // "acid|invoice_no" => balance ঠিক ওই invoice শুরুর আগে

    foreach ($allTxns as $t) {
        $acid = $t->acid;
        $key  = $acid . '|' . $t->invoice_no;

        // এই invoice_no এই acid-তে প্রথমবার দেখা গেলে, এখনকার cumulative balance-ই তার "previous balance"
        if ($t->invoice_no && !isset($previousBalanceMap[$key])) {
            $previousBalanceMap[$key] = $runningBalance[$acid] ?? 0;
        }

        $amount = (float) $t->amount;
        $runningBalance[$acid] = ($runningBalance[$acid] ?? 0)
            + ($t->balance_type === 'Dr' ? $amount : -$amount);
    }

    // ---- ৪. lookup + assign ----
    $salesInvoices->transform(function ($item) use ($paymentMap, $previousBalanceMap) {
        $payment = $paymentMap[$item->invoice_no] ?? 0;
        $item->paid_amount = $payment;

        $key = $item->customer_id . '|' . $item->invoice_no;
        $previousBalance = $previousBalanceMap[$key] ?? 0;

        $invoiceAmount = ($item->total_amount ?? 0) - ($item->invoice_total_discount ?? 0);
        $afterInvoiceBalance = $previousBalance + $invoiceAmount;
        $afterPaidBalance = $afterInvoiceBalance - $payment;

        $item->previous_balance = $previousBalance;
        $item->after_invoice_balance = $afterInvoiceBalance;
        $item->after_paid_balance = $afterPaidBalance;

        return $item;
    });

    return $salesInvoices;
}

   public function salesInvoiceEdit($invoiceNo)
    {
       
  
        $invoiceInfo = Stock::where('invoice_no', $invoiceNo)->first();
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
            $partyType = null;
    $partyId = null;
    $selectedCustomerType = null;
// dd($invoiceInfo->supplier_id);
    if ($invoiceInfo->supplier_id) {
        $partyType = 'supplier';
        $partyId = $invoiceInfo->supplier_id;
        $selectedCustomerType = 'supplier';
    } else {
        $partyType = 'customer';
        $partyId = $invoiceInfo->customer_id;

        if ($invoiceInfo->customer && $invoiceInfo->customer->customer_type) {
            $selectedCustomerType = $invoiceInfo->customer->customer_type;
        }
    }

        
        $customerTypes = CustomerType::where('status', 1)
        ->pluck('type_name', 'id')
        ->all();

        $stocks = Stock::with(['product', 'unit', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $invDiscount = $stocks->first()->inv_discount ?? 0;
       $commitmentDate = optional($stocks->first())->commitment_date
    ? date('Y-m-d', strtotime($stocks->first()->commitment_date))
    : '';
      $acid = $stocks[0]->customer_id ?? $stocks[0]->supplier_id;

$customerFinance = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $acid)
    ->select('voucher_no', 'delivery_challan_no', 'voucher_date')
    ->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $acid)   // ✅ ফিক্স
    ->where('invoice_type', 'PAYMENT')
    ->where('balance_type', 'Cr')
    ->select('amount', 'to_acc_name')
    ->first();
        $payback = FinanceTransaction::where('invoice_no', $invoiceNo)->where('invoice_type', 'PAYBACK')->where('balance_type', 'Cr')->select('amount', 'to_acc_name')->first();
    //    dd($payback);
        $Paymentid = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('invoice_type', 'PAYMENT')
    ->where('balance_type', 'Dr')
    ->value('acid') ?? '';
        return view('pages.product.stock.sales_invoice_edit', compact('payback','Paymentid','commitmentDate','invDiscount','selectedCustomerType','invoiceInfo','warehouses', 'invoiceNo', 'products', 'units', 'customerAccounts', 'toAccounts', 'customerTypes', 'stocks', 'customerPayment', 'customerFinance'));
    }
 public function salesInvoiceUpdate(Request $request, $invoiceNo)
{
        // dd($request);
    $validator = Validator::make($request->all(), [
        'voucher_date' => 'required',
        'customer_id' => 'required',
        'givenAmount' => 'required',
        'table_product_id' => 'required|array|min:1',
        'table_product_quantity' => 'required|array|min:1',
        'table_product_price' => 'required|array|min:1',
        'table_product_discount' => 'required|array|min:1',
        'table_product_cart_amount' => 'required|array|min:1',
        'table_warehouse_id' => 'required|array|min:1',
        'table_entry_type' => 'required|array|min:1',
        'payToCustomerAmount' => 'nullable|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    DB::beginTransaction();

    try {

        // ---------------- BASIC INFO ----------------
    $salesNumber = $invoiceNo;
    $voucherNo = $request->voucher_no;
    $deliveryChallanNumber = $request->delivery_challan_no;

    $salesDate = $request->voucher_date;
    $salesDate = Carbon::parse($salesDate)->setTimeFrom(Carbon::now());
    $commitmentDate = $request->commitment_date;
    $givenAmount = (float) $request->givenAmount;

    $payToCustomerAmount = (float) $request->input('payToCustomerAmount', 0);
    $remarks = $request->remarks;
    $done_by = Auth::user()->name;

    // ✅ NEW: supplier না customer সেটা নির্ণয় করা
    $customerType = $request->input('customer_type');
    $isSupplier = ($customerType === 'supplier');

    $customerId = (int) $request->customer_id;
    $customerName = FinanceAccount::where('account_status', 1)
        ->where('id', $customerId)
        ->value('account_name');

        $payAccountId = $request->receive_account;
        //   dd($payAccountId);
        $payAccName = $payAccountId
            ? FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name')
            : null;

        $payAccGroupName = $payAccountId
            ? FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
                ->where('finance_accounts.account_status', 1)
                ->where('finance_accounts.id', $payAccountId)
                ->value('finance_groups.group_name')
            : null;

        $payment_type = $payAccGroupName;
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        // ---------------- ARRAYS ----------------
        $productIds = $request->table_product_id;
        $qtys = $request->table_product_quantity;
        $prices = $request->table_product_price;
        $discounts = $request->table_product_discount;
        $amounts = $request->table_product_cart_amount;
        $whIds = $request->table_warehouse_id;
        $types = $request->table_entry_type;
        $purchasePrices = $request->table_purchase_price;

        // dd($purchasePrices);
        
        $stockIds = $request->table_stock_id ?? [];   // ✅ existing row id (ফ্রন্টএন্ড আপডেট করলে কাজ করবে)
        $invDiscount = (float) $request->invDiscount;

        $saleTotal = 0;
        $returnTotal = 0;

        $salesProductData = [];
        $returnProductData = [];

        // ============================================================
        // ✅ STOCK SYNC — DELETE+INSERT নয়, UPDATE-OR-CREATE
        // ============================================================
        $existingStockIds = Stock::where('invoice_no', $salesNumber)
            ->lockForUpdate()
            ->pluck('id')
            ->toArray();

        $touchedStockIds = [];

        // ---------------- LOOP ----------------
        foreach ($productIds as $key => $productId) {

            $entryType = $types[$key] ?? 'sale';

            $qty = (float) $qtys[$key];
            $price = (float) $prices[$key];
            $discount = (float) $discounts[$key];
            $total = (float) $amounts[$key];
            $warehouse = (int) $whIds[$key];
            $purchase_price = (float) ($purchasePrices[$key] ?? 0);

            if ($qty <= 0) continue;

            $product = Product::find($productId);
            $productName = $product ? $product->product_name : 'Unknown Product';

            $stockId = $stockIds[$key] ?? null;

            if ($stockId && in_array($stockId, $existingStockIds)) {
                // ✅ আগে থেকে থাকা row -> UPDATE (id/created_at অক্ষত থাকবে)
                $stock = Stock::find($stockId);
            } else {
                // ✅ নতুন row -> CREATE
                $stock = new Stock();
            }

            $stock->warehouse_id = $warehouse;
            $stock->stock_date = $salesDate;
            $stock->commitment_date = $commitmentDate;
            $stock->delivery_challan_no = $deliveryChallanNumber;
            $stock->invoice_no = $salesNumber;
            $stock->product_id = $productId;
            $stock->purchase_price = $purchase_price;
            $stock->inv_discount = $invDiscount;
            $stock->status = 1;
            $stock->remarks = $remarks;
            $stock->done_by = $done_by;
            if ($isSupplier) {
                $stock->supplier_id = $customerId;
                $stock->customer_id = null;
            } else {
                $stock->customer_id = $customerId;
                $stock->supplier_id = null;
            }

            if ($entryType === 'return') {

                $stock->stock_type = 'In';
                $stock->invoice_type = 'RETURN';

                $stock->stock_in_quantity = $qty;
                $stock->stock_in_unit_price = $price;
                $stock->stock_in_discount = $discount;
                $stock->stock_in_total_amount = $total;

                $stock->stock_out_quantity = 0;

                $returnTotal += $total;
                $returnProductData[] = "Return: $productName, Qty:$qty X $price = $total";

            } else {

                $stock->stock_type = 'Out';
                $stock->invoice_type = 'SALE';

                $stock->stock_out_quantity = $qty;
                $stock->stock_out_unit_price = $price;
                $stock->stock_out_discount = $discount;
                $stock->stock_out_total_amount = $total;

                $stock->stock_in_quantity = 0;

                $saleTotal += $total;
                $salesProductData[] = "Sale: $productName, Qty:$qty X $price = $total";
            }

            $stock->save();
            $touchedStockIds[] = $stock->id;

            if (!$isSupplier) {
                CustomerProductPrice::updateOrCreate(
                    [
                        'customer_id' => $customerId,
                        'product_id'  => $productId,
                    ],
                    [
                        'price' => $price,
                    ]
                );
            }
        }

        // ✅ ফর্ম থেকে বাদ পড়া row গুলো (user ডিলিট করে দিয়েছে) শুধু সেগুলোই delete
        $deleteStockIds = array_diff($existingStockIds, $touchedStockIds);
        if (!empty($deleteStockIds)) {
            Stock::whereIn('id', $deleteStockIds)->delete();
        }

        // ---------------- NET ----------------
        $netTotalAmount = round(($saleTotal - $invDiscount) - $returnTotal, 2);

        $maxPayable = ($netTotalAmount < 0) ? abs($netTotalAmount) : 0;

        if ($payToCustomerAmount > $maxPayable) {
            throw new \Exception("Payback বেশি হয়ে গেছে");
        }

        // ---------------- NARRATION ----------------
        $salesNarration = "Invoice:$salesNumber\n"
            . implode("\n", $salesProductData)
            . "\n" . implode("\n", $returnProductData);

        // ============================================================
        // ✅ FINANCE TRANSACTION SYNC HELPER
        // (invoice_type + balance_type দিয়ে unique row খুঁজে
        //  থাকলে UPDATE, না থাকলে CREATE)
        // ============================================================
        $upsertTxn = function (string $invoiceType, string $balanceType, array $data) use ($salesNumber) {
            $txn = FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', $invoiceType)
                ->where('balance_type', $balanceType)
                ->first();

            if (!$txn) {
                $txn = new FinanceTransaction();
                $txn->invoice_no   = $salesNumber;
                $txn->invoice_type = $invoiceType;
                $txn->balance_type = $balanceType;
            }

            $txn->fill($data);
            $txn->save();

            return $txn;
        };

        // ---------------- SALE ENTRY ----------------
        if ($saleTotal > 0) {

            // Sales Dr (Customer)
            $upsertTxn('SALE', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            // Sales Cr
            $upsertTxn('SALE', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $saleTotal - $invDiscount,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

        } else {
            // sale total 0 হয়ে গেলে পুরনো SALE entry থাকার দরকার নেই
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'SALE')
                ->delete();
        }

        // ---------------- RETURN ENTRY ----------------
        if ($returnTotal > 0) {

            // Customer Cr (we owe customer / reduce receivable)
            $upsertTxn('RETURN', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'], // or SalesReturn account name
                'type' => 'SV',
                'amount' => $returnTotal,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            // Sales (or Sales Return) Dr
            $upsertTxn('RETURN', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'payment_type' => 'sales return',
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'], // better: SalesReturnAccountID
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $returnTotal,
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'RETURN')
                ->delete();
        }

        // ---------------- PAYMENT ----------------
        if ($givenAmount > 0 && $payAccountId) {

            // Customer Cr
            $formatAmount = formatCurrency($givenAmount);
            $narrationParts = [];
            if ($payAccGroupName == 'Bank Account') {
                if ($cheque_type == 'Cheque') {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK";
                } else {
                    $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK";
                }
            } else if ($payAccGroupName == 'Mobile Bank') {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK";
            } else {
                $narrationParts[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK";
            }
            if ($remarks) $narrationParts[] = "Remarks:$remarks";

            $payNarration = implode("\n", $narrationParts);

            $upsertTxn('PAYMENT', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $payAccName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $upsertTxn('PAYMENT', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $payAccountId,
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $givenAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

        } else {
            // amount 0 বা account না থাকলে পুরনো PAYMENT entry মুছুন
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'PAYMENT')
                ->delete();
        }

        // ---------------- PAYBACK ----------------
        if ($payToCustomerAmount > 0 && $payAccountId) {

            $formatAmount = formatCurrency($payToCustomerAmount);

            $payBackNarration = "Invoice:$salesNumber, $payAccName Paid To Customer: $customerName, Amount:$formatAmount TK";
            if ($remarks) $payBackNarration .= "\nRemarks:$remarks";

            $upsertTxn('PAYBACK', 'Dr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $payAccName,
                'type' => 'SV',
                'amount' => $payToCustomerAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payBackNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $upsertTxn('PAYBACK', 'Cr', [
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $payAccountId,
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $payToCustomerAmount,
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payBackNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

        } else {
            FinanceTransaction::where('invoice_no', $salesNumber)
                ->where('invoice_type', 'PAYBACK')
                ->delete();
        }

        DB::commit();

    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => $e->getMessage()]);
    }

    return back()->with('message', 'Invoice Updated Successfully');
}


    public function salesInvoiceDetails(Request $request, $invoiceNo)
    {
    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoiceNo)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No stock data found for this invoice.']);
    }

    $saleStocks   = $stocks->where('invoice_type', 'SALE')->values();
    $returnStocks = $stocks->where('invoice_type', 'RETURN')->values();

    // ================= Service detail (optional) =================
    $product_service_detail_id = $stocks[0]->product_service_detail_id;
    $productServiceDetail = null;

    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ================= Determine account id =================
    $acid = $stocks[0]->customer_id ?? $stocks[0]->supplier_id;  // prefer customer, fallback supplier

    // ================= Invoice totals =================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // ================= Find INVOICE FIRST TXN (customer or supplier row) =================
    $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $acid)
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    // fallback: earliest row for invoice_no (any acid)
    if (!$invoiceFirstTxn) {
        $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->orderBy('voucher_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    $invoiceDate     = $invoiceFirstTxn->voucher_date ?? ($stocks[0]->stock_date ?? Carbon::now()->format('Y-m-d'));
    $invoiceCreated  = $invoiceFirstTxn->created_at ?? null;
    $invoiceFirstId  = $invoiceFirstTxn->id ?? null;

    // ================= Previous balance (customer or supplier) =================
    $prevQuery = FinanceTransaction::where('acid', $acid);

    if ($invoiceFirstId && $invoiceCreated) {
        $prevQuery->where(function ($q) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
            $q->whereDate('voucher_date', '<', $invoiceDate)
              ->orWhere(function ($q2) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
                  $q2->whereDate('voucher_date', '=', $invoiceDate)
                     ->where(function ($q3) use ($invoiceCreated, $invoiceFirstId) {
                         $q3->where('created_at', '<', $invoiceCreated)
                            ->orWhere(function ($q4) use ($invoiceCreated, $invoiceFirstId) {
                                $q4->where('created_at', '=', $invoiceCreated)
                                   ->where('id', '<', $invoiceFirstId);
                            });
                     });
              });
        });
    } else {
        $prevQuery->whereDate('voucher_date', '<=', $invoiceDate);
        if ($invoiceFirstId) $prevQuery->where('id', '<', $invoiceFirstId);
    }

    $prevTxns = $prevQuery
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->get(['amount', 'balance_type']);

    $previousBalance = 0.0;
    foreach ($prevTxns as $t) {
        $amt = (float) ($t->amount ?? 0);
        $previousBalance += ($t->balance_type === 'Dr') ? $amt : -$amt;
    }

    // ================= PAYMENT/PAYBACK =================
    $receivedAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYMENT')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $paidToCustomerAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYBACK')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $netReceived = (float) ($receivedAmount - $paidToCustomerAmount);

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->whereIn('invoice_type', ['PAYMENT','PAYBACK'])
        ->where('acid', $acid)
        ->orderBy('id', 'desc')
        ->value('narration');

    // ================= After balances =================
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount);

    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);
// ================= Invoice wise payment history =================
$invoicePayments = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $acid)
    ->where('status', 0)
    ->where('balance_type', 'Cr')
    ->whereIn('invoice_type', ['PAYMENT', 'PAYBACK'])
    ->orderBy('voucher_date', 'asc')
    ->orderBy('id', 'asc')
    ->get([
        'voucher_date',
        'invoice_type',
        'balance_type',
        'amount',
        'narration'
    ]);
// dd($receivedAmount);
    return view('pages.product.stock.sales_report_invoice_details', compact(
        'stocks',
        'saleStocks',
        'returnStocks',
        'productServiceDetail',
        'invoiceDiscount',
        'salesTotal',
        'returnTotal',
        'netTotal',
        'receivedAmount',
        'paidToCustomerAmount',
        'netReceived',
        'paymentNarration',
        'previousBalance',
        'afterInvoiceBalance',
        'afterPaidBalance',
        'previousBalanceText',
        'afterInvoiceBalanceText',
        'afterPaidBalanceText',
        'invoicePayments'
    ));
}
    public function salesInvoiceDetails1(Request $request, $invoiceNo)
    {
    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoiceNo)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No stock data found for this invoice.']);
    }

    $saleStocks   = $stocks->where('invoice_type', 'CLIENTDELEVERY')->values();
    $returnStocks = $stocks->where('invoice_type', 'CLIENTRECEIVED')->values();

    // ================= Service detail (optional) =================
    $product_service_detail_id = $stocks[0]->product_service_detail_id;
    $productServiceDetail = null;

    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ================= Determine account id =================
    $acid = $stocks[0]->customer_id ?? $stocks[0]->supplier_id;  // prefer customer, fallback supplier

    // ================= Invoice totals =================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // ================= Find INVOICE FIRST TXN (customer or supplier row) =================
    $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $acid)
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    // fallback: earliest row for invoice_no (any acid)
    if (!$invoiceFirstTxn) {
        $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->orderBy('voucher_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    $invoiceDate     = $invoiceFirstTxn->voucher_date ?? ($stocks[0]->stock_date ?? Carbon::now()->format('Y-m-d'));
    $invoiceCreated  = $invoiceFirstTxn->created_at ?? null;
    $invoiceFirstId  = $invoiceFirstTxn->id ?? null;

    // ================= Previous balance (customer or supplier) =================
    $prevQuery = FinanceTransaction::where('acid', $acid);

    if ($invoiceFirstId && $invoiceCreated) {
        $prevQuery->where(function ($q) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
            $q->whereDate('voucher_date', '<', $invoiceDate)
              ->orWhere(function ($q2) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
                  $q2->whereDate('voucher_date', '=', $invoiceDate)
                     ->where(function ($q3) use ($invoiceCreated, $invoiceFirstId) {
                         $q3->where('created_at', '<', $invoiceCreated)
                            ->orWhere(function ($q4) use ($invoiceCreated, $invoiceFirstId) {
                                $q4->where('created_at', '=', $invoiceCreated)
                                   ->where('id', '<', $invoiceFirstId);
                            });
                     });
              });
        });
    } else {
        $prevQuery->whereDate('voucher_date', '<=', $invoiceDate);
        if ($invoiceFirstId) $prevQuery->where('id', '<', $invoiceFirstId);
    }

    $prevTxns = $prevQuery
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->get(['amount', 'balance_type']);

    $previousBalance = 0.0;
    foreach ($prevTxns as $t) {
        $amt = (float) ($t->amount ?? 0);
        $previousBalance += ($t->balance_type === 'Dr') ? $amt : -$amt;
    }

    // ================= PAYMENT/PAYBACK =================
    $receivedAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYMENT')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $paidToCustomerAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYBACK')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $netReceived = (float) ($receivedAmount - $paidToCustomerAmount);

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->whereIn('invoice_type', ['PAYMENT','PAYBACK'])
        ->where('acid', $acid)
        ->orderBy('id', 'desc')
        ->value('narration');

    // ================= After balances =================
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount);

    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);
// ================= Invoice wise payment history =================
$invoicePayments = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $acid)
    ->where('status', 0)
    ->where('balance_type', 'Cr')
    ->whereIn('invoice_type', ['PAYMENT', 'PAYBACK'])
    ->orderBy('voucher_date', 'asc')
    ->orderBy('id', 'asc')
    ->get([
        'voucher_date',
        'invoice_type',
        'balance_type',
        'amount',
        'narration'
    ]);
// dd($receivedAmount);
    return view('pages.product.stock.sales_report_invoice_details', compact(
        'stocks',
        'saleStocks',
        'returnStocks',
        'productServiceDetail',
        'invoiceDiscount',
        'salesTotal',
        'returnTotal',
        'netTotal',
        'receivedAmount',
        'paidToCustomerAmount',
        'netReceived',
        'paymentNarration',
        'previousBalance',
        'afterInvoiceBalance',
        'afterPaidBalance',
        'previousBalanceText',
        'afterInvoiceBalanceText',
        'afterPaidBalanceText',
        'invoicePayments'
    ));
}
    public function replaceInvoiceDetails1(Request $request, $invoiceNo)
    {
    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoiceNo)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No stock data found for this invoice.']);
    }

    $saleStocks   = $stocks->where('invoice_type', 'CLIENTDELEVERY')->values();
    $returnStocks = $stocks->where('invoice_type', 'CLIENTRECEIVED')->values();

    // ================= Service detail (optional) =================
    $product_service_detail_id = $stocks[0]->product_service_detail_id;
    $productServiceDetail = null;

    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ================= Determine account id =================
    $acid = $stocks[0]->customer_id ?? $stocks[0]->supplier_id;  // prefer customer, fallback supplier

    // ================= Invoice totals =================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // ================= Find INVOICE FIRST TXN (customer or supplier row) =================
    $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $acid)
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    // fallback: earliest row for invoice_no (any acid)
    if (!$invoiceFirstTxn) {
        $invoiceFirstTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->orderBy('voucher_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();
    }

    $invoiceDate     = $invoiceFirstTxn->voucher_date ?? ($stocks[0]->stock_date ?? Carbon::now()->format('Y-m-d'));
    $invoiceCreated  = $invoiceFirstTxn->created_at ?? null;
    $invoiceFirstId  = $invoiceFirstTxn->id ?? null;

    // ================= Previous balance (customer or supplier) =================
    $prevQuery = FinanceTransaction::where('acid', $acid);

    if ($invoiceFirstId && $invoiceCreated) {
        $prevQuery->where(function ($q) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
            $q->whereDate('voucher_date', '<', $invoiceDate)
              ->orWhere(function ($q2) use ($invoiceDate, $invoiceCreated, $invoiceFirstId) {
                  $q2->whereDate('voucher_date', '=', $invoiceDate)
                     ->where(function ($q3) use ($invoiceCreated, $invoiceFirstId) {
                         $q3->where('created_at', '<', $invoiceCreated)
                            ->orWhere(function ($q4) use ($invoiceCreated, $invoiceFirstId) {
                                $q4->where('created_at', '=', $invoiceCreated)
                                   ->where('id', '<', $invoiceFirstId);
                            });
                     });
              });
        });
    } else {
        $prevQuery->whereDate('voucher_date', '<=', $invoiceDate);
        if ($invoiceFirstId) $prevQuery->where('id', '<', $invoiceFirstId);
    }

    $prevTxns = $prevQuery
        ->orderBy('voucher_date', 'asc')
        ->orderBy('created_at', 'asc')
        ->orderBy('id', 'asc')
        ->get(['amount', 'balance_type']);

    $previousBalance = 0.0;
    foreach ($prevTxns as $t) {
        $amt = (float) ($t->amount ?? 0);
        $previousBalance += ($t->balance_type === 'Dr') ? $amt : -$amt;
    }

    // ================= PAYMENT/PAYBACK =================
    $receivedAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYMENT')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $paidToCustomerAmount = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->where('invoice_type', 'PAYBACK')
        ->where('balance_type', 'Cr')
        ->where('acid', $acid)
        ->sum('amount');

    $netReceived = (float) ($receivedAmount - $paidToCustomerAmount);

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('status', 0)
        ->whereIn('invoice_type', ['PAYMENT','PAYBACK'])
        ->where('acid', $acid)
        ->orderBy('id', 'desc')
        ->value('narration');
$transprot = $stocks[0]->other_cost ?? null;
    // ================= After balances =================
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal + $transprot);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $receivedAmount + $paidToCustomerAmount);

    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);
// ================= Invoice wise payment history =================
$invoicePayments = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $acid)
    ->where('status', 0)
    ->where('balance_type', 'Cr')
    ->whereIn('invoice_type', ['PAYMENT', 'PAYBACK'])
    ->orderBy('voucher_date', 'asc')
    ->orderBy('id', 'asc')
    ->get([
        'voucher_date',
        'invoice_type',
        'balance_type',
        'amount',
        'narration'
    ]);
// dd($receivedAmount);
    return view('pages.product.stock.replace_report_invoice_details', compact(
        'stocks',
        'saleStocks',
        'returnStocks',
        'productServiceDetail',
        'invoiceDiscount',
        'salesTotal',
        'returnTotal',
        'netTotal',
        'receivedAmount',
        'paidToCustomerAmount',
        'netReceived',
        'paymentNarration',
        'previousBalance',
        'afterInvoiceBalance',
        'afterPaidBalance',
        'previousBalanceText',
        'afterInvoiceBalanceText',
        'afterPaidBalanceText',
        'invoicePayments'
    ));
}


    


public function salesInvoiceDetailsPdf(Request $request, $invoices)
{
    $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
        'company_phone'   => $companySetting->company_phone,
    ];

    $stocks = Stock::with(['product.unit', 'customer_finance_account', 'supplier_finance_account'])
        ->where('invoice_no', $invoices)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No data found for this invoice.']);
    }

    // ✅ Invoice type split
    $saleStocks   = $stocks->where('invoice_type', 'SALE')->values();
    $returnStocks = $stocks->where('invoice_type', 'RETURN')->values();

    $product_service_detail_id = $stocks[0]->product_service_detail_id;

    $productServiceDetail = null;
    if ($product_service_detail_id) {
        $productServiceDetail = ProductServiceDetail::select(
                'product_service_details.id as product_service_detail_id',
                'product_service_details.service_number',
                'product_services.id as product_services_id',
                'product_services.product_id',
                'product_services.service_location',
                'products.product_name'
            )
            ->join('product_services', 'product_service_details.product_service_id', '=', 'product_services.id')
            ->join('products', 'product_services.product_id', '=', 'products.id')
            ->where('product_service_details.id', $product_service_detail_id)
            ->first();
    }

    // ✅ Determine account (customer or supplier)
    $account = $stocks[0]->customer_finance_account ?? $stocks[0]->supplier_finance_account ?? null;
    $acid = $account->id ?? null;

    // ✅✅ customer_type আগে বের করে নেওয়া হচ্ছে (previous balance লজিকের আগে দরকার)
    $customerTypeId = null;
    if ($account) {
        $customer = \App\Models\Customer::where('ac_id', $account->id)->first();
        $customerTypeId = $customer->customer_type ?? null;
    }

    // =========================
    // Invoice totals
    // =========================
    $salesTotal  = (float) $saleStocks->sum(fn($s) => (float)($s->stock_out_total_amount ?? 0));
    $returnTotal = (float) $returnStocks->sum(fn($r) => (float)($r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0));
    $invoiceDiscount = (float) ($stocks->max('inv_discount') ?? 0);
    $netTotal = (float) ($salesTotal - $returnTotal - $invoiceDiscount);

    // =========================
    // Paid (invoice_type = PAYMENT)
    // =========================
    $paidAmount = (float) FinanceTransaction::where('invoice_no', $invoices)
        ->where('status', 0)
    ->where('balance_type', 'Dr')
    ->whereNotNull('payment_type')
     ->whereIn('type', ['SV', 'CR'])
    ->sum('amount');

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('invoice_type', 'PAYMENT')
        ->value('narration');

    // =========================
    // Find invoice voucher row
    // =========================
    $invoiceTxn = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('voucher_no', 'like', '%SV%')
        ->orderBy('voucher_date', 'asc')
        ->orderBy('voucher_no', 'asc')
        ->orderBy('id', 'asc')
        ->first();

    $paymenttype = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where(function ($query) {
            $query->where('voucher_no', 'like', '%SV%')
                  ->orWhere('voucher_no', 'like', '01CR%');
        })
        ->whereNotNull('payment_type')
        ->first();

    $invoiceDate      = $invoiceTxn->voucher_date ?? Carbon::parse($stocks[0]->stock_date)->format('Y-m-d');
    $invoiceVoucherNo = $invoiceTxn->voucher_no ?? null;
    $invoiceTxnId     = $invoiceTxn->id ?? null;

    // =========================
    // Previous balance (correct & clean)
    // =========================
    // ✅✅ customer_type = 3 হলে previous balance হিসাব হবে না, প্রতিটা invoice আলাদাভাবে ম্যানেজ হবে
    $previousBalance = 0.0;

    if ($customerTypeId != 3 && $invoiceTxn) {

        $prevTxns = FinanceTransaction::where('acid', $acid)
        ->where('status', 0)
            ->where(function ($q) use ($invoiceTxn) {

                $q->whereDate('voucher_date', '<', $invoiceTxn->voucher_date)

                  ->orWhere(function ($q2) use ($invoiceTxn) {
                      $q2->whereDate('voucher_date', '=', $invoiceTxn->voucher_date)
                         ->where('id', '<', $invoiceTxn->id);
                  });

            })
            ->orderBy('voucher_date', 'asc')
            ->orderBy('id', 'asc')
            ->get(['amount', 'balance_type']);

        foreach ($prevTxns as $t) {

            $amount = (float) $t->amount;

            if ($t->balance_type === 'Dr') {
                $previousBalance += $amount;
            }

            if ($t->balance_type === 'Cr') {
                $previousBalance -= $amount;
            }
        }
    }

    // After Invoice / After Paid
    $afterInvoiceBalance = (float) ($previousBalance + $netTotal);
    $afterPaidBalance    = (float) ($afterInvoiceBalance - $paidAmount);

    // Helper: show Dr/Cr
    $balanceText = function ($bal) {
        $bal = (float) $bal;
        if ($bal > 0) return number_format($bal, 2) . ' Dr';
        if ($bal < 0) return number_format(abs($bal), 2) . ' Cr';
        return '0.00';
    };

    $previousBalanceText     = $balanceText($previousBalance);
    $afterInvoiceBalanceText = $balanceText($afterInvoiceBalance);
    $afterPaidBalanceText    = $balanceText($afterPaidBalance);

    // =========================
    // Ledger list
    // =========================
    $start_date  = $request->start_date ?? $invoiceDate;
    $end_date    = $request->end_date ?? $invoiceDate;
    $start_date2 = '0001-01-01';
    $end_date2   = Carbon::parse($start_date);

    $general_ledger = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", [
        $acid, $start_date, $end_date, $start_date2, $end_date2
    ]);

    $running_balance = 0;
    $ledger_with_balance = [];
    foreach ($general_ledger as $entry) {
        $amount = (float) $entry->amount;
        if ($entry->balance_type === 'Dr') $running_balance += $amount;
        if ($entry->balance_type === 'Cr') $running_balance -= $amount;
        $entry->running_balance = $running_balance;
        $ledger_with_balance[] = $entry;
    }

    $customerPayment = $paidAmount;
    $invoicePayments = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type','Cr')
        ->whereNull('delivery_challan_no')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'voucher_date',
            'invoice_type',
            'balance_type',
            'payment_type',
            'amount',
            'narration'
        ]);

    $invoicePaymentsnaration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $acid)
        ->where('status', 0)
        ->where('balance_type','Cr')
        ->where(function ($q) {
            $q->whereNull('payment_type')
              ->orWhere('payment_type', '!=', 'sales return');
        })
        ->orderBy('voucher_date', 'asc')
        ->orderBy('id', 'asc')
        ->get([
            'to_acc_name',
            'amount',
            'remarks'
        ]);

    // ✅ (আগেই উপরে বের করা হয়েছে, তাই এখানে আর দ্বিতীয়বার লাগবে না)

    $customerTypeName = \DB::table('customers')
        ->join('customer_types', 'customers.customer_type', '=', 'customer_types.id')
        ->where('customers.ac_id', $account->id)
        ->value('customer_types.type_name');

    // ✅ Render Blade view to HTML
    $html = view('pages.pdf.sales_report_invoice_wise_pdf', [
        'ledger_with_balance'         => $ledger_with_balance,
        'productServiceDetail'        => $productServiceDetail,
        'stocks'                      => $stocks,
        'saleStocks'                  => $saleStocks,
        'returnStocks'                => $returnStocks,
        'invoices'                    => $invoices,
        'customerPayment'             => $customerPayment,
        'paymentNarration'            => $paymentNarration,
        'data'                        => $data,
        'account'                     => $account,
        'salesTotal'                  => $salesTotal,
        'returnTotal'                 => $returnTotal,
        'customerTypeId'              => $customerTypeId,
        'netTotal'                    => $netTotal,
        'paidAmount'                  => $paidAmount,
        'previousBalance'             => $previousBalance,
        'afterInvoiceBalance'         => $afterInvoiceBalance,
        'afterPaidBalance'            => $afterPaidBalance,
        'previousBalanceText'         => $previousBalanceText,
        'afterInvoiceBalanceText'     => $afterInvoiceBalanceText,
        'afterPaidBalanceText'        => $afterPaidBalanceText,
        'invoiceDiscount'             => $invoiceDiscount,
        'invoicePayments'             => $invoicePayments,
        'invoicePaymentsnaration'     => $invoicePaymentsnaration,
        'paymenttype'                 => $paymenttype,
        'customerTypeName'            => $customerTypeName,
    ])->render();

    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'fontDir' => array_merge($fontDirs, [ public_path('fonts') ]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],
        'default_font' => 'kalpurush',
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-sales_report.pdf';

    return response($mpdf->Output($filename, 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="'.$filename.'"');
}



    // Sales Customer Report ----------------------------------------------
    public function salesReportCustomerWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
      $acNames = FinanceAccount::where('account_status', 1)
    ->whereIn('account_group_code', ['100020001', '400010001'])
    ->orderBy('id', 'desc')
    ->get(['id', 'account_name', 'account_address']);

        return view('pages.product.stock.sales_report_customer_wise', compact('acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportCustomerWiseSearch($startDate, $endDate, $acNameID, $pdf)
{
$query = "
    SELECT 
        ft.invoice_no as invoice_no,
        ft.voucher_no as voucher_no,
        ft.voucher_date as voucher_date,
        ft.transaction_date as transaction_date,
        fa.account_name as account_name,
        fa.account_mobile as account_mobile,
        fa.account_address as account_address,
        ft.narration as narration,
        ft.type as type,
        ft.balance_type as balance_type,
        ft.amount as amount
    FROM finance_transactions as ft
    INNER JOIN finance_accounts as fa 
        ON ft.acid = fa.id
       AND fa.account_group_code IN ('100020001','400010001')
    WHERE ft.type = 'SV'
      AND ft.transaction_date BETWEEN '$startDate' AND '$endDate'
      AND (fa.id = $acNameID OR $acNameID = 0)
      AND ft.invoice_type NOT IN ('CLIENTDELEVERY','CLIENTRECEIVED')
    ORDER BY ft.transaction_date
";

    $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
        ->select(
            'invoice_no',
            'voucher_no',
            'voucher_date',
            'transaction_date',
            'account_name',
            'account_mobile',
            'account_address',
            'narration',
            'type',
            'balance_type',
            'amount'
        )
        ->get();

    if ($pdf == "list") {
        return response()->json($dateWiseSalesSearch);
    }

    if ($pdf == "pdfurl") {
        $companySetting = CompanySetting::where('status', 1)->latest()->first();

        $data = [
            'company_name'    => $companySetting->company_name,
            'company_address' => $companySetting->company_address,
            'company_logo_one'=> $companySetting->company_logo_one,
            'company_mobile'  => $companySetting->company_mobile,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
        ];

        $pdf = PDF::loadView(
            'pages.pdf.sales_report_customer_wise_pdf',
            ['dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data]
        );

        return $pdf->setPaper('A4', 'portrait')
                   ->stream(Carbon::now() . '-recentstat.pdf');
    }
}


    // Sales Customer Report ----------------------------------------------
    public function salesReportItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $acNames = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->orderBy('id', 'desc')->pluck('account_name', 'id')->all();
        return view('pages.product.stock.sales_report_item_wise', compact('products', 'acNames', 'startDate', 'endDate'));
    }

    // customer wise sales search
    public function salesReportItemWiseSearch($startDate, $endDate, $products, $acNameID, $pdf)
    {
        $query = "
            SELECT 
            ft.invoice_no as invoice_no,
            ft.voucher_no as voucher_no,
            ft.voucher_date as voucher_date,
            ft.transaction_date as transaction_date,
            fa.account_name as account_name,
            fa.account_mobile as account_mobile,
            fa.account_address as account_address,
            ft.narration as narration,
            ft.type as type,
            ft.balance_type as balance_type,
            ft.amount as amount
            FROM `finance_transactions` as ft 
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='100020001'
            WHERE ft.type='SV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWiseSalesSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWiseSalesSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.sales_report_customer_wise_pdf', array('dateWiseSalesSearch' => $dateWiseSalesSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }


    // Sales Item Wise Profit Report ----------------------------------------------
    public function salesProfitItemWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_item_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    public function salesProfitItemWiseSearch($startDate, $endDate, $productID, $pdf)
    {
        $SalesProfitItemWise = DB::connection()->select("CALL sp_SalesProfitItemWise(?, ?, ?)", array($startDate, $endDate, $productID));

        if ($pdf === "list") {
            return response()->json($SalesProfitItemWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_item_wise_pdf', ['salesProfitItemWise' => $SalesProfitItemWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }

    // Sales Invoice Wise Profit Report ----------------------------------------------
    public function salesProfitInvoiceWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $products = Product::where('is_saleable', 1)->where('status', 1)->pluck('product_name', 'id')->all();
        $invoices = Stock::where('invoice_no', 'like', 'INV%')->pluck('invoice_no');
        // dd($invoices);
        return view('pages.product.stock.sales_profit_invoice_wise', compact('products', 'invoices', 'startDate', 'endDate'));
    }
    public function salesProfitInvoiceWiseSearch($startDate, $endDate, $pdf)
    {
        $SalesProfitInvoiceWise = DB::connection()->select("CALL sp_SalesProfitInvoiceWise(?, ?)", array($startDate, $endDate));

        if ($pdf === "list") {
            return response()->json($SalesProfitInvoiceWise);
        } elseif ($pdf === "pdfurl") {
            $data = [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.sales_profit_invoice_wise_pdf', ['SalesProfitInvoiceWise' => $SalesProfitInvoiceWise, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }
    public function salesProfitInvoiceWiseDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customer_ids = $stocks->pluck('customer_id')->unique();
        $acid = $customer_ids->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('amount')->first();
        $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Cr')->pluck('narration')->first();

        return view('pages.product.stock.sales_profit_invoice_wise_details', compact('stocks', 'customerPayment', 'paymentNarration'));
    }


public function salesDetailsReport(Request $request)
{
    $customer_id = $request->customer_id;
    $supplier_id = $request->supplier_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $category_id = $request->category_id;
    $sub_category_id = $request->sub_category_id;
    $brand_id = $request->brand_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
        ->join('products as p', 'p.id', '=', 's.product_id')

        ->leftJoin(DB::raw('
            (
                SELECT product_id,
                ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) ap
        '), 'ap.product_id', '=', 's.product_id')

        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount, ft1.payment_type
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) ft
        '), 'ft.invoice_no', '=', 's.invoice_no')

        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->whereNotIn('s.invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
        ->where('s.stock_out_quantity', '>', 0);

    // ================= EXISTING LOGIC =================

    if ($customer_id) {
        if ($customer_type_id == 'supplier') {
            $query->where('s.supplier_id', $customer_id);
        } else {
            $query->where('s.customer_id', $customer_id);
        }
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        if ($customer_type_id == 'supplier') {
            $query->whereNotNull('s.supplier_id');
        } else {
            $query->where('c.customer_type', $customer_type_id);
        }
    }

    if ($from_date && $to_date) {
    $query->whereDate('s.stock_date', '>=', $from_date)
          ->whereDate('s.stock_date', '<=', $to_date);
}

    // ================= ✅ NEW FILTERS =================

    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }

    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }

    if ($brand_id) {
        $query->where('p.brand_id', $brand_id);
    }

    // ================= SUPPLIER FIX LOGIC =================

    if ($supplier_id) {
        $productIds = DB::table('stocks')
            ->where('supplier_id', $supplier_id)
            ->where('stock_in_quantity', '>', 0)
            ->pluck('product_id')
            ->toArray();

        $query->whereIn('s.product_id', $productIds);
    }

    // ================= RESULT =================

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
            'p.product_name',
            's.stock_out_quantity as quantity',
            'ft.payment_type',
            's.purchase_price',
            's.stock_out_unit_price as unit_price',
            DB::raw('ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

    // ================= FILTER DATA =================

    $customers = DB::table('customers')->select('ac_id', 'customer_name','customer_address')->get();
    $products = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();

    $categories = DB::table('product_categories')->select('id', 'category_name')->get();
    $subCategories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
    $brands = DB::table('product_brands')->select('id', 'brand_name')->get();

    $suppliers = DB::table('suppliers')
        ->select('ac_id', 'supplier_name','supplier_address')
        ->where('status', 1)
        ->get();

    return view(
        'pages.product.stock.sales_details',
        compact(
            'sales',
            'products',
            'customers',
            'customer_id',
            'suppliers',
            'from_date',
            'to_date',
            'customer_types',
            'categories',
            'subCategories',
            'brands'
        )
    );
}
public function salesReturnDetailsReport(Request $request)
{
    $customer_id = $request->customer_id;
    $supplier_id = $request->supplier_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $category_id = $request->category_id;
    $sub_category_id = $request->sub_category_id;
    $brand_id = $request->brand_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
        ->join('products as p', 'p.id', '=', 's.product_id')

        ->leftJoin(DB::raw('
            (
                SELECT product_id,
                ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) ap
        '), 'ap.product_id', '=', 's.product_id')

        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount, ft1.payment_type
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) ft
        '), 'ft.invoice_no', '=', 's.invoice_no')

        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.invoice_type', 'RETURN')
        ->where('s.stock_type', 'In')
        ->where('s.stock_in_quantity', '>', 0);

    // ================= EXISTING LOGIC =================

    if ($customer_id) {
        if ($customer_type_id == 'supplier') {
            $query->where('s.supplier_id', $customer_id);
        } else {
            $query->where('s.customer_id', $customer_id);
        }
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        if ($customer_type_id == 'supplier') {
            $query->whereNotNull('s.supplier_id');
        } else {
            $query->where('c.customer_type', $customer_type_id);
        }
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    // ================= ✅ NEW FILTERS =================

    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }

    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }

    if ($brand_id) {
        $query->where('p.brand_id', $brand_id);
    }

    // ================= SUPPLIER FIX LOGIC =================

    if ($supplier_id) {
        $productIds = DB::table('stocks')
            ->where('supplier_id', $supplier_id)
            ->where('stock_in_quantity', '>', 0)
            ->pluck('product_id')
            ->toArray();

        $query->whereIn('s.product_id', $productIds);
    }

    // ================= RESULT =================

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
            'p.product_name',
            's.stock_in_quantity as quantity',
            'ft.payment_type',
            's.purchase_price',
            's.stock_in_unit_price as unit_price',
            DB::raw('ROUND(s.stock_in_quantity * s.stock_in_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

    // ================= FILTER DATA =================

    $customers = DB::table('customers')->select('ac_id', 'customer_name','customer_address')->get();
    $products = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();

    $categories = DB::table('product_categories')->select('id', 'category_name')->get();
    $subCategories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
    $brands = DB::table('product_brands')->select('id', 'brand_name')->get();

    $suppliers = DB::table('suppliers')
        ->select('ac_id', 'supplier_name','supplier_address')
        ->where('status', 1)
        ->get();

    return view(
        'pages.product.stock.sales_return_details',
        compact(
            'sales',
            'products',
            'customers',
            'customer_id',
            'suppliers',
            'from_date',
            'to_date',
            'customer_types',
            'categories',
            'subCategories',
            'brands'
        )
    );
}
public function replaceDetailsReport(Request $request)
{
    
    $customer_id = $request->customer_id;
    $supplier_id = $request->supplier_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $category_id = $request->category_id;
    $sub_category_id = $request->sub_category_id;
    $brand_id = $request->brand_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
         ->whereIn('s.invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
        ->leftJoin(DB::raw('
            (
                SELECT product_id,
                ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) ap
        '), 'ap.product_id', '=', 's.product_id')

        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) ft
        '), 'ft.invoice_no', '=', 's.invoice_no')

        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where(function ($q) {
    $q->where('s.stock_out_quantity', '>', 0)
      ->orWhere('s.stock_in_quantity', '>', 0);
});

    // ================= EXISTING LOGIC =================

    if ($customer_id) {
        if ($customer_type_id == 'supplier') {
            $query->where('s.supplier_id', $customer_id);
        } else {
            $query->where('s.customer_id', $customer_id);
        }
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        if ($customer_type_id == 'supplier') {
            $query->whereNotNull('s.supplier_id');
        } else {
            $query->where('c.customer_type', $customer_type_id);
        }
    }
// ================= REPLACE TYPE FILTER =================
// ================= REPLACE TYPE FILTER =================
$replace_type = $request->replace_type;

if (!empty($replace_type)) {
    $query->where('s.invoice_type', $replace_type);
} else {
    $query->whereIn('s.invoice_type', [
        'CLIENTRECEIVED',
        'CLIENTDELEVERY'
    ]);
}
    if ($from_date && $to_date) {
    $query->whereDate('s.stock_date', '>=', $from_date)
          ->whereDate('s.stock_date', '<=', $to_date);
}

    // ================= ✅ NEW FILTERS =================

    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }

    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }

    if ($brand_id) {
        $query->where('p.brand_id', $brand_id);
    }

    // ================= SUPPLIER FIX LOGIC =================

    if ($supplier_id) {
        $productIds = DB::table('stocks')
            ->where('supplier_id', $supplier_id)
            ->where('stock_in_quantity', '>', 0)
            ->pluck('product_id')
            ->toArray();

        $query->whereIn('s.product_id', $productIds);
    }

    // ================= RESULT =================

$sales = $query->select(
    's.stock_date as date',
    's.invoice_no',
    DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
    'p.product_name',

    's.stock_out_quantity as quantity',
    's.stock_in_quantity as inquantity',

    's.invoice_type',
    's.stock_status',

    's.purchase_price',

    // 👉 SAFE UNIT PRICE (OUT or IN based)
    DB::raw('
        CASE 
            WHEN s.stock_out_unit_price > 0 THEN s.stock_out_unit_price
            ELSE s.stock_in_unit_price
        END as unit_price
    '),

    DB::raw('
        CASE 
            WHEN s.stock_out_quantity > 0 
                THEN ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2)
            WHEN s.stock_in_quantity > 0 
                THEN ROUND(s.stock_in_quantity * s.stock_in_unit_price, 2)
            ELSE 0
        END as total_amount
    '),

    DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),

    // 👉 PROPER PROFIT LOGIC
    DB::raw('
        CASE 
            WHEN s.stock_out_quantity > 0 THEN 
                ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2)
            ELSE 0
        END as profit
    ')
)
->orderBy('s.stock_date', 'DESC')
->get();

    // ================= FILTER DATA =================

    $customers = DB::table('customers')->select('ac_id', 'customer_name','customer_address')->get();
    $products = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();

    $categories = DB::table('product_categories')->select('id', 'category_name')->get();
    $subCategories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
    $brands = DB::table('product_brands')->select('id', 'brand_name')->get();

    $suppliers = DB::table('suppliers')
        ->select('ac_id', 'supplier_name','supplier_address')
        ->where('status', 1)
        ->get();

    return view(
        'pages.product.stock.replace_details_report',
        compact(
            'sales',
            'products',
            'customers',
            'customer_id',
            'suppliers',
            'from_date',
            'to_date',
            'customer_types',
            'categories',
            'subCategories',
            'brands'
        )
    );
}
public function replaceCustomerWiseDetailsReport(Request $request)
{
    $customer_id = $request->customer_id;
    $supplier_id = $request->supplier_id;
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
    $category_id = $request->category_id;
    $sub_category_id = $request->sub_category_id;
    $brand_id = $request->brand_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $size_ids = $request->size_id;
    $status = $request->status;

    $query = DB::table('stocks as s')
    ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
    ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
    ->join('products as p', 'p.id', '=', 's.product_id')
    ->leftJoin('product_sizes as ps', 'ps.id', '=', 'p.size_id')
    ->leftJoin('product_categories as cat', 'cat.id', '=', 'p.category_id')  // 👈 নতুন join
    ->whereIn('s.invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
        ->leftJoin(DB::raw('
            (
                SELECT product_id,
                ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) ap
        '), 'ap.product_id', '=', 's.product_id')
        ->leftJoin(DB::raw('
            (
                SELECT ft1.invoice_no, ft1.amount AS paid_amount
                FROM finance_transactions ft1
                INNER JOIN (
                    SELECT invoice_no, MAX(id) AS max_id
                    FROM finance_transactions
                    WHERE status = 0
                      AND payment_type IS NOT NULL
                    GROUP BY invoice_no
                ) latest ON ft1.invoice_no = latest.invoice_no AND ft1.id = latest.max_id
                WHERE ft1.payment_type IS NOT NULL
            ) ft
        '), 'ft.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where(function ($q) {
            $q->where('s.stock_out_quantity', '>', 0)
              ->orWhere('s.stock_in_quantity', '>', 0);
        });

    // ================= EXISTING LOGIC =================

    if ($customer_id) {
        if ($customer_type_id == 'supplier') {
            $query->where('s.supplier_id', $customer_id);
        } else {
            $query->where('s.customer_id', $customer_id);
        }
    }

    if (!is_array($size_ids)) {
        $size_ids = $size_ids ? [$size_ids] : [];
    }

    if (!empty($size_ids)) {
        $query->whereIn('p.size_id', $size_ids);
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        if ($customer_type_id == 'supplier') {
            $query->whereNotNull('s.supplier_id');
        } else {
            $query->where('c.customer_type', $customer_type_id);
        }
    }

    // ================= REPLACE TYPE FILTER =================
    $replace_type = $request->replace_type;

    if ($status !== null && $status !== '' && $status != 'all') {
        $query->where('s.status', $status);
    }

    if (!empty($replace_type)) {
        $query->where('s.invoice_type', $replace_type);
    } else {
        $query->whereIn('s.invoice_type', [
            'CLIENTRECEIVED',
            'CLIENTDELEVERY'
        ]);
    }

    // if ($from_date && $to_date) {
    //     $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    // }

    if ($from_date && $to_date) {
        $query->whereDate('s.stock_date', '>=', $from_date)
            ->whereDate('s.stock_date', '<=', $to_date);
    }
    // ================= NEW FILTERS =================

    if ($category_id) {
        $query->where('p.category_id', $category_id);
    }

    if ($sub_category_id) {
        $query->where('p.sub_category_id', $sub_category_id);
    }

    if ($brand_id) {
        $query->where('p.brand_id', $brand_id);
    }

    // ================= SUPPLIER FIX LOGIC =================

    if ($supplier_id) {
        $productIds = DB::table('stocks')
            ->where('supplier_id', $supplier_id)
            ->where('stock_in_quantity', '>', 0)
            ->pluck('product_id')
            ->toArray();

        $query->whereIn('s.product_id', $productIds);
    }

    // ================= ✅ SUMMARY QUERY CLONE (pagination এর আগে!) =================
    // এটা এখানেই clone করা হচ্ছে, কারণ paginate() পরে $query object-এ
    // সরাসরি limit/offset বসিয়ে দেয় (mutate করে)। এই clone টা "clean" থাকবে,
    // pagination এর প্রভাবে summary ভুল হবে না।
    $summaryQuery = clone $query;

    // ================= RESULT (paginated table) =================

    $sales = $query->select(
        's.stock_date as date',
        's.invoice_no',
        DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
        DB::raw('COALESCE(c.customer_address, sp.supplier_address) as party_address'),
        'p.product_name',
        'ps.size_name as size',
        's.stock_out_quantity as quantity',
        's.stock_in_quantity as inquantity',
        's.invoice_type',
        's.invoice_no',
        's.stock_status',
        's.purchase_price',

        // 👉 SAFE UNIT PRICE (OUT or IN based)
        DB::raw('
            CASE 
                WHEN s.stock_out_unit_price > 0 THEN s.stock_out_unit_price
                ELSE s.stock_in_unit_price
            END as unit_price
        '),

        DB::raw('
            CASE 
                WHEN s.stock_out_quantity > 0 
                    THEN ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2)
                WHEN s.stock_in_quantity > 0 
                    THEN ROUND(s.stock_in_quantity * s.stock_in_unit_price, 2)
                ELSE 0
            END as total_amount
        '),

        DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),

        // 👉 PROPER PROFIT LOGIC
        DB::raw('
            CASE 
                WHEN s.stock_out_quantity > 0 THEN 
                    ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2)
                ELSE 0
            END as profit
        ')
    )
    ->orderBy('s.stock_date', 'DESC')
    ->paginate(25)->appends(request()->query());

    // ================= SUMMARY CALCULATIONS =================

    $totalReceivedQty = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->sum('s.stock_in_quantity');

// 👉 Overall Total Delivery (all status)
// $totalDeliveryQty = (clone $summaryQuery)
//     ->where('s.invoice_type', 'CLIENTDELEVERY')
//     ->sum('s.stock_out_quantity');

// ✅ PENDING = status = 11 (CLIENTRECEIVED - CLIENTDELEVERY, jekhane status=11)
$pendingReceivedQty = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 11)
    ->where('s.replace_approve_status', 0)
    ->sum('s.stock_in_quantity');

$pendingDeliveryQty = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 11)
    ->where('s.replace_approve_status', 0)
    ->sum('s.stock_out_quantity');

// $totalPendingQty = $pendingReceivedQty + $pendingDeliveryQty;

// ✅ APPROVE BY VALUE ADJUSTMENT = status = 1 (CLIENTRECEIVED - CLIENTDELEVERY, jekhane status=1)
$approvedReceivedQty = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->sum('s.stock_in_quantity');

$approvedDeliveryQty = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->sum('s.stock_out_quantity');

$totalApprovedQty = $approvedReceivedQty - $approvedDeliveryQty;
$blanceQty = $totalReceivedQty - ($approvedDeliveryQty + $totalApprovedQty + $pendingDeliveryQty);
$pendingBalanceQty = $pendingReceivedQty - $pendingDeliveryQty;
   

    // ================= FILTER DATA =================

    $customers = DB::table('customers')->select('ac_id', 'customer_name', 'customer_address')->get();
    $products = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();

    $categories = DB::table('product_categories')->select('id', 'category_name')->get();
    $subCategories = DB::table('product_sub_categories')->select('id', 'sub_category_name')->get();
    $brands = DB::table('product_brands')->select('id', 'brand_name')->get();

    $suppliers = DB::table('suppliers')
        ->select('ac_id', 'supplier_name', 'supplier_address')
        ->where('status', 1)
        ->get();

    $sizes = DB::table('product_sizes')
        ->select('id', 'size_name')
        ->where('status', 1)
        ->get();

    // ================= SIZE WISE SUMMARY =================

    $sizeSummary = (clone $summaryQuery)
    ->select(
        'ps.id as size_id',
        'ps.size_name',
        'cat.id as category_id',
        'cat.category_name',
        DB::raw("
            SUM(CASE WHEN s.invoice_type = 'CLIENTRECEIVED' 
                THEN s.stock_in_quantity ELSE 0 END) as received_qty
        "),
        DB::raw("
            SUM(CASE WHEN s.invoice_type = 'CLIENTDELEVERY' 
                THEN s.stock_out_quantity ELSE 0 END) as delivery_qty
        ")
    )
    ->groupBy('ps.id', 'ps.size_name', 'cat.id', 'cat.category_name')  // 👈 size + category দুটো দিয়ে group
    ->get();

    // ✅ Size wise Approved Qty
   $approvedReceivedBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_in_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$approvedDeliveryBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_out_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$pendingReceivedBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 11)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_in_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$pendingDeliveryBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 11)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_out_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$sizeSummary = $sizeSummary->map(function ($row) use (
    $approvedReceivedBySize, $approvedDeliveryBySize,
    $pendingReceivedBySize, $pendingDeliveryBySize
) {
    $key = $row->size_id . '-' . ($row->category_id ?? 0);  // 👈 composite key মিলিয়ে বের করা

    $approvedRecv = $approvedReceivedBySize[$key] ?? 0;
    $approvedDlv  = $approvedDeliveryBySize[$key] ?? 0;
    $pendingRecv  = $pendingReceivedBySize[$key] ?? 0;
    $pendingDlv   = $pendingDeliveryBySize[$key] ?? 0;

    $row->approved_qty = $approvedRecv - $approvedDlv;
    $row->pending_qty  = $pendingRecv + $pendingDlv;
    $row->pendingDlv   = $pendingDlv;
    $row->pendingRecv  = $pendingRecv;
    $row->approvedDlv  = $approvedDlv;
    return $row;
});

    return view(
    'pages.product.stock.replace_details_customer_wise_report',
    compact(
        'sales',
        'products',
        'customers',
        'customer_id',
        'suppliers',
        'from_date',
        'to_date',
        'customer_types',
        'categories',
        'subCategories',
        'sizes',
        'brands',
        'totalReceivedQty',
        'pendingReceivedQty',
        'pendingDeliveryQty',
        'pendingBalanceQty',
        'approvedDeliveryQty',
        'totalApprovedQty',
        'blanceQty',
        'sizeSummary'
    )
);
}

public function replaceCustomerWiseDetailsPdf(Request $request)
{


    if ($request->status == 11) {
        $title = 'Party Wise Pending Replace Report';
    } elseif ($request->status == 1) {
        $title = 'Party Wise Approve Replace Report';
    } else {
        $title = 'Party Wise Replace Report';
    }
  $query = DB::table('stocks as s')
    ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
    ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
    ->join('products as p', 'p.id', '=', 's.product_id')
    ->leftJoin('product_sizes as ps', 'ps.id', '=', 'p.size_id')
    ->leftJoin('product_categories as cat', 'cat.id', '=', 'p.category_id')   // 👈 নতুন join
    ->whereIn('s.invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
    ->where('s.invoice_no', 'LIKE', 'INV%')
    ->where(function ($q) {
        $q->where('s.stock_out_quantity', '>', 0)
          ->orWhere('s.stock_in_quantity', '>', 0);
    });

    // 👉 ALL FILTER SAME (copy paste from your method)
    if ($request->customer_id) {
        if ($request->type_id == 'supplier') {
            $query->where('s.supplier_id', $request->customer_id);
        } else {
            $query->where('s.customer_id', $request->customer_id);
        }
    }

    $size_ids = $request->size_id;
    if (!is_array($size_ids)) {
        $size_ids = $size_ids ? [$size_ids] : [];
    }
    if (!empty($size_ids)) {
        $query->whereIn('p.size_id', $size_ids);
    }

    if ($request->product_id) {
        $query->where('p.id', $request->product_id);
    }

    if ($request->type_id) {
        if ($request->type_id == 'supplier') {
            $query->whereNotNull('s.supplier_id');
        } else {
            $query->where('c.customer_type', $request->type_id);
        }
    }

    if ($request->status !== null && $request->status !== '' && $request->status != 'all') {
        $query->where('s.status', $request->status);
    }

    if ($request->replace_type) {
        $query->where('s.invoice_type', $request->replace_type);
    }

    if ($request->from_date && $request->to_date) {
        $query->whereDate('s.stock_date', '>=', $request->from_date)
            ->whereDate('s.stock_date', '<=', $request->to_date);
    }

    // ✅ summaryQuery filters apply হওয়ার পরপরই clone করা হচ্ছে
    $summaryQuery = clone $query;

    // 👉 DATA
    $sales = $query->select(
        's.stock_date as date',
        's.invoice_no',
        DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
        'p.product_name',
        'ps.size_name as size',
        's.stock_out_quantity as quantity',
        's.stock_in_quantity as inquantity',
        's.invoice_type',
        DB::raw('
            CASE 
                WHEN s.stock_out_quantity > 0 
                    THEN s.stock_out_quantity * s.stock_out_unit_price
                WHEN s.stock_in_quantity > 0 
                    THEN s.stock_in_quantity * s.stock_in_unit_price
                ELSE 0
            END as total_amount
        ')
    )
    ->orderBy('s.stock_date', 'DESC')
    ->get();

    // ================= SUMMARY CALCULATIONS (same logic as report) =================

    // 👉 Overall Total Received (all status)
    $totalReceivedQty = (clone $summaryQuery)
        ->where('s.invoice_type', 'CLIENTRECEIVED')
        ->sum('s.stock_in_quantity');

    // ✅ PENDING = status = 11 AND replace_approve_status = 0
    $pendingReceivedQty = (clone $summaryQuery)
        ->where('s.invoice_type', 'CLIENTRECEIVED')
        ->where('s.status', 11)
        ->where('s.replace_approve_status', 0)
        ->sum('s.stock_in_quantity');

    $pendingDeliveryQty = (clone $summaryQuery)
        ->where('s.invoice_type', 'CLIENTDELEVERY')
        ->where('s.status', 11)
        ->where('s.replace_approve_status', 0)
        ->sum('s.stock_out_quantity');

    // ✅ APPROVE BY VALUE ADJUSTMENT = status = 1 AND replace_approve_status = 0
    $approvedReceivedQty = (clone $summaryQuery)
        ->where('s.invoice_type', 'CLIENTRECEIVED')
        ->where('s.status', 1)
        ->where('s.replace_approve_status', 0)
        ->sum('s.stock_in_quantity');

    $approvedDeliveryQty = (clone $summaryQuery)
        ->where('s.invoice_type', 'CLIENTDELEVERY')
        ->where('s.status', 1)
        ->where('s.replace_approve_status', 0)
        ->sum('s.stock_out_quantity');

    $totalApprovedQty = $approvedReceivedQty - $approvedDeliveryQty;

    // ✅ Balance = Received - (Approve Delivery + Approve by Value Adjustment + Pending Delivery)
    $blanceQty = $totalReceivedQty - ($approvedDeliveryQty + $totalApprovedQty + $pendingDeliveryQty);
    $pendingBalanceQty = $pendingReceivedQty - $pendingDeliveryQty;
// ================= SIZE WISE SUMMARY =================

    $sizeSummary = (clone $summaryQuery)
    ->select(
        'ps.id as size_id',
        'ps.size_name',
        'cat.id as category_id',
        'cat.category_name',
        DB::raw("
            SUM(CASE WHEN s.invoice_type = 'CLIENTRECEIVED' 
                THEN s.stock_in_quantity ELSE 0 END) as received_qty
        "),
        DB::raw("
            SUM(CASE WHEN s.invoice_type = 'CLIENTDELEVERY' 
                THEN s.stock_out_quantity ELSE 0 END) as delivery_qty
        ")
    )
    ->groupBy('ps.id', 'ps.size_name', 'cat.id', 'cat.category_name')   // 👈 size + category দুটো দিয়ে group
    ->get();

    $approvedReceivedBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_in_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$approvedDeliveryBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 1)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_out_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$pendingReceivedBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTRECEIVED')
    ->where('s.status', 11)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_in_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

$pendingDeliveryBySize = (clone $summaryQuery)
    ->where('s.invoice_type', 'CLIENTDELEVERY')
    ->where('s.status', 11)
    ->where('s.replace_approve_status', 0)
    ->select(
        DB::raw("CONCAT(ps.id, '-', COALESCE(p.category_id, 0)) as size_cat_key"),
        DB::raw('SUM(s.stock_out_quantity) as qty')
    )
    ->groupBy('ps.id', 'p.category_id')
    ->pluck('qty', 'size_cat_key');

    $sizeSummary = $sizeSummary->map(function ($row) use (
    $approvedReceivedBySize, $approvedDeliveryBySize,
    $pendingReceivedBySize, $pendingDeliveryBySize
) {
    $key = $row->size_id . '-' . ($row->category_id ?? 0);   // 👈 composite key

    $approvedRecv = $approvedReceivedBySize[$key] ?? 0;
    $approvedDlv  = $approvedDeliveryBySize[$key] ?? 0;
    $pendingRecv  = $pendingReceivedBySize[$key] ?? 0;
    $pendingDlv   = $pendingDeliveryBySize[$key] ?? 0;

    $row->approved_qty = $approvedRecv - $approvedDlv; // Approve by Value Adjustment
    $row->pendingDlv   = $pendingDlv;
    $row->pendingRecv  = $pendingRecv;
    $row->approvedDlv  = $approvedDlv;
    return $row;
});
$pdf = Pdf::loadView('pages.pdf.replace_details_customer_wise_report_pdf', compact(
        'sales',
         'title',
        'totalReceivedQty',
        'pendingReceivedQty',
        'pendingDeliveryQty',
        'pendingBalanceQty',
        'approvedReceivedQty',
        'approvedDeliveryQty',
        'totalApprovedQty',
        'blanceQty',
        'sizeSummary'
    ));

    return $pdf->stream('replace_report.pdf');
}
public function getPartyList(Request $request)
{
    if ($request->type_id == 'supplier') {

        $data = DB::table('suppliers')
            ->where('status', 1)
            ->select('ac_id as id', 'supplier_name as name','supplier_address as address')
            ->get();

    } else {

        $data = DB::table('customers')
            ->where('status', 1)
            ->when($request->type_id, function ($q) use ($request) {
                $q->where('customer_type', $request->type_id);
            })
            ->select('ac_id as id', 'customer_name as name','customer_address as address')
            ->get();
    }

    return response()->json($data);
}
// public function customerWiseSummaryReport(Request $request)
// {
//     // ✅ Load necessary data for filters
//     $warehouses = Warehouse::where('status', 1)->get();
//     $products = Product::where('is_saleable', 1)->where('status', 1)->get();
//     $units = ProductUnit::get();
//     $customers = Customer::where('status', 1)->get();

//     $customerAccounts = FinanceAccount::where('account_status', 1)
//         ->where('account_group_code', '100020001')
//         ->get();

//     $toAccounts = FinanceAccount::where('account_status', 1)
//         ->where('account_group_code', '100020002')
//         ->get();

//     $customerTypes = CustomerType::where('status', 1)
//         ->pluck('type_name', 'id')
//         ->all();

//     // ✅ Filters from request
//     $customer_id   = $request->customer_id;
//     $customer_type = $request->customer_type;
//     $from_date     = $request->from_date;
//     $to_date       = $request->to_date;

//     // ✅ Base query
//     $query = DB::table('stocks as s')
//         ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
//         ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
//         // Paid amount subquery
//         ->leftJoin(DB::raw('(
//             SELECT ft1.invoice_no, SUM(ft1.amount) as paid_amount,
//             MAX(ft1.payment_type) as payment_type
//             FROM finance_transactions ft1
//             WHERE ft1.status = 0 
//               AND ft1.payment_type IS NOT NULL
//               AND ft1.balance_type = "Cr"
//             GROUP BY ft1.invoice_no
//         ) ft'), 'ft.invoice_no', '=', 's.invoice_no')
//         // Invoice discount subquery (one per invoice)
//         ->leftJoin(DB::raw('(
//             SELECT invoice_no, MAX(inv_discount) as invoice_discount
//             FROM stocks
//             GROUP BY invoice_no
//         ) inv'), 'inv.invoice_no', '=', 's.invoice_no')
//         ->where('s.invoice_no', 'LIKE', 'INV%')
//         ->where('s.stock_out_quantity', '>', 0);

//     // ✅ Apply customer type filter
//     if ($customer_type) {
//         $query->where('c.customer_type', $customer_type);
//     }

//     // ✅ Apply customer filter
//     if ($customer_id) {
//         $query->where(function ($q) use ($customer_id) {
//             $q->where('s.customer_id', $customer_id)
//               ->orWhere('s.supplier_id', $customer_id);
//         });
//     }

//     // ✅ Apply date filter
//     if ($request->filled('from_date') && $request->filled('to_date')) {
//         $query->whereBetween('s.stock_date', [$from_date, $to_date]);
//     }

//     // ✅ Select report data
//     $report = $query->select(
//         DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
//         DB::raw('SUM(s.stock_out_quantity * s.stock_out_unit_price) as total_sale'),
//         DB::raw('SUM(COALESCE(ft.paid_amount, 0)) as total_paid'),
//         DB::raw('MAX(ft.payment_type) as payment_type'),
//         DB::raw('MAX(COALESCE(inv.invoice_discount, 0)) as total_invoice_discount'),
//         DB::raw('(SUM(s.stock_out_quantity * s.stock_out_unit_price) - SUM(COALESCE(ft.paid_amount, 0)) - MAX(COALESCE(inv.invoice_discount,0))) as total_due')
//     )
//     ->groupBy('party_name')
//     ->orderBy('party_name')
//     ->get();

//     // ✅ Return view with data
//     return view('pages.product.stock.customer_wise_summary', compact(
//         'report',
//         'customers',
//         'customer_id',
//         'customer_type',
//         'from_date',
//         'to_date',
//         'customerTypes',
//         'customerAccounts',
//         'toAccounts'
//     ));
// }




public function customerWiseSummaryReport(Request $request)
{
    $data = $this->buildCustomerWiseSummary($request);
 
    return view('pages.product.stock.customer_wise_summary', $data);
}
 
public function customerWiseSummaryReportPdf(Request $request)
{
    $data = $this->buildCustomerWiseSummary($request);
 
    // এই ভিউ-টা তোমার customer_wise_summary_pdf.blade.php হওয়া উচিত, sales_details_pdf না
    $html = view('pages.pdf.customer_wise_summary_pdf', $data)->render();
 
    // ✅ Kalpurush Font Setup
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];
 
    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];
 
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'L', // landscape, table-e column বেশি তাই portrait এ জায়গা কম পড়বে
 
        'fontDir' => array_merge($fontDirs, [
            public_path('fonts')
        ]),
 
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],
 
        'default_font' => 'kalpurush',
 
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
 
        'tempDir' => storage_path('app/mpdf'),
    ]);
 
    $mpdf->WriteHTML($html);
 
    $fileName = 'customer_wise_summary_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf';
 
    // 'I' = browser-e inline dekhabe (nоtun tab), 'D' = force download korle
    return $mpdf->Output($fileName, \Mpdf\Output\Destination::INLINE);
}
 
private function buildCustomerWiseSummary(Request $request): array
{
    $customerAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '100020001')
        ->get();

    $customerTypes = CustomerType::where('status', 1)
        ->pluck('type_name', 'id')
        ->all();

    $customer_id   = $request->customer_id;
    $customer_type = $request->customer_type;
    $from_date     = $request->filled('from_date') ? $request->from_date : now()->startOfMonth()->toDateString();
    $to_date       = $request->filled('to_date')   ? $request->to_date   : now()->toDateString();

    // 1) Invoice-wise stock summary (আগের মতোই ঠিক আছে)
    $invoices = DB::table('stocks')
        ->selectRaw("
            invoice_no,
            COALESCE(customer_id, supplier_id) AS party_id,
            SUM(CASE WHEN invoice_type = 'SALE'
                     THEN stock_out_quantity * stock_out_unit_price ELSE 0 END)   AS sale_amount,
            SUM(CASE WHEN invoice_type = 'RETURN'
                     THEN stock_in_quantity * stock_in_unit_price ELSE 0 END)     AS return_amount,
            SUM(CASE WHEN invoice_type = 'CLIENTDELEVERY'
                     THEN stock_out_quantity * stock_out_unit_price ELSE 0 END)   AS replace_out_amount,
            SUM(CASE WHEN invoice_type = 'CLIENTRECEIVED'
                     THEN stock_in_quantity * stock_in_unit_price ELSE 0 END)     AS replace_in_amount,
            MAX(COALESCE(inv_discount, 0))                                        AS discount
        ")
        ->where('status', 1)
        ->where('invoice_no', 'LIKE', 'INV%')
        ->whereIn('invoice_type', ['SALE', 'RETURN', 'CLIENTDELEVERY', 'CLIENTRECEIVED'])
        ->whereBetween('stock_date', [$from_date . ' 00:00:00', $to_date . ' 23:59:59'])
        ->when($customer_id, fn ($q) => $q->whereRaw('COALESCE(customer_id, supplier_id) = ?', [$customer_id]))
        ->groupByRaw('invoice_no, COALESCE(customer_id, supplier_id)');

    // 1b) Invoice-level theke party-level e aggregate kora — eta na korle
    //     nicher step e cash/bank payment multiple invoice row er sathe join
    //     hoye double/triple count hoye jabe
    $partyInvoices = DB::query()
        ->fromSub($invoices, 'i')
        ->selectRaw("
            party_id,
            SUM(sale_amount)                            AS total_sale,
            SUM(discount)                                AS total_discount,
            SUM(return_amount)                           AS total_return,
            SUM(replace_in_amount - replace_out_amount)  AS total_replace
        ")
        ->groupBy('party_id');

    // 2) Cash / Bank payment — invoice_no diye na, party account (acid) diye
    //    group kora hocche, karon CR entry gulote invoice_no thake na
    // $payments = DB::table('finance_transactions')
    // ->selectRaw("
    //     acid AS party_id,
    //     SUM(CASE WHEN COALESCE(payment_type, '') LIKE 'Cash%'     THEN amount ELSE 0 END) AS cash_paid,
    //     SUM(CASE WHEN COALESCE(payment_type, '') NOT LIKE 'Cash%' THEN amount ELSE 0 END) AS bank_paid
    // ")
    // ->where('status', 0)
    // ->where('balance_type', 'Cr')
    // ->where(function ($q) {
    //     $q->where('voucher_no', 'LIKE', '01CR%')      // alada receipt voucher
    //       ->orWhere('invoice_type', 'PAYMENT');        // invoice-er shomoy newa payment
    // })
    // ->when($customer_id, fn ($q) => $q->where('acid', $customer_id))
    // ->whereBetween('voucher_date', [$from_date, $to_date])
    // ->groupBy('acid');



$payments = DB::table('finance_transactions')
    ->selectRaw("
        acid AS party_id,

        -- Received (customer theke newa)
        SUM(CASE WHEN balance_type = 'Cr' AND COALESCE(payment_type, '') LIKE 'Cash%'     THEN amount ELSE 0 END) AS cash_received,
        SUM(CASE WHEN balance_type = 'Cr' AND COALESCE(payment_type, '') NOT LIKE 'Cash%' THEN amount ELSE 0 END) AS bank_received,

        -- Paid (customer ke deya, jemon refund)
        SUM(CASE WHEN balance_type = 'Dr' AND COALESCE(payment_type, '') LIKE 'Cash%'     THEN amount ELSE 0 END) AS cash_paid,
        SUM(CASE WHEN balance_type = 'Dr' AND COALESCE(payment_type, '') NOT LIKE 'Cash%' THEN amount ELSE 0 END) AS bank_paid
    ")
    ->where('status', 0)
    ->where(function ($q) {
    $q->where('voucher_no', 'LIKE', '01CR%')   // আলাদা receipt voucher
      ->orWhere('invoice_type', 'PAYMENT')     // invoice-এর সময় নেওয়া/দেওয়া payment
      ->orWhere('invoice_type', 'PAYBACK');    // customer-কে ফেরত দেওয়া টাকা
})
    ->when($customer_id, fn ($q) => $q->where('acid', $customer_id))
    ->whereBetween('voucher_date', [$from_date, $to_date])
    ->groupBy('acid');
    // 3) Party-wise final report — ekhon i (party level, 1 row/party)
    //    ar p (party level, 1 row/party) 1:1 join, tai extra SUM lagbe na
    $report = DB::query()
        ->fromSub($partyInvoices, 'i')
        ->leftJoinSub($payments, 'p', 'p.party_id', '=', 'i.party_id')
        ->leftJoin('customers as c', 'c.ac_id', '=', 'i.party_id')
        ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 'i.party_id')
        ->when($customer_type, fn ($q) => $q->where('c.customer_type', $customer_type))
        // ->selectRaw("
        //     i.party_id,
        //     COALESCE(c.customer_name,   sp.supplier_name)   AS party_name,
        //     COALESCE(c.customer_mobile, sp.supplier_mobile) AS phone,
        //     COALESCE(c.customer_address, sp.supplier_address) AS address,

        //     i.total_sale,
        //     COALESCE(p.cash_paid, 0) AS total_cash,
        //     COALESCE(p.bank_paid, 0) AS total_bank,
        //     i.total_discount,
        //     i.total_return,
        //     i.total_replace,

        //     (i.total_sale
        //         - COALESCE(p.cash_paid, 0)
        //         - COALESCE(p.bank_paid, 0)
        //         - i.total_discount
        //         - i.total_return
        //         - i.total_replace) AS total_due
        // ")
        
        ->selectRaw("
    i.party_id,
    COALESCE(c.customer_name,   sp.supplier_name)     AS party_name,
    COALESCE(c.customer_mobile, sp.supplier_mobile)   AS phone,
    COALESCE(c.customer_address, sp.supplier_address) AS address,

    i.total_sale,

    -- Net = Received - Paid
    (COALESCE(p.cash_received, 0) - COALESCE(p.cash_paid, 0)) AS total_cash,
    (COALESCE(p.bank_received, 0) - COALESCE(p.bank_paid, 0)) AS total_bank,

    i.total_discount,
    i.total_return,
    i.total_replace,

    (i.total_sale
        - (COALESCE(p.cash_received, 0) - COALESCE(p.cash_paid, 0))
        - (COALESCE(p.bank_received, 0) - COALESCE(p.bank_paid, 0))
        - i.total_discount
        - i.total_return
        - i.total_replace) AS total_due
")
        ->orderBy('party_name')
        ->get();

    return compact(
        'report',
        'customer_id',
        'customer_type',
        'from_date',
        'to_date',
        'customerTypes',
        'customerAccounts'
    );
}

public function salesDetailsPdf(Request $request)
{
    $customer_id      = $request->customer_id;
    $product_id       = $request->product_id;
    $customer_type_id = $request->type_id;
    $from_date        = $request->from_date;
    $to_date          = $request->to_date;

    // --- BASE QUERY ---
    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')

        // ✅ Avg purchase price (optional)
        ->leftJoin(DB::raw('
            (
                SELECT 
                    product_id, 
                    ROUND(SUM(stock_in_total_amount) / NULLIF(SUM(stock_in_quantity), 0), 4) AS avg_purchase_price
                FROM stocks
                WHERE invoice_no LIKE "PUR%" AND stock_in_quantity > 0
                GROUP BY product_id
            ) as ap
        '), 'ap.product_id', '=', 's.product_id')

        /**
         * ✅ Invoice-wise payment summary (PAYMENT + PAYBACK)
         * ✅ FIX: customer-side row only => balance_type="Cr" এবং acid group করে join
         * কারণ PAYMENT/PAYBACK এ সাধারণত Dr+Cr দুইটা row থাকে (Cash/Bank Dr, Customer Cr)
         * আপনি customer Cr row-টাই চাইলে double হবে না।
         */
        ->leftJoin(DB::raw('
            (
                SELECT 
                    invoice_no,
                    acid,
                    SUM(CASE WHEN invoice_type = "PAYMENT" AND balance_type = "Cr" THEN amount ELSE 0 END) AS received_amount,
                    SUM(CASE WHEN invoice_type = "PAYBACK" AND balance_type = "Cr" THEN amount ELSE 0 END) AS payback_amount,
                    (
                        SUM(CASE WHEN invoice_type = "PAYMENT" AND balance_type = "Cr" THEN amount ELSE 0 END)
                        -
                        SUM(CASE WHEN invoice_type = "PAYBACK" AND balance_type = "Cr" THEN amount ELSE 0 END)
                    ) AS net_received
                FROM finance_transactions
                WHERE status = 0
                GROUP BY invoice_no, acid
            ) as ft
        '), function($join){
            $join->on('ft.invoice_no', '=', 's.invoice_no');
            $join->on('ft.acid', '=', 's.customer_id'); // ✅ only this customer
        })

        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    // --- FILTERS ---
    if ($customer_id)      $query->where('s.customer_id', $customer_id);
    if ($product_id)       $query->where('p.id', $product_id);
    if ($customer_type_id) $query->where('c.customer_type', $customer_type_id);
    if ($from_date && $to_date) {
        $query->whereDate('s.stock_date', '>=', $from_date)
            ->whereDate('s.stock_date', '<=', $to_date);
    }

    // --- SELECT ---
    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            'c.customer_name',
            'p.product_name',
            's.stock_out_quantity as quantity',
            's.purchase_price',
            's.stock_out_unit_price as unit_price',

            DB::raw('ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2) as total_amount'),

            // ✅ received / payback / net (no double)
            DB::raw('COALESCE(ft.received_amount, 0) as received_amount'),
            DB::raw('COALESCE(ft.payback_amount, 0) as payback_amount'),
            DB::raw('COALESCE(ft.net_received, 0) as paid_amount'),

            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();
// dd($sales);
    // ✅ Blade থেকে HTML বানান
    $html = view('pages.pdf.sales_details_pdf', compact('sales', 'from_date', 'to_date'))->render();

    // ✅ Kalpurush Font Setup
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',

        'fontDir' => array_merge($fontDirs, [
            public_path('fonts')
        ]),

        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush-Bold.ttf',
                'useOTL' => 0xFF,
                'useKashida' => 75,
            ],
        ],

        'default_font' => 'kalpurush',

        'autoScriptToLang' => true,
        'autoLangToFont' => true,

        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    return response($mpdf->Output('sales-details.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="sales-details.pdf"');
}




    

public function customerItemProfitReport(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('s.product_id', $product_id);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $report = $query->select(
            's.customer_id',
            'c.customer_name',
            's.product_id',
            'p.product_name',
            DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
            DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_purchase_price'),
            DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
            DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 2) as avg_sales_price'),
            DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
            DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
        )
        ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
        ->orderBy('c.customer_name')
        ->get();
$customers = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products = DB::table('products')->select('id','product_name')->get();
    return view('pages.product.stock.customer_item_profit_report', compact(
        'customers','products','report', 'from_date', 'to_date', 'customer_id', 'product_id'
    ));
}


public function customerItemProfitReportPdf(Request $request)
{
    $customer_id = $request->customer_id;
    $product_id = $request->product_id;
    $from_date = $request->from_date;
    $to_date = $request->to_date;

    $query = DB::table('stocks as s')
        ->join('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->join('products as p', 'p.id', '=', 's.product_id')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where('s.customer_id', $customer_id);
    }

    if ($product_id) {
        $query->where('s.product_id', $product_id);
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $report = $query->select(
            's.customer_id',
            'c.customer_name',
            's.product_id',
            'p.product_name',
            DB::raw('SUM(s.stock_out_quantity) as total_sales_qty'),
            DB::raw('ROUND(SUM(s.purchase_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_purchase_price'),
            DB::raw('SUM(s.purchase_price * s.stock_out_quantity) as total_purchase_amount'),
            DB::raw('ROUND(SUM(s.stock_out_unit_price * s.stock_out_quantity) / NULLIF(SUM(s.stock_out_quantity), 0), 4) as avg_sales_price'),
            DB::raw('SUM(s.stock_out_unit_price * s.stock_out_quantity) as total_sales_amount'),
            DB::raw('SUM((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity) as total_profit')
        )
        ->groupBy('s.customer_id', 'c.customer_name', 's.product_id', 'p.product_name')
        ->orderBy('c.customer_name')
        ->get();

    $pdf = PDF::loadView('pages.pdf.customer_item_profit_report_pdf', compact('report', 'from_date', 'to_date'))
              ->setPaper('a4');

    return $pdf->stream('customer-item-profit-report.pdf');
}
public function filterCustomersByType($type)
{
    if ($type === 'supplier') {
        $suppliers = FinanceAccount::where('account_status', 1)
            ->where('account_group_code', '400010001')
            ->select('id', 'account_name', 'account_address')
            ->orderBy('account_name')
            ->get();
        return response()->json($suppliers);
    }

    // 🔵 Query শুরু (common)
    $query = FinanceAccount::join('customers', 'customers.ac_id', '=', 'finance_accounts.id')
        ->where('customers.status', 1)
        ->where('finance_accounts.account_status', 1)
        ->where('finance_accounts.account_group_code', '100020001');

    // 🔵 যদি $type numeric হয় (Dealer=1, Retailer=3 ইত্যাদি) => নির্দিষ্ট type filter
    if (is_numeric($type)) {
        $query->where('customers.customer_type', $type);
    }
    // 🔵 যদি $type === 'customer' হয় (Purchase Update পেজ থেকে আসা generic call)
    // => filter ছাড়াই সব active customer রিটার্ন হবে

    $customers = $query->select(
            'finance_accounts.id',
            'finance_accounts.account_name',
            'finance_accounts.account_address'
        )
        ->distinct()
        ->orderBy('finance_accounts.account_name')
        ->get();

    return response()->json($customers);
}



public function getCustomerProductPrice($customerId, $productId){
    $row = CustomerProductPrice::where('customer_id',$customerId)
        ->where('product_id',$productId)
        ->first();

    return response()->json([
        'price' => $row->price ?? null
    ]);
}

public function saveCustomerProductPrice(Request $request){
    CustomerProductPrice::updateOrCreate(
        ['customer_id'=>$request->customer_id, 'product_id'=>$request->product_id],
        ['price'=>(float)$request->price]
    );

    return response()->json(['ok'=>true]);
}


public function replaceBulkApprove(Request $request)
{
    $request->validate([
        'invoice_nos'   => 'required|array|min:1',
        'invoice_nos.*' => 'string',
    ]);

    DB::table('stocks')
        ->whereIn('invoice_no', $request->invoice_nos)
        ->whereIn('invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
        ->update([
            'status'                  => 1,
            'replace_approve_status'  => 1,
        ]);
    DB::table('finance_transactions')
    ->whereIn('invoice_no', $request->invoice_nos)
    ->whereIn('invoice_type', ['CLIENTRECEIVED', 'CLIENTDELEVERY'])
    ->update([
        'status'       => 0,
        'approve_date' => now()->toDateString(),
    ]);

    return response()->json([
        'success' => true,
        'message' => count($request->invoice_nos) . ' invoice(s) approved successfully.',
    ]);
}

}
