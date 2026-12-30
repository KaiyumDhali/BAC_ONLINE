<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\FinanceTransaction;
use App\Models\Customer;
use App\Models\CompanySetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Validator;
use Auth;
use App\Models\FinanceAccount;
class DueInvoiceController extends Controller
{
    // Sales Return বাটনের entry 'INVxxxx' না হয়ে 'RTSxxxx' নম্বরে save হয়,
    // তাই due হিসাবের সময় সেই return amount আলাদা করে আনতে হয়। ফলাফল: [INV নম্বর => return total]
    private function rtsReturnTotals($invoiceNos)
    {
        $map = collect($invoiceNos)->filter(fn ($no) => str_starts_with((string) $no, 'INV'))->unique()
            ->mapWithKeys(fn ($no) => [str_replace('INV', 'RTS', $no) => $no]);

        if ($map->isEmpty()) {
            return collect();
        }

        return Stock::whereIn('invoice_no', $map->keys()->all())
            ->where('stock_type', 'In')
            ->whereNull('invoice_type')
            ->groupBy('invoice_no')
            ->selectRaw('invoice_no, SUM(stock_in_total_amount) as total')
            ->pluck('total', 'invoice_no')
            ->mapWithKeys(fn ($total, $rts) => [$map[strtoupper($rts)] => (float) $total]);
    }

