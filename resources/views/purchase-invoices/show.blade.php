@extends('layouts.app')

@section('title', 'عرض فاتورة مشتريات')
@section('header', 'عرض فاتورة مشتريات (' . $purchase_invoice->invoice_number . ')')

@section('breadcrumb')
<a href="{{ route('purchase-invoices.index') }}" style="color: var(--text-muted); text-decoration: none;">المشتريات</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>عرض الفاتورة</span>
@endsection

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .info-item .label { font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; }
    .info-item .value { font-size: 14px; font-weight: 600; color: var(--text-primary); }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); padding: 12px; border-bottom: 1px solid var(--border-color); text-align:right;}
    .table td { padding: 12px; border-bottom: 1px solid rgba(48,54,61,0.5); }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-draft { background: var(--warning-light); color: var(--warning); }
    .badge-posted { background: var(--success-light); color: var(--success); }
    .badge-paid { background: var(--purple-light); color: var(--purple); }
</style>
@endpush

@section('content')

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
        <div>
            <h3 style="margin: 0; color: var(--text-primary);">فاتورة مشتريات رقم: <span style="color:var(--success); font-family:monospace;">{{ $purchase_invoice->invoice_number }}</span></h3>
            <div style="margin-top: 10px;">
                @if($purchase_invoice->status == 'draft') <span class="badge badge-draft">مسودة</span>
                @elseif($purchase_invoice->status == 'posted') <span class="badge badge-posted">مرحلة (غير مسددة)</span>
                @else <span class="badge badge-paid">مسددة بالكامل</span> @endif
            </div>
        </div>
        <div style="display:flex; gap:10px;">
            @if($purchase_invoice->status == 'draft')
            <form action="{{ route('purchase-invoices.post', $purchase_invoice) }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background: var(--success); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: bold;">
                    ترحيل وتحديث المخزون <i class="bi bi-check-circle"></i>
                </button>
            </form>
            @endif
            <button onclick="window.print()" class="btn" style="background: var(--bg-hover); color: var(--text-primary); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); cursor: pointer; font-size: 13px;">طباعة <i class="bi bi-printer"></i></button>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="label">تاريخ الفاتورة</div>
            <div class="value">{{ \Carbon\Carbon::parse($purchase_invoice->invoice_date)->format('Y-m-d') }}</div>
        </div>
        <div class="info-item">
            <div class="label">المورد</div>
            <div class="value">{{ $purchase_invoice->supplier->name ?? 'غير معروف' }}</div>
        </div>
        <div class="info-item">
            <div class="label">مستودع الدخول</div>
            <div class="value">{{ $purchase_invoice->warehouse->name ?? 'غير معروف' }}</div>
        </div>
        <div class="info-item">
            <div class="label">المبلغ الإجمالي</div>
            <div class="value" style="font-family: monospace; color:var(--success); font-size:16px;">{{ number_format($purchase_invoice->total, 2) }} ج.م</div>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>الكود</th>
                <th>اسم الصنف</th>
                <th>الكمية</th>
                <th>سعر الشراء</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase_invoice->items as $item)
            <tr>
                <td style="font-family: monospace;">{{ $item->sku ?? '-' }}</td>
                <td style="font-weight: bold;">{{ $item->product_name ?? 'منتج محذوف' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 2) }}</td>
                <td style="font-family: monospace; color:var(--success);">{{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background: rgba(22, 27, 34, 0.5);">
            <tr>
                <td colspan="4" style="text-align: left; font-weight: bold;">الإجمالي الكلي:</td>
                <td style="font-weight: bold; font-family: monospace; font-size: 16px; color: var(--success);">{{ number_format($purchase_invoice->total, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>

@endsection
