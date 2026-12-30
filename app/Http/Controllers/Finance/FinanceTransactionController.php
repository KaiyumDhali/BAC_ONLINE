<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\FinanceAccount;
use App\Models\FinanceGroup;
use App\Models\FinanceTransaction;
use App\Models\CustomerType;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Validator;
use Auth;
use App\Providers\AppServiceProvider;
use NumberFormatter;
use Rmunate\Utilities\SpellNumber;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class FinanceTransactionController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read finance transaction|write finance transaction|create finance transaction', ['only' => ['index', 'show']]);
        $this->middleware('permission:create finance transaction', ['only' => ['create', 'store']]);
        $this->middleware('permission:write finance transaction', ['only' => ['edit', 'update', 'destroy']]);

        $this->middleware('permission:read received voucher|write received voucher|create received voucher', ['only' => ['receivedVoucher', 'receivedVoucherDateSearch']]);
        $this->middleware('permission:create received voucher', ['only' => ['receivedVoucherStore']]);

        $this->middleware('permission:read payment voucher|write payment voucher|create payment voucher', ['only' => ['paymentVoucher', 'paymentVoucherDateSearch']]);
        $this->middleware('permission:create payment voucher', ['only' => ['paymentVoucherStore']]);

        $this->middleware('permission:read general ledger', ['only' => ['generalLedger', 'generalLedgerSearch']]);
    }


    public function summaryReportFull()
    {
        // $warehouseId = 0;
        // $productId = 0;
        $startDate = '1900-01-01';
        $endDate = '2025-12-31';
        // $getTotalSummeryReport = DB::connection()->select("CALL sp_GetTotalSummeryReport(?, ?)", array($startDate, $endDate));
        // $getTotalPurchaseReport = DB::connection()->select("CALL sp_GetTotalPurchaseReport(?, ?)", array($startDate, $endDate));
        $getTotalSalesReport = DB::connection()->select("CALL sp_GetTotalSalesReport(?, ?)", array($startDate, $endDate));
        // $getTotalExpenseReport = DB::connection()->select("CALL sp_GetTotalExpenseReport(?, ?)", array($startDate, $endDate));
        // $getTotalProfit = DB::connection()->select("CALL sp_TotalProfit(?, ?)", array($startDate, $endDate));

        

        // dd($getTotalSalesReport[0]->total_sales_amount);


        // $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));
        // $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));

        // $total_balance_value_finish = 0;

        // foreach ($stockReportFinishGoodWise as $stockReportFinishGoodWiseAll) {
        //     $finish_purchase_price = $stockReportFinishGoodWiseAll->purchase_price;
        //     $finish_balance_qty = $stockReportFinishGoodWiseAll->TotQty - $stockReportFinishGoodWiseAll->OutQty;
        //     $finish_balance_value = $finish_purchase_price * $finish_balance_qty;
        //     $total_balance_value_finish += $finish_balance_value;
        // }

        // $total_balance_value_raw = 0;

        // foreach ($stockReportMaterialWise as $stockReportMaterialWiseAll) {
        //     $raw_purchase_price = $stockReportMaterialWiseAll->purchase_price;
        //     $raw_balance_qty = $stockReportMaterialWiseAll->TotQty - $stockReportMaterialWiseAll->OutQty;
        //     $raw_balance_value = $raw_purchase_price * $raw_balance_qty;
        //     $total_balance_value_raw += $raw_balance_value;
        // }

        // $total_stock_balance=$total_balance_value_finish+$total_balance_value_raw;

        // $rawMaterialConsumptionReport = DB::connection()->select("CALL GetStockConsumptionReport(?, ?)", array($startDate, $endDate));
        // $modhumotiBankDeposit = DB::connection()->select("CALL sp_ModhumotiBankDeposit(?, ?)", array($startDate, $endDate));


        // dd($modhumotiBankDeposit);


        return view('pages.finance.report.summery_report_full');
    }

    public function summaryReportFullSearch($startDate, $endDate, $pdf)
    {
        $warehouseId = 0;
        $productId = 0;

        $factoryWarehouseId = 1;
        $dhakaWarehouseId = 2;

        // $getTotalSummeryReport = DB::connection()->select("CALL sp_GetTotalSummeryReport(?, ?)", array($startDate, $endDate));genera

        $getTotalPurchaseReport = DB::connection()->select("CALL sp_GetTotalPurchaseReport(?, ?)", array($startDate, $endDate));

        $getTotalSalesReport = DB::connection()->select("CALL sp_GetTotalSalesReport(?, ?)", array($startDate, $endDate));
        $getTotalExpenseReport = DB::connection()->select("CALL sp_GetTotalExpenseReport(?, ?)", array($startDate, $endDate));
        $getTotalProfit = DB::connection()->select("CALL sp_TotalProfit(?, ?)", array($startDate, $endDate));

        $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId, 0, 0, 0));
        $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));

        $stockReportFinishGoodWiseFactory = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?, ?, ?, ?)", array($startDate, $endDate, $factoryWarehouseId, $productId, 0, 0, 0));
        $stockReportFinishGoodWiseDhaka = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?, ?, ?, ?)", array($startDate, $endDate, $dhakaWarehouseId, $productId, 0, 0, 0));
        $stockReportMaterialWiseFactory = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $factoryWarehouseId, $productId));
        $stockReportMaterialWiseDhaka = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $dhakaWarehouseId, $productId));

        $rawMaterialConsumptionReport = DB::connection()->select("CALL GetStockConsumptionReport(?, ?)", array($startDate, $endDate));

        $modhumotiBankDeposit = DB::connection()->select("CALL sp_ModhumotiBankDeposit(?, ?)", array($startDate, $endDate));
        $shajalalBankDeposit = DB::connection()->select("CALL sp_ShajalalBankDeposit(?, ?)", array($startDate, $endDate));


        $totalPurchaseAmountSum = 0;
        foreach ($getTotalPurchaseReport as $getTotalPurchaseReportAll) {

            $totalWithVatAmount = $getTotalPurchaseReportAll->stock_in_total_amount + $getTotalPurchaseReportAll->vat_amount;
            $totalPurchaseAmountSum += $totalWithVatAmount - $getTotalPurchaseReportAll->inv_discount;
        }


        $total_balance_value_finish_factory = 0;
        $total_balance_value_finish_dhaka = 0;

        foreach ($stockReportFinishGoodWiseFactory as $stockReportFinishGoodWiseFactoryAll) {
            $finish_purchase_price_factory = $stockReportFinishGoodWiseFactoryAll->purchase_price;
            $finish_balance_qty_factory = $stockReportFinishGoodWiseFactoryAll->TotQty - $stockReportFinishGoodWiseFactoryAll->OutQty;
            $finish_balance_value_factory = $finish_purchase_price_factory * $finish_balance_qty_factory;
            $total_balance_value_finish_factory += $finish_balance_value_factory;
        }

        foreach ($stockReportFinishGoodWiseDhaka as $stockReportFinishGoodWiseDhakaAll) {
            $finish_purchase_price_dhaka = $stockReportFinishGoodWiseDhakaAll->purchase_price;
            $finish_balance_qty_dhaka = $stockReportFinishGoodWiseDhakaAll->TotQty - $stockReportFinishGoodWiseDhakaAll->OutQty;
            $finish_balance_value_dhaka = $finish_purchase_price_dhaka * $finish_balance_qty_dhaka;
            $total_balance_value_finish_dhaka += $finish_balance_value_dhaka;
        }


        $total_balance_value_raw_factory = 0;
        $total_balance_value_raw_dhaka = 0;

        foreach ($stockReportMaterialWiseFactory as $stockReportMaterialWiseFactoryAll) {
            $raw_purchase_price_factory = $stockReportMaterialWiseFactoryAll->purchase_price;
            $raw_balance_qty_factory = $stockReportMaterialWiseFactoryAll->TotQty - $stockReportMaterialWiseFactoryAll->OutQty;
            $raw_balance_value_factory = $raw_purchase_price_factory * $raw_balance_qty_factory;
            $total_balance_value_raw_factory += $raw_balance_value_factory;
        }

        foreach ($stockReportMaterialWiseDhaka as $stockReportMaterialWiseDhakaAll) {
            $raw_purchase_price_dhaka = $stockReportMaterialWiseDhakaAll->purchase_price;
            $raw_balance_qty_dhaka = $stockReportMaterialWiseDhakaAll->TotQty - $stockReportMaterialWiseDhakaAll->OutQty;
            $raw_balance_value_dhaka = $raw_purchase_price_dhaka * $raw_balance_qty_dhaka;
            $total_balance_value_raw_dhaka += $raw_balance_value_dhaka;
        }


        // ======================================================================================================



        $total_balance_value_finish = 0;

        foreach ($stockReportFinishGoodWise as $stockReportFinishGoodWiseAll) {
            $finish_purchase_price = $stockReportFinishGoodWiseAll->purchase_price;
            $finish_balance_qty = $stockReportFinishGoodWiseAll->TotQty - $stockReportFinishGoodWiseAll->OutQty;
            $finish_balance_value = $finish_purchase_price * $finish_balance_qty;
            $total_balance_value_finish += $finish_balance_value;
        }


        $total_balance_value_raw = 0;

        foreach ($stockReportMaterialWise as $stockReportMaterialWiseAll) {
            $raw_purchase_price = $stockReportMaterialWiseAll->purchase_price;
            $raw_balance_qty = $stockReportMaterialWiseAll->TotQty - $stockReportMaterialWiseAll->OutQty;
            $raw_balance_value = $raw_purchase_price * $raw_balance_qty;
            $total_balance_value_raw += $raw_balance_value;
        }

        $getTotalStockBalance = formatCurrency($total_balance_value_finish + $total_balance_value_raw);

        // dd($getTotalStockBalance);

        if ($pdf == "list") {
            // return response()->json($getTotalSummeryReport);
            return response()->json([
                // 'totalSummeryReport' => $getTotalSummeryReport,
                'totalPurchaseAmountSum' => $totalPurchaseAmountSum,
                'totalSalesReport' => $getTotalSalesReport,
                'totalExpenseReport' => $getTotalExpenseReport,
                'totalProfit' => $getTotalProfit,
                'total_stock_balance' => $getTotalStockBalance,
                'total_balance_value_finish_factory' => $total_balance_value_finish_factory,
                'total_balance_value_finish_dhaka' => $total_balance_value_finish_dhaka,
                'total_balance_value_raw_factory' => $total_balance_value_raw_factory,
                'total_balance_value_raw_dhaka' => $total_balance_value_raw_dhaka,
                'rawMaterialConsumptionReport' => $rawMaterialConsumptionReport,
                'modhumotiBankDeposit' => $modhumotiBankDeposit,
                'shajalalBankDeposit' => $shajalalBankDeposit,
            ]);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->latest()->first();
            $data = ['company_name' => $companySetting->company_name];
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;


            // For Current Stock

            // $total_purchase_amount = $getTotalPurchaseReport[0]->total_purchase_amount;
            // $total_purchase = $getTotalProfit[0]->total_purchase;
            // $total_purchase_amount_number = floatval(str_replace(",", "", $total_purchase_amount));
            // $total_purchase_number = floatval(str_replace(",", "", $total_purchase));
            // $total_stock = formatCurrency($total_purchase_amount_number - $total_purchase_number);

            // For Current Stock

            $pdf = PDF::loadView('pages.pdf.summeryReportFull_pdf', array(
                'totalProfit' => $getTotalProfit,
                'total_stock_balance' => $getTotalStockBalance,
                'total_balance_value_finish_factory' => $total_balance_value_finish_factory,
                'total_balance_value_finish_dhaka' => $total_balance_value_finish_dhaka,
                'total_balance_value_raw_factory' => $total_balance_value_raw_factory,
                'total_balance_value_raw_dhaka' => $total_balance_value_raw_dhaka,
                'rawMaterialConsumptionReport' => $rawMaterialConsumptionReport,
                'modhumotiBankDeposit' => $modhumotiBankDeposit,
                'shajalalBankDeposit' => $shajalalBankDeposit,
                'totalExpenseReport' => $getTotalExpenseReport,
                'totalSalesReport' => $getTotalSalesReport,
                'totalPurchaseAmountSum' => $totalPurchaseAmountSum,
                'getTotalPurchaseReport' => $getTotalPurchaseReport,
                // 'getTotalSalesReport' => $getTotalSalesReport,
                'getTotalExpenseReport' => $getTotalExpenseReport,
                'getTotalProfit' => $getTotalProfit,
                // 'total_stock' => $total_stock,
                'getTotalStockBalance' => $getTotalStockBalance,
                'data' => $data
            ));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-summeryReportFull.pdf');
        }
    }


    public function summaryReport()
    {
        // $warehouseId = 0;
        // $productId = 0;
        // $startDate = '1900-01-01';
        // $endDate = '2025-12-31';
        // $getTotalSummeryReport = DB::connection()->select("CALL sp_GetTotalSummeryReport(?, ?)", array($startDate, $endDate));
        // $getTotalPurchaseReport = DB::connection()->select("CALL sp_GetTotalPurchaseReport(?, ?)", array($startDate, $endDate));
        // $getTotalSalesReport = DB::connection()->select("CALL sp_GetTotalSalesReport(?, ?)", array($startDate, $endDate));
        // $getTotalExpenseReport = DB::connection()->select("CALL sp_GetTotalExpenseReport(?, ?)", array($startDate, $endDate));
        // $getTotalProfit = DB::connection()->select("CALL sp_TotalProfit(?, ?)", array($startDate, $endDate));

        // dd($stockReportMaterialWise);


        // $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));
        // $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));

        // $total_balance_value_finish = 0;

        // foreach ($stockReportFinishGoodWise as $stockReportFinishGoodWiseAll) {
        //     $finish_purchase_price = $stockReportFinishGoodWiseAll->purchase_price;
        //     $finish_balance_qty = $stockReportFinishGoodWiseAll->TotQty - $stockReportFinishGoodWiseAll->OutQty;
        //     $finish_balance_value = $finish_purchase_price * $finish_balance_qty;
        //     $total_balance_value_finish += $finish_balance_value;
        // }

        // $total_balance_value_raw = 0;

        // foreach ($stockReportMaterialWise as $stockReportMaterialWiseAll) {
        //     $raw_purchase_price = $stockReportMaterialWiseAll->purchase_price;
        //     $raw_balance_qty = $stockReportMaterialWiseAll->TotQty - $stockReportMaterialWiseAll->OutQty;
        //     $raw_balance_value = $raw_purchase_price * $raw_balance_qty;
        //     $total_balance_value_raw += $raw_balance_value;
        // }

        // $total_stock_balance=$total_balance_value_finish+$total_balance_value_raw;

        // dd($total_stock_balance);



        return view('pages.finance.report.summery_report');
    }

    public function summaryReportSearch($startDate, $endDate, $pdf)
    {
        $warehouseId = 0;
        $productId = 0;
        // $getTotalSummeryReport = DB::connection()->select("CALL sp_GetTotalSummeryReport(?, ?)", array($startDate, $endDate));

        $getTotalPurchaseReport = DB::connection()->select("CALL sp_GetTotalPurchaseReport(?, ?)", array($startDate, $endDate));
        $getTotalSalesReport = DB::connection()->select("CALL sp_GetTotalSalesReport(?, ?)", array($startDate, $endDate));
        $getTotalExpenseReport = DB::connection()->select("CALL sp_GetTotalExpenseReport(?, ?)", array($startDate, $endDate));
        $getTotalProfit = DB::connection()->select("CALL sp_TotalProfit(?, ?)", array($startDate, $endDate));

        $stockReportFinishGoodWise = DB::connection()->select("CALL sp_StockReportFinishGoodWise(?, ?, ?, ?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId, 0, 0, 0));
        $stockReportMaterialWise = DB::connection()->select("CALL sp_StockReportMaterialWise(?, ?, ?, ?)", array($startDate, $endDate, $warehouseId, $productId));

        $total_balance_value_finish = 0;

        foreach ($stockReportFinishGoodWise as $stockReportFinishGoodWiseAll) {
            $finish_purchase_price = $stockReportFinishGoodWiseAll->purchase_price;
            $finish_balance_qty = $stockReportFinishGoodWiseAll->TotQty - $stockReportFinishGoodWiseAll->OutQty;
            $finish_balance_value = $finish_purchase_price * $finish_balance_qty;
            $total_balance_value_finish += $finish_balance_value;
        }

        $total_balance_value_raw = 0;

        foreach ($stockReportMaterialWise as $stockReportMaterialWiseAll) {
            $raw_purchase_price = $stockReportMaterialWiseAll->purchase_price;
            $raw_balance_qty = $stockReportMaterialWiseAll->TotQty - $stockReportMaterialWiseAll->OutQty;
            $raw_balance_value = $raw_purchase_price * $raw_balance_qty;
            $total_balance_value_raw += $raw_balance_value;
        }

        $getTotalStockBalance = formatCurrency($total_balance_value_finish + $total_balance_value_raw);

        // dd($getTotalStockBalance);

        if ($pdf == "list") {
            // return response()->json($getTotalSummeryReport);
            return response()->json([
                // 'totalSummeryReport' => $getTotalSummeryReport,
                'totalPurchaseReport' => $getTotalPurchaseReport,
                'totalSalesReport' => $getTotalSalesReport,
                'totalExpenseReport' => $getTotalExpenseReport,
                'totalProfit' => $getTotalProfit,
                'total_stock_balance' => $getTotalStockBalance,
            ]);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->latest()->first();
            $data = ['company_name' => $companySetting->company_name];
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;


            // For Current Stock
            $total_purchase_amount = $getTotalPurchaseReport[0]->total_purchase_amount;
            $total_purchase = $getTotalProfit[0]->total_purchase;
            $total_purchase_amount_number = floatval(str_replace(",", "", $total_purchase_amount));
            $total_purchase_number = floatval(str_replace(",", "", $total_purchase));
            $total_stock = formatCurrency($total_purchase_amount_number - $total_purchase_number);
            // For Current Stock

            $pdf = PDF::loadView('pages.pdf.summeryReport_pdf', array('getTotalPurchaseReport' => $getTotalPurchaseReport, 'getTotalSalesReport' => $getTotalSalesReport, 'getTotalExpenseReport' => $getTotalExpenseReport,  'getTotalProfit' => $getTotalProfit, 'total_stock' => $total_stock, 'getTotalStockBalance' => $getTotalStockBalance, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-summeryReport.pdf');
        }
    }

    // accountNameList
    public function accountList($code)
    {
        $acList = FinanceAccount::where('account_status', 1)->where('account_group_code', $code)->pluck('account_name', 'id');
        // $acList = FinanceAccount::where('account_status', 1)->where('account_group_code', 'like', '10002%')->whereNotIn('account_group_code', ['100020001'])->pluck('account_name', 'id');
        // return response()->json($accountNameList);
        return response()->json(['acList' => $acList,]);
    }
    // accountNameList
public function accountNameList()
{
    $excludedGroups = [12];

    $groupNameMap = [
        7  => 'Customer',
        11 => 'Supplier',
    ];

    $groups = FinanceGroup::whereNotIn('id', $excludedGroups)
        ->select('id', 'group_name')
        ->get()
        ->map(function ($group) use ($groupNameMap) {
            $group->group_name = $groupNameMap[$group->id] ?? $group->group_name;
            return $group;
        });

    // ✅ যেসব FinanceAccount id, customers টেবিলে customer_type = 3 হিসেবে আছে, তাদের বাদ দিতে হবে
    $excludedAccountIds = Customer::where('customer_type', 3)
        ->pluck('ac_id');

    $accountNameList = FinanceAccount::select(
            'id',
            'account_name',
            'account_address',
            'financegroup_id'
        )
        ->whereNotIn('financegroup_id', $excludedGroups)
        ->whereNotIn('id', $excludedAccountIds) // ✅ customer_type=3 বাদ
        ->get();

    $acList = FinanceAccount::where('account_status', 1)
        ->where('account_group_code', 'like', '10002%')
        ->whereNotIn('account_group_code', ['100020001'])
        ->whereNotIn('financegroup_id', $excludedGroups)
        ->whereNotIn('id', $excludedAccountIds) // ✅ customer_type=3 বাদ
        ->select(
            'id',
            'account_name',
            'account_address',
            'financegroup_id'
        )
        ->get();

    return response()->json([
        'accountNameList' => $accountNameList,
        'acList' => $acList,
        'groups' => $groups,
    ]);
}
    // journal voucher
    public function journalVoucher()
    {
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        $accountList = FinanceAccount::get()
    ->mapWithKeys(function ($item) {
        return [
            $item->id => $item->account_name . ' - ' . $item->account_address
        ];
    })
    ->all();
        return view('pages.finance.voucher.journal_voucher', compact('accountList', 'startDate', 'endDate'));
    }
    // journal Stor 
    public function journalVoucherStore(Request $request)
    {
        // $data = $request->all();
        // dd($data);
        $this->validate($request, [
            'voucher_date'   => 'required|date',
            'account_id'     => 'required|array|min:2',
            'account_names'  => 'required|array|min:2',
            'balance_type'   => 'required|array|min:2',
            'amount'         => 'required|array|min:2',
            'narration'      => 'nullable|string|max:255',
        ]);

        $voucherDate = $request->input('voucher_date');
        $accountIds = $request->input('account_id');
        $accountNames = $request->input('account_names');
        $balanceTypes = $request->input('balance_type');
        $amounts = $request->input('amount');
        $narration = $request->input('narration');
        $doneBy = Auth::user()->name;

        // Ensure the sum of credit and debit amounts are equal
        $totalCredit = 0;
        $totalDebit = 0;
        foreach ($balanceTypes as $index => $type) {
            if ($type === 'Cr') {
                $totalCredit += $amounts[$index];
            } elseif ($type === 'Dr') {
                $totalDebit += $amounts[$index];
            }
        }

        if ($totalCredit !== $totalDebit) {
            return back()->withErrors(['error' => 'Total Credit and Debit amounts must be equal.'])->withInput();
        }

        DB::beginTransaction();

        try {
            // Generate a unique voucher number
            $voucherNo = $this->generateVoucherNumber();

            // Create Finance Transactions with matched Cr and Dr accounts
            foreach ($balanceTypes as $index => $type) {
                if ($type === 'Cr') {
                    // Find corresponding Dr entry
                    $drIndex = array_search('Dr', $balanceTypes);
                    if ($drIndex === false) {
                        throw new \Exception('No matching Dr entry found for Cr account.');
                    }

                    FinanceTransaction::create([
                        'company_code'      => '01',
                        'voucher_no'        => $voucherNo,
                        'voucher_date'      => $voucherDate,
                        'acid'              => $accountIds[$index],         // Cr account ID
                        'to_acc_name'       => $accountNames[$drIndex],     // Corresponding Dr account name
                        'type'              => 'JV',
                        'amount'            => $amounts[$index],
                        'balance_type'      => $balanceTypes[$index],
                        'payment_type'      => 'Journal',
                        'narration'         => $narration,
                        'transaction_date'  => $voucherDate,
                        'transaction_by'    => $doneBy,
                        'done_by'           => $doneBy,
                        'updated_by'        => $doneBy,
                    ]);

                    // Now create the corresponding Dr transaction
                    FinanceTransaction::create([
                        'company_code'      => '01',
                        'voucher_no'        => $voucherNo,
                        'voucher_date'      => $voucherDate,
                        'acid'              => $accountIds[$drIndex],       // Dr account ID
                        'to_acc_name'       => $accountNames[$index],       // Corresponding Cr account name
                        'type'              => 'JV',
                        'amount'            => $amounts[$drIndex],
                        'balance_type'      => $balanceTypes[$drIndex],
                        'payment_type'      => 'Journal',
                        'narration'         => $narration,
                        'transaction_date'  => $voucherDate,
                        'transaction_by'    => $doneBy,
                        'done_by'           => $doneBy,
                        'updated_by'        => $doneBy,
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Journal Voucher Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'An error occurred. Please try again.'])->withInput();
        }

        return back()->with([
            'message' => 'Journal Voucher Entry Added Successfully!',
            'alert-type' => 'success'
        ]);
    }

    // received voucher search list and PDF
    public function journalVoucherDateSearch($startDate, $endDate, $pdf)
    {
        // Invoice Type
        $inv = '01JV';
        // $SVInv = '01SV';
        // Base query for received vouchers
        // $receivedVouchersQuery = FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
        //     ->select('finance_transactions.*', 'finance_accounts.account_name as acid_name')
        //     // ->where('finance_transactions.balance_type', 'Cr') // Filter by balance_type 'Cr'
        //     ->when($startDate && $endDate && $startDate !== '0' && $endDate !== '0', function ($query) use ($startDate, $endDate) {
        //         $query->whereBetween(DB::raw('DATE(voucher_date)'), [$startDate, $endDate]);
        //     })
        //     ->where(function ($query) use ($inv, $SVInv) {
        //         $query->where('voucher_no', 'LIKE', '%' . $inv . '%')
        //             ->orWhere(function ($query) use ($SVInv) {
        //                 $query->where('voucher_no', 'LIKE', '%' . $SVInv . '%')
        //                     ->where('acid', '!=', $GLOBALS['SalesAccountID'])
        //                     ->where('to_acc_name', '!=', $GLOBALS['SalesAccountName']);
        //             });
        //     });

        $receivedVouchersQuery = FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
            ->select('finance_transactions.*', 'finance_accounts.account_name as acid_name')
            //->where('finance_transactions.balance_type', 'Cr') // Filter by balance_type 'Cr'
            ->when($startDate && $endDate && $startDate !== '0' && $endDate !== '0', function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(voucher_date)'), [$startDate, $endDate]);
            })
            ->where('voucher_no', 'LIKE', '%' . $inv . '%');  // Match only $inv

        // Handle JSON response
        if ($pdf == "list") {
            $receivedVouchers = $receivedVouchersQuery->orderBy('finance_transactions.voucher_date', 'DESC')->orderBy('finance_transactions.id', 'DESC')->get();
            return response()->json($receivedVouchers);
        }
        // Handle PDF response
        if ($pdf == "pdfurl") {
            $receivedVouchers = $receivedVouchersQuery->orderBy('finance_transactions.voucher_date', 'ASC')->get();
            $companySetting = CompanySetting::where('status', 1)->latest()->first();
            $data = [
                'company_name' => $companySetting->company_name,
                'company_address' => $companySetting->company_address,
                'company_logo_one' => $companySetting->company_logo_one,
                'company_mobile' => $companySetting->company_mobile,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.journal_voucher_date_pdf', ['receivedVouchers' => $receivedVouchers, 'data' => $data]);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream(Carbon::now() . '-journal_voucher_date_pdf.pdf');
        }

        return response()->json(['error' => 'Invalid PDF type specified'], 400); // Handle invalid pdf parameter
    }

    private function generateVoucherNumber()
    {
        $voucherData = DB::table('invoiceno')->first(['voucher_no']);
        $currentVoucherNo = $voucherData->voucher_no;
        $newVoucherNo = '01JV' . str_pad($currentVoucherNo, 6, '0', STR_PAD_LEFT);

        DB::table('invoiceno')->update(['voucher_no' => $currentVoucherNo + 1]);

        return $newVoucherNo;
    }

    // received voucher
   public function receivedVoucher()
{
    $startDate = Carbon::today()->format('Y-m-d');
    $endDate = Carbon::today()->format('Y-m-d');

    return view('pages.finance.voucher.received_voucher', compact('startDate', 'endDate'));
}
    // received voucher search list and PDF
   public function receivedVoucherDateSearch(Request $request, $startDate, $endDate, $pdf)
{
    $inv = '01CR';
    $SVInv = '01SV';

    $buildBaseQuery = function () use ($inv, $SVInv, $startDate, $endDate) {
        return FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
            ->select(
                'finance_transactions.id',
                'finance_transactions.voucher_no',
                'finance_transactions.voucher_date',
                'finance_transactions.acid',
                'finance_transactions.to_acc_name',
                'finance_transactions.type',
                'finance_transactions.amount',
                'finance_transactions.balance_type',
                'finance_accounts.account_name as acid_name'
            )
            ->where('finance_transactions.balance_type', 'Cr')
            ->where('finance_transactions.type', 'CR')
            ->when($startDate && $endDate && $startDate !== '0' && $endDate !== '0', function ($query) use ($startDate, $endDate) {
                $start = Carbon::parse($startDate)->startOfDay();
                $end   = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('finance_transactions.voucher_date', [$start, $end]);
            })
            ->where(function ($query) use ($inv, $SVInv) {
                $query->where('finance_transactions.voucher_no', 'LIKE', $inv . '%')
                    ->orWhere(function ($query) use ($SVInv) {
                        $query->where('finance_transactions.voucher_no', 'LIKE', $SVInv . '%')
                            ->where('finance_transactions.acid', '!=', $GLOBALS['SalesAccountID'])
                            ->where('finance_transactions.to_acc_name', '!=', $GLOBALS['SalesAccountName']);
                    });
            });
    };

    if ($pdf == "list") {
        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 25);
        $draw   = (int) $request->input('draw', 1);
        $search = $request->input('search.value') ?? $request->input('search')['value'] ?? null;

        // ---- মোট রেকর্ড (সার্চ ছাড়া) ----
        $recordsTotal = (clone $buildBaseQuery())->count();

        // ---- সার্চ ফিল্টার সহ query ----
        $dataQuery = $buildBaseQuery();

        if (!empty($search)) {
            $dataQuery->where(function ($q) use ($search) {
                $q->where('finance_transactions.voucher_no', 'like', "%$search%")
                  ->orWhere('finance_accounts.account_name', 'like', "%$search%")
                  ->orWhere('finance_transactions.to_acc_name', 'like', "%$search%")
                  ->orWhere('finance_transactions.amount', 'like', "%$search%")
                  ->orWhereRaw("DATE_FORMAT(finance_transactions.voucher_date, '%d-%m-%Y') like ?", ["%$search%"])
                  ->orWhereRaw("DATE_FORMAT(finance_transactions.voucher_date, '%m/%d/%Y') like ?", ["%$search%"]);
            });
        }

        $recordsFiltered = (clone $dataQuery)->count();

        $receivedVouchers = $dataQuery
            ->orderBy('finance_transactions.voucher_date', 'DESC')
            ->orderBy('finance_transactions.id', 'DESC')
            ->skip($start)
            ->take($length)
            ->get();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $receivedVouchers,
        ]);
    }

    if ($pdf == "pdfurl") {
        // অপরিবর্তিত — আগের কোডই থাকবে
        $receivedVouchers = FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
            ->select('finance_transactions.*', 'finance_accounts.account_name as acid_name')
            ->where('finance_transactions.balance_type', 'Cr')
            ->when($startDate && $endDate && $startDate !== '0' && $endDate !== '0', function ($query) use ($startDate, $endDate) {
                $start = Carbon::parse($startDate)->startOfDay();
                $end   = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween('finance_transactions.voucher_date', [$start, $end]);
            })
            ->where(function ($query) use ($inv, $SVInv) {
                $query->where('finance_transactions.voucher_no', 'LIKE', $inv . '%')
                    ->orWhere(function ($query) use ($SVInv) {
                        $query->where('finance_transactions.voucher_no', 'LIKE', $SVInv . '%')
                            ->where('finance_transactions.acid', '!=', $GLOBALS['SalesAccountID'])
                            ->where('finance_transactions.to_acc_name', '!=', $GLOBALS['SalesAccountName']);
                    });
            })
            ->orderBy('finance_transactions.voucher_date', 'ASC')
            ->get();

        $companySetting = CompanySetting::where('status', 1)->latest()->first();
        $data = [
            'company_name'     => $companySetting->company_name,
            'company_address'  => $companySetting->company_address,
            'company_logo_one' => $companySetting->company_logo_one,
            'company_mobile'   => $companySetting->company_mobile,
            'start_date'       => $startDate,
            'end_date'         => $endDate,
        ];

        $pdf = PDF::loadView('pages.pdf.received_voucher_date_search_pdf', ['receivedVouchers' => $receivedVouchers, 'data' => $data]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream(Carbon::now() . '-received_voucher_date_search_pdf.pdf');
    }

    return response()->json(['error' => 'Invalid PDF type specified'], 400);
}


    // Voucher PDF
private function ensureMpdfTempDir()
{
    $dir = storage_path('app/mpdf');
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}
 
/**
 * mPDF instance (Kalpurush font)
 */
private function makeMpdf()
{
    $this->ensureMpdfTempDir();
 
    $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
    $fontDirs = $defaultConfig['fontDir'];
 
    $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
    $fontData = $defaultFontConfig['fontdata'];
 
    return new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'margin_left'   => 10,
        'margin_right'  => 10,
        'margin_top'    => 10,
        'margin_bottom' => 18,
        'fontDir' => array_merge($fontDirs, [public_path('fonts')]),
        'fontdata' => $fontData + [
            'kalpurush' => [
                'R' => 'Kalpurush.ttf',
                'B' => 'Kalpurush.ttf', // বাংলা bold break fix
                'useOTL' => 0xFF,
                // 'useKashida' bad: eta shudhu Arabic-er jonno
            ]
        ],
        'default_font' => 'kalpurush',
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
        'shrink_tables_to_fit' => 0,
        'tempDir' => storage_path('app/mpdf'),
    ]);
}
 
/**
 * PDF render kore. First time font cache toiri-r somoy error hole
 * notun mPDF instance diye abar try kore (2nd try-te cache ready thake).
 */
private function renderMpdf($html, $suffix)
{
    $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-' . $suffix . '.pdf';
    $maxTries = 3;
    $lastError = null;
 
    for ($try = 1; $try <= $maxTries; $try++) {
        try {
            $mpdf = $this->makeMpdf();
            $mpdf->WriteHTML($html);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->SetJS('this.print({bUI:true,bSilent:false,bShrinkToFit:true});');
 
            $content = $mpdf->Output($filename, 'S'); // string hisebe nao
 
            return response($content, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
            ]);
        } catch (\Throwable $e) {
            $lastError = $e;
            \Log::warning('mPDF try ' . $try . ' failed: ' . $e->getMessage());
        }
    }
 
    throw $lastError;
}
 
