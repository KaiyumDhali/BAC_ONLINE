<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\CustomerLedger;
use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;
use App\Models\FinanceAccount;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Auth;

class CustomerController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:read customer|write customer|create customer', ['only' => ['index', 'show']]);
        $this->middleware('permission:create customer', ['only' => ['create', 'store']]);
        $this->middleware('permission:write customer', ['only' => ['edit', 'update', 'destroy']]);
    }
    // public function index()
    // {
    //     $customers = FinanceAccount::select('finance_accounts.id as id', 'finance_accounts.account_group_code', 'finance_accounts.account_name as customer_name', 'finance_accounts.account_mobile as customer_mobile', 'finance_accounts.account_email as customer_email', 'finance_accounts.account_address as customer_address', 'finance_accounts.account_status as status', 'customers.ac_id', 'customers.customer_code', 'customers.shipping_address', 'customers.customer_gender', 'customers.customer_type', 'customer_types.type_name')
    //         ->leftJoin('customers', 'finance_accounts.id', '=', 'customers.ac_id')
    //         ->leftJoin('customer_types', 'customers.customer_type', '=', 'customer_types.id')
    //         ->where('finance_accounts.account_group_code', $GLOBALS['CustomerGroupCode'])
    //         ->where('finance_accounts.account_status', 1)
    //         ->orderby('finance_accounts.id', 'desc')->get();
    //     // dd($customers);
    //     // $customers = Customer::leftJoin('customer_types', 'customer_types.id', '=', 'customers.customer_type')
    //     // ->select('customers.*', 'customer_types.type_name')
    //     // ->orderby('id', 'desc')->get();
    //     return view('pages.customer.customers.index', compact('customers'));
    // }


// public function index()
// {


//     // প্রতিটা invoice_no এর status ও other_cost aggregate করা
//     $stockSub = DB::table('stocks')
//         ->select('invoice_no', DB::raw('MAX(status) as status'), DB::raw('MAX(other_cost) as other_cost'))
//         ->groupBy('invoice_no');

//     // প্রতিটা acid (customer/account id) এর জন্য total debit ও credit বের করা
//     $balanceSub = DB::table('finance_transactions as sl')
//         ->leftJoinSub($stockSub, 's', function ($join) {
//             $join->on('s.invoice_no', '=', 'sl.invoice_no');
//         })
//         ->select('sl.acid')
//         ->selectRaw('
//             SUM(CASE WHEN sl.balance_type = "Dr" THEN
//                     CASE WHEN s.status = 11 THEN COALESCE(s.other_cost,0) ELSE sl.amount END
//                 ELSE 0 END) as total_debits,
//             SUM(CASE WHEN sl.balance_type = "Cr" THEN
//                     CASE WHEN s.status = 11 THEN COALESCE(s.other_cost,0) ELSE sl.amount END
//                 ELSE 0 END) as total_credits
//         ')
//         ->groupBy('sl.acid');

//     $customers = FinanceAccount::select(
//             'finance_accounts.id as id',
//             'finance_accounts.account_group_code',
//             'finance_accounts.account_name as customer_name',
//             'finance_accounts.account_mobile as customer_mobile',
//             'finance_accounts.account_email as customer_email',
//             'finance_accounts.account_address as customer_address',
//             'finance_accounts.account_status as status',
//             'customers.ac_id',
//             'customers.customer_code',
//             'customers.shipping_address',
//             'customers.customer_gender',
//             'customers.customer_type',
//             'customer_types.type_name',
//             DB::raw('COALESCE(bal.total_debits, 0) as total_debits'),
//             DB::raw('COALESCE(bal.total_credits, 0) as total_credits'),
//             DB::raw('COALESCE(bal.total_debits, 0) - COALESCE(bal.total_credits, 0) as current_balance')
//         )
//         ->leftJoin('customers', 'finance_accounts.id', '=', 'customers.ac_id')
//         ->leftJoin('customer_types', 'customers.customer_type', '=', 'customer_types.id')
//         ->leftJoinSub($balanceSub, 'bal', function ($join) {
//             $join->on('bal.acid', '=', 'finance_accounts.id');
//         })
//         ->where('finance_accounts.account_group_code', $GLOBALS['CustomerGroupCode'])
//         ->where('finance_accounts.account_status', 1)
//         ->orderby('finance_accounts.id', 'desc')
//         ->get();

  