    public function index(Request $request)
{
    $customers = Customer::where('status', 1)
        ->where('customer_type', 3)
        ->orderBy('customer_name')
        ->get();

    // ✅ শুধু customer_type = 3 এর ac_id গুলো একবারেই নিয়ে আসা (loop-এর ভেতরে না)
    $validAcIds = Customer::where('customer_type', 3)
        ->whereNotNull('ac_id')
        ->pluck('ac_id');

    // ================= Base filtered Stock query =================
    $stockQuery = Stock::query()->whereIn('customer_id', $validAcIds);

    if ($request->customer_id) {
        $stockQuery->where('customer_id', function ($q) use ($request) {
            $q->select('ac_id')
              ->from('customers')
              ->where('id', $request->customer_id);
        });
    }

    if ($request->from_date && $request->to_date) {
        $stockQuery->whereBetween('stock_date', [
            $request->from_date,
            $request->to_date
        ]);
    }

    // ✅ প্রতিটা invoice এর sale/return/discount একবারেই aggregate করে আনা (N+1 এর বদলে ১টা query)
    $aggregates = (clone $stockQuery)
        ->select('invoice_no', 'customer_id', 'supplier_id')
        ->selectRaw('MIN(stock_date) as stock_date')
        ->selectRaw('MIN(commitment_date) as commitment_date')
        ->selectRaw("SUM(CASE WHEN invoice_type = 'SALE' THEN stock_out_total_amount ELSE 0 END) as sales_total")
        ->selectRaw("SUM(CASE WHEN invoice_type = 'RETURN' THEN COALESCE(stock_in_total_amount, stock_out_total_amount, 0) ELSE 0 END) as return_total")
        ->selectRaw('MAX(inv_discount) as invoice_discount')
        ->groupBy('invoice_no', 'customer_id', 'supplier_id')
        ->get();

    if ($aggregates->isEmpty()) {
        return view('pages.product.stock.due_invoice_list', [
            'dueInvoices' => collect(),
            'customers'   => $customers,
        ]);
    }

    $invoiceNos = $aggregates->pluck('invoice_no');

    // ✅ সব account name একবারেই batch এ আনা (প্রতিটার জন্য আলাদা query নয়)
    $acids = $aggregates->pluck('customer_id')
        ->merge($aggregates->pluck('supplier_id'))
        ->filter()
        ->unique();

    $accounts = FinanceAccount::whereIn('id', $acids)
    ->select('id', 'account_name', 'account_address', 'account_mobile')
    ->get()
    ->keyBy('id');

    // ✅ সব invoice এর payment sum একসাথে (loop এর বাইরে, ১টা query)
    $payments = FinanceTransaction::whereIn('invoice_no', $invoiceNos)
        ->where('status', 0)
        ->where('balance_type', 'Dr')
        ->whereNotNull('payment_type')
        ->whereIn('type', ['SV', 'CR'])
        ->select('invoice_no')
        ->selectRaw('SUM(amount) as total')
        ->groupBy('invoice_no')
        ->pluck('total', 'invoice_no');

    // ✅ সব invoice এর payback sum একসাথে (loop এর বাইরে, ১টা query)
    $paybacks = FinanceTransaction::whereIn('invoice_no', $invoiceNos)
        ->where('status', 0)
        ->where('balance_type', 'Cr')
        ->where(function ($q) {
            $q->where('invoice_type', 'RETURN')
              ->orWhere('payment_type', 'sales return');
        })
        ->select('invoice_no')
        ->selectRaw('SUM(amount) as total')
        ->groupBy('invoice_no')
        ->pluck('total', 'invoice_no');

    // Sales Return (RTS...) এর amount
    $rtsReturns = $this->rtsReturnTotals($invoiceNos);

    // ================= এখন শুধু PHP মেমোরিতে merge/loop, কোনো নতুন query নেই =================
    $dueInvoices = collect();

    foreach ($aggregates as $inv) {
        $acid = $inv->customer_id ?: $inv->supplier_id;
        if (!$acid) continue;

        $invoiceAmount = $inv->sales_total - $inv->return_total - ($rtsReturns[$inv->invoice_no] ?? 0) - ($inv->invoice_discount ?? 0);

        $paidAmount = ($payments[$inv->invoice_no] ?? 0) - ($paybacks[$inv->invoice_no] ?? 0);

        $dueAmount = $invoiceAmount - $paidAmount;

        if ($dueAmount > 0) {
            $account = $accounts[$acid] ?? null;

$dueInvoices->push([
    'invoice_no'      => $inv->invoice_no,
    'account_name'    => $account->account_name ?? '',
    'account_address' => $account->account_address ?? '',
    'account_mobile'   => $account->account_mobile ?? '',
    'invoice_amount'  => $invoiceAmount,
    'paid_amount'     => $paidAmount,
    'due_amount'      => $dueAmount,
    'acid'            => $acid,
    'stock_date'      => $inv->stock_date,
    'commitment_date' => $inv->commitment_date,
]);
        }
    }

    return view('pages.product.stock.due_invoice_list', compact(
        'dueInvoices',
        'customers'
    ));
}
    // Payment page for a specific invoice
    public function pay($invoiceNo)
    {
       $stocks = Stock::with(['customer_finance_account','supplier_finance_account'])
    ->where('invoice_no', $invoiceNo)
    ->get();

        if($stocks->isEmpty()) abort(404, "Invoice not found");

       $acid = $stocks[0]->customer_id ?? $stocks[0]->supplier_id;


        $totalSale = $stocks->where('invoice_type','SALE')->sum('stock_out_total_amount');
        $totalReturn = $stocks->where('invoice_type','RETURN')->sum('stock_in_total_amount')
            + ($this->rtsReturnTotals([$invoiceNo])[$invoiceNo] ?? 0);
        $invoiceDiscount = $stocks->max('inv_discount') ?? 0;
        $netTotal = $totalSale - $totalReturn - $invoiceDiscount;

        $receivedAmount = FinanceTransaction::where('invoice_no', $invoiceNo)
       
            ->where('status', 0)
            ->where('balance_type', 'Dr')
            ->where(function ($q) {
        $q->whereNull('payment_type')
          ->orWhere('payment_type', '!=', 'sales return');
    })
            ->whereNotNull('payment_type')
            ->whereIn('type', ['SV', 'CR'])
            ->sum('amount');
        $paidToCustomer = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->where('status',0)
            ->where('invoice_type','PAYBACK')
            ->where('balance_type','Cr')
            ->where('acid',$acid)
            ->sum('amount');

        $dueAmount = $netTotal - ($receivedAmount - $paidToCustomer);
// dd($receivedAmount);
        $customer = $stocks[0]->customer_finance_account ?? null;

        $customer = $stocks[0]->customer_finance_account 
            ?? $stocks[0]->supplier_finance_account;

return view('pages.product.stock.due_pay', compact(
    'stocks',
    'invoiceNo',
    'customer',
    'dueAmount',
    'receivedAmount',
    'acid' // ✅ ADD THIS
));
    }

