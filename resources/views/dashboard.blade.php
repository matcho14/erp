@extends('layouts.app')

@section('title', 'لوحة التحكم الرئيسية')
@section('header', 'لوحة التحكم')

@push('styles')
<style>
    /* === STAT CARDS === */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        position: relative;
        overflow: hidden;
        transition: border-color 0.2s, transform 0.2s;
    }

    .stat-card:hover {
        border-color: var(--accent);
        transform: translateY(-2px);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 80px;
        border-radius: 50%;
        opacity: 0.06;
        transform: translate(20px, -20px);
    }

    .stat-card.blue::before   { background: var(--accent); }
    .stat-card.green::before  { background: var(--success); }
    .stat-card.orange::before { background: var(--warning); }
    .stat-card.red::before    { background: var(--danger); }
    .stat-card.purple::before { background: var(--purple); }

    .stat-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 14px;
    }

    .stat-card.blue   .stat-card-icon { background: var(--accent-light);  color: var(--accent); }
    .stat-card.green  .stat-card-icon { background: var(--success-light); color: var(--success); }
    .stat-card.orange .stat-card-icon { background: var(--warning-light); color: var(--warning); }
    .stat-card.red    .stat-card-icon { background: var(--danger-light);  color: var(--danger); }
    .stat-card.purple .stat-card-icon { background: var(--purple-light);  color: var(--purple); }

    .stat-label  { font-size: 12px; color: var(--text-secondary); margin-bottom: 4px; }
    .stat-value  { font-size: 24px; font-weight: 700; color: var(--text-primary); line-height: 1.2; }
    .stat-sub    { font-size: 11.5px; margin-top: 6px; }
    .stat-up     { color: var(--success); }
    .stat-down   { color: var(--danger); }

    /* === CHARTS ROW === */
    .charts-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) {
        .charts-row { grid-template-columns: 1fr; }
    }

    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-title i { color: var(--accent); }

    .card-body { padding: 20px; }

    .card-action {
        font-size: 12px;
        color: var(--accent);
        text-decoration: none;
        transition: opacity 0.2s;
    }

    .card-action:hover { opacity: 0.8; }

    /* === BOTTOM ROW === */
    .bottom-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
    }

    @media (max-width: 1100px) {
        .bottom-row { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 700px) {
        .bottom-row { grid-template-columns: 1fr; }
    }

    /* === TABLE === */
    .mini-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .mini-table th {
        text-align: right;
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 0 0 10px;
        border-bottom: 1px solid var(--border-color);
    }

    .mini-table td {
        padding: 10px 0;
        border-bottom: 1px solid rgba(48,54,61,0.5);
        color: var(--text-secondary);
        vertical-align: middle;
    }

    .mini-table tr:last-child td { border-bottom: none; }
    .mini-table td:first-child { color: var(--text-primary); font-weight: 500; }

    /* STATUS BADGES */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 8px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        gap: 4px;
    }

    .badge-danger   { background: var(--danger-light);  color: var(--danger); }
    .badge-warning  { background: var(--warning-light); color: var(--warning); }
    .badge-success  { background: var(--success-light); color: var(--success); }
    .badge-accent   { background: var(--accent-light);  color: var(--accent); }

    /* === PRODUCT LIST === */
    .product-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid rgba(48,54,61,0.5);
    }

    .product-item:last-child { border-bottom: none; }

    .product-info { display: flex; flex-direction: column; }
    .product-name { font-size: 13px; font-weight: 500; color: var(--text-primary); }
    .product-stock { font-size: 11.5px; color: var(--text-muted); }

    .stock-bar {
        width: 80px;
        height: 4px;
        background: var(--bg-hover);
        border-radius: 2px;
        overflow: hidden;
        margin-top: 4px;
    }

    .stock-fill {
        height: 100%;
        background: var(--danger);
        border-radius: 2px;
    }

    /* === QUICK ACTIONS === */
    .quick-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .quick-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px;
        border-radius: 8px;
        background: var(--bg-hover);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 12.5px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .quick-btn:hover {
        background: var(--accent-light);
        border-color: var(--accent);
        color: var(--accent);
    }

    .quick-btn i { font-size: 18px; }
</style>
@endpush

@section('content')