//     return view('pages.customer.customers.index', compact('customers'));
// }

public function index()
    {
        $customers = FinanceAccount::select('finance_accounts.id as id', 'finance_accounts.account_group_code', 'finance_accounts.account_name as customer_name', 'finance_accounts.account_mobile as customer_mobile', 'finance_accounts.account_email as customer_email', 'finance_accounts.account_address as customer_address', 'finance_accounts.account_status as status', 'customers.ac_id', 'customers.customer_code', 'customers.shipping_address', 'customers.customer_gender', 'customers.customer_type', 'customer_types.type_name')
            ->leftJoin('customers', 'finance_accounts.id', '=', 'customers.ac_id')
            ->leftJoin('customer_types', 'customers.customer_type', '=', 'customer_types.id')
            ->where('finance_accounts.account_group_code', $GLOBALS['CustomerGroupCode'])
            ->where('finance_accounts.account_status', 1)
            ->orderby('finance_accounts.id', 'desc')->get();
        // dd($customers);
        // $customers = Customer::leftJoin('customer_types', 'customer_types.id', '=', 'customers.customer_type')
        // ->select('customers.*', 'customer_types.type_name')
        // ->orderby('id', 'desc')->get();
        return view('pages.customer.customers.index', compact('customers'));
    }
    public function create()
    {
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        return view('pages.customer.customers._customer-add', compact('customerTypes'));
    }

   public function store(Request $request)
{
    // dd($request);
    $rules = [
        'customer_name' => ['required','string','max:255'],
    ];

    if ($request->customer_type != 3) {
        $rules['customer_name'][] = Rule::unique('finance_accounts','account_name');
    }

    $request->validate($rules);

    DB::beginTransaction();

    try {

        $finance_account = new FinanceAccount();
        $finance_account->financegroup_id = '7';
        $finance_account->account_group_code = $GLOBALS['CustomerGroupCode'];
        $finance_account->account_name = $request->customer_name;
        $finance_account->account_mobile = $request->customer_mobile;
        $finance_account->account_email = $request->customer_email;
        $finance_account->account_address = $request->customer_address;
        $finance_account->account_company_code = '01';
        $finance_account->account_status = 1;
        $finance_account->account_done_by = auth()->user()->name;
        $finance_account->save();

        $customer = new Customer();
        $customer->customer_type = $request->customer_type;
        $customer->ac_id = $finance_account->id;
        $customer->customer_name = $request->customer_name;
        $customer->customer_mobile = $request->customer_mobile;
        $customer->customer_email = $request->customer_email;
        $customer->customer_address = $request->customer_address;
        $customer->status = 1;
        $customer->done_by = auth()->user()->name;
        $customer->save();

        DB::commit();

        // ✅ IMPORTANT PART
        if ($request->ajax()) {
            return response()->json([
                'id'   => $finance_account->id,
                'name' => $finance_account->account_name,
                'mobile' => $request->customer_mobile,
                'address' => $request->customer_address
            ]);
        }

        return redirect()->back()->with('success', 'Customer created successfully');

    } catch (\Exception $e) {
        DB::rollback();

        if ($request->ajax()) {
            return response()->json([
                'error' => 'Something went wrong'
            ], 500);
        }

        return back()->withErrors('Something went wrong');
    }
}



    public function show($id)
    {
        // $customer = Customer::leftJoin('customer_types', 'customer_types.id', '=', 'customers.customer_type')
        // ->select('customers.*', 'customer_types.type_name')->find($id);

        $customer = FinanceAccount::select('finance_accounts.id as id', 'finance_accounts.account_group_code', 'finance_accounts.account_name as customer_name', 'finance_accounts.account_mobile as customer_mobile', 'finance_accounts.account_email as customer_email', 'finance_accounts.account_address as customer_address', 'finance_accounts.account_status as status', 'customers.ac_id', 'customers.customer_code', 'customers.shipping_address', 'customers.customer_gender', 'customers.customer_type', 'customer_types.type_name')
            ->leftJoin('customers', 'finance_accounts.id', '=', 'customers.ac_id')
            ->leftJoin('customer_types', 'customers.customer_type', '=', 'customer_types.id')
            ->find($id);

        return view('pages.customer.customers._customer-show', compact('customer'));
    }

    public function edit($id)
    {
        $customerTypes = CustomerType::where('status', 1)->pluck('type_name', 'id')->all();
        // $customer = Customer::leftJoin('customer_types', 'customer_types.id', '=', 'customers.customer_type')
        // ->select('customers.*', 'customer_types.type_name')->find($id);

        $customer = FinanceAccount::select('finance_accounts.id as id', 'finance_accounts.account_group_code', 'finance_accounts.account_name as customer_name', 'finance_accounts.account_mobile as customer_mobile', 'finance_accounts.account_email as customer_email', 'finance_accounts.account_address as customer_address', 'finance_accounts.account_status as status', 'customers.ac_id', 'customers.customer_code', 'customers.shipping_address', 'customers.customer_gender', 'customers.customer_type', 'customer_types.type_name')
            ->leftJoin('customers', 'finance_accounts.id', '=', 'customers.ac_id')
            ->leftJoin('customer_types', 'customers.customer_type', '=', 'customer_types.id')
            ->find($id);
        return view('pages.customer.customers._customer-update', compact('customer', 'customerTypes'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('finance_accounts', 'account_name')->ignore($id),
            ]
        ], [
            'account_name.unique' => 'The customer name has already been taken.',
        ]);
        DB::beginTransaction();
        try {
            $finance_account = FinanceAccount::find($id);
            $finance_account->account_name = $request->customer_name;
            $finance_account->account_mobile = $request->customer_mobile;
            $finance_account->account_email = $request->customer_email;
            $finance_account->account_address = $request->customer_address;
            $finance_account->account_status = empty($request['status']) ? 1 : $request['status'];
            $finance_account->account_updated_by = auth()->user()->name;
            $finance_account->save();

            $customer = Customer::where('ac_id', $id)->first();
            $customer->update([
                'customer_type' => $request->customer_type,
                'customer_code' => $request->customer_code,
                'customer_name' => $request->customer_name,
                'customer_gender' => $request->customer_gender,
                'customer_DOB' => $request->customer_DOB,
                'customer_mobile' => $request->customer_mobile,
                'customer_email' => $request->customer_email,
                'nid_number' => $request->nid_number,
                'vat_reg_no' => $request->vat_reg_no,
                'tin_no' => $request->tin_no,
                'trade_license' => $request->trade_license,
                'discount_rate' => $request->discount_rate,
                'security_deposit' => $request->security_deposit,
                'credit_limit' => $request->credit_limit,
                'customer_area' => $request->customer_area,
                'customer_address' => $request->customer_address,
                'shipping_address' => $request->shipping_address,
                'shipping_contact' => $request->shipping_contact,
                'status' => $request->status,
            ]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }
        return redirect()->route('customers.index')->with([
            'message' => 'successfully update !',
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with([
            'message' => 'successfully deleted !',
            'alert-type' => 'danger'
        ]);
    }

    // table select destroy
    public function massDestroy()
    {
        Customer::whereIn('id', request('ids'))->delete();
        return response()->noContent();
    }
}
