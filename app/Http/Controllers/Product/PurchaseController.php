<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Warehouse;
use App\Models\SupplierLedger;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Stock;
use App\Models\Customer;
use App\Models\CustomerType;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Validator;
use Carbon\Carbon;
use Auth;
use Dompdf\Dompdf;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\View;
use App\Models\FinanceAccount;
use App\Models\FinanceTransaction;

//use Barryvdh\DomPDF\Facade\Pdf;


class PurchaseController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read purchase|write purchase|create purchase', ['only' => ['index', 'show']]);
        $this->middleware('permission:create purchase', ['only' => ['create', 'store']]);
        $this->middleware('permission:write purchase', ['only' => ['edit', 'update', 'destroy']]);
        $this->middleware('permission:read purchase report', ['only' => ['purchase_report', 'purchaseDateSearch', 'purchaseSearch']]);
    }
  public function purchaseDetailsReport(Request $request)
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

        ->where('s.invoice_no', 'LIKE', 'PUR%')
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

    // if ($supplier_id) {
    //     $productIds = DB::table('stocks')
    //         ->where('supplier_id', $supplier_id)
    //         ->where('stock_in_quantity', '>', 0)
    //         ->pluck('product_id')
    //         ->toArray();

    //     $query->whereIn('s.product_id', $productIds);
    // }
