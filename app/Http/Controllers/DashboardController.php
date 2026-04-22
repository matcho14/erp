<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Expense;
use App\Models\FixedAsset;
use App\Models\JournalEntry;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\SalesInvoice;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // === إحصاءات المبيعات ===
        $salesThisMonth = SalesInvoice::where('status', '!=', 'cancelled')
            ->whereMonth('invoice_date', $now->month)
            ->whereYear('invoice_date', $now->year)
            ->sum('total');

        $salesLastMonth = SalesInvoice::where('status', '!=', 'cancelled')
            ->whereMonth('invoice_date', $now->subMonth()->month)
            ->whereYear('invoice_date', $now->year)
            ->sum('total');

        // === إحصاءات المشتريات ===
        $purchasesThisMonth = PurchaseInvoice::where('status', '!=', 'cancelled')
            ->whereMonth('invoice_date', $now->addMonth()->month)
            ->whereYear('invoice_date', $now->year)
            ->sum('total');

        // === إجمالي الذمم ===
        $totalReceivables = SalesInvoice::where('status', '!=', 'cancelled')
            ->where('status', '!=', 'paid')
            ->sum('remaining_amount');

        $totalPayables = PurchaseInvoice::where('status', '!=', 'cancelled')
            ->where('status', '!=', 'paid')
            ->sum('remaining_amount');

        // === الفواتير المستحقة اليوم ===
        $overdueInvoices = SalesInvoice::where('status', '!=', 'cancelled')
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', today())
            ->orderBy('due_date')
            ->with('customer')
            ->limit(5)
            ->get();

        // === المخزون المنخفض ===
        $lowStockProducts = Product::active()
            ->lowStock()
            ->limit(8)
            ->get();

        // === مبيعات الأشهر الستة الأخيرة ===
        $monthlySales = [];
        $monthlyPurchases = [];
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthLabels[] = $month->translatedFormat('M Y');
            $monthlySales[] = SalesInvoice::where('status', '!=', 'cancelled')
                ->whereMonth('invoice_date', $month->month)
                ->whereYear('invoice_date', $month->year)
                ->sum('total');
            $monthlyPurchases[] = PurchaseInvoice::where('status', '!=', 'cancelled')
                ->whereMonth('invoice_date', $month->month)
                ->whereYear('invoice_date', $month->year)
                ->sum('total');
        }

        // === أحدث القيود المحاسبية ===
        $recentEntries = JournalEntry::with('createdBy')
            ->latest()
            ->limit(5)
            ->get();

        // === إحصاءات عامة ===
        $stats = [
            'customers_count'  => Contact::customers()->active()->count(),
            'suppliers_count'  => Contact::suppliers()->active()->count(),
            'products_count'   => Product::active()->count(),
            'assets_count'     => FixedAsset::where('status', 'active')->count(),
            'sales_this_month' => $salesThisMonth,
            'sales_last_month' => $salesLastMonth,
            'sales_growth'     => $salesLastMonth > 0
                ? round((($salesThisMonth - $salesLastMonth) / $salesLastMonth) * 100, 1)
                : 0,
            'purchases_this_month' => $purchasesThisMonth,
            'total_receivables'    => $totalReceivables,
            'total_payables'       => $totalPayables,
        ];

        return view('dashboard', compact(
            'stats', 'overdueInvoices', 'lowStockProducts',
            'recentEntries', 'monthlySales', 'monthlyPurchases', 'monthLabels'
        ));
    }
}