    // Submit payment
    public function submitPayment(Request $request, $invoiceNo)
    {
        $request->validate([
            'pay_amount' => 'required|numeric|min:0.01'
        ]);

$stocks = Stock::with(['customer_finance_account','supplier_finance_account'])
    ->where('invoice_no', $invoiceNo)
    ->get();

if ($stocks->isEmpty()) abort(404);

// 🔥 Detect account
if ($stocks[0]->customer_id) {
    $acid        = $stocks[0]->customer_id;
    $account     = $stocks[0]->customer_finance_account;
    $accountType = 'Customer';
} else {
    $acid        = $stocks[0]->supplier_id;
    $account     = $stocks[0]->supplier_finance_account;
    $accountType = 'Supplier';
}

if (!$acid || !$account) {
    return back()->withErrors(['error' => 'Invalid invoice account']);
}

$toAccName = $account->account_name;   // ✅ THIS IS IMPORTANT

        $totalSale = $stocks->where('invoice_type','SALE')->sum('stock_out_total_amount');
        $totalReturn = $stocks->where('invoice_type','RETURN')->sum('stock_in_total_amount')
            + ($this->rtsReturnTotals([$invoiceNo])[$invoiceNo] ?? 0);
        $invoiceDiscount = $stocks->max('inv_discount') ?? 0;
        $netTotal = $totalSale - $totalReturn - $invoiceDiscount;

        $receivedAmount = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->where('status',0)
            ->where('invoice_type','PAYMENT')
            ->where('balance_type','Dr')
            ->where('acid',$acid)
            ->sum('amount');

        $paidToCustomer = FinanceTransaction::where('invoice_no', $invoiceNo)
            ->where('status',0)
            ->where('invoice_type','PAYBACK')
            ->where('balance_type','Cr')
            ->where('acid',$acid)
            ->sum('amount');

        $dueAmount = $netTotal - ($receivedAmount - $paidToCustomer);

        $payAmount = min($request->pay_amount, $dueAmount);

        // Record in finance_transactions
        FinanceTransaction::create([
            'acid' => $acid,
            'to_acc_name'  => 'Cash', 
            'invoice_no' => $invoiceNo,
            'invoice_type' => 'PAYMENT',
            'balance_type' => 'Cr',
            'type' => 'CR',
            'amount' => $payAmount,
            'status' => 0,
            'voucher_date' => now(),
            'narration' => "Payment for due invoice {$invoiceNo}"
        ]);
        FinanceTransaction::create([
            'acid' => 14,
            'to_acc_name'  => $toAccName, 
            'invoice_no' => $invoiceNo,
            'invoice_type' => 'PAYMENT',
            'balance_type' => 'Dr',
            'type' => 'CR',
            'amount' => $payAmount,
            'status' => 0,
            'voucher_date' => now(),
            'narration' => "Payment for due invoice {$invoiceNo}"
        ]);
        // FinanceTransaction::create([
        //     'acid' => 51,
        //     'to_acc_name'  => 'Cash', 
        //     'invoice_no' => $invoiceNo,
        //     'invoice_type' => 'PAYMENT',
        //     'balance_type' => 'Cr',
        //     'amount' => $payAmount,
        //     'status' => 0,
        //     'voucher_date' => now(),
        //     'narration' => "Payment for due invoice {$invoiceNo}"
        // ]);

        return redirect()->route('due.invoices.index')->with('success', "Payment of {$payAmount} recorded successfully.");
    }