public function voucherReportPdf($invoices, $voucherType, $id)
{
    $mainLeg = null;
    $commissionLeg = null;
    $commissionDrLeg = null;
    $customerLeg = null;
 
    /*
    |--------------------------------------------------------------------------
    | RECEIVED VOUCHER
    |--------------------------------------------------------------------------
    | Normal voucher:
    |   Dr  narration "Received From: ..."            -> mainLeg
    |   Cr  to_acc_name != 'Discount Allowed'          -> customerLeg (acid = customer)
    |   Cr  to_acc_name == 'Discount Allowed'          -> commissionLeg (acid = customer)
    |   Dr  narration "Commission Given To: ..."       -> commissionDrLeg
    |
    | Shudhu Discount Allowed voucher:
    |   mainLeg / customerLeg thakbe na, shudhu commissionLeg + commissionDrLeg thakbe
    */
    if ($voucherType == 'receivedVoucher') {
 
        // Main leg (Received From)
        $mainLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('balance_type', 'Dr')
            ->where('narration', 'LIKE', '%Received From:%')
            ->orderBy('id', 'DESC')
            ->first();
 
        // Customer leg (Cr) — Discount Allowed row bad
        $customerLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('balance_type', 'Cr')
            ->where('to_acc_name', '!=', 'Discount Allowed')
            ->orderBy('id', 'DESC')
            ->first();
 
        // Commission Cr leg (acid = customer)
        $commissionLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('to_acc_name', 'Discount Allowed')
            ->where('balance_type', 'Cr')
            ->first();
 
        // Commission Dr leg (acid = Discount Allowed account, to_acc_name = customer)
        $commissionDrLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('balance_type', 'Dr')
            ->where('narration', 'LIKE', '%Commission Given To:%')
            ->orderBy('id', 'DESC')
            ->first();
 
        // Customer id ber kora (shudhu commission hole customerLeg thakbe na)
        if ($customerLeg) {
            $id = $customerLeg->acid;
        } elseif ($commissionLeg) {
            $id = $commissionLeg->acid;
        }
    }
 
    /*
    |--------------------------------------------------------------------------
    | PAYMENT VOUCHER — mainLeg (Payment To) + সঠিক acid + commissionLeg
    |--------------------------------------------------------------------------
    */
    if ($voucherType == 'paymentVoucher') {
 
        $mainLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('balance_type', 'Dr')
            ->where(function ($q) {
                $q->where('narration', 'LIKE', 'Payment To:%')
                  ->orWhere('narration', 'LIKE', '%Cash Payment To:%')
                  ->orWhere('narration', 'LIKE', '%Bank Payment To:%');
            })
            ->orderBy('id', 'DESC')
            ->first();
 
        if ($mainLeg) {
            $id = $mainLeg->acid;
        }
 
        $commissionLeg = FinanceTransaction::where('voucher_no', $invoices)
            ->where('balance_type', 'Cr')
            ->where('to_acc_name', 'LIKE', 'Discount Allowed')
            ->first();
    }
 
    /*
    |--------------------------------------------------------------------------
    | PREVIOUS BALANCE
    |--------------------------------------------------------------------------
    */
    $stockSub = DB::table('stocks')
        ->select('invoice_no', DB::raw('MAX(status) as status'), DB::raw('MAX(other_cost) as other_cost'))
        ->whereIn('invoice_no', function ($q) use ($id) {
            $q->select('invoice_no')
              ->from('finance_transactions')
              ->where('acid', $id);
        })
        ->groupBy('invoice_no');
 
    $query = DB::table('finance_transactions as sl')
        ->leftJoinSub($stockSub, 's', function ($join) {
            $join->on('s.invoice_no', '=', 'sl.invoice_no');
        })
        ->where('sl.acid', $id)
        ->where('sl.status', 0);
 
    if ($invoices) {
        $currentInvoice = DB::table('finance_transactions')
            ->where('voucher_no', $invoices)
            ->orderBy('id', 'asc')
            ->first();
 
        if ($currentInvoice) {
            $query->where(function ($q) use ($currentInvoice) {
                $q->whereDate('sl.voucher_date', '<', $currentInvoice->voucher_date)
                  ->orWhere(function ($q2) use ($currentInvoice) {
                      $q2->whereDate('sl.voucher_date', '=', $currentInvoice->voucher_date)
                         ->where('sl.id', '<', $currentInvoice->id);
                  });
            });
        }
    }
 
    $result = $query->selectRaw("
        COALESCE(SUM(CASE WHEN sl.balance_type = 'Dr' THEN
                CASE WHEN s.status = 11 THEN COALESCE(s.other_cost,0) ELSE sl.amount END
            ELSE 0 END),0)
        -
        COALESCE(SUM(CASE WHEN sl.balance_type = 'Cr' THEN
                CASE WHEN s.status = 11 THEN COALESCE(s.other_cost,0) ELSE sl.amount END
            ELSE 0 END),0) as net_balance
    ")->first();
 
    $previousBalance = $result->net_balance ?? 0;
 
    /*
    |--------------------------------------------------------------------------
    | COMPANY INFO
    |--------------------------------------------------------------------------
    */
    $companySetting = CompanySetting::where('status', 1)
        ->orderBy('id', 'desc')
        ->first();
 
    $data = [];
 
    $data['company_name']     = $companySetting->company_name ?? '';
    $data['company_address']  = $companySetting->company_address ?? '';
    $data['company_mobile']   = $companySetting->company_mobile ?? '';
    $data['company_logo_one'] = $companySetting->company_logo_one ?? '';
    $data['previous_balance'] = $previousBalance;
 
    // ---- পার্টি/কাস্টমারের তথ্য (সঠিক $id দিয়ে) ----
    $customerAccount = DB::table('finance_accounts')
        ->where('id', $id)
        ->select('account_name', 'account_address', 'account_mobile')
        ->first();
 
    $data['customer_id']     = $id;
    $data['customer_name']   = $customerAccount->account_name ?? '';
    $data['account_address'] = $customerAccount->account_address ?? '';
    $data['customer_mobile'] = $customerAccount->account_mobile ?? '';
 
    /*
    |--------------------------------------------------------------------------
    | VOUCHER DATA (debit / journal / credit voucher-er jonno)
    |--------------------------------------------------------------------------
    */
    $voucherNo = FinanceTransaction::where('voucher_no', $invoices)
        ->where(function ($query) {
            $query->where(function ($q) {
                $q->where('voucher_no', 'LIKE', '01CR%')
                  ->where('type', 'CR')
                  ->where('balance_type', 'Dr');
            })
            ->orWhere(function ($q) {
                $q->where('voucher_no', 'LIKE', '01CP%')
                  ->where('type', 'CP');
            });
        })
        ->orderBy('id', 'DESC')
        ->get();
 
    /*
    |--------------------------------------------------------------------------
    | RECEIVED VOUCHER
    |--------------------------------------------------------------------------
    */
    if ($voucherType == 'receivedVoucher') {
 
        $cashAmount       = $mainLeg->amount ?? 0;
        $commissionAmount = $commissionLeg->amount ?? 0;
 
        $hasCash       = $mainLeg && $cashAmount > 0;
        $hasCommission = $commissionAmount > 0;
 
        // shudhu commission thakle oi amount-i main amount hisebe dekhabe
        $totalAmount = $hasCash ? $cashAmount : $commissionAmount;
 
        $data['cash_amount']       = $cashAmount;
        $data['commission_amount'] = $commissionAmount;
        $data['gross_amount']      = $totalAmount;
        $data['net_amount']        = $totalAmount;
        $data['has_cash']          = $hasCash;
        $data['has_commission']    = $hasCommission;
 
        // Shudhu commission hole mainLeg thakbe na -> commission Dr leg / customerLeg diye fallback
        $displayLeg = $mainLeg ?: ($commissionDrLeg ?: $customerLeg);
        $voucherNo  = $displayLeg ? collect([$displayLeg]) : collect();
 
        // ===== Bibaran (narration) Bangla-te =====
 
        // remarks ber kora (narration = "... TK - remarks")
        $extractRemarks = function ($narration) {
            $narration = (string) $narration;
            $pos = strpos($narration, ' TK - ');
            return $pos !== false ? trim(substr($narration, $pos + 6)) : '';
        };
        $remarksOnly = $extractRemarks($mainLeg->narration ?? '')
            ?: $extractRemarks($commissionLeg->narration ?? '');
 
        // Payment method Bangla-te
        $paymentTypeRaw = $mainLeg->payment_type ?? '';
        if ($paymentTypeRaw == 'Cash in hand') {
            $methodLabel = 'নগদ';
        } elseif ($paymentTypeRaw == 'Bank Account') {
            $methodLabel = 'ব্যাংক';
        } elseif ($paymentTypeRaw == 'Mobile Bank') {
            $methodLabel = 'মোবাইল ব্যাংকিং';
        } else {
            $methodLabel = $paymentTypeRaw;
        }
 
        $customerNameBn = $data['customer_name'] ?: ($displayLeg->to_acc_name ?? '');
 
        $parts = [];
        if ($hasCash) {
            $parts[] = $customerNameBn . ' এর নিকট হতে ' . $methodLabel . ' এর মাধ্যমে '
                . bnNumber(number_format($cashAmount, 2)) . ' টাকা গ্রহণ করা হয়েছে।';
        }
        if ($hasCommission) {
            $parts[] = $customerNameBn . ' কে ' . bnNumber(number_format($commissionAmount, 2))
                . ' টাকা কমিশন / ছাড় প্রদান করা হয়েছে।';
        }
        if ($remarksOnly) {
            $parts[] = 'মন্তব্য: ' . $remarksOnly;
        }
        $data['narration'] = implode(' ', $parts);
 
        // Footer-er print date Bangla-te
        $data['print_date'] = bnDate(date('Y-m-d')) . ', ' . bnNumber(date('H:i'));
 
        // Title: normal hole Money Receipt, shudhu commission hole alada
        $data['title'] = $hasCash ? 'মানি রিসিপ্ট' : 'কমিশন / ছাড় ভাউচার';
 
        $html = view('pages.pdf.received_voucher_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ])->render();
 
        return $this->renderMpdf($html, 'received-voucher');
    }
 
    /*
    |--------------------------------------------------------------------------
    | PAYMENT VOUCHER
    |--------------------------------------------------------------------------
    */
    else if ($voucherType == 'paymentVoucher') {
 
        $netAmount        = $mainLeg->amount ?? 0;
        $commissionAmount = $commissionLeg->amount ?? 0;
        $grossAmount      = $netAmount;
 
        $data['commission_amount'] = $commissionAmount;
        $data['gross_amount']      = $grossAmount;
        $data['net_amount']        = $netAmount;
        $data['has_commission']    = $commissionAmount > 0;
 
        $narrations = array_values(array_unique(array_filter([
            trim($mainLeg->narration ?? ''),
            trim($commissionLeg->narration ?? ''),
        ])));
        $data['narration'] = implode(' এবং ', $narrations);
 
        $voucherNo = $mainLeg ? collect([$mainLeg]) : collect();
 
        $data['title'] = 'পেমেন্ট ভাউচার';
 
        $html = view('pages.pdf.payment_voucher_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ])->render();
 
        return $this->renderMpdf($html, 'payment-voucher');
    }
 
    /*
    |--------------------------------------------------------------------------
    | DEBIT VOUCHER
    |--------------------------------------------------------------------------
    */
    else if ($voucherType == 'debitVoucher') {
 
        $data['title'] = 'Debit Voucher';
 
        $pdf = PDF::loadView('pages.pdf.payment_voucher_debit_journal_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ]);
        $pdf->setPaper('A4', 'portrait');
 
        return $pdf->stream('-payment_voucher_debit_journal_report_pdf.pdf');
    }
 
    /*
    |--------------------------------------------------------------------------
    | PAYMENT JOURNAL
    |--------------------------------------------------------------------------
    */
    else if ($voucherType == 'paymentJournalVoucher') {
 
        $data['title'] = 'Journal Voucher';
 
        $pdf = PDF::loadView('pages.pdf.payment_voucher_debit_journal_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ]);
        $pdf->setPaper('A4', 'portrait');
 
        return $pdf->stream('-payment_voucher_debit_journal_report_pdf.pdf');
    }
 
    /*
    |--------------------------------------------------------------------------
    | CREDIT VOUCHER
    |--------------------------------------------------------------------------
    */
    else if ($voucherType == 'creditVoucher') {
 
        $data['title'] = 'Credit Voucher';
 
        $pdf = PDF::loadView('pages.pdf.received_voucher_credit_journal_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ]);
        $pdf->setPaper('A4', 'portrait');
 
        return $pdf->stream('-received_voucher_credit_journal_report_pdf.pdf');
    }
 
    /*
    |--------------------------------------------------------------------------
    | RECEIVED JOURNAL
    |--------------------------------------------------------------------------
    */
    else if ($voucherType == 'receivedJournalVoucher') {
 
        $data['title'] = 'Journal Voucher';
 
        $pdf = PDF::loadView('pages.pdf.received_voucher_credit_journal_report_pdf', [
            'voucherNo' => $voucherNo,
            'data'      => $data
        ]);
        $pdf->setPaper('A4', 'portrait');
 
        return $pdf->stream('-received_voucher_credit_journal_report_pdf.pdf');
    }
}
    // receivedVoucher Store
 public function receivedVoucherStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required',
            'accounts_name' => 'required',
            'received_from' => 'required',
            'payment_type' => 'required',
            'amount' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $done_by = Auth::user()->name;

        // Discount Allowed account id (JS-e 1012, ekhane 597 chilo — ekta thik korun)
        $discountAccountId = 597;

        $date = $request->input('date');
        $acid = $request->input('accounts_name');
        $to_acc_id = $request->input('received_from');
        $amount = $request->input('amount');
        $remarks = $request->input('remarks');
        $discount = (float) $request->input('commission_amount');

        $cheque_type = $request->input('cheque_type');
        $from_bank_name = $request->input('from_bank_name');
        $from_branch_name = $request->input('from_branch_name');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');

        $acid_name = FinanceAccount::where('id', $acid)->value('account_name');
        $to_acc_name = FinanceAccount::where('id', $to_acc_id)->value('account_name');

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $acid)
            ->value('finance_groups.group_name');

        $payment_type = $payAccGroupName;
        $formatAmount = formatCurrency($amount);
        $remarksText = $remarks ? " - $remarks" : '';

        // Discount Allowed kina check
        $isDiscountAllowed = ($request->input('payment_type') === 'DiscountAllowed')
            || ($acid_name == 'Discount Allowed');

        // ===================== NARRATION =====================
        if ($isDiscountAllowed) {
            // Shudhu commission hole
            $receivedNarration = "Commission Given To: $to_acc_name, Commission Amount:$formatAmount TK" . $remarksText;
        } else {
            $receivedNarration = "Received From: $to_acc_name, Through $payAccGroupName, Received Amount:$formatAmount TK" . $remarksText;
        }

        DB::beginTransaction();
        try {
            $crVoucher = DB::table('invoiceno')->first('voucher_no');
            $getCrVoucherNo = $crVoucher->voucher_no;
            $crVoucherNo = '01CR' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);

            // ===================== RECEIVED / COMMISSION AMOUNT (main) =====================
            $FinanceTransactionCr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $date,
                'acid' => $to_acc_id,
                'to_acc_name' => $acid_name,
                'type' => 'CR',
                'amount' => $amount,
                'balance_type' => 'Cr',
                'payment_type' => $payment_type,
                'narration' => $receivedNarration,
                'from_bank_name' => $from_bank_name,
                'from_branch_name' => $from_branch_name,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            $FinanceTransactionDr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $date,
                'acid' => $acid,
                'to_acc_name' => $to_acc_name,
                'type' => 'CR',
                'amount' => $amount,
                'balance_type' => 'Dr',
                'payment_type' => $payment_type,
                'narration' => $receivedNarration,
                'from_bank_name' => $from_bank_name,
                'from_branch_name' => $from_branch_name,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            // ===================== COMMISSION AMOUNT (only if given) =====================
            if ($discount > 0) {
                $formatDiscount = formatCurrency($discount);
                $commissionNarration = "Commission Given To: $to_acc_name (Discount Allowed), Commission Amount:$formatDiscount TK" . $remarksText;

                $FinanceTransactionCr = FinanceTransaction::create([
                    'company_code' => '01',
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $date,
                    'acid' => $to_acc_id,
                    'to_acc_name' => 'Discount Allowed',
                    'type' => 'CR',
                    'amount' => $discount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'narration' => $commissionNarration,
                    'from_bank_name' => $from_bank_name,
                    'from_branch_name' => $from_branch_name,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'transaction_date' => $date,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                    'updated_by' => $done_by,
                ]);

                $FinanceTransactionDr = FinanceTransaction::create([
                    'company_code' => '01',
                    'voucher_no' => $crVoucherNo,
                    'voucher_date' => $date,
                    'acid' => $discountAccountId,
                    'to_acc_name' => $to_acc_name,
                    'type' => 'CR',
                    'amount' => $discount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'narration' => $commissionNarration,
                    'from_bank_name' => $from_bank_name,
                    'from_branch_name' => $from_branch_name,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'transaction_date' => $date,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                    'updated_by' => $done_by,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Received Voucher Entry. DB transaction lost']);
        }

        return back()->with([
            'message' => 'Received Voucher Entry Added Successfully!',
            'alert-type' => 'success'
        ]);
    }

  public function receivedVoucherEdit($voucher_no)
{
    $discountName = 'Discount Allowed';

    $transactions = FinanceTransaction::where('voucher_no', $voucher_no)
        ->where(function ($q) {
            $q->where('type', 'CR')
              ->orWhere('invoice_type', 'PAYMENT');
        })
        ->orderBy('id')
        ->get();

    if ($transactions->isEmpty()) {
        return response()->json(['error' => 'No receivable/payment entry found for this voucher.'], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | Row identify kora (amount-er upor depend na kore)
    |--------------------------------------------------------------------------
    | Normal voucher (2 row)          : main Cr + main Dr
    | Normal + commission (4 row)     : main Cr + main Dr + commission Cr + commission Dr
    | Shudhu Discount Allowed (2 row) : main Cr (to_acc_name = Discount Allowed) + main Dr
    */
    $commissionCr = null;
    $commissionDr = null;

    if ($transactions->count() > 2) {
        $commissionCr = $transactions->first(function ($t) use ($discountName) {
            return $t->balance_type == 'Cr' && $t->to_acc_name == $discountName;
        });

        $commissionDr = $transactions->first(function ($t) {
            return $t->balance_type == 'Dr' && str_contains((string) $t->narration, 'Commission Given To:');
        });
    }

    $mainCr = $transactions->first(function ($t) use ($commissionCr) {
        return $t->balance_type == 'Cr' && (!$commissionCr || $t->id != $commissionCr->id);
    });

    $mainDr = $transactions->first(function ($t) use ($commissionDr) {
        return $t->balance_type == 'Dr' && (!$commissionDr || $t->id != $commissionDr->id);
    });

    if (!$mainCr || !$mainDr) {
        return response()->json(['error' => 'Main voucher rows not found.'], 404);
    }

    // Shudhu Discount Allowed voucher kina
    $isDiscountOnly = !$commissionCr && $mainCr->to_acc_name == $discountName;

    // Payment type key (create form-er option value-er moto)
    if ($isDiscountOnly) {
        $paymentTypeKey = 'DiscountAllowed';
    } elseif ($mainDr->payment_type == 'Bank Account') {
        $paymentTypeKey = 'Bank';
    } elseif ($mainDr->payment_type == 'Mobile Bank') {
        $paymentTypeKey = 'mBank';
    } else {
        $paymentTypeKey = 'Cash';
    }

    // Remarks ber kora: narration = "... TK - remarks"
    $narration = (string) $mainDr->narration;
    $pos = strpos($narration, ' TK - ');
    $remarks = $pos !== false ? substr($narration, $pos + 6) : '';

    $fmtDate = function ($d) {
        return $d ? \Carbon\Carbon::parse($d)->format('Y-m-d') : '';
    };

    return response()->json([
        'voucher_no'         => $voucher_no,
        'date'               => $fmtDate($mainDr->voucher_date),
        'accounts_name'      => $mainDr->acid,
        'received_from'      => $mainCr->acid,
        'payment_type'       => $mainDr->payment_type,
        'payment_type_key'   => $paymentTypeKey,
        'is_discount_only'   => $isDiscountOnly,
        'amount'             => $mainDr->amount,
        'commission_amount'  => $commissionDr ? $commissionDr->amount : 0,
        'remarks'            => $remarks,
        'from_bank_name'     => $mainDr->from_bank_name,
        'from_branch_name'   => $mainDr->from_branch_name,
        'cheque_type'        => $mainDr->cheque_type,
        'cheque_no'          => $mainDr->cheque_no,
        'cheque_date'        => $fmtDate($mainDr->cheque_date),

        'main_cr_id'         => $mainCr->id,
        'main_dr_id'         => $mainDr->id,
        'commission_cr_id'   => $commissionCr ? $commissionCr->id : null,
        'commission_dr_id'   => $commissionDr ? $commissionDr->id : null,
    ]);
}


public function receivedVoucherUpdate(Request $request, $voucher_no)
{
    $validator = Validator::make($request->all(), [
        'date'              => 'required',
        'accounts_name'     => 'required',
        'received_from'     => 'required',
        'payment_type'      => 'required',
        'amount'            => 'required|numeric|min:0.01',
        'commission_amount' => 'nullable|numeric|min:0',
        'main_cr_id'        => 'required',
        'main_dr_id'        => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => $validator->errors()->first(),
            'errors'  => $validator->errors(),
        ], 422);
    }

    $done_by = Auth::user()->name;

    // Store function-er moto same id (JS-e name diye dhora hoy, tai id mismatch problem nai)
    $discountAccountId = 597;

    $date       = $request->input('date');
    $acid       = $request->input('accounts_name');      // receiving account
    $to_acc_id  = $request->input('received_from');      // customer / source account
    $amount     = $request->input('amount');
    $remarks    = $request->input('remarks');
    $discount   = (float) $request->input('commission_amount');

    $main_cr_id       = $request->input('main_cr_id');
    $main_dr_id       = $request->input('main_dr_id');
    $commission_cr_id = $request->input('commission_cr_id'); // null/empty hote pare
    $commission_dr_id = $request->input('commission_dr_id');

    $acid_name   = FinanceAccount::where('id', $acid)->value('account_name');
    $to_acc_name = FinanceAccount::where('id', $to_acc_id)->value('account_name');

    $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
        ->where('finance_accounts.account_status', 1)
        ->where('finance_accounts.id', $acid)
        ->value('finance_groups.group_name');

    $payment_type = $payAccGroupName;

    // Discount Allowed kina
    $isDiscountAllowed = ($request->input('payment_type') === 'DiscountAllowed')
        || ($acid_name == 'Discount Allowed');

    // Discount Allowed hole alada commission thakbe na
    if ($isDiscountAllowed) {
        $discount = 0;
    }

    $formatAmount = formatCurrency($amount);
    $remarksText  = $remarks ? " - $remarks" : '';

    // ---- Narration (store function-er moto) ----
    if ($isDiscountAllowed) {
        $receivedNarration = "Commission Given To: $to_acc_name, Commission Amount:$formatAmount TK" . $remarksText;
    } else {
        $receivedNarration = "Received From: $to_acc_name, Through $payAccGroupName, Received Amount:$formatAmount TK" . $remarksText;
    }

    // ---- Bank fields: shudhu Bank hole rakhbe, onno type-e clear ----
    if ($payAccGroupName == 'Bank Account') {
        $cheque_no = $request->input('cheque_no');
        $bankFields = [
            'from_bank_name'   => $request->input('from_bank_name'),
            'from_branch_name' => $request->input('from_branch_name'),
            'cheque_type'      => $request->input('cheque_type'),
            'cheque_no'        => ($cheque_no !== null && $cheque_no !== '') ? $cheque_no : '0',
            'cheque_date'      => $request->input('cheque_date') ?: null,
        ];
    } else {
        $bankFields = [
            'from_bank_name'   => null,
            'from_branch_name' => null,
            'cheque_type'      => null,
            'cheque_no'        => '0',
            'cheque_date'      => null,
        ];
    }

    DB::beginTransaction();
    try {
        // ---- verify rows belong to this voucher ----
        $crRow = FinanceTransaction::where('id', $main_cr_id)->where('voucher_no', $voucher_no)->first();
        $drRow = FinanceTransaction::where('id', $main_dr_id)->where('voucher_no', $voucher_no)->first();

        if (!$crRow || !$drRow) {
            DB::rollback();
            return response()->json(['message' => 'Original voucher rows not found. Update aborted.'], 404);
        }

        $commonFields = array_merge([
            'voucher_date'     => $date,
            'amount'           => $amount,
            'payment_type'     => $payment_type,
            'narration'        => $receivedNarration,
            'transaction_date' => $date,
            'updated_by'       => $done_by,
        ], $bankFields);

        // ---- Cr row (customer, acid = to_acc_id) ----
        $crRow->update(array_merge($commonFields, [
            'acid'        => $to_acc_id,
            'to_acc_name' => $acid_name,
        ]));

        // ---- Dr row (receiving account, acid = acid) ----
        $drRow->update(array_merge($commonFields, [
            'acid'        => $acid,
            'to_acc_name' => $to_acc_name,
        ]));

        // ---- Commission rows ----
        if ($discount > 0) {
            $formatDiscount = formatCurrency($discount);
            $commissionNarration = "Commission Given To: $to_acc_name (Discount Allowed), Commission Amount:$formatDiscount TK" . $remarksText;

            $commissionCommon = array_merge([
                'voucher_date'     => $date,
                'amount'           => $discount,
                'payment_type'     => $payment_type,
                'narration'        => $commissionNarration,
                'transaction_date' => $date,
                'updated_by'       => $done_by,
            ], $bankFields);

            $ccr = $commission_cr_id
                ? FinanceTransaction::where('id', $commission_cr_id)->where('voucher_no', $voucher_no)->first()
                : null;
            $cdr = $commission_dr_id
                ? FinanceTransaction::where('id', $commission_dr_id)->where('voucher_no', $voucher_no)->first()
                : null;

            // Commission Cr (customer side)
            $ccrData = array_merge($commissionCommon, [
                'acid'         => $to_acc_id,
                'to_acc_name'  => 'Discount Allowed',
                'type'         => 'CR',
                'balance_type' => 'Cr',
            ]);

            if ($ccr) {
                $ccr->update($ccrData);
            } else {
                FinanceTransaction::create(array_merge($ccrData, [
                    'company_code'   => '01',
                    'voucher_no'     => $voucher_no,
                    'transaction_by' => $done_by,
                    'done_by'        => $done_by,
                ]));
            }

            // Commission Dr (Discount Allowed side)
            $cdrData = array_merge($commissionCommon, [
                'acid'         => $discountAccountId,
                'to_acc_name'  => $to_acc_name,
                'type'         => 'CR',
                'balance_type' => 'Dr',
            ]);

            if ($cdr) {
                $cdr->update($cdrData);
            } else {
                FinanceTransaction::create(array_merge($cdrData, [
                    'company_code'   => '01',
                    'voucher_no'     => $voucher_no,
                    'transaction_by' => $done_by,
                    'done_by'        => $done_by,
                ]));
            }
        } else {
            // commission ekhon 0 (ba Discount Allowed) -> purano commission row thakle muche dao
            if ($commission_cr_id) {
                FinanceTransaction::where('id', $commission_cr_id)->where('voucher_no', $voucher_no)->delete();
            }
            if ($commission_dr_id) {
                FinanceTransaction::where('id', $commission_dr_id)->where('voucher_no', $voucher_no)->delete();
            }
        }

        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        return response()->json([
            'message' => 'Ops! Could Not Update Voucher. ' . $e->getMessage(),
        ], 500);
    }

    return response()->json([
        'success' => true,
        'message' => 'Received Voucher Updated Successfully!',
    ]);
}
    // paymentVoucher
    public function paymentVoucher()
    {
        // dd($GLOBALS['PurchaseAccount'].':'. $GLOBALS['PurchaseAccountID']);
        $startDate = Carbon::now()->format('d-m-Y');
        $endDate = Carbon::now()->format('d-m-Y');
        return view('pages.finance.voucher.payment_voucher', compact('startDate', 'endDate'));
    }

    // received voucher search list PDF
    public function paymentVoucherDateSearch($startDate, $endDate, $pdf)
    {
        // Invoice Type
        $inv = '01CP';
        $SVInv = '01PV';
        // Base query for received vouchers
        $paymentVouchersQuery = FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
            ->select('finance_transactions.*', 'finance_accounts.account_name as acid_name','finance_accounts.id as id')
            ->where('finance_transactions.balance_type', 'Dr')
            ->where('finance_transactions.type', 'CP')
             ->where('voucher_no', 'LIKE', '01CP0%')// Filter by balance_type 'Dr'
            ->when($startDate && $endDate && $startDate !== '0' && $endDate !== '0', function ($query) use ($startDate, $endDate) {
                $query->whereBetween(DB::raw('DATE(voucher_date)'), [$startDate, $endDate]);
            })
            ->where(function ($query) use ($inv, $SVInv) {
                $query->where('voucher_no', 'LIKE', '%' . $inv . '%')
                    ->orWhere(function ($query) use ($SVInv) {
                        $query->where('voucher_no', 'LIKE', '%' . $SVInv . '%')
                            ->where('acid', '!=', $GLOBALS['PurchaseAccountID'])
                            ->where('to_acc_name', '!=', $GLOBALS['PurchaseAccountName']);
                    });
            });
        // Handle JSON response
        if ($pdf == "list") {
            $paymentVouchers = $paymentVouchersQuery->orderBy('finance_transactions.voucher_date', 'DESC')->orderBy('finance_transactions.id', 'DESC')->get();
            return response()->json($paymentVouchers);
        }
        // Handle PDF response
        if ($pdf == "pdfurl") {
            $paymentVouchers = $paymentVouchersQuery->orderBy('finance_transactions.voucher_date', 'ASC')->get();
            $companySetting = CompanySetting::where('status', 1)->latest()->first();
            $data = [
                'company_name' => $companySetting->company_name,
                'company_address' => $companySetting->company_address,
                'company_logo_one' => $companySetting->company_logo_one,
                'company_mobile' => $companySetting->company_mobile,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ];
            $pdf = PDF::loadView('pages.pdf.payment_voucher_date_search_pdf', array('paymentVouchers' => $paymentVouchers, 'data' => $data));
            $pdf->setPaper('A4', 'portrait '); // landscape
            return $pdf->stream(Carbon::now() . '-payment_voucher_date_search_pdf.pdf');
        }

        return response()->json(['error' => 'Invalid PDF type specified'], 400); // Handle invalid pdf parameter
    }


    // receivedVoucher PDF
    public function paymentVoucherReportPdf($invoices)
    {
        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name'] = $companySetting->company_name;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['title'] = 'Testing Page Number In Body';
        // voucherNo data
        $voucherNo = FinanceTransaction::where('voucher_no', $invoices)->orderBy('id', 'DESC')->get();
        $amount = $voucherNo[0]->amount;
        $data['amount'] = $amount;

        // $data['amount'] = $voucherNo[0]->amount;
        $pdf = PDF::loadView('pages.pdf.payment_voucher_report_pdf', array('voucherNo' => $voucherNo, 'data' => $data));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('-payment_voucher_report_pdf.pdf');
    }

    // paymentVoucher Store
     public function paymentVoucherStore(Request $request)
    {
        // $data = $request->all();
        // dd($data);

        $validator = Validator::make($request->all(), [
            'date' => 'required',
            'accounts_name' => 'required',
            'received_to' => 'required',
            'payment_type' => 'required',
            'amount' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $done_by = Auth::user()->name;

        $date = $request->input('date');
        $acid = $request->input('accounts_name');
        $to_acc_id = $request->input('received_to');
        $amount = $request->input('amount');
        $remarks = $request->input('remarks');
        $discount = $request->input('commission_amount');

        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');

        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');

        $acid_name = FinanceAccount::where('id', $acid)->value('account_name');
        $to_acc_name = FinanceAccount::where('id', $to_acc_id)->value('account_name');
        // dd($acid_name);

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $acid)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        //$payment_type = $request->input('payment_type');
        $payment_type = $payAccGroupName;

        $formatAmount = formatCurrency($amount);

        // ---- Main "payment" narration: who paid, to whom, how much, through what method ----
        if ($payAccGroupName == 'Bank Account') {
            if ($cheque_type == 'Cheque') {
                $narration[] = "Payment: $acid_name Payment To: $to_acc_name, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Payment Amount:$formatAmount TK $remarks\n";
            } else {
                $narration[] = "Payment: $acid_name Payment To: $to_acc_name, Through Bank $cheque_type, Payment Amount:$formatAmount TK $remarks\n";
            }
        } else if ($payAccGroupName == 'Mobile Bank') {
            $narration[] = "Payment: $acid_name Payment To: $to_acc_name, Through Mobile Bank:$mobile_bank_name, Mobile Number: $mobile_number, Transaction ID:$transaction_id, Payment Amount:$formatAmount TK $remarks\n";
        } else {
            $narration[] = "Payment: $acid_name Payment To: $to_acc_name, Through Cash, Payment Amount:$formatAmount TK $remarks\n";
        }

        // ---- Commission narration: only built when a commission/discount amount is actually given ----
        if ($discount > 0) {
            $formatDiscount = formatCurrency($discount);
            $narration[] = "Commission: $acid_name Given Commission To: $to_acc_name, Commission Amount:$formatDiscount TK $remarks\n";
        }

        $narration = implode("\n", $narration);
        echo $narration;

        DB::beginTransaction();
        try {
            $cpVoucher = DB::table('invoiceno')->first('voucher_no');
            $getCpVoucherNo = $cpVoucher->voucher_no;
            $cpVoucherNo = '01CP' . str_pad($getCpVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCpVoucherNo + 1,
            ]);
            // dd('done');

            // ===================== PAYMENT AMOUNT (main) =====================
            $paymentNarration = "Payment To: $to_acc_name, Through $payAccGroupName, Payment Amount:$formatAmount TK" . ($remarks ? " - $remarks" : '');

            $FinanceTransactionDr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $cpVoucherNo,
                'voucher_date' => $date,
                'acid' => $to_acc_id,
                'to_acc_name' => $acid_name,
                'type' => 'CP',
                'amount' => $amount,
                'balance_type' => 'Dr',
                'payment_type' => $payment_type,
                'narration' => $paymentNarration,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            $FinanceTransactionCr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $cpVoucherNo,
                'voucher_date' => $date,
                'acid' => $acid,
                'to_acc_name' => $to_acc_name,
                'type' => 'CP',
                'amount' => $amount,
                'balance_type' => 'Cr',
                'payment_type' => $payment_type,
                'narration' => $paymentNarration,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            // ===================== COMMISSION AMOUNT (only if given) =====================
            if ($discount > 0) {
                $formatDiscount = formatCurrency($discount);
                $commissionNarration = "Commission Received From: $to_acc_name, To: 'Discount Received', Commission Amount:$formatDiscount TK" . ($remarks ? " - $remarks" : '');

                $FinanceTransactionDr = FinanceTransaction::create([
                    'company_code' => '01',
                    'voucher_no' => $cpVoucherNo,
                    'voucher_date' => $date,
                    'acid' => $to_acc_id,
                    'to_acc_name' => 'Discount Received',
                    'type' => 'CP',
                    'amount' => $discount,
                    'balance_type' => 'Dr',
                    'payment_type' => $payment_type,
                    'narration' => $commissionNarration,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'transaction_date' => $date,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                    'updated_by' => $done_by,
                ]);

                $FinanceTransactionCr = FinanceTransaction::create([
                    'company_code' => '01',
                    'voucher_no' => $cpVoucherNo,
                    'voucher_date' => $date,
                    'acid' => 1013,
                    'to_acc_name' => $to_acc_name,
                    'type' => 'CP',
                    'amount' => $discount,
                    'balance_type' => 'Cr',
                    'payment_type' => $payment_type,
                    'narration' => $commissionNarration,
                    'cheque_no' => $cheque_no,
                    'cheque_date' => $cheque_date,
                    'cheque_type' => $cheque_type,
                    'transaction_date' => $date,
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                    'updated_by' => $done_by,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Payment Voucher Entry. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Payment Voucher Entry Added Successfully!',
            'alert-type' => 'success'
        ]);
    }



public function paymentVoucherEdit($voucher_no)
{
    $transactions = FinanceTransaction::where('voucher_no', $voucher_no)
        ->where(function ($q) {
            $q->where('type', 'CP')
              ->orWhere('invoice_type', 'PAYMENT');
        })
        ->orderBy('id')
        ->get();

    if ($transactions->isEmpty()) {
        return response()->json(['error' => 'No payment entry found for this voucher.'], 404);
    }

    // id অনুযায়ী sort করা Dr এবং Cr rows আলাদা করি (creation order অনুযায়ী)
    $drRows = $transactions->where('balance_type', 'Dr')->sortBy('id')->values();
    $crRows = $transactions->where('balance_type', 'Cr')->sortBy('id')->values();

    // store() এ প্রথমে তৈরি হয় main Dr/Cr
    $mainDr = $drRows->first();
    $mainCr = $crRows->first();

    // থাকলে, দ্বিতীয় Dr/Cr = commission row
    $commissionDr = $drRows->count() > 1 ? $drRows->get(1) : null;
    $commissionCr = $crRows->count() > 1 ? $crRows->get(1) : null;

    if (!$mainDr || !$mainCr) {
        return response()->json(['error' => 'Could not resolve main Dr/Cr rows for this voucher.'], 404);
    }

    return response()->json([
        'voucher_no'         => $voucher_no,
        'date'               => $mainDr->voucher_date,
        'accounts_name'      => $mainCr->acid,
        'received_to'        => $mainDr->acid,
        'payment_type'       => $mainDr->payment_type,
        'amount'             => $mainDr->amount,
        'commission_amount'  => $commissionDr ? $commissionDr->amount : 0,
        'remarks'            => $mainDr->narration,
        'from_bank_name'     => $mainDr->from_bank_name,
        'from_branch_name'   => $mainDr->from_branch_name,
        'cheque_type'        => $mainDr->cheque_type,
        'cheque_no'          => $mainDr->cheque_no,
        'cheque_date'        => $mainDr->cheque_date,
        'mobile_bank_name'   => $mainDr->mobile_bank_name ?? '',
        'mobile_number'      => $mainDr->mobile_number ?? '',
        'transaction_id'     => $mainDr->transaction_id ?? '',

        'main_dr_id'         => $mainDr->id,
        'main_cr_id'         => $mainCr->id,
        'commission_dr_id'   => $commissionDr ? $commissionDr->id : null,
        'commission_cr_id'   => $commissionCr ? $commissionCr->id : null,
    ]);
}



public function paymentVoucherUpdate(Request $request, $voucher_no)
{
    $validator = Validator::make($request->all(), [
        'date' => 'required',
        'accounts_name' => 'required',
        'received_to' => 'required',
        'payment_type' => 'required',
        'amount' => 'required',
        'main_dr_id' => 'required',
        'main_cr_id' => 'required',
    ]);
 
    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }
 
    $done_by = Auth::user()->name;
 
    $date = $request->input('date');
    $acid = $request->input('accounts_name');    // paying account (Cash/Bank/mBank)
    $to_acc_id = $request->input('received_to'); // party (Payment To)
    $amount = $request->input('amount');
    $remarks = $request->input('remarks');
    $discount = $request->input('commission_amount');
 
    $from_bank_name = $request->input('from_bank_name');
    $from_branch_name = $request->input('from_branch_name');
    $cheque_type = $request->input('cheque_type');
    $cheque_no = $request->input('cheque_no');
    $cheque_date = $request->input('cheque_date');
    $mobile_bank_name = $request->input('mobile_bank_name');
    $mobile_number = $request->input('mobile_number');
    $transaction_id = $request->input('transaction_id');
 
    $main_dr_id = $request->input('main_dr_id');
    $main_cr_id = $request->input('main_cr_id');
    $commission_dr_id = $request->input('commission_dr_id'); // may be null/empty
    $commission_cr_id = $request->input('commission_cr_id');
 
    $acid_name = FinanceAccount::where('id', $acid)->value('account_name');
    $to_acc_name = FinanceAccount::where('id', $to_acc_id)->value('account_name');
 
    $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
        ->where('finance_accounts.account_status', 1)
        ->where('finance_accounts.id', $acid)
        ->value('finance_groups.group_name');
 
    $payment_type = $payAccGroupName;
    $formatAmount = formatCurrency($amount);
    $paymentNarration = "Payment To: $to_acc_name, Through $payAccGroupName, Payment Amount:$formatAmount TK" . ($remarks ? " - $remarks" : '');
 
    DB::beginTransaction();
    try {
        // ---- verify rows belong to this voucher ----
        $drRow = FinanceTransaction::where('id', $main_dr_id)->where('voucher_no', $voucher_no)->first();
        $crRow = FinanceTransaction::where('id', $main_cr_id)->where('voucher_no', $voucher_no)->first();
 
        if (!$drRow || !$crRow) {
            DB::rollback();
            return back()->withErrors(['error' => 'Original voucher rows not found. Update aborted.']);
        }
 
        $commonFields = [
            'voucher_date' => $date,
            'amount' => $amount,
            'payment_type' => $payment_type,
            'narration' => $paymentNarration,
            'from_bank_name' => $from_bank_name,
            'from_branch_name' => $from_branch_name,
            'cheque_no' => $cheque_no,
            'cheque_date' => $cheque_date,
            'cheque_type' => $cheque_type,
            'mobile_bank_name' => $mobile_bank_name,
            'mobile_number' => $mobile_number,
            'transaction_id' => $transaction_id,
            'transaction_date' => $date,
            'updated_by' => $done_by,
        ];
 
        // ---- Update Dr row (FIX: matches store() -> acid = party, to_acc_name = paying account name) ----
        $drRow->update(array_merge($commonFields, [
            'acid' => $to_acc_id,
            'to_acc_name' => $acid_name,
        ]));
 
        // ---- Update Cr row (FIX: matches store() -> acid = paying account, to_acc_name = party name) ----
        $crRow->update(array_merge($commonFields, [
            'acid' => $acid,
            'to_acc_name' => $to_acc_name,
        ]));
 
        // ---- Commission rows ----
        if ($discount > 0) {
            $formatDiscount = formatCurrency($discount);
            $commissionNarration = "Commission Received From: $to_acc_name, To: 'Discount Received', Commission Amount:$formatDiscount TK" . ($remarks ? " - $remarks" : '');
 
            $commissionCommon = [
                'voucher_date' => $date,
                'amount' => $discount,
                'payment_type' => $payment_type,
                'narration' => $commissionNarration,
                'from_bank_name' => $from_bank_name,
                'from_branch_name' => $from_branch_name,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'updated_by' => $done_by,
            ];
 
            if ($commission_dr_id && $commission_cr_id) {
                // already exist -> update them
                $cdr = FinanceTransaction::where('id', $commission_dr_id)->where('voucher_no', $voucher_no)->first();
                $ccr = FinanceTransaction::where('id', $commission_cr_id)->where('voucher_no', $voucher_no)->first();
 
                if ($cdr) {
                    // FIX: matches store() -> commission Dr acid = party (to_acc_id), not paying account
                    $cdr->update(array_merge($commissionCommon, [
                        'acid' => $to_acc_id,
                        'to_acc_name' => 'Discount Received',
                    ]));
                }
                if ($ccr) {
                    // commission Cr acid stays fixed = 601 (already correct before)
                    $ccr->update(array_merge($commissionCommon, [
                        'acid' => 601,
                        'to_acc_name' => $to_acc_name,
                    ]));
                }
            } else {
                // didn't exist before -> create new commission pair (FIX: acid = $to_acc_id, matches store())
                FinanceTransaction::create(array_merge($commissionCommon, [
                    'company_code' => '01',
                    'voucher_no' => $voucher_no,
                    'acid' => $to_acc_id,
                    'to_acc_name' => 'Discount Received',
                    'type' => 'CP',
                    'balance_type' => 'Dr',
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]));
 
                FinanceTransaction::create(array_merge($commissionCommon, [
                    'company_code' => '01',
                    'voucher_no' => $voucher_no,
                    'acid' => 601,
                    'to_acc_name' => $to_acc_name,
                    'type' => 'CP',
                    'balance_type' => 'Cr',
                    'transaction_by' => $done_by,
                    'done_by' => $done_by,
                ]));
            }
        } else {
            // discount is 0 now but commission rows existed before -> remove them
            if ($commission_dr_id) {
                FinanceTransaction::where('id', $commission_dr_id)->where('voucher_no', $voucher_no)->delete();
            }
            if ($commission_cr_id) {
                FinanceTransaction::where('id', $commission_cr_id)->where('voucher_no', $voucher_no)->delete();
            }
        }
 
        DB::commit();
    } catch (\Exception $e) {
        DB::rollback();
        return back()->withErrors(['error' => 'Ops! Could Not Update Voucher. ' . $e->getMessage()]);
    }
 
    return back()->with([
        'message' => 'Payment Voucher Updated Successfully!',
        'alert-type' => 'success'
    ]);
}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $data = $request->all();
        // dd($data);

        $validator = Validator::make($request->all(), [
            'date' => 'required',
            'accounts_name' => 'required',
            'received_from' => 'required',
            'amount' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $date = $request->input('date');
        $accounts_name = $request->input('accounts_name');
        $received_from = $request->input('received_from');
        $amount = $request->input('amount');
        $narration = $request->input('narration');
        $done_by = Auth::user()->name;

        DB::beginTransaction();
        try {
            $crVoucher = DB::table('invoiceno')->first('cr_voucher_no');
            $getCrVoucherNo = $crVoucher->cr_voucher_no;
            $crVoucherNo = '01CR' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'cr_voucher_no' => $getCrVoucherNo + 1,
            ]);
            // dd('done');

            $FinanceTransactionDr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $date,
                'acid' => $accounts_name,
                'received_acid' => $received_from,
                'type' => 'CR',
                'amount' => $amount,
                'balance_type' => 'Dr',
                'narration' => $narration,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            $FinanceTransactionCr = FinanceTransaction::create([
                'company_code' => '01',
                'voucher_no' => $crVoucherNo,
                'voucher_date' => $date,
                'acid' => $accounts_name,
                'received_acid' => $received_from,
                'type' => 'CR',
                'amount' => $amount,
                'balance_type' => 'Cr',
                'narration' => $narration,
                'transaction_date' => $date,
                'transaction_by' => $done_by,
                'done_by' => $done_by,
                'updated_by' => $done_by,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Ops ! Could Not add Received Voucher Entry. DB transaction lost']);
        }
        return back()->with([
            'message' => 'Received Voucher Entry Added Successfully!',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(FinanceTransaction $financeTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinanceTransaction $financeTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinanceTransaction $financeTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinanceTransaction $financeTransaction)
    {
        //
    }
// public function generalLedger()
// {
//     $accountList = FinanceAccount::select(
//         'id',
//         'account_name',
//         'account_address',
//         'financegroup_id'
//     )
//     ->whereNotIn('financegroup_id', [1,4,5,6,9,10,12])
//     ->whereNotExists(function ($query) {
//     $query->select(DB::raw(1))
//         ->from('customers')
//         ->whereColumn('customers.ac_id', 'finance_accounts.id')
//         ->where('customers.customer_type', 3);
// })
//     ->get();

//     $groups = DB::table('finance_groups')
//         ->whereNotIn('id', [1,4,5,6,9,10,12])
//         ->select('id', 'group_name')
//         ->get();

//     $summary = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {

//         $join->on('ft.acid', '=', 'finance_accounts.id')
//              ->whereBetween('ft.voucher_date', [
//                  now()->startOfYear()->format('Y-m-d'),
//                  now()->format('Y-m-d')
//              ]);
//     })
//     ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])

//     ->whereNotExists(function ($query) {
//         $query->select(DB::raw(1))
//             ->from('customers')
//             ->whereColumn('customers.ac_id', 'finance_accounts.id')
//             ->where('customers.customer_type', 3);
//     })

//     ->selectRaw("
//         finance_accounts.id,
//         finance_accounts.account_name,
//         finance_accounts.account_address,
//         finance_accounts.financegroup_id,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
//     ")
//     ->groupBy(
//         'finance_accounts.id',
//         'finance_accounts.account_name',
//         'finance_accounts.account_address',
//         'finance_accounts.financegroup_id'
//     )
//     ->get();

//     return view(
//         'pages.finance.ledger.index',
//         compact('accountList', 'summary', 'groups')
//     );
// }


//      public function generalLedgerSearch($accountHead, $startDate, $endDate, $pdf, Request $request)
// {
//     $groupId = $request->group_id;

//     $ac_id = (int) $accountHead;
//     $start_date = Carbon::parse($startDate)->format('Y-m-d');
//     $end_date = Carbon::parse($endDate)->format('Y-m-d');
//     $opening_end_date = Carbon::parse($startDate)->subDay()->format('Y-m-d');

//     // ==========================
//     // SUMMARY MODE
//     // ==========================
//     if ($ac_id == 0) {

//      $query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) use ($start_date, $end_date) {

//         $join->on('ft.acid', '=', 'finance_accounts.id')
//              ->whereBetween('ft.voucher_date', [$start_date, $end_date]);

//     })
//     ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
//       ->whereNotExists(function ($query) {
//         $query->select(DB::raw(1))
//             ->from('customers')
//             ->whereColumn('customers.ac_id', 'finance_accounts.id')
//             ->where('customers.customer_type', 3);
//     })
//     ->selectRaw("
//         finance_accounts.id,
//         finance_accounts.account_name,
//         finance_accounts.financegroup_id,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
//     ")
//     ->groupBy(
//         'finance_accounts.id',
//         'finance_accounts.account_name',
//         'finance_accounts.financegroup_id'
//     );

//         if ($groupId) {
//             $query->where('finance_accounts.financegroup_id', $groupId);
//         }

//         $general_ledger = $query->get();

//         return response()->json($general_ledger);
//     }

//     // ==========================
//     // OPENING BALANCE
//     // ==========================
//     $opening = DB::table('finance_transactions')
//         ->where('acid', $ac_id)
//         ->whereDate('voucher_date', '<=', $opening_end_date)
//         ->selectRaw("
//             COALESCE(
//                 SUM(
//                     CASE
//                         WHEN balance_type='Dr'
//                         THEN amount
//                         ELSE -amount
//                     END
//                 ),0
//             ) as balance
//         ")
//         ->first();

//     $openingBalance = $opening->balance ?? 0;

//     $ledger = DB::table('finance_transactions')
//     ->selectRaw("
//         DATE_FORMAT(voucher_date,'%d-%m-%Y') as date,
//         voucher_no,
//         invoice_no,
//         to_acc_name,
//         amount,
//         balance_type,
//         narration,
//         type,
//         done_by,
//         created_at,
//         updated_at
//     ")
//     ->where('acid', $ac_id)
//     ->whereBetween('voucher_date', [$start_date, $end_date])
//     ->orderBy('voucher_date')
//     ->orderBy('voucher_no')
//     ->get();

//     $data = [];

//     $data[] = (object)[
//         'date' => '',
//         'voucher_no' => '',
//         'invoice_no' => '',
//         'to_acc_name' => '',
//         'amount' => abs($openingBalance),
//         'balance_type' => $openingBalance >= 0 ? 'Dr' : 'Cr',
//         'narration' => 'Opening Balance as on : '.Carbon::parse($startDate)->format('d-m-Y'),
//         'type' => '',
//         'done_by' => '',
//         'created_at' => '',
//         'updated_at' => '',
//     ];

//     foreach ($ledger as $row) {
//         $data[] = $row;
//     }

//     if ($pdf == "list") {
//         return response()->json($data);
//     }

//     if ($pdf == "pdfurl") {

//         $companySetting = CompanySetting::latest('id')->first();

//         $pdfData = [
//             'company_name' => $companySetting->company_name,
//             'company_address' => $companySetting->company_address,
//             'factory_address' => $companySetting->factory_address,
//             'company_logo_one' => $companySetting->company_logo_one,
//             'company_mobile' => $companySetting->company_mobile,
//             'start_date' => $startDate,
//             'end_date' => $endDate,
//             'customerInfo' => FinanceAccount::find($ac_id)
//         ];

//         $pdf = PDF::loadView(
//             'pages.pdf.generalLedger_pdf',
//             [
//                 'generalLedger' => $data,
//                 'data' => $pdfData
//             ]
//         );

//         return $pdf->stream(now().'-general-ledger.pdf');
//     }
// }
// public function generalLedgerSummary(Request $request)
// {
//     $groupId = $request->group_id;
//     $accountId = $request->account_id;

//     $query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {

//         $join->on('ft.acid', '=', 'finance_accounts.id')
//              ->whereBetween('ft.voucher_date', [
//                  now()->startOfYear()->format('Y-m-d'),
//                  now()->format('Y-m-d')
//              ]);
//     })
//     ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
//       ->whereNotExists(function ($query) {
//         $query->select(DB::raw(1))
//             ->from('customers')
//             ->whereColumn('customers.ac_id', 'finance_accounts.id')
//             ->where('customers.customer_type', 3);
//     })
//     ->selectRaw("
//         finance_accounts.id,
//         finance_accounts.account_name,
//         finance_accounts.account_address,
//         finance_accounts.financegroup_id,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

//         COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
//     ")
//     ->groupBy(
//         'finance_accounts.id',
//         'finance_accounts.account_name',
//         'finance_accounts.account_address',
//         'finance_accounts.financegroup_id'
//     );

//     if ($groupId) {
//         $query->where('finance_accounts.financegroup_id', $groupId);
//     }

//     if ($accountId) {
//         $query->where('finance_accounts.id', $accountId);
//     }

//     return response()->json($query->get());
// }
// public function generalLedgerSummaryPdf(Request $request)
// {
//     $groupId   = $request->group_id;
//     $accountId = $request->account_id;

//     $query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {
//             $join->on('ft.acid', '=', 'finance_accounts.id')
//                  ->whereBetween('ft.voucher_date', [
//                      now()->startOfYear()->format('Y-m-d'),
//                      now()->format('Y-m-d')
//                  ]);
//         })
//         ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])

//         // ✅ এটা generalLedgerSummary তে ছিল, PDF তে ছিল না — এখন যোগ করুন
//         ->whereNotExists(function ($query) {
//             $query->select(DB::raw(1))
//                 ->from('customers')
//                 ->whereColumn('customers.ac_id', 'finance_accounts.id')
//                 ->where('customers.customer_type', 3);
//         })

//         ->selectRaw("
//             finance_accounts.id,
//             finance_accounts.account_name,
//             finance_accounts.account_address,
//             finance_accounts.financegroup_id,
//             COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,
//             COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,
//             COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
//         ")
//         ->groupBy(
//             'finance_accounts.id',
//             'finance_accounts.account_name',
//             'finance_accounts.account_address',
//             'finance_accounts.financegroup_id'
//         );

//     if (!empty($groupId))   $query->where('finance_accounts.financegroup_id', $groupId);
//     if (!empty($accountId)) $query->where('finance_accounts.id', $accountId);

//     $data = $query->get();

//     $pdf = Pdf::loadView(
//         'pages.pdf.general_ledger_summary_pdf',
//         [
//             'data'      => $data,
//             'groupId'   => $groupId,
//             'accountId' => $accountId,
//         ]
//     )->setPaper('a4', 'portrait');

//     return $pdf->stream('general-ledger-summary.pdf');
// }



 private string $effDate = "DATE(COALESCE(ft.approve_date, ft.voucher_date))";

    /** User ja ja customer type dekhte pare tar list (permission name = type_name) */
private function allowedCustomerTypes()
{
    $user = auth()->user();

    // user er permission gulo lowercase kore nin
    $userPerms = $user->getAllPermissions()
        ->pluck('name')
        ->map(fn ($p) => mb_strtolower(trim($p)))
        ->all();

    return DB::table('customer_types')
        ->select('id', 'type_name', 'status')
        ->get()
        ->filter(fn ($t) => in_array(mb_strtolower(trim($t->type_name)), $userPerms, true))
        ->values();
}

private function allowedCustomerTypeIds(): array
{
    return $this->allowedCustomerTypes()->pluck('id')->all();
}

/** Je customer er type allowed na, tader account bad dao. Customer na hoye onno account (supplier, bank etc.) thikই thakbe */
private function restrictByCustomerType($query, array $allowedIds)
{
    return $query->whereNotExists(function ($q) use ($allowedIds) {
        $q->select(DB::raw(1))
            ->from('customers')
            ->whereColumn('customers.ac_id', 'finance_accounts.id')
            ->whereNotIn('customers.customer_type', $allowedIds);
    });
}
public function generalLedger()
{

// dd(
//     auth()->user()->getAllPermissions()->pluck('name'),
//     DB::table('customer_types')->pluck('type_name'),
//     $this->allowedCustomerTypes()
// );
    $allowedIds = $this->allowedCustomerTypeIds();

$accountList = $this->restrictByCustomerType(
    FinanceAccount::select(
        'finance_accounts.id',
        'finance_accounts.account_name',
        'finance_accounts.account_address',
        'finance_accounts.financegroup_id'
    )
    ->addSelect([
        'customer_type' => DB::table('customers')
            ->select('customer_type')
            ->whereColumn('customers.ac_id', 'finance_accounts.id')
            ->limit(1)
    ])
    ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12]),
    $allowedIds
)->get();

// dropdown e shudhu allowed + active type
$customerTypes = $this->allowedCustomerTypes()->where('status', 1)->values();

    $groups = DB::table('finance_groups')
        ->whereNotIn('id', [1,4,5,6,9,10,12])
        ->select('id', 'group_name')
        ->get();




    $summary = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {
    $join->on('ft.acid', '=', 'finance_accounts.id')
         ->whereRaw("{$this->effDate} BETWEEN ? AND ?", [
             now()->startOfYear()->format('Y-m-d'),
             now()->format('Y-m-d'),
         ]);
})
    ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
    ->tap(fn ($q) => $this->restrictByCustomerType($q, $allowedIds))

    

    ->selectRaw("
        finance_accounts.id,
        finance_accounts.account_name,
        finance_accounts.account_address,
        finance_accounts.financegroup_id,

        COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

        COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

        COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
    ")
    ->groupBy(
        'finance_accounts.id',
        'finance_accounts.account_name',
        'finance_accounts.account_address',
        'finance_accounts.financegroup_id'
    )
    ->get();

    return view(
        'pages.finance.ledger.index',
        compact('accountList', 'summary', 'groups','customerTypes')
    );
}


 public function generalLedgerSearch($accountHead, $startDate, $endDate, $pdf, Request $request)
{
    $allowedIds = $this->allowedCustomerTypeIds();
    $groupId = $request->group_id;

    $ac_id = (int) $accountHead;
    $start_date = Carbon::parse($startDate)->format('Y-m-d');
    $end_date = Carbon::parse($endDate)->format('Y-m-d');
    $opening_end_date = Carbon::parse($startDate)->subDay()->format('Y-m-d');

    // ✅ transport cost এখন আলাদা TRANSPORT invoice_type হিসেবে
    // finance_transactions এ সরাসরি Dr/Cr entry হয়ে যায়,
    // তাই আর কোনো special CASE WHEN বা stocks join দরকার নেই।
    // সরাসরি ft.amount ব্যবহার হবে সব জায়গায়।

    // ==========================
    // SUMMARY MODE
    // ==========================
    if ($ac_id == 0) {

        $query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) use ($start_date, $end_date) {
        $join->on('ft.acid', '=', 'finance_accounts.id')
             ->whereRaw("{$this->effDate} BETWEEN ? AND ?", [$start_date, $end_date]);
    })
            ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
            ->tap(fn ($q) => $this->restrictByCustomerType($q, $allowedIds))
            
            ->selectRaw("
                finance_accounts.id,
                finance_accounts.account_name,
                finance_accounts.financegroup_id,

                COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

                COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

                COALESCE(SUM(
                    CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END
                ),0) as balance
            ")
            ->groupBy(
                'finance_accounts.id',
                'finance_accounts.account_name',
                'finance_accounts.financegroup_id'
            );

        if ($groupId) {
            $query->where('finance_accounts.financegroup_id', $groupId);
        }

        $general_ledger = $query->get();

        return response()->json($general_ledger);
    }

    // ==========================
    // OPENING BALANCE
    // ==========================
    $blocked = DB::table('customers')
    ->where('ac_id', $ac_id)
    ->whereNotIn('customer_type', $allowedIds)
    ->exists();

abort_if($blocked, 403, 'You do not have permission to view this customer ledger.');
    $openingQuery = DB::table('finance_transactions as ft')
    ->where('ft.acid', $ac_id)
    ->where('ft.status', 0)
    ->whereRaw("{$this->effDate} <= ?", [$opening_end_date])
    ->selectRaw("
        COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
    ");

    $opening = $openingQuery->first();

    $openingBalance = $opening->balance ?? 0;

    // ==========================
    // LEDGER LIST
    // ==========================
    $ledger = DB::table('finance_transactions as ft')
    ->select(
        DB::raw("DATE_FORMAT(COALESCE(ft.approve_date, ft.voucher_date),'%d-%m-%Y') as date"),
        'ft.voucher_no',
        'ft.invoice_no',
        'ft.to_acc_name',
        'ft.amount',
        'ft.balance_type',
        'ft.narration',
        'ft.type',
        'ft.done_by',
        'ft.created_at',
        'ft.updated_at'
    )
    ->where('ft.acid', $ac_id)
    ->where('ft.status', 0)
    ->whereRaw("{$this->effDate} BETWEEN ? AND ?", [$start_date, $end_date])
    ->orderByRaw("{$this->effDate} ASC")
    ->orderBy('ft.id', 'asc')
    ->get();

    $data = [];

    $data[] = (object)[
        'date' => '',
        'voucher_no' => '',
        'invoice_no' => '',
        'to_acc_name' => '',
        'amount' => abs($openingBalance),
        'balance_type' => $openingBalance >= 0 ? 'Dr' : 'Cr',
        'narration' => 'Opening Balance as on : '.Carbon::parse($startDate)->format('d-m-Y'),
        'type' => '',
        'done_by' => '',
        'created_at' => '',
        'updated_at' => '',
    ];

    foreach ($ledger as $row) {
        $data[] = $row;
    }

    if ($pdf == "list") {
        return response()->json($data);
    }

    if ($pdf == "pdfurl") {

        $companySetting = CompanySetting::latest('id')->first();

        $pdfData = [
            'company_name' => $companySetting->company_name,
            'company_address' => $companySetting->company_address,
            'factory_address' => $companySetting->factory_address,
            'company_logo_one' => $companySetting->company_logo_one,
            'company_mobile' => $companySetting->company_mobile,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'customerInfo' => FinanceAccount::find($ac_id)
        ];

        $pdf = PDF::loadView(
            'pages.pdf.generalLedger_pdf',
            [
                'generalLedger' => $data,
                'data' => $pdfData
            ]
        );

        return $pdf->stream(now().'-general-ledger.pdf');
    }
}
public function generalLedgerSummary(Request $request)
{
    $groupId = $request->group_id;
    $accountId = $request->account_id;
    $allowedIds = $this->allowedCustomerTypeIds();
$query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {
    $join->on('ft.acid', '=', 'finance_accounts.id')
         ->where('ft.status', 0)
         ->whereRaw("{$this->effDate} BETWEEN ? AND ?", [
             now()->startOfYear()->format('Y-m-d'),
             now()->format('Y-m-d'),
         ]);
})
    ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
    ->tap(fn ($q) => $this->restrictByCustomerType($q, $allowedIds))
      
    ->selectRaw("
        finance_accounts.id,
        finance_accounts.account_name,
        finance_accounts.account_address,
        finance_accounts.financegroup_id,

        COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,

        COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,

        COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
    ")
    ->groupBy(
        'finance_accounts.id',
        'finance_accounts.account_name',
        'finance_accounts.account_address',
        'finance_accounts.financegroup_id'
    );

    if ($groupId) {
        $query->where('finance_accounts.financegroup_id', $groupId);
    }

    $customerType = $request->customer_type;

if (!empty($customerType)) {
    $query->whereExists(function ($q) use ($customerType) {
        $q->select(DB::raw(1))
          ->from('customers')
          ->whereColumn('customers.ac_id', 'finance_accounts.id')
          ->where('customers.customer_type', $customerType);
    });
}


    if ($accountId) {
        $query->where('finance_accounts.id', $accountId);
    }

    return response()->json($query->get());
}
public function generalLedgerSummaryPdf(Request $request)
{
    $allowedIds = $this->allowedCustomerTypeIds();
    $groupId   = $request->group_id;
    $accountId = $request->account_id;

$query = FinanceAccount::leftJoin('finance_transactions as ft', function ($join) {
    $join->on('ft.acid', '=', 'finance_accounts.id')
         ->where('ft.status', 0)
         ->whereRaw("{$this->effDate} BETWEEN ? AND ?", [
             now()->startOfYear()->format('Y-m-d'),
             now()->format('Y-m-d'),
         ]);
})
        ->whereNotIn('finance_accounts.financegroup_id', [1,4,5,6,9,10,12])
        ->tap(fn ($q) => $this->restrictByCustomerType($q, $allowedIds))

    

        ->selectRaw("
            finance_accounts.id,
            finance_accounts.account_name,
            finance_accounts.account_address,
            finance_accounts.financegroup_id,
            COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE 0 END),0) as total_debit,
            COALESCE(SUM(CASE WHEN ft.balance_type='Cr' THEN ft.amount ELSE 0 END),0) as total_credit,
            COALESCE(SUM(CASE WHEN ft.balance_type='Dr' THEN ft.amount ELSE -ft.amount END),0) as balance
        ")
        ->groupBy(
            'finance_accounts.id',
            'finance_accounts.account_name',
            'finance_accounts.account_address',
            'finance_accounts.financegroup_id'
        );

    if (!empty($groupId))   $query->where('finance_accounts.financegroup_id', $groupId);
    if (!empty($accountId)) $query->where('finance_accounts.id', $accountId);

    $data = $query->get();

    $pdf = Pdf::loadView(
        'pages.pdf.general_ledger_summary_pdf',
        [
            'data'      => $data,
            'groupId'   => $groupId,
            'accountId' => $accountId,
        ]
    )->setPaper('a4', 'portrait');

    return $pdf->stream('general-ledger-summary.pdf');
}
    // Total Customer Receivable List
    public function totalCustomerReceivableList()
    {
        $customers = Customer::where('status', 1)->get();
        $customerAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020001')->get();
        $toAccounts = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->get();
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.finance.ledger.total_customer_receivable_list', compact('customerTypes','customerAccounts'));
    }
    // Total Customer Receivable List Search
   public function totalCustomerReceivableListSearch(Request $request, $pdf)
{
    $customerId = $request->customer_id;
    $fromDate   = $request->from_date;
    $toDate     = $request->to_date;

    $query = "
        SELECT 
            fa.id,
            fa.account_name,
            fa.account_mobile,
            SUM(CASE WHEN ft.balance_type = 'Dr' THEN ft.amount ELSE 0 END) AS total_dr,
            SUM(CASE WHEN ft.balance_type = 'Cr' THEN ft.amount ELSE 0 END) AS total_cr,
            (SUM(CASE WHEN ft.balance_type = 'Dr' THEN ft.amount ELSE 0 END) -
             SUM(CASE WHEN ft.balance_type = 'Cr' THEN ft.amount ELSE 0 END)) AS due
        FROM finance_transactions ft
        INNER JOIN finance_accounts fa ON ft.acid = fa.id
        WHERE fa.account_group_code = '100020001'
        AND ft.status = 0
    ";

    // ✅ Customer filter (only if selected)
    if (!empty($customerId)) {
        $query .= " AND fa.id = '{$customerId}' ";
    }

    // ✅ Date filter (only if both dates exist)
    if (!empty($fromDate) && !empty($toDate)) {
        $query .= " AND DATE(ft.transaction_date) BETWEEN '{$fromDate}' AND '{$toDate}' ";
    }

    $query .= "
        GROUP BY fa.id, fa.account_name, fa.account_mobile
        HAVING due > 0
        ORDER BY fa.account_name ASC
    ";

    $customerReceivableListSearch = DB::select($query);

    // =============================
    // JSON LIST
    // =============================
    if ($pdf == "list") {
        return response()->json($customerReceivableListSearch);
    }

    // =============================
    // PDF
    // =============================
    if ($pdf == "pdfurl") {

        $companySetting = CompanySetting::where('status', 1)->latest()->first();

        $data = [
            'company_name' => $companySetting->company_name,
            'report_date'  => now()->format('d F Y'),
            'from_date'    => $fromDate,
            'to_date'      => $toDate,
        ];

        $pdf = PDF::loadView(
            'pages.pdf.total_customer_receivable_list_pdf',
            [
                'customerReceivableList' => $customerReceivableListSearch,
                'data' => $data
            ]
        );

        return $pdf->stream(now() . '-total_customer_receivable_list.pdf');
    }
}


    // Total Supplier Payable List
    public function totalSupplierPayableList()
    {
        return view('pages.finance.ledger.total_supplier_payable_list');
    }
    // Total Supplier Payable List Search
    public function totalSupplierPayableListSearch($pdf)
    {
        $query = "
            WITH cte AS (
                SELECT fa.account_name, fa.account_mobile,
                    SUM(CASE WHEN ft.balance_type = 'Dr' THEN ft.amount ELSE 0 END) AS total_dr,
                    SUM(CASE WHEN ft.balance_type = 'Cr' THEN ft.amount ELSE 0 END) AS total_cr
                FROM finance_transactions AS ft
                INNER JOIN finance_accounts AS fa ON ft.acid = fa.id
                WHERE fa.account_group_code = '400010001'
                GROUP BY fa.account_name, fa.account_mobile
            )

            SELECT account_name, account_mobile, total_dr, total_cr, (total_cr-total_dr) AS due
            FROM cte
            WHERE ( total_cr-total_dr) > 0
        ";
        $supplierPayableListSearch = DB::table(DB::raw("($query) AS subquery"))
            ->select('account_name', 'account_mobile', 'due')
            ->get();

        if ($pdf == "list") {
            return response()->json($supplierPayableListSearch);
        }
        if ($pdf == "pdfurl") {
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['report_date'] = now()->format('d F Y');
            // pdf
            $pdf = PDF::loadView('pages.pdf.total_supplier_payable_list_pdf', array('supplierPayableList' => $supplierPayableListSearch, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-total_supplier_payable_list_pdf.pdf');
        }
    }

    // cash book ledger
    public function cashBookLedger()
    {
        $accountList = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020002')->pluck('account_name', 'id')->all();
        return view('pages.finance.ledger.cash_book_ledger_list', compact('accountList'));
    }
    // cash book ledger Search
    public function cashBookLedgerSearch($accountHead, $startDate, $endDate, $pdf)
    {
        $ac_id = $accountHead;
        $start_date = $startDate;
        $end_date = $endDate;
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date)->subDay();
        $bank_book = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", array($ac_id, $start_date, $end_date, $start_date2, $end_date2));
        //        dd($general_ledger);
        if ($pdf == "list") {
            return response()->json($bank_book);
        }
        if ($pdf == "pdfurl") {
            $accountHead = FinanceAccount::where('id', $ac_id)->first('account_name');
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $data['customerInfo'] = FinanceAccount::where('id', $ac_id)->select('account_name', 'account_mobile', 'account_email', 'account_address')->first();

            $pdf = PDF::loadView('pages.pdf.cash_book_pdf', array('bank_book' => $bank_book, 'accountHead' => $accountHead, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-cash_book_pdf.pdf');
        }
    }

    // bank book ledger
    public function bankBookLedger()
    {
        $accountList = FinanceAccount::where('account_status', 1)->where('account_group_code', '100020004')->pluck('account_name', 'id')->all();
        return view('pages.finance.ledger.bank_book_ledger_list', compact('accountList'));
    }
    // bank book ledger Search
    public function bankBookLedgerSearch($accountHead, $startDate, $endDate, $pdf)
    {
        $ac_id = $accountHead;
        $start_date = $startDate;
        $end_date = $endDate;
        $start_date2 = '0001-01-01';
        $end_date2 = Carbon::parse($start_date)->subDay();

        // dd($start_date);

        $bank_book = DB::connection()->select("CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)", array($ac_id, $start_date, $end_date, $start_date2, $end_date2));
            //    dd($bank_book);
        if ($pdf == "list") {
            return response()->json($bank_book);
        }
        if ($pdf == "pdfurl") {
            $accountHead = FinanceAccount::where('id', $ac_id)->first('account_name');
            $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
            $data['company_name'] = $companySetting->company_name;
            $data['company_address'] = $companySetting->company_address;
            $data['company_logo_one'] = $companySetting->company_logo_one;
            $data['company_mobile'] = $companySetting->company_mobile;
            $data['start_date'] = $startDate;
            $data['end_date'] = $endDate;
            $data['customerInfo'] = FinanceAccount::where('id', $ac_id)->select('account_name', 'account_mobile', 'account_email', 'account_address')->first();

            $pdf = PDF::loadView('pages.pdf.bank_book_pdf', array('bank_book' => $bank_book, 'accountHead' => $accountHead, 'data' => $data));
            // $pdf->setPaper('A4', 'landscape');
            return $pdf->stream(Carbon::now() . '-recentstat.pdf');
        }
    }
    
    
     public function allTransactionLedger()
{
    $accountList = FinanceAccount::where('account_status', 1)
        ->whereIn('account_group_code', ['100020004', '100020003'])
        ->pluck('account_name', 'id')
        ->all();

    return view('pages.finance.ledger.all_transaction_ledger_list', compact('accountList'));
}

// all transaction ledger Search
public function allTransactionLedgerSearch($accountHead, $startDate, $endDate, $pdf)
{
       $start_date  = Carbon::parse($startDate)->startOfDay()->format('Y-m-d H:i:s');
    $end_date    = Carbon::parse($endDate)->endOfDay()->format('Y-m-d H:i:s');

    $start_date2 = '0001-01-01 00:00:00';
    $end_date2   = Carbon::parse($startDate)->subDay()->endOfDay()->format('Y-m-d H:i:s');

    if ($accountHead == 'all') {
        $accountIds = FinanceAccount::where('account_status', 1)
            ->whereIn('account_group_code', ['100020004', '100020003'])
            ->pluck('id', 'account_name');

        $all_ledger = [];

        foreach ($accountIds as $accountName => $ac_id) {
            $result = DB::connection()->select(
                "CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)",
                array($ac_id, $start_date, $end_date, $start_date2, $end_date2)
            );

            if ($result) {
                foreach ($result as $row) {
                    $row->account_name = $accountName;
                    $all_ledger[] = $row;
                }
            }
        }
    } else {
        $ac_id = $accountHead;
        $all_ledger = DB::connection()->select(
            "CALL sp_GeneralLedgerByAccount(?, ?, ?, ?, ?)",
            array($ac_id, $start_date, $end_date, $start_date2, $end_date2)
        );

        if ($all_ledger) {
            $accName = FinanceAccount::where('id', $ac_id)->value('account_name');
            foreach ($all_ledger as $row) {
                $row->account_name = $accName;
            }
        }
    }

    if ($pdf == "list") {
        return response()->json($all_ledger);
    }

    if ($pdf == "pdfurl") {
        if ($accountHead == 'all') {
            $accountHead = (object) ['account_name' => 'All Bank & mBank Accounts'];
        } else {
            $accountHead = FinanceAccount::where('id', $accountHead)->first(['id', 'account_name']);
        }

        $companySetting = CompanySetting::where('status', 1)->orderBy('id', 'desc')->first();
        $data['company_name']     = $companySetting->company_name;
        $data['company_address']  = $companySetting->company_address;
        $data['company_logo_one'] = $companySetting->company_logo_one;
        $data['company_mobile']   = $companySetting->company_mobile;
        $data['start_date']       = $startDate;
        $data['end_date']         = $endDate;

        // ✅ Blade view কে সরাসরি HTML স্ট্রিং এ রেন্ডার করা হচ্ছে
        $html = view('pages.pdf.all_transaction_ledger_pdf', array(
            'bank_book'   => $all_ledger,
            'accountHead' => $accountHead,
            'data'        => $data
        ))->render();

        // ✅ mPDF দিয়ে Bangla (Kalpurush) ফন্ট সাপোর্ট সহ PDF জেনারেশন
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
            'I' => 'Kalpurush.ttf',
            'BI' => 'Kalpurush-Bold.ttf',
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ],
    ],
    'default_font' => 'kalpurush',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'tempDir' => storage_path('app/mpdf'),

   
]);

// ✅ ফুটার — এটা সবসময় পেজের নিচেই ফিক্সড থাকে, প্রতি পেজে repeat হয়
$mpdf->SetHTMLFooter('
    <table width="100%" style="font-size:9px; border:none;">
        <tr>
            <td style="border:none; text-align:left;">Design and Developed By: NRB Telecom Ltd.</td>
            <td style="border:none; text-align:right;">Page {PAGENO} of {nbpg}</td>
        </tr>
    </table>
');

$mpdf->WriteHTML($html);

        $filename = Carbon::now()->format('Y-m-d_H-i-s') . '-all-transaction-ledger.pdf';

        return response($mpdf->Output($filename, 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }
}
}