if ($supplier_id) {
    $query->where('s.supplier_id', $supplier_id);
}
    // ================= RESULT =================

    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
            'p.product_name',
            's.stock_in_quantity as quantity',
            's.purchase_price',
            'ft.payment_type',
            's.stock_in_unit_price as unit_price',
            DB::raw('ROUND(s.stock_in_quantity * s.stock_in_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_in_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();
// dd($sales);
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
        'pages.product.stock.purchase_details',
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
public function purchaseDetailsReportPdf(Request $request)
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
 
        ->where('s.invoice_no', 'LIKE', 'PUR%')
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
 
    // if ($supplier_id) {
    //     $productIds = DB::table('stocks')
    //         ->where('supplier_id', $supplier_id)
    //         ->where('stock_in_quantity', '>', 0)
    //         ->pluck('product_id')
    //         ->toArray();
 
    //     $query->whereIn('s.product_id', $productIds);
    // }
 if ($supplier_id) {
    $query->where('s.supplier_id', $supplier_id);
}
    // ================= RESULT =================
 
    $sales = $query->select(
            's.stock_date as date',
            's.invoice_no',
            DB::raw('COALESCE(c.customer_name, sp.supplier_name) as party_name'),
            'p.product_name',
            's.stock_in_quantity as quantity',
            's.purchase_price',
            'ft.payment_type',
            's.stock_in_unit_price as unit_price',
            DB::raw('ROUND(s.stock_in_quantity * s.stock_in_unit_price, 2) as total_amount'),
            DB::raw('COALESCE(ft.paid_amount, 0) as paid_amount'),
            DB::raw('ROUND((s.stock_in_unit_price - s.purchase_price) * s.stock_out_quantity, 2) as profit')
        )
        ->orderBy('s.stock_date', 'DESC')
        ->get();
 
    // ================= FILTER LABELS (for PDF header) =================
 
    $customer_name = null;
    if ($customer_id) {
        if ($customer_type_id == 'supplier') {
            $customer_name = optional(
                DB::table('suppliers')->where('ac_id', $customer_id)->first()
            )->supplier_name;
        } else {
            $customer_name = optional(
                DB::table('customers')->where('ac_id', $customer_id)->first()
            )->customer_name;
        }
    }
 
    $category_name = $category_id
        ? optional(DB::table('product_categories')->where('id', $category_id)->first())->category_name
        : null;
 
    // ================= RENDER PDF =================
 
    $html = view('pages.pdf.purchase_details_pdf', compact(
        'sales',
        'from_date',
        'to_date',
        'customer_name',
        'category_name'
    ))->render();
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

    // $mpdf = new Mpdf([
    //     'mode'          => 'utf-8',
    //     'format'        => 'A4-P', // landscape — কলাম বেশি হওয়ায় ভালো ফিট হবে
    //     'margin_top'    => 30,
    //     'margin_bottom' => 15,
    // ]);
 
    $mpdf->WriteHTML($html);
 
    return $mpdf->Output('purchase-details-report.pdf', 'I'); // 'I' = browser এ inline preview, 'D' দিলে সরাসরি download হবে
}
    public function index()
    {
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $warehouses = Warehouse::where('status', 1)->get();
        $products = Product::where('is_purchaseable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        $suppliers = Supplier::where('status', 1)->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        $supplierAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '400010001')->get();
        // dd($supplierAccounts);
        $fromAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        // $fromAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        // dd($fromAccounts);
        return view('pages.product.stock._stock-add', compact('customerAccounts','customerTypes','products', 'warehouses', 'suppliers', 'units', 'supplierAccounts', 'fromAccounts'));
    }

    public function supplierDetails($ac_name)
    {
        $summary = DB::table('finance_accounts AS fa')
            ->join(DB::raw('(
            SELECT
                sl.to_acc_name,
                SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS total_debits,
                SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) AS total_credits,
                SUM(CASE WHEN sl.balance_type = "Cr" THEN sl.amount ELSE 0 END) -
                SUM(CASE WHEN sl.balance_type = "Dr" THEN sl.amount ELSE 0 END) AS net_balance
            FROM
                finance_transactions AS sl
            GROUP BY
                sl.to_acc_name
            ) AS balances'), 'fa.account_name', '=', 'balances.to_acc_name')
            ->where('fa.id', $ac_name)
            // ->where('fa.account_name', $ac_name)
            ->select('fa.*', 'balances.total_debits', 'balances.total_credits', 'balances.net_balance')
            ->first();

        if ($summary) {
            return response()->json($summary);
        } else {
            return response()->json(['error' => 'Not Found'], 404);
        }
    }

    // Purchase Store -------start------
  public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'voucher_date'         => 'required|date',
        'supplier_id'          => 'required',
        'givenAmount'          => 'required|numeric|min:0',

        'table_warehouse_id'      => 'required|array|min:1',
        'table_product_id'        => 'required|array|min:1',
        'table_product_quantity'  => 'required|array|min:1',
        'table_product_price'     => 'required|array|min:1',
        'table_product_discount'  => 'required|array|min:1',
        'table_product_cart_amount'=> 'required|array|min:1',

        'vatRate'              => 'nullable|numeric|min:0',
        'invDiscount'          => 'nullable|numeric|min:0',
        'transport_cost'       => 'nullable|numeric|min:0',
        // ✅ নতুন validation: transport cost কে বহন করছে
        'transport_paid_by'    => 'nullable|in:self,supplier',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $purchaseDate      = $request->input('voucher_date');
    $purchaseDate = Carbon::parse($purchaseDate)->setTimeFrom(Carbon::now());
    $supplierInvoiceNo = $request->input('supplier_invoice_no');

    $vatRate        = (float) $request->input('vatRate', 0);
    $invDiscount    = (float) $request->input('invDiscount', 0);
    $transportCost  = (float) $request->input('transport_cost', 0);
    // ✅ default 'self' — কেউ select না করলে ধরে নিচ্ছি company নিজে pay করেছে
    $transportPaidBy = $request->input('transport_paid_by', 'self');

    $givenAmount = (float) $request->input('givenAmount', 0);
    $remarks     = $request->input('remarks');
    $done_by     = Auth::user()->name;

    $supplierId   = (int) $request->input('supplier_id');
    $supplierName = FinanceAccount::where('account_status', 1)->where('id', $supplierId)->value('account_name');

    $payAccountId = $request->input('pay_account');
    $payAccName   = $payAccountId
        ? FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name')
        : null;

    $payAccGroupName = $payAccountId
        ? FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name')
        : null;

    $payment_type = $payAccGroupName;
    $partyType = $request->input('customer_type');
    $partyId   = (int) $request->input('supplier_id');

    $cheque_type      = $request->input('cheque_type');
    $cheque_no        = $request->input('cheque_no');
    $cheque_date      = $request->input('cheque_date');
    $mobile_bank_name = $request->input('mobile_bank_name');
    $mobile_number    = $request->input('mobile_number');
    $transaction_id   = $request->input('transaction_id');

    DB::beginTransaction();

    try {
        // ----------------- voucher / invoice no -----------------
        $crVoucher = DB::table('invoiceno')->lockForUpdate()->first('cr_voucher_no');
        $getCrVoucherNo = $crVoucher->cr_voucher_no;
        $crVoucherNo = '01PV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
        DB::table('invoiceno')->update(['cr_voucher_no' => $getCrVoucherNo + 1]);

        $purchaseNo = DB::table('invoiceno')->lockForUpdate()->first('purchase_no');
        $getPurchaseNo = $purchaseNo->purchase_no;
        $purchaseNumber = 'PUR' . str_pad($getPurchaseNo, 6, '0', STR_PAD_LEFT);
        DB::table('invoiceno')->update(['purchase_no' => $getPurchaseNo + 1]);

        // ----------------- totals -----------------
        $grossProductTotal = 0.0;
        $purchaseProductData = [];

        $warehouseIds = $request->input('table_warehouse_id');
        $productIds   = $request->input('table_product_id');
        $qtys         = $request->input('table_product_quantity');
        $prices       = $request->input('table_product_price');
        $discounts    = $request->input('table_product_discount');
        $amounts      = $request->input('table_product_cart_amount');

        foreach ($productIds as $key => $productId) {

            $stockQuantity = (float) ($qtys[$key] ?? 0);
            $stockPrice    = (float) ($prices[$key] ?? 0);
            $stockDiscount = (float) ($discounts[$key] ?? 0);
            $stockTotal    = (float) ($amounts[$key] ?? 0);
            $warehouseId   = (int)   ($warehouseIds[$key] ?? 0);

            if ($stockQuantity <= 0 || $stockTotal < 0 || $warehouseId <= 0) {
                continue;
            }

            $grossProductTotal += $stockTotal;

            $product = Product::find($productId);
            $productName = $product ? $product->product_name : 'Unknown Product';

            $stockIn = new Stock();
            $stockIn->invoice_no            = $purchaseNumber;
            $stockIn->stock_type            = 'In';
            $stockIn->stock_date            = $purchaseDate;
            $stockIn->warehouse_id          = $warehouseId;
            $stockIn->product_id            = $productId;

            if ($partyType === 'supplier') {
                $stockIn->supplier_id = $partyId;
                $stockIn->customer_id = null;
            } else {
                $stockIn->customer_id = $partyId;
                $stockIn->supplier_id = null;
            }

            $stockIn->supplier_invoice_no   = $supplierInvoiceNo;
            $stockIn->stock_in_quantity     = $stockQuantity;
            $stockIn->stock_out_quantity    = 0;
            $stockIn->stock_in_unit_price   = $stockPrice;
            $stockIn->stock_in_discount     = $stockDiscount;
            $stockIn->stock_in_total_amount = $stockTotal;

            $stockIn->vat_rate     = $vatRate;
            $stockIn->inv_discount = $invDiscount;

            // ✅ শুধু reference/record রাখার জন্য (ledger হিসাবে এটা আর ব্যবহার হয় না)
            $stockIn->other_cost   = $transportCost;

            $stockIn->status  = 1;
            $stockIn->remarks = $remarks;
            $stockIn->done_by = $done_by;

            $stockIn->save();

            $purchaseProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
        }

        // ----------------- invoice calculation -----------------
        $vatAmountCalc     = round(($vatRate / 100) * $grossProductTotal, 2);
        $subtotalWithVat   = round($grossProductTotal + $vatAmountCalc, 2);
        $afterDiscount     = round($subtotalWithVat - $invDiscount, 2);

        // ✅ Net Payable = after discount (transport cost আর এখানে যোগ হবে না,
        // কারণ এটা এখন আলাদা TRANSPORT ledger entry হিসেবে যাবে)
        $netPayableCalc    = round($afterDiscount, 2);

        if ($netPayableCalc < 0) $netPayableCalc = 0;

        $purchaseNarration = 'Invoice No:' . $purchaseNumber . "\n"
            . implode("\n", $purchaseProductData)
            . "\nVAT Rate: $vatRate%"
            . "\nVAT Amount: " . number_format($vatAmountCalc, 2)
            . "\nInvoice Discount: " . number_format($invDiscount, 2)
            . "\nTransport Cost: " . number_format($transportCost, 2) . " (Paid By: " . ucfirst($transportPaidBy) . ")"
            . ($remarks ? ("\nRemarks: " . $remarks) : "");

        // ----------------- Ledger posting (Purchase) -----------------
        FinanceTransaction::create([
            'company_code'      => '01',
            'invoice_no'        => $purchaseNumber,
            'voucher_no'        => $crVoucherNo,
            'voucher_date'      => $purchaseDate,
            'acid'              => $GLOBALS['PurchaseAccountID'],
            'to_acc_name'       => $supplierName,
            'type'              => 'PV',
            'amount'            => $netPayableCalc,
            'balance_type'      => 'Dr',
            'narration'         => $purchaseNarration,
            'transaction_date'  => $purchaseDate,
            'transaction_by'    => $done_by,
            'done_by'           => $done_by,
        ]);

        FinanceTransaction::create([
            'company_code'      => '01',
            'invoice_no'        => $purchaseNumber,
            'voucher_no'        => $crVoucherNo,
            'voucher_date'      => $purchaseDate,
            'acid'              => $supplierId,
            'to_acc_name'       => $GLOBALS['PurchaseAccountName'],
            'type'              => 'PV',
            'amount'            => $netPayableCalc,
            'balance_type'      => 'Cr',
            'narration'         => $purchaseNarration,
            'transaction_date'  => $purchaseDate,
            'transaction_by'    => $done_by,
            'done_by'           => $done_by,
        ]);

        // ============================================================
        // ✅ TRANSPORT COST POSTING (নতুন যোগ হলো)
        // ============================================================
        if ($transportCost > 0) {

            $transportNarration = "Invoice No:$purchaseNumber, Transport Cost, Paid By: "
                . ucfirst($transportPaidBy) . ", Amount:" . number_format($transportCost, 2) . " TK"
                . ($remarks ? ("\nRemarks: " . $remarks) : "");

            if ($transportPaidBy === 'supplier') {

                // Supplier আমাদের হয়ে transport cost বহন করেছে
                // => Supplier payable বাড়বে
                // Dr: Transport Expense
                FinanceTransaction::create([
                    'company_code'      => '01',
                    'invoice_no'        => $purchaseNumber,
                    'voucher_no'        => $crVoucherNo,
                    'voucher_date'      => $purchaseDate,
                    'acid'              => $GLOBALS['PurchaseAccountID'],
                    'to_acc_name'       => $supplierName,
                    'type'              => 'PV',
                    'amount'            => $transportCost,
                    'balance_type'      => 'Dr',
                    'narration'         => $transportNarration,
                    'transaction_date'  => $purchaseDate,
                    'transaction_by'    => $done_by,
                    'done_by'           => $done_by,
                    'payment_type'      => 'TRANSPORT',
                ]);

                // Cr: Supplier
                FinanceTransaction::create([
                    'company_code'      => '01',
                    'invoice_no'        => $purchaseNumber,
                    'voucher_no'        => $crVoucherNo,
                    'voucher_date'      => $purchaseDate,
                    'acid'              => $supplierId,
                    'to_acc_name'       => $GLOBALS['PurchaseAccountName'],
                    'type'              => 'PV',
                    'amount'            => $transportCost,
                    'balance_type'      => 'Cr',
                    'narration'         => $transportNarration,
                    'transaction_date'  => $purchaseDate,
                    'transaction_by'    => $done_by,
                    'done_by'           => $done_by,
                    'payment_type'      => 'TRANSPORT',
                ]);

            } else {
                // 'self' — Company নিজে transport cost cash/bank থেকে দিয়েছে
                // => এটা supplier কে দেওয়া payment এর মতোই, supplier payable কমবে
                if (!$payAccountId) {
                    throw new \Exception("Transport cost self দিয়েছেন বলা হয়েছে, কিন্তু payment account (pay_account) select করা হয়নি");
                }

                // Dr: Supplier (payable কমবে)
                FinanceTransaction::create([
                    'company_code'      => '01',
                    'invoice_no'        => $purchaseNumber,
                    'voucher_no'        => $crVoucherNo,
                    'voucher_date'      => $purchaseDate,
                    'acid'              => $supplierId,
                    'to_acc_name'       => $payAccName,
                    'type'              => 'PV',
                    'amount'            => $transportCost,
                    'balance_type'      => 'Dr',
                    'payment_type'      => 'TRANSPORT',
                    'narration'         => $transportNarration,
                    'transaction_date'  => $purchaseDate,
                    'transaction_by'    => $done_by,
                    'done_by'           => $done_by,
                ]);

                // Cr: Cash/Bank
                FinanceTransaction::create([
                    'company_code'      => '01',
                    'invoice_no'        => $purchaseNumber,
                    'voucher_no'        => $crVoucherNo,
                    'voucher_date'      => $purchaseDate,
                    'acid'              => $payAccountId,
                    'to_acc_name'       => $supplierName,
                    'type'              => 'PV',
                    'amount'            => $transportCost,
                    'balance_type'      => 'Cr',
                    'payment_type'      => 'TRANSPORT',
                    'narration'         => $transportNarration,
                    'transaction_date'  => $purchaseDate,
                    'transaction_by'    => $done_by,
                    'done_by'           => $done_by,
                ]);
            }
        }

        // ----------------- Payment posting (if paid now) -----------------
        if ($givenAmount > 0) {

            if (!$payAccountId) {
                throw new \Exception("Pay account not selected but givenAmount > 0");
            }

            $formatAmount = formatCurrency($givenAmount);
            $narrationParts = [];

            if ($payAccGroupName == 'Bank Account') {
                if ($cheque_type == 'Cheque') {
                    $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $supplierName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Payment Amount:$formatAmount TK";
                } else {
                    $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $supplierName, Through Bank $cheque_type, Payment Amount:$formatAmount TK";
                }
            } else if ($payAccGroupName == 'Mobile Bank') {
                $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $supplierName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Payment Amount:$formatAmount TK";
            } else {
                $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $supplierName, Through Cash, Payment Amount:$formatAmount TK";
            }

            if ($remarks) $narrationParts[] = "Remarks:$remarks";

            $payNarration = implode("\n", $narrationParts);

            FinanceTransaction::create([
                'company_code'      => '01',
                'invoice_no'        => $purchaseNumber,
                'voucher_no'        => $crVoucherNo,
                'voucher_date'      => $purchaseDate,
                'acid'              => $supplierId,
                'to_acc_name'       => $payAccName,
                'type'              => 'PV',
                'amount'            => $givenAmount,
                'balance_type'      => 'Dr',
                'payment_type'      => $payment_type,
                'cheque_no'         => $cheque_no,
                'cheque_date'       => $cheque_date,
                'cheque_type'       => $cheque_type,
                'narration'         => $payNarration,
                'transaction_date'  => $purchaseDate,
                'transaction_by'    => $done_by,
                'done_by'           => $done_by,
            ]);

            FinanceTransaction::create([
                'company_code'      => '01',
                'invoice_no'        => $purchaseNumber,
                'voucher_no'        => $crVoucherNo,
                'voucher_date'      => $purchaseDate,
                'acid'              => $payAccountId,
                'to_acc_name'       => $supplierName,
                'type'              => 'PV',
                'amount'            => $givenAmount,
                'balance_type'      => 'Cr',
                'payment_type'      => $payment_type,
                'cheque_no'         => $cheque_no,
                'cheque_date'       => $cheque_date,
                'cheque_type'       => $cheque_type,
                'narration'         => $payNarration,
                'transaction_date'  => $purchaseDate,
                'transaction_by'    => $done_by,
                'done_by'           => $done_by,
            ]);
        }

        DB::commit();

    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => 'Ops ! Could Not add purchase history. ' . $e->getMessage()]);
    }

    return back()->with([
        'message'    => 'Purchase History Added Successfully!',
        'alert-type' => 'success',
        'invoice'    => $purchaseNumber
    ]);
}

    // Purchase Store -------end------



    // purchaseInvoice List Report details pdf -------start------

     public function purchaseInvoiceReport()
    {
        return view('pages.product.stock.purchase_report_invoice_wise');
    }


    public function purchaseInvoiceDateSearch($startDate, $endDate, $pdf)
{
    $inv = 'PUR';

    $query = Stock::selectRaw('
            stocks.invoice_no,
            COALESCE(stocks.supplier_id, stocks.customer_id) as party_id,
            fa.account_name,
            MIN(stocks.stock_date) as stock_date,
            SUM(stocks.stock_in_discount) as total_discount,
            MIN(stocks.vat_amount) as vat_amount,
            MIN(stocks.inv_discount) as inv_discount,
            SUM(stocks.stock_in_total_amount) as total_amount,
            MAX(stocks.other_cost) as other_cost
        ')
        // ✅ supplier_id অথবা customer_id — যেটাই থাকুক, সেটা দিয়েই finance_accounts এ join হবে
        // account_group_code filter বাদ দেওয়া হলো, কারণ purchase এখন customer বা supplier
        // দুই ধরনের account থেকেই হতে পারে
        ->join('finance_accounts as fa', 'fa.id', '=', DB::raw('COALESCE(stocks.supplier_id, stocks.customer_id)'))
        ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

    if ($startDate && $endDate) {
        $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
    }

    if ($pdf == "list") {
        $purchaseInvoices = $query->groupBy('stocks.invoice_no', DB::raw('COALESCE(stocks.supplier_id, stocks.customer_id)'), 'fa.account_name')
            ->orderBy('stocks.stock_date', 'ASC')
            ->get();
        return response()->json($purchaseInvoices);
    }

    if ($pdf == "pdfurl") {
        $purchaseInvoices = $query->groupBy('stocks.invoice_no', DB::raw('COALESCE(stocks.supplier_id, stocks.customer_id)'), 'fa.account_name')
            ->orderBy('stocks.stock_date', 'ASC')
            ->get();
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;
        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;

        $pdf = PDF::loadView('pages.pdf.purchase_date_invoice_wise_report_pdf', array('dateWisePurchaseSearch' => $purchaseInvoices, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-purchase_date_invoice_wise_report_pdf.pdf');
    }
}

    // purchaseInvoiceReturn
    public function purchaseInvoiceReturn($invoiceNo)
    {
        $products = Product::where('is_purchaseable', 1)->where('status', 1)->get();
        $units = ProductUnit::get();
        // $suppliers = Supplier::where('status', 1)->get();
        $supplierAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '400010001')->get();
        $fromAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->get();
        $stocks = Stock::with(['product', 'unit', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplierFinance = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->select('invoice_no', 'voucher_no', 'voucher_date')->first();
        $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $stocks[0]->supplier_id)->where('balance_type', 'Dr')->select('to_acc_name', 'amount')->first();
        return view('pages.product.stock.purchase_invoice_return', compact('invoiceNo', 'stocks', 'products', 'units', 'supplierAccounts', 'fromAccounts', 'supplierPayment', 'supplierFinance'));
    }

    public function purchaseInvoiceReturnStore(Request $request, $invoiceNo)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'table_product_id' => 'required',
            'voucher_date' => 'required',
            'supplier_id' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $purchaseDate = $request->input('voucher_date');
         $purchaseDate = Carbon::parse($purchaseDate)
        ->setTimeFrom(Carbon::now());
        $returnNetTotalAmount = $request->input('returnNetTotalAmount');
        $netTotalAmount = $request->input('netTotalAmount');
        $givenAmount = $request->input('givenAmount');
        $supplierInvoiceNo = $request->input('supplier_invoice_no');
        $remarks = $request->input('remarks');
        $done_by = Auth::user()->name;

        $supplierId = $request->input('supplier_id');
        $supplierName = FinanceAccount::where('account_status', 1)->where('id', $supplierId)->value('account_name');
        $payAccountId = $request->input('pay_account');
        $payAccName = FinanceAccount::where('account_status', 1)->where('id', $payAccountId)->value('account_name');

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $payAccountId)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        //$payment_type = $request->input('payment_type');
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

        // $crVoucherNo = $request->input('voucher_no');
        // $getPurchaseNumber = $request->input('invoice_no'); // Assuming value is 'PUR000002'
        $getPurchaseNumber = $invoiceNo; // Assuming value is 'PUR000002'
        $purchaseNumber = str_replace('PUR', 'RTP', $getPurchaseNumber);
        // dd($purchaseNumber);


        DB::beginTransaction();
        try {
            // get voucher_no
            $crVoucher = DB::table('invoiceno')->first('cr_voucher_no');
            $getCrVoucherNo = $crVoucher->cr_voucher_no;
            $crVoucherNo = '01PV' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'cr_voucher_no' => $getCrVoucherNo + 1,
            ]);

            // $purchaseNo = DB::table('invoiceno')->first('purchase_no');
            // $getPurchaseNo = $purchaseNo->purchase_no;
            // $purchaseNumber = 'PUR' . str_pad($getPurchaseNo, 6, '0', STR_PAD_LEFT);
            // DB::table('invoiceno')->update([
            //     'purchase_no' => $getPurchaseNo + 1,
            // ]);

            foreach ($request->get('table_product_id') as $key => $productId) {
                $stockIn = new Stock();
                $stockQuantity = $request->input('table_product_quantity')[$key];
                $stockReturnQuantity = $request->input('table_product_return_quantity')[$key];
                $stockPrice = $request->input('table_product_price')[$key];
                $stockDiscount = $request->input('table_product_discount')[$key];
                $stockTotal = $request->input('table_product_cart_amount')[$key];
                $stockReturnTotal = $request->input('table_product_return_cart_amount')[$key];
                // dd($stockReturnTotal);
                $product = Product::find($productId);
                $productName = $product ? $product->product_name : 'Unknown Product';

                if ($stockReturnQuantity > 0) {
                    $stockIn->invoice_no = $purchaseNumber;
                    $stockIn->stock_type = 'Out';
                    $stockIn->stock_date = $purchaseDate;
                    $stockIn->product_id = $request->input('table_product_id')[$key];
                    $stockIn->supplier_id = $supplierId;
                    $stockIn->supplier_invoice_no = $supplierInvoiceNo;
                    $stockIn->stock_in_quantity = 0;
                    $stockIn->stock_out_quantity = $stockReturnQuantity;
                    $stockIn->stock_out_unit_price = $stockPrice;
                    $stockIn->stock_out_discount = $stockDiscount;
                    $stockIn->stock_out_total_amount = $stockReturnTotal; //$stockTotal;
                    $stockIn->status = 1;
                    $stockIn->remarks = $remarks;
                    $stockIn->done_by = $done_by;

                    // dd($stockIn);
                    $stockIn->save();
                    $purchaseProductData[] = "Name:$productName, Qty:$stockReturnQuantity X $stockPrice, Total:$stockReturnTotal\n";
                }
            }
            $purchaseProductData_string = implode("\n", $purchaseProductData);
            echo $purchaseProductData_string;
            $purchaseNarration = 'Invoice No:' . $purchaseNumber . ', ' . $purchaseProductData_string;

            $financeTransaction = FinanceTransaction::create([
                'company_code' => '01',
                'invoice_no' => $purchaseNumber,
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $purchaseDate,
                'acid' => $GLOBALS['PurchaseAccountID'],
                'to_acc_name' => $supplierName,
                'type' => 'PR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Cr',
                'narration' => $purchaseNarration,
                'transaction_date' => $purchaseDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            $financeTransaction2 = FinanceTransaction::create([
                'company_code' => '01',
                'invoice_no' => $purchaseNumber,
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $purchaseDate,
                'acid' => $supplierId,
                'to_acc_name' => $GLOBALS['PurchaseAccountName'],
                'type' => 'PR',
                'amount' => $returnNetTotalAmount,
                'balance_type' => 'Dr',
                'narration' => $purchaseNarration,
                'transaction_date' => $purchaseDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add purchase history. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Purchase History Added Successfully!',
            'alert-type' => 'success',
            'invoice' => $purchaseNumber
        ]);
    }

    public function purchaseInvoiceReturnList()
    {
        return view('pages.product.stock.purchase_return_invoice_wise');
    }

    public function purchaseInvoiceReturnListSearch($startDate, $endDate, $pdf)
    {
        $inv = 'RTP';
        $query = Stock::selectRaw('stocks.invoice_no, stocks.supplier_id, fa.account_name, MIN(stocks.stock_date) as stock_date, SUM(stocks.stock_out_discount) as total_discount, SUM(stocks.stock_out_total_amount) as total_amount')
            ->join('finance_accounts as fa', function ($join) {
                $join->on('stocks.supplier_id', '=', 'fa.id')
                    ->where('fa.account_group_code', '=', '400010001'); // Account Payable code 400010001 use supplier
            })
            ->where('stocks.invoice_no', 'LIKE', '%' . $inv . '%');

        if ($startDate && $endDate) {
            // Assuming $startDate and $endDate are in the format 'YYYY-MM-DD'
            $query->whereRaw('DATE(stocks.stock_date) BETWEEN ? AND ?', [$startDate, $endDate]);
        }

        if ($pdf == "list") {
            $purchaseInvoices = $query->groupBy('stocks.invoice_no', 'stocks.supplier_id', 'fa.account_name')
                ->orderBy('stocks.stock_date', 'ASC')
                ->get();
            return response()->json($purchaseInvoices);
        }
        if ($pdf == "pdfurl") {
            $purchaseInvoices = $query->groupBy('stocks.invoice_no', 'stocks.supplier_id', 'fa.account_name')
                ->orderBy('stocks.id', 'ASC')
                ->get();
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;

            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.purchase_date_invoice_wise_return_report_pdf', array('dateWisePurchaseSearch' => $purchaseInvoices, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-purchase_date_invoice_wise_report_pdf.pdf');
        }
    }

    public function purchaseReturnInvoiceDetails($invoiceNo)
    {
        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoiceNo)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->whereNull('payment_type')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();
        return view('pages.product.stock.purchase_return_invoice_details', compact('stocks'));
    }

    public function purchaseReturnInvoiceDetailsPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile'] = $companySetting->company_mobile;

        $stocks = Stock::with(['product', 'supplier_finance_account'])->where('invoice_no', $invoices)->get();
        $supplier_ids = $stocks->pluck('supplier_id')->unique();
        $acid = $supplier_ids->first();
        // $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('amount')->first();
        // $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)->where('acid', $acid)->where('balance_type', 'Dr')->pluck('narration')->first();

        $pdf = PDF::loadView('pages.pdf.purchase_return_invoice_wise_pdf', array('stocks' => $stocks, 'invoices' => $invoices, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-purchase_report.pdf');
    }

    // purchaseInvoiceEdit
    public function purchaseInvoiceEdit($invoiceNo)
{
    $warehouses = Warehouse::where('status', 1)->get();
    $products = Product::where('is_purchaseable', 1)->where('status', 1)->get();
    $units = ProductUnit::get();

    $supplierAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '400010001')
        ->get();

    $customerAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', '!=', '400010001')
        ->get();

    $fromAccounts = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', 'like', '10002%')
        ->whereNotIn('account_group_code', ['100020001'])
        ->get();

    $stocks = Stock::with(['product', 'unit', 'supplier_finance_account', 'customer_finance_account'])
        ->where('invoice_no', $invoiceNo)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->with([
            'message' => 'Invoice not found',
            'alert-type' => 'danger'
        ]);
    }

    $partyId = $stocks[0]->supplier_id ?? $stocks[0]->customer_id;
    $partyType = $stocks[0]->supplier_id ? 'supplier' : 'customer';

    $supplierFinance = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->select('voucher_no', 'voucher_date')
        ->first();

    $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where('acid', $partyId)
    ->where('balance_type', 'Dr')
    ->whereNotNull('payment_type')
    ->where('payment_type', '!=', '')
    // ✅ TRANSPORT entry বাদ দিন — এটা real payment না
    ->where(function ($q) {
        $q->whereNull('invoice_type')
          ->orWhere('invoice_type', '!=', 'TRANSPORT');
    })
    ->where('narration', 'not like', '%Transport Cost, Paid By:%') // পুরনো ডেটার জন্য fallback safety
    ->select('to_acc_name', 'amount')
    ->first();

    $transportTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
    ->where(function ($q) {
        $q->where('invoice_type', 'TRANSPORT')
          ->orWhere('narration', 'like', '%Transport Cost, Paid By:%'); // পুরনো null invoice_type ডেটার জন্য fallback
    })
    ->where('balance_type', 'Dr')
    ->first();

