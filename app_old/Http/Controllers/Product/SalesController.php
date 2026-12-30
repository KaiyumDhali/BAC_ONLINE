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

    // customerDetails ----------------------------------------------
    public function customerDetails($id)
{
    $summary = DB::table('finance_accounts AS fa')
        ->leftJoin(DB::raw('(
            SELECT
                sl.to_acc_name,
                SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS total_debits,
                SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) AS total_credits,
                SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) -
                SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS net_balance
            FROM finance_transactions AS sl
            GROUP BY sl.to_acc_name
        ) AS balances'), 'fa.account_name', '=', 'balances.to_acc_name')
        ->where('fa.id', $id)
        ->select(
            'fa.id',
            'fa.account_name',
            'fa.account_mobile',
            'fa.account_address',
            DB::raw('COALESCE(balances.total_debits,0) as total_debits'),
            DB::raw('COALESCE(balances.total_credits,0) as total_credits'),
            DB::raw('COALESCE(balances.net_balance,0) as net_balance')
        )
        ->first();

    if ($summary) {
        return response()->json($summary);
    } else {
        return response()->json(['error' => 'Not Found'], 404);
    }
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

    return back()->with([
        'message' => 'Sales/Exchange Added Successfully!',
        'alert-type' => 'success',
        'invoice' => $salesNumber,
        'delivery_challan' => $deliveryChallanNumber,
    ]);
}

    // Sales Challan Report ----------------------------------------------
    public function salesChallanReport(Request $request)
    {
        return view('pages.product.stock.sales_report_challan_wise');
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
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

    }
    public function salesGatepassDetailsPdf($challanNo)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'customer_finance_account'])->where('delivery_challan_no', $challanNo)->get();

        $pdf = PDF::loadView('pages.pdf.sales_report_gatepass_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');

        // return view('pages.pdf.sales_report_challan_wise_pdf', array('stocks' => $stocks, 'invoices' => $challanNo, 'data' => $data));

        return $pdf->stream(Carbon::now() . '-sales_report.pdf');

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

    // $startDate, $endDate, $pdf
