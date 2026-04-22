<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Account;
use App\Models\PaymentVoucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentVoucherController extends Controller
{
    public function index(Request $request)
    {
        // Assuming model is PaymentVoucher
        $vouchers = PaymentVoucher::with(['contact', 'account'])
            ->when($request->search, function ($q, $search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('payment-vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        $contacts = Contact::active()->get();
        $accounts = Account::where('is_transactional', true)->get(); // assuming cash/bank accounts
        
        return view('payment-vouchers.create', compact('contacts', 'accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:receipt,payment',
            'contact_id' => 'required|exists:contacts,id',
            'account_id' => 'required|exists:accounts,id',
            'voucher_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:100',
            'description' => 'required|string|max:255',
        ]);

        try {
            $lastVoucher = PaymentVoucher::where('type', $request->type)->latest('id')->first();
            $nextId = $lastVoucher ? $lastVoucher->id + 1 : 1;
            $prefix = $request->type == 'receipt' ? 'RV-' : 'PV-';
            $voucherNumber = $prefix . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            PaymentVoucher::create([
                'voucher_number' => $voucherNumber,
                'type' => $request->type,
                'contact_id' => $request->contact_id,
                'account_id' => $request->account_id,
                'voucher_date' => $request->voucher_date,
                'amount' => $request->amount,
                'reference' => $request->reference,
                'description' => $request->description,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            return redirect()->route('payment-vouchers.index')->with('success', 'تم إنشاء السند بنجاح كمسودة.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $voucher = PaymentVoucher::with(['contact', 'account', 'createdBy'])->findOrFail($id);
        return view('payment-vouchers.show', compact('voucher'));
    }
}
