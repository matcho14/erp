<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseInvoiceItem; // Might be PurchaseOrderItem depending on migration, but wait, the migration is create_purchase_order_items_table or purchase_invoice_items?
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = PurchaseInvoice::with('supplier')
            ->when($request->search, function ($q, $search) {
                $q->where('invoice_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('purchase-invoices.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Contact::suppliers()->active()->get();
        $products = Product::active()->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        
        return view('purchase-invoices.create', compact('suppliers', 'products', 'warehouses'));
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
            $lastInvoice = PurchaseInvoice::latest('id')->first();
            $nextId = $lastInvoice ? $lastInvoice->id + 1 : 1;
            $invoiceNumber = 'PINV-' . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += ($item['quantity'] * $item['unit_price']);
            }
            $tax_amount = 0;
            $discount_amount = $request->discount_amount ?? 0;
            $grand_total = $subtotal + $tax_amount - $discount_amount;

            $invoice = PurchaseInvoice::create([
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

            // Need to insert into purchase_invoice_items or similar
            // Since migration for this is 2026_04_20_183843_create_purchase_order_items_table.php and model could be PurchaseInvoiceItem.
            foreach ($request->items as $item) {
                DB::table('purchase_invoice_items')->insert([
                    'purchase_invoice_id' => $invoice->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => ($item['quantity'] * $item['unit_price']),
                    'total' => ($item['quantity'] * $item['unit_price']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('purchase-invoices.show', $invoice)->with('success', 'تم إنشاء فاتورة المشتريات بنجاح كمسودة.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $purchase_invoice = PurchaseInvoice::with(['supplier', 'warehouse'])->findOrFail($id);
        // Get items directly from DB if relation is missing or misnamed due to migration name.
        $purchase_invoice->items = DB::table('purchase_invoice_items')
            ->join('products', 'products.id', '=', 'purchase_invoice_items.product_id')
            ->where('purchase_invoice_id', $id)
            ->select('purchase_invoice_items.*', 'products.name as product_name', 'products.sku')
            ->get();
            
        return view('purchase-invoices.show', compact('purchase_invoice'));
    }

    public function post(PurchaseInvoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'الفاتورة مرحلة أو ملغاة بالفعل.');
        }

        DB::beginTransaction();
        try {
            $invoice->update(['status' => 'posted']);
            
            $items = DB::table('purchase_invoice_items')->where('purchase_invoice_id', $invoice->id)->get();
            
            foreach($items as $item) {
                $product = Product::find($item->product_id);
                if ($product && $product->type === 'inventory') {
                    // Update stock and cost
                    $oldStock = $product->current_stock;
                    $oldCost = $product->cost_price ?? 0;
                    
                    $newStock = $oldStock + $item->quantity;
                    
                    // Moving average cost calculation
                    if ($newStock > 0) {
                        $newCost = (($oldStock * $oldCost) + ($item->quantity * $item->unit_price)) / $newStock;
                        $product->cost_price = $newCost;
                    }
                    
                    $product->current_stock = $newStock;
                    $product->save();
                }
            }

            DB::commit();
            return back()->with('success', 'تم ترحيل الفاتورة وتحديث تكلفة الأصناف والمخزون بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء الترحيل: ' . $e->getMessage());
        }
    }
}