$transportCost = $transportTxn->amount ?? 0;

$transportPaidBy = 'self';
if ($transportTxn && str_contains($transportTxn->narration, 'Paid By: Supplier')) {
    $transportPaidBy = 'supplier';
}

    $transportCost = $transportTxn->amount ?? 0;

    $transportPaidBy = 'self';
    if ($transportTxn && $transportTxn->acid == $GLOBALS['PurchaseAccountID']) {
        $transportPaidBy = 'supplier';
    }

    return view('pages.product.stock.purchase_invoice_edit', compact(
        'invoiceNo',
        'warehouses',
        'stocks',
        'products',
        'units',
        'supplierAccounts',
        'customerAccounts',
        'fromAccounts',
        'supplierPayment',
        'supplierFinance',
        'partyId',
        'partyType',
        'transportCost',
        'transportPaidBy'
    ));
}
    public function purchaseInvoiceUpdate(Request $request, $invoiceNo)
{
    $validator = Validator::make($request->all(), [
        'supplier_id' => 'required',
        'givenAmount' => 'required',
        'table_product_id' => 'required',
        'transport_cost' => 'nullable|numeric|min:0',
        'transport_paid_by' => 'nullable|in:self,supplier',
        'customer_type' => 'nullable|in:supplier,customer',
    ]);
    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    $purchaseNumber = $invoiceNo;
    $createdAt = $request->input('created_at');
    $crVoucherNo = $request->input('voucher_no');
    $purchaseDate = $request->input('voucher_date');
    $purchaseDate = Carbon::parse($purchaseDate)->setTimeFrom(Carbon::now());
    $supplierInvoiceNo = $request->input('supplier_invoice_no');

    // ✅ party (supplier অথবা customer)
    $partyId = (int) $request->input('supplier_id');
    $partyType = $request->input('customer_type', 'supplier'); // default supplier রাখা হলো ব্যাকওয়ার্ড কম্প্যাটিবিলিটির জন্য

    $partyName = FinanceAccount::where('account_status', 1)->where('id', $partyId)->value('account_name');

    $payAccountId = $request->input('pay_account');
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

    $vatRate = (float) $request->input('vatRate', 0);
    $invDiscount = (float) $request->input('invDiscount', 0);
    $transportCost = (float) $request->input('transport_cost', 0);
    $transportPaidBy = $request->input('transport_paid_by', 'self');

    $givenAmount = (float) $request->input('givenAmount', 0);
    $remarks = $request->input('remarks');
    $done_by = Auth::user()->name;

    $cheque_type = $request->input('cheque_type');
    $cheque_no = $request->input('cheque_no');
    $cheque_date = $request->input('cheque_date');
    $mobile_bank_name = $request->input('mobile_bank_name');
    $mobile_number = $request->input('mobile_number');
    $transaction_id = $request->input('transaction_id');

    DB::beginTransaction();
    try {
        // ✅ পুরনো সব stock + finance_transactions মুছে নতুন করে বসানো হবে (একই transaction এর ভেতরে)
        Stock::where('invoice_no', $invoiceNo)->delete();
        FinanceTransaction::where('invoice_no', $invoiceNo)->delete();

        // ----------------- totals -----------------
        $grossProductTotal = 0.0;
        $purchaseProductData = [];

        foreach ($request->get('table_product_id') as $key => $productId) {
            $stockIn = new Stock();
            $warehouseId = $request->input('warehouse_id')[$key];
            $stockQuantity = (float) $request->input('table_product_quantity')[$key];
            $stockPrice = (float) $request->input('table_product_price')[$key];
            $stockDiscount = (float) $request->input('table_product_discount')[$key];
            $stockTotal = (float) $request->input('table_product_cart_amount')[$key];

            $grossProductTotal += $stockTotal;

            $product = Product::find($productId);
            $productName = $product ? $product->product_name : 'Unknown Product';

            $stockIn->warehouse_id = $warehouseId;
            $stockIn->invoice_no = $purchaseNumber;
            $stockIn->stock_type = 'In';
            $stockIn->stock_date = $purchaseDate;
            $stockIn->product_id = $productId;

            // ✅ party type অনুযায়ী supplier_id / customer_id set
            if ($partyType === 'supplier') {
                $stockIn->supplier_id = $partyId;
                $stockIn->customer_id = null;
            } else {
                $stockIn->customer_id = $partyId;
                $stockIn->supplier_id = null;
            }

            $stockIn->supplier_invoice_no = $supplierInvoiceNo;
            $stockIn->stock_in_quantity = $stockQuantity;
            $stockIn->stock_out_quantity = 0;
            $stockIn->stock_in_unit_price = $stockPrice;
            $stockIn->stock_in_discount = $stockDiscount;
            $stockIn->stock_in_total_amount = $stockTotal;

            $stockIn->vat_rate = $vatRate;
            $stockIn->inv_discount = $invDiscount;

            // ✅ শুধু reference রাখার জন্য (ledger হিসাবে এখন আর ব্যবহার হয় না)
            $stockIn->other_cost = $transportCost;

            $stockIn->status = 1;
            $stockIn->remarks = $remarks;
            $stockIn->done_by = $done_by;
            $stockIn->created_at = $createdAt;
            $stockIn->save();

            $purchaseProductData[] = "Name:$productName, Qty:$stockQuantity X $stockPrice, Total:$stockTotal";
        }

        // ----------------- invoice calculation -----------------
        $vatAmountCalc = round(($vatRate / 100) * $grossProductTotal, 2);
        $subtotalWithVat = round($grossProductTotal + $vatAmountCalc, 2);
        $afterDiscount = round($subtotalWithVat - $invDiscount, 2);

        // ✅ Transport cost কখনোই netPayable এ যোগ হবে না — সবসময় আলাদা entry
        $netPayableCalc = round($afterDiscount, 2);
        if ($netPayableCalc < 0) $netPayableCalc = 0;

        $purchaseProductData_string = implode("\n", $purchaseProductData);
        $purchaseNarration = 'Invoice No:' . $purchaseNumber . "\n"
            . $purchaseProductData_string
            . "\nVAT Rate: $vatRate%"
            . "\nVAT Amount: " . number_format($vatAmountCalc, 2)
            . "\nInvoice Discount: " . number_format($invDiscount, 2)
            . "\nTransport Cost: " . number_format($transportCost, 2) . " (Paid By: " . ucfirst($transportPaidBy) . ")"
            . ($remarks ? ("\nRemarks: " . $remarks) : "");

        // ----------------- Main Purchase Ledger -----------------
        FinanceTransaction::create([
            'company_code' => '01',
            'invoice_no' => $purchaseNumber,
            'voucher_no' => $crVoucherNo,
            'voucher_date' => $purchaseDate,
            'acid' => $GLOBALS['PurchaseAccountID'],
            'to_acc_name' => $partyName,
            'type' => 'PV',
            'amount' => $netPayableCalc,
            'balance_type' => 'Dr',
            'narration' => $purchaseNarration,
            'transaction_date' => $purchaseDate,
            'transaction_by' => $done_by,
            'done_by' => $done_by,
        ]);

        FinanceTransaction::create([
            'company_code' => '01',
            'invoice_no' => $purchaseNumber,
            'voucher_no' => $crVoucherNo,
            'voucher_date' => $purchaseDate,
            'acid' => $partyId,
            'to_acc_name' => $GLOBALS['PurchaseAccountName'],
            'type' => 'PV',
            'amount' => $netPayableCalc,
            'balance_type' => 'Cr',
            'narration' => $purchaseNarration,
            'transaction_date' => $purchaseDate,
            'transaction_by' => $done_by,
            'done_by' => $done_by,
        ]);

        // ============================================================
        // ✅ TRANSPORT COST POSTING (সবসময় আলাদা)
        // ============================================================
        if ($transportCost > 0) {

            $transportNarration = "Invoice No:$purchaseNumber, Transport Cost, Paid By: "
                . ucfirst($transportPaidBy) . ", Amount:" . number_format($transportCost, 2) . " TK"
                . ($remarks ? ("\nRemarks: " . $remarks) : "");

            if ($transportPaidBy === 'supplier') {

                FinanceTransaction::create([
                    'company_code' => '01',
                    'invoice_no' => $purchaseNumber,
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $purchaseDate,
                    'acid' => $GLOBALS['PurchaseAccountID'],
                    'to_acc_name' => $partyName,
                    'type' => 'PV',
                    'invoice_type' => 'TRANSPORT',
                    'amount' => $transportCost,
                    'balance_type' => 'Dr',
                    'narration' => $transportNarration,
                    'transaction_date' => $purchaseDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                FinanceTransaction::create([
                    'company_code' => '01',
                    'invoice_no' => $purchaseNumber,
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $purchaseDate,
                    'acid' => $partyId,
                    'to_acc_name' => $GLOBALS['PurchaseAccountName'],
                    'type' => 'PV',
                    'invoice_type' => 'TRANSPORT',
                    'amount' => $transportCost,
                    'balance_type' => 'Cr',
                    'narration' => $transportNarration,
                    'transaction_date' => $purchaseDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

            } else {
                if (!$payAccountId) {
                    throw new \Exception("Transport cost self দিয়েছেন বলা হয়েছে, কিন্তু payment account select করা হয়নি");
                }

                FinanceTransaction::create([
                    'company_code' => '01',
                    'invoice_no' => $purchaseNumber,
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $purchaseDate,
                    'acid' => $partyId,
                    'to_acc_name' => $payAccName,
                    'type' => 'PV',
                    'invoice_type' => 'TRANSPORT',
                    'amount' => $transportCost,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'narration' => $transportNarration,
                    'transaction_date' => $purchaseDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);

                FinanceTransaction::create([
                    'company_code' => '01',
                    'invoice_no' => $purchaseNumber,
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $purchaseDate,
                    'acid' => $payAccountId,
                    'to_acc_name' => $partyName,
                    'type' => 'PV',
                    'invoice_type' => 'TRANSPORT',
                    'amount' => $transportCost,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'narration' => $transportNarration,
                    'transaction_date' => $purchaseDate,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]);
            }
        }

        // ----------------- Payment posting (if paid now) -----------------
        if ($givenAmount > 0) {

            if (!$payAccountId) {
                throw new \Exception("Pay account not selected but givenAmount > 0");
            }

            $formatAmount = formatCurrency($givenAmount);
            $narrationParts = [];

            if ($payAccGroupName == 'Bank Account') {
                if ($cheque_type == 'Cheque') {
                    $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $partyName, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Payment Amount:$formatAmount TK";
                } else {
                    $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $partyName, Through Bank $cheque_type, Payment Amount:$formatAmount TK";
                }
            } else if ($payAccGroupName == 'Mobile Bank') {
                $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $partyName, Through Mobile Bank $mobile_bank_name, Mobile Number:$mobile_number, Transaction ID:$transaction_id, Payment Amount:$formatAmount TK";
            } else {
                $narrationParts[] = "Invoice No:$purchaseNumber, $payAccName Payment To: $partyName, Through Cash, Payment Amount:$formatAmount TK";
            }

            if ($remarks) $narrationParts[] = "Remarks:$remarks";
            $payNarration = implode("\n", $narrationParts);

            FinanceTransaction::create([
                'company_code' => '01',
                'invoice_no' => $purchaseNumber,
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $purchaseDate,
                'acid' => $partyId,
                'to_acc_name' => $payAccName,
                'type' => 'PV',
                'amount' => $givenAmount,
                'balance_type' => 'Dr',
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $purchaseDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);

            FinanceTransaction::create([
                'company_code' => '01',
                'invoice_no' => $purchaseNumber,
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $purchaseDate,
                'acid' => $payAccountId,
                'to_acc_name' => $partyName,
                'type' => 'PV',
                'amount' => $givenAmount,
                'balance_type' => 'Cr',
                'payment_type' => $payment_type,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'narration' => $payNarration,
                'transaction_date' => $purchaseDate,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
            ]);
        }

        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => 'Ops ! Could Not update purchase history. ' . $e->getMessage()]);
    }

    return back()->with([
        'message' => 'Purchase History Updated Successfully!',
        'alert-type' => 'success',
        'invoice' => $purchaseNumber
    ]);
}
    public function purchaseInvoiceSingleRowDestroy($id)
    {

        $stock = Stock::find($id);
        $invoice_no = $stock->invoice_no;
        $financeTransaction = FinanceTransaction::where('invoice_no', $invoice_no)->first();
        dd($financeTransaction);
        if ($stock) {
            $stock->delete();
            return back()->with([
                'message' => 'Successfully deleted!',
                'alert-type' => 'success'
            ]);
        }
    }

public function purchaseInvoiceDetails($invoiceNo)
{
    $stocks = Stock::with(['product', 'supplier_finance_account', 'customer_finance_account'])
        ->where('invoice_no', $invoiceNo)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->with([
            'message' => 'Invoice not found',
            'alert-type' => 'danger'
        ]);
    }

    // ✅ Party info — supplier_id অথবা customer_id, যেটাই set আছে সেটাই ব্যবহার হবে
    $partyId = $stocks[0]->supplier_id ?? $stocks[0]->customer_id;

    $partyAccount = $stocks[0]->supplier_id
        ? $stocks[0]->supplier_finance_account
        : $stocks[0]->customer_finance_account;

    $partyName = optional($partyAccount)->account_name ?? '';

    // invoice effect (this invoice)
    $invoiceEffect = (float) FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->sum(DB::raw("
            CASE 
                WHEN balance_type='Cr' THEN -amount
                WHEN balance_type='Dr' THEN amount
                ELSE 0 END
        "));

    $firstInvoiceTxId = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->min('id');

    $prevBalance = (float) FinanceTransaction::where('acid', $partyId)
        ->when($firstInvoiceTxId, fn($q) => $q->where('id', '<', $firstInvoiceTxId))
        ->sum(DB::raw("
            CASE 
                WHEN balance_type='Cr' THEN -amount
                WHEN balance_type='Dr' THEN amount
                ELSE 0 END
        "));

    $currentBalance = $prevBalance + $invoiceEffect;

    // -----------------------------
    // ✅ Paid amount — TRANSPORT entry বাদ দিয়ে খুঁজতে হবে,
    // নাহলে self-paid transport cost ভুল করে "Paid Amount" হিসেবে দেখাবে
    // -----------------------------
    $supplierPayment = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->where('balance_type', 'Dr')
        ->whereNotNull('payment_type')
        ->where('payment_type', '!=', '')
        ->where(function ($q) {
            $q->whereNull('invoice_type')
              ->orWhere('invoice_type', '!=', 'TRANSPORT');
        })
        // পুরনো ডেটার জন্য fallback safety (যেখানে invoice_type null থেকে গেছে)
        ->where('narration', 'not like', '%Transport Cost, Paid By:%')
        ->pluck('amount')
        ->first();

    // ✅ Transport cost আলাদাভাবে বের করা — self বা supplier যেটাই হোক
    $transportTxn = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->where('balance_type', 'Dr')
        ->where(function ($q) {
            $q->where('invoice_type', 'TRANSPORT')
              ->orWhere('narration', 'like', '%Transport Cost, Paid By:%');
        })
        ->first();

    $transportCost = $transportTxn->amount ?? 0;
    $transportPaidBy = ($transportTxn && str_contains($transportTxn->narration, 'Paid By: Supplier'))
        ? 'supplier'
        : 'self';

    // Narration
    $paymentNarration = FinanceTransaction::where('invoice_no', $invoiceNo)
        ->where('acid', $partyId)
        ->where('to_acc_name', $partyName)
        ->value('narration');

    return view('pages.product.stock.purchase_report_invoice_details', compact(
        'stocks',
        'supplierPayment',
        'paymentNarration',
        'prevBalance',
        'invoiceEffect',
        'currentBalance',
        'transportCost',
        'transportPaidBy'
    ))->with('supplierName', $partyName)
      ->with('supplierId', $partyId);
}
  public function purchaseInvoiceDetailsPdf($invoices)
{
    $companySetting = CompanySetting::where('status', 1)
        ->orderBy('id', 'desc')
        ->first();

    $data = [
        'company_name'     => $companySetting->company_name ?? '',
        'company_address'  => $companySetting->company_address ?? '',
        'company_logo_one' => $companySetting->company_logo_one ?? '',
        'company_mobile'   => $companySetting->company_mobile ?? '',
    ];

    // ✅ supplier + customer দুটো relation-ই eager load
    $stocks = Stock::with(['product', 'supplier_finance_account', 'customer_finance_account'])
        ->where('invoice_no', $invoices)
        ->get();

    if ($stocks->isEmpty()) {
        return back()->withErrors(['error' => 'No data found for this invoice.']);
    }

    // ✅ supplier_id অথবা customer_id — যেটাই set আছে
    $partyId = $stocks[0]->supplier_id ?? $stocks[0]->customer_id;

    $partyAccount = $stocks[0]->supplier_id
        ? $stocks[0]->supplier_finance_account
        : $stocks[0]->customer_finance_account;

    // invoice effect
    $invoiceEffect = (float) FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $partyId)
        ->sum(DB::raw("
            CASE 
                WHEN balance_type='Cr' THEN -amount
                WHEN balance_type='Dr' THEN amount
                ELSE 0 
            END
        "));

    $firstInvoiceTxId = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $partyId)
        ->min('id');

    $prevBalance = (float) FinanceTransaction::where('acid', $partyId)
        ->when($firstInvoiceTxId, fn($q) => $q->where('id', '<', $firstInvoiceTxId))
        ->sum(DB::raw("
            CASE 
                WHEN balance_type='Cr' THEN -amount
                WHEN balance_type='Dr' THEN amount
                ELSE 0 
            END
        "));

    $currentBalance = $prevBalance + $invoiceEffect;

    // -----------------------------
    // ✅ Paid amount — TRANSPORT entry বাদ দিয়ে খুঁজতে হবে
    // -----------------------------
    $supplierPayment = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $partyId)
        ->where('balance_type', 'Dr')
        ->whereNotNull('payment_type')
        ->where('payment_type', '!=', '')
        ->where(function ($q) {
            $q->whereNull('invoice_type')
              ->orWhere('invoice_type', '!=', 'TRANSPORT');
        })
        // পুরনো ডেটার জন্য fallback safety
        ->where('narration', 'not like', '%Transport Cost, Paid By:%')
        ->value('amount');

    // ✅ Transport cost আলাদাভাবে বের করা
    $transportTxn = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $partyId)
        ->where('balance_type', 'Dr')
        ->where(function ($q) {
            $q->where('invoice_type', 'TRANSPORT')
              ->orWhere('narration', 'like', '%Transport Cost, Paid By:%');
        })
        ->first();

    $transportCost = $transportTxn->amount ?? 0;
    $transportPaidBy = ($transportTxn && str_contains($transportTxn->narration, 'Paid By: Supplier'))
        ? 'supplier'
        : 'self';

    $paymentNarration = FinanceTransaction::where('invoice_no', $invoices)
        ->where('acid', $partyId)
        ->where('balance_type', 'Dr')
        ->where(function ($q) {
            $q->whereNull('invoice_type')
              ->orWhere('invoice_type', '!=', 'TRANSPORT');
        })
        ->where('narration', 'not like', '%Transport Cost, Paid By:%')
        ->value('narration');

    // ✅ Blade render
    $html = view('pages.pdf.purchase_report_invoice_wise_pdf', [
        'stocks'           => $stocks,
        'prevBalance'      => $prevBalance,
        'currentBalance'   => $currentBalance,
        'invoices'         => $invoices,
        'supplierPayment'  => $supplierPayment,
        'paymentNarration' => $paymentNarration,
        'partyAccount'     => $partyAccount,
        'transportCost'    => $transportCost,     // ✅ নতুন
        'transportPaidBy'  => $transportPaidBy,   // ✅ নতুন
        'data'             => $data
    ])->render();

    // ✅ mPDF CONFIG (অপরিবর্তিত)
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];

    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'fontDir' => array_merge($fontDirs, [public_path('fonts')]),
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
    $mpdf->SetDisplayMode('fullpage');

    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-purchase-invoice.pdf';

    return response($mpdf->Output($filename, 'I'), 200)
        ->header('Content-Type', 'application/pdf');
}
    // purchaseInvoice List Report details pdf -------end------

    // Supplier Wise List Report details pdf -------start------
    
    public function purchaseReportSupplierWise(Request $request)
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
                $acNames = FinanceAccount::where('account_status', 1)
    ->whereIn('account_group_code', ['400010001'])
    ->orderBy('id', 'desc')
    ->get(['id', 'account_name', 'account_address']);
        return view('pages.product.stock.purchase_report_supplier_wise', compact('acNames', 'startDate', 'endDate'));
    }

    
    // supplier wise purchase report
    public function purchaseReportSupplierWiseSearch($startDate, $endDate, $acNameID, $pdf)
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
            inner join finance_accounts as fa on ft.acid=fa.id and fa.account_group_code='400010001'
            WHERE ft.type='PV' AND ft.transaction_date BETWEEN '$startDate' and '$endDate' and ( fa.id= $acNameID or $acNameID=0)
            ORDER BY ft.transaction_date
        ";
        $dateWisePurchaseSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('invoice_no', 'voucher_no', 'voucher_date', 'transaction_date', 'account_name', 'account_mobile', 'account_address', 'narration', 'type', 'balance_type', 'amount')
            ->get();
        if ($pdf == "list") {
            return response()->json($dateWisePurchaseSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $pdf = PDF::loadView('pages.pdf.purchase_report_supplier_wise_pdf', array('dateWisePurchaseSearch' => $dateWisePurchaseSearch, 'data' => $data));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-purchase_report_supplier_wise_pdf.pdf');
        }
    }
    // Supplier Wise List Report details pdf -------end------
}