public function salesInvoiceDateSearch($startDate, $endDate, $pdf, $customerType = 'all')
{
    $inv = 'INV';

    $query = Stock::query()
        ->selectRaw('
            stocks.invoice_no,
            stocks.customer_id,
            stocks.supplier_id,
            COALESCE(fa.account_name, sa.account_name) as account_name,
            MIN(stocks.stock_date) as stock_date,
            MAX(stocks.inv_discount) as invoice_total_discount,
            SUM(stocks.stock_out_discount) as total_discount,
            SUM(stocks.stock_out_total_amount) as total_amount
        ')
        ->leftJoin('finance_accounts as fa', function ($join) {
            $join->on('stocks.customer_id', '=', 'fa.id')
                 ->where('fa.account_group_code', '100020001');
        })
        ->leftJoin('finance_accounts as sa', function ($join) {
            $join->on('stocks.supplier_id', '=', 'sa.id')
                 ->where('sa.account_group_code', '400010001');
        })
        ->where('stocks.invoice_no', 'LIKE', "%$inv%");

    if ($startDate && $endDate) {
        $query->whereBetween('stocks.stock_date', [$startDate, $endDate]);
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

    $query->groupBy('stocks.invoice_no', 'stocks.customer_id', 'stocks.supplier_id', 'fa.account_name', 'sa.account_name')
          ->orderBy('stocks.stock_date', 'ASC');

    $salesInvoices = $query->get();

    // 🔹 Paid amount fetch
    $salesInvoices->transform(function ($item) {
        $paid = \DB::table('finance_transactions')
            ->where('invoice_no', $item->invoice_no)
            ->where('type', 'SV') // sales voucher
            ->where('status', 'SALE')
            ->sum('amount'); // adjust if needed (Cr/Dr logic)

        // যদি payment vouchers থাকে
        $payment = \DB::table('finance_transactions')
            ->where('invoice_no', $item->invoice_no)
            ->where('status', 'PAYMENT')
            ->where('balance_type', 'Cr')
            ->where('invoice_type', 'PAYMENT')
            ->sum('amount');

        $item->paid_amount = $payment; // paid amount
        return $item;
    });

    if ($pdf == 'list') {
        return response()->json($salesInvoices);
    }

    if ($pdf == 'pdfurl') {
        $companySetting = CompanySetting::where('status', 1)->latest()->first();
        $data = [
            'company_name' => $companySetting->company_name,
            'company_address' => $companySetting->company_address,
            'company_logo_one' => $companySetting->company_logo_one,
            'company_mobile' => $companySetting->company_mobile,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        $pdf = PDF::loadView('pages.pdf.sales_date_invoice_wise_report_pdf', [
            'dateWiseSalesSearch' => $salesInvoices,
            'data' => $data
        ]);

        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-sales_date_invoice_wise_report_pdf.pdf');
    }
}


    public function salesInvoiceEdit($invoiceNo)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_saleable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();

        $stocks = Stock::with(['product', 'unit', 'customer_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $customerFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->select('voucher_no', 'delivery_challan_no', 'voucher_date')->first();
        $customerPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->customer_id)->where('balance_type', 'Cr')->select('amount', 'to_acc_name')->first();

        return view('pages.product.stock.sales_invoice_edit', compact('warehouses', 'invoiceNo', 'products', 'units', 'customerAccounts', 'toAccounts', 'customerTypes', 'stocks', 'customerPayment', 'customerFinance'));
    }
    public function salesInvoiceUpdate(Request $request, $invoiceNo)
    {
        // dd($invoiceNo);
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'voucher_date' => 'required',
            'customer_id' => 'required',
            'givenAmount' => 'required',
            'table_product_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // get sales_no
        $salesNumber = $invoiceNo;
        // get voucher_no
        $voucherNo = $request->input('voucher_no');
        // get created_at
        $createdAt = $request->input('created_at');
        // get delivery_challan_no
        $deliveryChallanNumber = $request->input('delivery_challan_no');

        $salesDate = $request->input('voucher_date');
        $netTotalAmount = $request->input('netTotalAmount');
        $givenAmount = $request->input('givenAmount');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        $customerId = $request->input('customer_id');
        $customerName = FinanceAccount::where('account_status', 1)->where('id', $customerId)->value('account_name');
        $payAccountId = $request->input('receive_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');
        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        $payment_type = $payAccGroupName;
        //payment info
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');
        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        DB::beginTransaction();
        try {
            // Delete multiple rows from the stocks table where invoice_no matches
            Stock::where('invoice_no', $invoiceNo)->delete();

            // Delete multiple rows from the finance_transactions table where invoice_no matches
            FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

            DB::commit(); // Commit the transaction if all deletions succeed
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if any error occurs
            // Log the error if needed or handle exceptions (optional)
        }

        try {
            $salesProductData = [];
            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockOut = new Stock();
                $warehouseId = $request->input('table_warehouse_id')[$key];
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                $stockOut->warehouse_id = $warehouseId;
                $stockOut->stock_date = $salesDate;
                $stockOut->stock_type = 'Out';
                $stockOut->delivery_challan_no = $deliveryChallanNumber;
                $stockOut->invoice_no = $salesNumber;
                $stockOut->product_id = $request->input('table_product_id')[$key];
                $stockOut->customer_id = $customerId;
                $stockOut->stock_in_quantity = 0;
                $stockOut->stock_out_quantity = $stockQuantity;
                $stockOut->stock_out_unit_price = $stockPrice;
                $stockOut->stock_out_discount = $stockDiscount;
                $stockOut->stock_out_total_amount = $stockTotal;
                $stockOut->status = 1;
                $stockOut->remarks = $remarks;
                $stockOut->done_by = $done_by;
                $stockOut->created_at = $createdAt;
                $stockOut->save();
                $salesProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, , Total:$stockTotal\n";
            }
            $salesProductData_string = implode("\n", $salesProductData);
            echo $salesProductData_string;
            $salesNarration = 'Invoice:' . $salesNumber . ', ' . $salesProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $customerId,
                'to_acc_name' => $GLOBALS['SalesAccountName'],
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'delivery_challan_no' => $deliveryChallanNumber,
                'invoice_no' => $salesNumber,
                'voucher_no' => $voucherNo,
                'voucher_date' => $salesDate,
                'acid' => $GLOBALS['SalesAccountID'],
                'to_acc_name' => $customerName,
                'type' => 'SV',
                'amount' => $netTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $salesNarration,
                'transaction_date' => $salesDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            if ($givenAmount > 0) {
                $formatAmount = formatCurrency($givenAmount);

                // $narration[] = "Invoice:$purchaseNumber, $payAccName Payment To: $supplierName, Payment Amount:$formatAmount TK\n";
                // $payment_type = $payAccGroupName;
                // $narration = implode("\n", $narration);
                // echo $narration;

                if ($payAccGroupName == 'Bank Account') {
                    if ($cheque_type == 'Cheque') {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
                    } else {
                        $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
                    }
                } else if ($payAccGroupName == 'Mobile Bank') {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
                } else {
                    $narration[] = "Invoice:$salesNumber, $payAccName Received From: $customerName, Through Cash Received Amount:$formatAmount TK $remarks\n";
                }

                $narration = implode("\n", $narration);
                echo $narration;

                $financeTransaction3 = FinanceTransaction::create([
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
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                $financeTransaction4 = FinanceTransaction::create([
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
                    'narration' => $narration,
                    'transaction_date' => $salesDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Sales history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Sales History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $salesNumber,
            'delivery_challan' => $deliveryChallanNumber,
        ]);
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


    


public function salesInvoiceDetailsPdf(Request $request, $invoices)
{
    $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();

    $data = [
        'company_name'     => $companySetting->company_name,
        'company_address'  => $companySetting->company_address,
        'company_logo_one' => $companySetting->company_logo_one,
        'company_mobile'   => $companySetting->company_mobile,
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
        ->where('acid', $acid)
        ->where('invoice_type', 'PAYMENT')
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
    ->where('voucher_no', 'like', '%SV%')
    ->whereNotNull('payment_type') // ✅ payment_type NULL নয় এমন
    ->first();

    $invoiceDate      = $invoiceTxn->voucher_date ?? Carbon::parse($stocks[0]->stock_date)->format('Y-m-d');
    $invoiceVoucherNo = $invoiceTxn->voucher_no ?? null;
    $invoiceTxnId     = $invoiceTxn->id ?? null;

    // =========================
    // Previous balance
    // =========================
    $prevQ = FinanceTransaction::where('acid', $acid);

    if ($invoiceVoucherNo) {
        $prevQ->where(function ($q) use ($invoiceDate, $invoiceVoucherNo, $invoiceTxnId) {
            $q->whereDate('voucher_date', '<', $invoiceDate)
              ->orWhere(function ($q2) use ($invoiceDate, $invoiceVoucherNo, $invoiceTxnId) {
                  $q2->whereDate('voucher_date', '=', $invoiceDate)
                     ->where(function ($q3) use ($invoiceVoucherNo, $invoiceTxnId) {
                         $q3->where('voucher_no', '<', $invoiceVoucherNo);

                         if ($invoiceTxnId) {
                             $q3->orWhere(function ($q4) use ($invoiceVoucherNo, $invoiceTxnId) {
                                 $q4->where('voucher_no', '=', $invoiceVoucherNo)
                                    ->where('id', '<', $invoiceTxnId);
                             });
                         }
                     });
              });
        });
    } else {
        $prevQ->whereDate('voucher_date', '<', $invoiceDate);
    }

    $prevTxns = $prevQ->orderBy('voucher_date', 'asc')
        ->orderBy('voucher_no', 'asc')
        ->orderBy('id', 'asc')
        ->get(['amount', 'balance_type']);

    $previousBalance = 0.0;
    foreach ($prevTxns as $t) {
        $amt = (float) ($t->amount ?? 0);
        if ($t->balance_type === 'Dr') $previousBalance += $amt;
        if ($t->balance_type === 'Cr') $previousBalance -= $amt;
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

    $customerTypeId = null;

if ($account) {
    $customer = \App\Models\Customer::where('ac_id', $account->id)->first();
    $customerTypeId = $customer->customer_type ?? null;
}
    // dd($invoicePayments);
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
        'account'                     => $account, // ✅ pass account for Blade
        'salesTotal'                  => $salesTotal,
        'returnTotal'                 => $returnTotal,
        'customerTypeId' => $customerTypeId,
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
        'paymenttype'             => $paymenttype,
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
    ->pluck('account_name', 'id')
    ->all();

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
    $product_id = $request->product_id;
    $customer_type_id = $request->type_id;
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
        ->where('s.stock_out_quantity', '>', 0);

    if ($customer_id) {
        $query->where(function ($q) use ($customer_id) {
            $q->where('s.customer_id', $customer_id)
              ->orWhere('s.supplier_id', $customer_id);
        });
    }

    if ($product_id) {
        $query->where('p.id', $product_id);
    }

    if ($customer_type_id) {
        $query->where(function ($q) use ($customer_type_id) {
            $q->where('c.customer_type', $customer_type_id)
              ->orWhere('sp.supplier_type', $customer_type_id);
        });
    }

    if ($from_date && $to_date) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
            'p.product_name',
            's.stock_out_quantity as quantity',
            's.purchase_price',
            's.stock_out_unit_price as unit_price',
            DB::raw('ROUND(s.stock_out_quantity * s.stock_out_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_out_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();

    $customers = DB::table('customers')->select('ac_id', 'customer_name')->get();
    $products = DB::table('products')->select('id', 'product_name')->get();
    $customer_types = DB::table('customer_types')->select('id', 'type_name')->get();

    return view(
        'pages.product.stock.sales_details',
        compact(
            'sales',
            'products',
            'customers',
            'customer_id',
            'from_date',
            'to_date',
            'customer_types'
        )
    );
}


public function customerWiseSummaryReport(Request $request)
{
    // ✅ Load necessary data for filters
    $warehouses = Warehouse::where('status', 1)->get();
    $products = Product::where('is_saleable', 1)->where('status', 1)->get();
    $units = ProductUnit::get();
    $customers = Customer::where('status', 1)->get();

    $customerAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '100020001')
        ->get();

    $toAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '100020002')
        ->get();

    $customerTypes = CustomerType::where('status', 1)
        ->pluck('type_name', 'id')
        ->all();

    // ✅ Filters from request
    $customer_id   = $request->customer_id;
    $customer_type = $request->customer_type;
    $from_date     = $request->from_date;
    $to_date       = $request->to_date;

    // ✅ Base query
    $query = DB::table('stocks as s')
        ->leftJoin('customers as c', 'c.ac_id', '=', 's.customer_id')
        ->leftJoin('suppliers as sp', 'sp.ac_id', '=', 's.supplier_id')
        // Paid amount subquery
        ->leftJoin(DB::raw('(
            SELECT ft1.invoice_no, SUM(ft1.amount) as paid_amount
            FROM finance_transactions ft1
            WHERE ft1.status = 0 
              AND ft1.payment_type IS NOT NULL
              AND ft1.balance_type = "Cr"
            GROUP BY ft1.invoice_no
        ) ft'), 'ft.invoice_no', '=', 's.invoice_no')
        // Invoice discount subquery (one per invoice)
        ->leftJoin(DB::raw('(
            SELECT invoice_no, MAX(inv_discount) as invoice_discount
            FROM stocks
            GROUP BY invoice_no
        ) inv'), 'inv.invoice_no', '=', 's.invoice_no')
        ->where('s.invoice_no', 'LIKE', 'INV%')
        ->where('s.stock_out_quantity', '>', 0);

    // ✅ Apply customer type filter
    if ($customer_type) {
        $query->where('c.customer_type', $customer_type);
    }

    // ✅ Apply customer filter
    if ($customer_id) {
        $query->where(function ($q) use ($customer_id) {
            $q->where('s.customer_id', $customer_id)
              ->orWhere('s.supplier_id', $customer_id);
        });
    }

    // ✅ Apply date filter
    if ($request->filled('from_date') && $request->filled('to_date')) {
        $query->whereBetween('s.stock_date', [$from_date, $to_date]);
    }

    // ✅ Select report data
    $report = $query->select(
        DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
        DB::raw('SUM(s.stock_out_quantity * s.stock_out_unit_price) as total_sale'),
        DB::raw('SUM(COALESCE(ft.paid_amount, 0)) as total_paid'),
        DB::raw('MAX(COALESCE(inv.invoice_discount, 0)) as total_invoice_discount'),
        DB::raw('(SUM(s.stock_out_quantity * s.stock_out_unit_price) - SUM(COALESCE(ft.paid_amount, 0)) - MAX(COALESCE(inv.invoice_discount,0))) as total_due')
    )
    ->groupBy('party_name')
    ->orderBy('party_name')
    ->get();

    // ✅ Return view with data
    return view('pages.product.stock.customer_wise_summary', compact(
        'report',
        'customers',
        'customer_id',
        'customer_type',
        'from_date',
        'to_date',
        'customerTypes',
        'customerAccounts',
        'toAccounts'
    ));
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
    if ($from_date && $to_date) $query->whereBetween('s.stock_date', [$from_date, $to_date]);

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

    // ✅ Blade থেকে HTML বানান
    $html = view('pages.pdf.sales_details_pdf', compact('sales', 'from_date', 'to_date'))->render();

    // ✅ Kalpurush Font Setup
    $defaultConfig = (new ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 8,
        'margin_right' => 8,
        'margin_top' => 10,
        'margin_bottom' => 10,

        'fontDir' => array_merge($fontDirs, [public_path('fonts')]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
            ],
        ],
        'default_font' => 'kalpurush',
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
    // 🔹 Supplier selected
    if ($type === 'supplier') {

        $suppliers = FinanceAccount::where('account_status', 1)
            ->where('account_group_code', '400010001') // 🔴 supplier group code
            ->select('id', 'account_name')
            ->orderBy('account_name')
            ->get();

        return response()->json($suppliers);
    }

    // 🔹 Normal customer type
    $customers = FinanceAccount::join('customers', 'customers.ac_id', '=', 'finance_accounts.id')
        ->where('customers.customer_type', $type)
        ->where('customers.status', 1)
        ->where('finance_accounts.account_status', 1)
        ->where('finance_accounts.account_group_code', '100020001') // 🔵 customer group code
        ->select(
            'finance_accounts.id',
            'finance_accounts.account_name'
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

}
