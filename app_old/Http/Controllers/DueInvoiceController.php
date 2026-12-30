<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\FinanceTransaction;
use Carbon\Carbon;

class DueInvoiceController extends Controller
{
        public function index()
    {
        // 1️⃣ Fetch invoices (group by invoice_no)
    $invoices = Stock::select(
            'invoice_no',
            'customer_id',
            'supplier_id'
        )
        ->groupBy('invoice_no', 'customer_id', 'supplier_id')
        ->get();

    $dueInvoices = collect();

    foreach ($invoices as $inv) {

        $stocks = Stock::with(['customer_finance_account','supplier_finance_account'])
            ->where('invoice_no', $inv->invoice_no)
            ->get();

        if ($stocks->isEmpty()) {
            continue;
        }

        // 🔑 Determine account (Customer OR Supplier)
        $acid = $inv->customer_id;
        if (!$acid) {
            continue; // safety
        }
        if ($inv->customer_id) {

        $customer = \App\Models\Customer::where('ac_id', $acid)->first();

        if (!$customer || $customer->customer_type != 3) {
            continue;
        }
    }
        // ================= Invoice Amount =================
        $salesTotal = $stocks->where('invoice_type','SALE')
            ->sum('stock_out_total_amount');

        $returnTotal = $stocks->where('invoice_type','RETURN')
            ->sum(fn($r) => $r->stock_in_total_amount ?? $r->stock_out_total_amount ?? 0);

        $invoiceDiscount = $stocks->max('inv_discount') ?? 0;

        $invoiceAmount = $salesTotal - $returnTotal - $invoiceDiscount;

        // ================= Paid Amount =================
       $payment = FinanceTransaction::where('invoice_no', $inv->invoice_no)
    ->where('acid', $acid)
    ->where('status', 0)
    ->where('invoice_type','PAYMENT')
    ->where('balance_type','Dr')
    ->sum('amount');

$payback = FinanceTransaction::where('invoice_no', $inv->invoice_no)
    ->where('acid', $acid)
    ->where('status', 0)
    ->where('invoice_type','PAYBACK')
    ->where('balance_type','Cr')
    ->sum('amount');

$paidAmount = $payment - $payback;


        // ================= Due =================
        $dueAmount = $invoiceAmount - $paidAmount;

        // ✅ FULL + PARTIAL due
        if ($dueAmount > 0) {

            $account = $stocks[0]->customer_finance_account
                        ?? $stocks[0]->supplier_finance_account;

            $type = $stocks[0]->customer_id ? 'Customer' : 'Supplier';

            $dueInvoices->push([
                'invoice_no'     => $inv->invoice_no,
                'type'           => $type,
                'account_name'   => $account->account_name ?? '',
                'invoice_amount' => $invoiceAmount,
                'paid_amount'    => $paidAmount,
                'due_amount'     => $dueAmount,
            ]);
        }
    }


        return view('pages.product.stock.due_invoice_list', compact('dueInvoices'));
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
        $totalReturn = $stocks->where('invoice_type','RETURN')->sum('stock_in_total_amount');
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

        $customer = $stocks[0]->customer_finance_account ?? null;

        return view('pages.product.stock.due_pay', compact('stocks','invoiceNo','customer','dueAmount'));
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
        $totalReturn = $stocks->where('invoice_type','RETURN')->sum('stock_in_total_amount');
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
}
