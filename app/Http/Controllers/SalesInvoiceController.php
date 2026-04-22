<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = SalesInvoice::with('customer')
            ->when($request->search, function ($q, $search) {
                $q->where('invoice_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('sales-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Contact::customers()->active()->get();
        $products = Product::active()->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        
        return view('sales-invoices.create', compact('customers', 'products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Generate Invoice Number
            $lastInvoice = SalesInvoice::latest('id')->first();
            $nextId = $lastInvoice ? $lastInvoice->id + 1 : 1;
            $invoiceNumber = 'INV-' . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Calculate Totals
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += ($item['quantity'] * $item['unit_price']);
            }
            $tax_amount = 0; // Simplified for now
            $discount_amount = $request->discount_amount ?? 0;
            $grand_total = $subtotal + $tax_amount - $discount_amount;

            $invoice = SalesInvoice::create([
                'invoice_number' => $invoiceNumber,
                'contact_id' => $request->contact_id,
                'warehouse_id' => $request->warehouse_id,
                'invoice_date' => $request->invoice_date,
                'due_date' => $request->due_date,
                'subtotal' => $subtotal,
                'tax_amount' => $tax_amount,
                'discount_amount' => $discount_amount,
                'total' => $grand_total,
                'paid_amount' => 0,
                'remaining_amount' => $grand_total,
                'status' => 'draft',
                'created_by' => auth()->id(),
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                SalesInvoiceItem::create([
                    'sales_invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => ($item['quantity'] * $item['unit_price']),
                    'total' => ($item['quantity'] * $item['unit_price']),
                ]);
            }

            DB::commit();
            return redirect()->route('sales-invoices.show', $invoice)->with('success', 'تم إنشاء الفاتورة بنجاح كمسودة.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())->withInput();
        }
    }

    public function show(SalesInvoice $sales_invoice)
    {
        $sales_invoice->load(['items.product', 'customer', 'warehouse']);
        return view('sales-invoices.show', compact('sales_invoice'));
    }

    public function post(SalesInvoice $invoice)
    {
        // For now just mark as posted. A real system creates Journal Entry & Stock Movements here.
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'الفاتورة مرحلة أو ملغاة بالفعل.');
        }

        DB::beginTransaction();
        try {
            $invoice->update(['status' => 'posted']);
            
            // Deduct stock
            foreach($invoice->items as $item) {
                $product = $item->product;
                if ($product->type === 'inventory') {
                    $product->decrement('current_stock', $item->quantity);
                }
            }

            DB::commit();
            return back()->with('success', 'تم ترحيل الفاتورة والتأثير على المخزون بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء الترحيل: ' . $e->getMessage());
        }
    }
}
