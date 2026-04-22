<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalEntryController extends Controller
{
    public function index(Request $request)
    {
        $entries = JournalEntry::with('createdBy')
            ->when($request->search, function($query, $search) {
                $query->where('reference', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('journal-entries.index', compact('entries'));
    }

    public function create()
    {
        $accounts = Account::where('level', 'detail')->orderBy('code')->get();
        return view('journal-entries.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'lines' => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.debit' => 'required|numeric|min:0',
            'lines.*.credit' => 'required|numeric|min:0',
            'lines.*.description' => 'nullable|string|max:255',
        ]);

        // Check if totals match
        $totalDebit = collect($request->lines)->sum('debit');
        $totalCredit = collect($request->lines)->sum('credit');

        if (round($totalDebit, 4) !== round($totalCredit, 4)) {
            return back()->with('error', 'القيد غير متوازن. إجمالي المدين: ' . $totalDebit . '، إجمالي الدائن: ' . $totalCredit)->withInput();
        }

        if ($totalDebit == 0) {
            return back()->with('error', 'لا يمكن حفظ قيد بقيمة صفر.')->withInput();
        }

        DB::beginTransaction();
        try {
            // Generate Reference
            $lastEntry = JournalEntry::latest('id')->first();
            $nextId = $lastEntry ? $lastEntry->id + 1 : 1;
            $reference = 'JE-' . date('Y-m-') . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $entry = JournalEntry::create([
                'fiscal_year_id' => 1, // Assume 1 for now, ideally fetched from active fiscal year
                'entry_date' => $request->entry_date,
                'reference' => $reference,
                'description' => $request->description,
                'total_amount' => $totalDebit,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            foreach ($request->lines as $line) {
                if ($line['debit'] == 0 && $line['credit'] == 0) continue;

                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $line['account_id'],
                    'description' => $line['description'] ?? $request->description,
                    'debit' => $line['debit'],
                    'credit' => $line['credit'],
                ]);
            }

            DB::commit();

            return redirect()->route('journal-entries.index')->with('success', 'تم حفظ القيد بنجاح (مسودة/غير مرحل)');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء حفظ القيد: ' . $e->getMessage())->withInput();
        }
    }

    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load(['lines.account', 'createdBy']);
        return view('journal-entries.show', compact('journalEntry'));
    }

    public function post(JournalEntry $entry)
    {
        if ($entry->status === 'posted') {
            return back()->with('error', 'هذا القيد تم ترحيله مسبقاً.');
        }

        if (!$entry->isBalanced()) {
            return back()->with('error', 'لا يمكن ترحيل قيد غير متوازن.');
        }

        $entry->post();

        return back()->with('success', 'تم ترحيل القيد بنجاح والتأثير على الحسابات.');
    }
}