{{-- ===== STATISTICS CARDS ===== --}}
<div class="stats-grid">

    <div class="stat-card blue">
        <div class="stat-card-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div class="stat-label">مبيعات الشهر الحالي</div>
        <div class="stat-value">{{ number_format($stats['sales_this_month'], 0) }} ج.م</div>
        <div class="stat-sub {{ $stats['sales_growth'] >= 0 ? 'stat-up' : 'stat-down' }}">
            <i class="bi bi-{{ $stats['sales_growth'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
            {{ abs($stats['sales_growth']) }}% عن الشهر الماضي
        </div>
    </div>

    <div class="stat-card orange">
        <div class="stat-card-icon"><i class="bi bi-file-earmark-arrow-down"></i></div>
        <div class="stat-label">مشتريات هذا الشهر</div>
        <div class="stat-value">{{ number_format($stats['purchases_this_month'], 0) }} ج.م</div>
        <div class="stat-sub" style="color:var(--text-muted)">إجمالي الفواتير المسجلة</div>
    </div>

    <div class="stat-card green">
        <div class="stat-card-icon"><i class="bi bi-wallet-fill"></i></div>
        <div class="stat-label">إجمالي الذمم المدينة</div>
        <div class="stat-value">{{ number_format($stats['total_receivables'], 0) }} ج.م</div>
        <div class="stat-sub" style="color:var(--text-muted)">مستحق من العملاء</div>
    </div>

    <div class="stat-card red">
        <div class="stat-card-icon"><i class="bi bi-credit-card"></i></div>
        <div class="stat-label">إجمالي الذمم الدائنة</div>
        <div class="stat-value">{{ number_format($stats['total_payables'], 0) }} ج.م</div>
        <div class="stat-sub" style="color:var(--text-muted)">مستحق للموردين</div>
    </div>

    <div class="stat-card purple">
        <div class="stat-card-icon"><i class="bi bi-people-fill"></i></div>
        <div class="stat-label">العملاء النشطون</div>
        <div class="stat-value">{{ $stats['customers_count'] }}</div>
        <div class="stat-sub" style="color:var(--text-muted)">{{ $stats['suppliers_count'] }} مورد مسجل</div>
    </div>

    <div class="stat-card blue">
        <div class="stat-card-icon"><i class="bi bi-box-seam-fill"></i></div>
        <div class="stat-label">الأصناف النشطة</div>
        <div class="stat-value">{{ $stats['products_count'] }}</div>
        <div class="stat-sub" style="color:var(--text-muted)">{{ $stats['assets_count'] }} أصل ثابت</div>
    </div>

</div>