     public function receivedVoucherStoreRetailer(Request $request)
    {
        // $data = $request->all();
        //  dd($request);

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

        $date = $request->input('date');
        $acid = $request->input('accounts_name');
        $to_acc_id = $request->input('received_from');
        $amount = $request->input('amount');
        $remarks = $request->input('remarks');


        // dd($payment_type);
        // $narration = $request->input('narration');
        $bank_name = $request->input('bank_name');
        $branch_name = $request->input('branch_name');
        $ac_no = $request->input('ac_no');
        $cheque_type = $request->input('cheque_type');
        $from_bank_name = $request->input('from_bank_name');
        $from_branch_name = $request->input('from_branch_name');
        $cheque_no = $request->input('cheque_no');
        $cheque_date = $request->input('cheque_date');

        $mobile_bank_name = $request->input('mobile_bank_name');
        $mobile_number = $request->input('mobile_number');
        $transaction_id = $request->input('transaction_id');
        $invoiceNo = $request->input('invoice_no');
        $remarks = $request->input('remarks');
        $acid_name = FinanceAccount::where('id', $acid)->value('account_name');
        $to_acc_name = FinanceAccount::where('id', $to_acc_id)->value('account_name');
        // dd($to_acc_name);

        $payAccGroupName = FinanceAccount::leftJoin('finance_groups', 'finance_accounts.account_group_code', '=', 'finance_groups.group_code')
            ->where('finance_accounts.account_status', 1)
            ->where('finance_accounts.id', $acid)
            ->value('finance_groups.group_name');
        // dd($payAccGroupName);
        //$payment_type = $request->input('payment_type');
        $payment_type = $payAccGroupName;
        // Bank Account   Mobile Bank   Cash in hand
        $formatAmount = formatCurrency($amount);
        //  $narration[] = "$acid_name Received From: $to_acc_name, Through $payAccGroupName Received Amount:$formatAmount TK\n";
        if ($payAccGroupName == 'Bank Account') {
            if ($cheque_type == 'Cheque') {
                $narration[] = "$acid_name Received From: $to_acc_name, Through Bank $cheque_type, Cheque No:$cheque_no, Cheque Date:$cheque_date, Received Amount:$formatAmount TK $remarks\n";
            } else {
                $narration[] = "$acid_name Received From: $to_acc_name, Through Bank $cheque_type, Received Amount:$formatAmount TK $remarks\n";
            }
        } else if ($payAccGroupName == 'Mobile Bank') {
            $narration[] = "$acid_name Received From: $to_acc_name, Through Mobile Bank:$mobile_bank_name, Mobile Number: $mobile_number, Transaction ID:$transaction_id, Received Amount:$formatAmount TK $remarks\n";
        } else {
            $narration[] = "$acid_name Received From: $to_acc_name, Through Cash Received Amount:$formatAmount TK $remarks\n";
        }
        $narration = implode("\n", $narration);
        echo $narration;
// dd($narration);
        DB::beginTransaction();
        try {
            $crVoucher = DB::table('invoiceno')->first('voucher_no');
            $getCrVoucherNo = $crVoucher->voucher_no;
            $crVoucherNo = '01CR' . str_pad($getCrVoucherNo, 6, '0', STR_PAD_LEFT);
            DB::table('invoiceno')->update([
                'voucher_no' => $getCrVoucherNo + 1,
            ]);
            // dd('done');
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
                'narration' => $narration, 
                'remarks' => $remarks, 
                'from_bank_name' => $from_bank_name,
                'from_branch_name' => $from_branch_name,         
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'invoice_no' => $invoiceNo,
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
                'narration' => $narration,
                'remarks' => $remarks,
                'from_bank_name' => $from_bank_name,
                'from_branch_name' => $from_branch_name,
                'cheque_no' => $cheque_no,
                'cheque_date' => $cheque_date,
                'cheque_type' => $cheque_type,
                'transaction_date' => $date,
                'invoice_no' => $invoiceNo,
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


    public function duecollectionlist()
{
    $startDate = Carbon::today()->format('Y-m-d');
    $endDate = Carbon::today()->format('Y-m-d');

    return view('pages.product.stock.retail_due_collection_list', compact('startDate', 'endDate'));
}
public function receivedVoucherDateSearch(Request $request, $startDate, $endDate, $pdf)
{
    $inv = '01CR';
    $SVInv = '01SV';

    $buildBaseQuery = function () use ($inv, $SVInv, $startDate, $endDate) {
        return FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
            ->join('customers as cust', 'cust.ac_id', '=', 'finance_transactions.acid')   // 👈 নতুন join
            ->select(
                'finance_transactions.id',
                'finance_transactions.voucher_no',
                'finance_transactions.invoice_no',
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
            ->where('cust.customer_type', 3)   // 👈 শুধু Retail (type_id = 3)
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

        $recordsTotal = (clone $buildBaseQuery())->count();

        $dataQuery = $buildBaseQuery();

        if (!empty($search)) {
            $dataQuery->where(function ($q) use ($search) {
                $q->where('finance_transactions.voucher_no', 'like', "%$search%")
                  ->orWhere('finance_accounts.invoice_no', 'like', "%$search%")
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
    $receivedVouchers = FinanceTransaction::join('finance_accounts', 'finance_transactions.acid', '=', 'finance_accounts.id')
        ->join('customers as cust', 'cust.ac_id', '=', 'finance_transactions.acid')
        ->select('finance_transactions.*', 'finance_accounts.account_name as acid_name')
        ->where('finance_transactions.balance_type', 'Cr')
        ->where('cust.customer_type', 3)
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
        'show_invoice_no'  => true,   // 👈 এই controller থেকে কল হলে Invoice No দেখাবে
    ];

    $pdf = PDF::loadView('pages.pdf.received_voucher_date_search_pdf', ['receivedVouchers' => $receivedVouchers, 'data' => $data]);
    $pdf->setPaper('A4', 'portrait');
    return $pdf->stream(Carbon::now() . '-received_voucher_date_search_pdf.pdf');
}

    return response()->json(['error' => 'Invalid PDF type specified'], 400);
}

}
