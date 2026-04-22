<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // قائمة التقارير (index)
    public function index()
    {
        return view('reports.index');
    }

    // ميزان المراجعة
    public function trialBalance(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $accounts = Account::orderBy('code')->get();
        $balances = [];
        foreach ($accounts as $account) {
            $debitQuery = DB::table('journal_entry_lines')
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->where('journal_entries.status', 'posted')
                ->where('journal_entry_lines.account_id', $account->id);
            $creditQuery = DB::table('journal_entry_lines')
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->where('journal_entries.status', 'posted')
                ->where('journal_entry_lines.account_id', $account->id);
            if ($from) {
                $debitQuery->whereDate('journal_entries.posted_at', '>=', $from);
                $creditQuery->whereDate('journal_entries.posted_at', '>=', $from);
            }
            if ($to) {
                $debitQuery->whereDate('journal_entries.posted_at', '<=', $to);
                $creditQuery->whereDate('journal_entries.posted_at', '<=', $to);
            }
            $debit = $debitQuery->sum('debit');
            $credit = $creditQuery->sum('credit');
            $balances[] = [
                'account' => $account,
                'debit'   => $debit,
                'credit'  => $credit,
                'balance' => $debit - $credit,
            ];
        }
        return view('reports.trial_balance', compact('balances'));
    }

    // قائمة الدخل
    public function incomeStatement(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $revQuery = DB::table('journal_entry_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->where('journal_entries.status', 'posted')
            ->where('accounts.type', 'revenue');
        $expQuery = DB::table('journal_entry_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->where('journal_entries.status', 'posted')
            ->where('accounts.type', 'expense');
        if ($from) {
            $revQuery->whereDate('journal_entries.posted_at', '>=', $from);
            $expQuery->whereDate('journal_entries.posted_at', '>=', $from);
        }
        if ($to) {
            $revQuery->whereDate('journal_entries.posted_at', '<=', $to);
            $expQuery->whereDate('journal_entries.posted_at', '<=', $to);
        }
        // إيرادات تُسجل في عمود credit، المصروفات في عمود debit
        $totalRevenue = $revQuery->sum('credit');
        $totalExpense = $expQuery->sum('debit');
        $net = $totalRevenue - $totalExpense;
        return view('reports.income_statement', compact('totalRevenue', 'totalExpense', 'net'));
    }

    // الميزانية العمومية
    public function balanceSheet(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');
        $assetQuery = DB::table('journal_entry_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->where('journal_entries.status', 'posted')
            ->where('accounts.type', 'asset');
        $liabQuery = DB::table('journal_entry_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->where('journal_entries.status', 'posted')
            ->where('accounts.type', 'liability');
        $equityQuery = DB::table('journal_entry_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->join('accounts', 'accounts.id', '=', 'journal_entry_lines.account_id')
            ->where('journal_entries.status', 'posted')
            ->where('accounts.type', 'equity');
        if ($from) {
            $assetQuery->whereDate('journal_entries.posted_at', '>=', $from);
            $liabQuery->whereDate('journal_entries.posted_at', '>=', $from);
            $equityQuery->whereDate('journal_entries.posted_at', '>=', $from);
        }
        if ($to) {
            $assetQuery->whereDate('journal_entries.posted_at', '<=', $to);
            $liabQuery->whereDate('journal_entries.posted_at', '<=', $to);
            $equityQuery->whereDate('journal_entries.posted_at', '<=', $to);
        }
        // صافي الأصول = المدين - الدائن
        $totalAssets = $assetQuery->sum(DB::raw('debit - credit'));
        $totalLiabilities = $liabQuery->sum(DB::raw('credit - debit'));
        $totalEquity = $equityQuery->sum(DB::raw('credit - debit'));
        return view('reports.balance_sheet', compact('totalAssets', 'totalLiabilities', 'totalEquity'));
    }

    // دفتر الأستاذ (General Ledger)
    public function ledger(Request $request)
    {
        $accountId = $request->query('account_id');
        $from = $request->query('from');
        $to = $request->query('to');
        $accounts = Account::orderBy('code')->get();
        $entries = [];
        if ($accountId) {
            $query = DB::table('journal_entry_lines')
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->where('journal_entry_lines.account_id', $accountId)
                ->where('journal_entries.status', 'posted')
                ->orderBy('journal_entries.posted_at', 'desc')
                ->select(
                    'journal_entries.id as entry_id',
                    'journal_entries.voucher_number',
                    'journal_entries.posted_at',
                    'journal_entry_lines.debit',
                    'journal_entry_lines.credit',
                    'journal_entry_lines.description'
                );
            if ($from) {
                $query->whereDate('journal_entries.posted_at', '>=', $from);
            }
            if ($to) {
                $query->whereDate('journal_entries.posted_at', '<=', $to);
            }
            $entries = $query->get();
        }
        return view('reports.ledger', compact('accounts', 'entries', 'accountId'));
    }

    // Alias used by route /reports/general-ledger
    public function generalLedger(Request $request)
    {
        return $this->ledger($request);
    }
}