{{-- ===== CHARTS ROW ===== --}}
<div class="charts-row">

    {{-- Sales vs Purchases Chart --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-bar-chart-line-fill"></i>
                المبيعات والمشتريات - آخر 6 أشهر
            </div>
            <a href="{{ route('reports.sales-report') }}" class="card-action">تقرير مفصل ←</a>
        </div>
        <div class="card-body">
            <canvas id="salesChart" height="200"></canvas>
        </div>
    </div>

    {{-- Financial Summary Donut --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-pie-chart-fill"></i>
                الملخص المالي
            </div>
        </div>
        <div class="card-body">
            <canvas id="donutChart" height="180"></canvas>
            <div style="margin-top:16px; display:flex; flex-direction:column; gap:8px;">
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px;">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <div style="width:10px;height:10px;background:var(--accent);border-radius:50%;"></div>
                        <span style="color:var(--text-secondary)">الذمم المدينة</span>
                    </div>
                    <span style="color:var(--text-primary);font-weight:600;">{{ number_format($stats['total_receivables'], 0) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px;">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <div style="width:10px;height:10px;background:var(--danger);border-radius:50%;"></div>
                        <span style="color:var(--text-secondary)">الذمم الدائنة</span>
                    </div>
                    <span style="color:var(--text-primary);font-weight:600;">{{ number_format($stats['total_payables'], 0) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:12px;">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <div style="width:10px;height:10px;background:var(--success);border-radius:50%;"></div>
                        <span style="color:var(--text-secondary)">مبيعات الشهر</span>
                    </div>
                    <span style="color:var(--text-primary);font-weight:600;">{{ number_format($stats['sales_this_month'], 0) }}</span>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ===== BOTTOM ROW ===== --}}
<div class="bottom-row">

    {{-- Overdue Invoices --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-exclamation-triangle-fill" style="color:var(--danger)"></i>
                فواتير متأخرة السداد
            </div>
            <a href="{{ route('sales-invoices.index') }}" class="card-action">كل الفواتير ←</a>
        </div>
        <div class="card-body">
            @if($overdueInvoices->isEmpty())
                <div style="text-align:center; padding:24px; color:var(--text-muted); font-size:13px;">
                    <i class="bi bi-check-circle" style="font-size:32px; color:var(--success); display:block; margin-bottom:8px;"></i>
                    لا توجد فواتير متأخرة 🎉
                </div>
            @else
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>العميل</th>
                            <th>المبلغ</th>
                            <th>التأخير</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueInvoices as $inv)
                        <tr>
                            <td>{{ $inv->customer->name ?? '-' }}</td>
                            <td style="color:var(--danger)">{{ number_format($inv->remaining_amount, 0) }}</td>
                            <td>
                                <span class="badge badge-danger">
                                    {{ $inv->due_date ? now()->diffInDays($inv->due_date) : '-' }} يوم
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Low Stock --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-exclamation-circle-fill" style="color:var(--warning)"></i>
                مخزون منخفض
            </div>
            <a href="{{ route('products.index') }}" class="card-action">كل المنتجات ←</a>
        </div>
        <div class="card-body">
            @if($lowStockProducts->isEmpty())
                <div style="text-align:center; padding:24px; color:var(--text-muted); font-size:13px;">
                    <i class="bi bi-archive" style="font-size:32px; color:var(--success); display:block; margin-bottom:8px;"></i>
                    المخزون بمستويات جيدة
                </div>
            @else
                @foreach($lowStockProducts as $product)
                    <div class="product-item">
                        <div class="product-info">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-stock">{{ $product->current_stock }} / الحد الأدنى: {{ $product->min_stock }}</div>
                            <div class="stock-bar">
                                <div class="stock-fill" style="width:{{ $product->min_stock > 0 ? min(100, ($product->current_stock / $product->min_stock) * 100) : 0 }}%"></div>
                            </div>
                        </div>
                        <span class="badge badge-warning">منخفض</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="bi bi-lightning-charge-fill" style="color:var(--warning)"></i>
                إجراءات سريعة
            </div>
        </div>
        <div class="card-body">
            <div class="quick-actions">
                <a href="{{ route('sales-invoices.create') }}" class="quick-btn">
                    <i class="bi bi-file-earmark-plus"></i>
                    فاتورة مبيعات
                </a>
                <a href="{{ route('purchase-invoices.create') }}" class="quick-btn">
                    <i class="bi bi-file-earmark-arrow-down"></i>
                    فاتورة مشتريات
                </a>
                <a href="{{ route('payment-vouchers.create') }}" class="quick-btn">
                    <i class="bi bi-receipt-cutoff"></i>
                    سند قبض / صرف
                </a>
                <a href="{{ route('journal-entries.create') }}" class="quick-btn">
                    <i class="bi bi-journal-plus"></i>
                    قيد يدوي
                </a>
                <a href="{{ route('contacts.create') }}" class="quick-btn">
                    <i class="bi bi-person-plus"></i>
                    عميل / مورد جديد
                </a>
                <a href="{{ route('products.create') }}" class="quick-btn">
                    <i class="bi bi-plus-circle"></i>
                    صنف جديد
                </a>
            </div>

            {{-- Recent journal entries --}}
            <div style="margin-top:20px;">
                <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase; margin-bottom:10px; letter-spacing:0.05em;">
                    آخر القيود
                </div>
                @forelse($recentEntries as $entry)
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid rgba(48,54,61,0.5);">
                        <div>
                            <div style="font-size:12.5px; font-weight:500; color:var(--text-primary);">{{ $entry->reference }}</div>
                            <div style="font-size:11px; color:var(--text-muted);">{{ $entry->description }}</div>
                        </div>
                        <span class="badge {{ $entry->status === 'posted' ? 'badge-success' : 'badge-warning' }}">
                            {{ $entry->status === 'posted' ? 'مرحّل' : 'مسودة' }}
                        </span>
                    </div>
                @empty
                    <div style="font-size:12px; color:var(--text-muted); text-align:center; padding:16px;">لا توجد قيود بعد</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
const chartDefaults = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#1c2333',
            borderColor: '#30363d',
            borderWidth: 1,
            titleColor: '#e6edf3',
            bodyColor: '#8b949e',
            padding: 10,
        }
    }
};

// Sales vs Purchases Bar Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'bar',
    data: {
        labels: @json($monthLabels),
        datasets: [
            {
                label: 'المبيعات',
                data: @json($monthlySales),
                backgroundColor: 'rgba(79,142,247,0.7)',
                borderColor: '#4f8ef7',
                borderWidth: 0,
                borderRadius: 6,
            },
            {
                label: 'المشتريات',
                data: @json($monthlyPurchases),
                backgroundColor: 'rgba(248,81,73,0.5)',
                borderColor: '#f85149',
                borderWidth: 0,
                borderRadius: 6,
            }
        ]
    },
    options: {
        ...chartDefaults,
        plugins: {
            ...chartDefaults.plugins,
            legend: {
                display: true,
                position: 'top',
                labels: { color: '#8b949e', font: { family: 'Cairo', size: 12 }, boxWidth: 12, padding: 16 }
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(48,54,61,0.5)' },
                ticks: { color: '#6e7681', font: { family: 'Cairo' } }
            },
            y: {
                grid: { color: 'rgba(48,54,61,0.5)' },
                ticks: {
                    color: '#6e7681',
                    font: { family: 'Cairo' },
                    callback: v => v.toLocaleString('ar-EG') + ' ج'
                }
            }
        }
    }
});

// Donut Chart
const donutCtx = document.getElementById('donutChart').getContext('2d');
new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: ['الذمم المدينة', 'الذمم الدائنة', 'مبيعات الشهر'],
        datasets: [{
            data: [
                {{ $stats['total_receivables'] ?: 1 }},
                {{ $stats['total_payables'] ?: 1 }},
                {{ $stats['sales_this_month'] ?: 1 }}
            ],
            backgroundColor: ['#4f8ef7', '#f85149', '#3fb950'],
            borderColor: '#1c2333',
            borderWidth: 3,
            hoverOffset: 4
        }]
    },
    options: {
        ...chartDefaults,
        cutout: '70%',
    }
});
</script>
@endpush
