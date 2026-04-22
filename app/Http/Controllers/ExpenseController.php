<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::with(['expenseAccount', 'paymentAccount'])
            ->when($request->search, function ($q, $search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        // Get expense accounts (usually type = expense)
        // Adjust query based on your actual Account model structure (e.g. account_type='expense' or parent_id)
        $expenseAccounts = Account::where('level', 'detail')->get(); 
        
        // Get payment accounts (bank/cash)
        $paymentAccounts = Account::where('is_transactional', true)->get();
        
        return view('expenses.create', compact('expenseAccounts', 'paymentAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_account_id' => 'required|exists:accounts,id',
            'payment_account_id' => 'required|exists:accounts,id',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:100',
            'status' => 'required|in:paid,unpaid',
            'description' => 'required|string|max:255',
        ]);

        try {
            $lastExpense = Expense::latest('id')->first();
            $nextId = $lastExpense ? $lastExpense->id + 1 : 1;
            $reference = $request->reference ?? 'EXP-' . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            Expense::create([
                'expense_account_id' => $request->expense_account_id,
                'payment_account_id' => $request->payment_account_id,
                'expense_date' => $request->expense_date,
                'amount' => $request->amount,
                'reference' => $reference,
                'description' => $request->description,
                'status' => $request->status,
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('expenses.index')->with('success', 'تم حفظ المصروف بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())->withInput();
        }
    }
}
