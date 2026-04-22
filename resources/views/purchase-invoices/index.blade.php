@extends('layouts.app')

@section('title', 'فواتير المشتريات')
@section('header', 'إدارة فواتير المشتريات')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-draft { background: var(--warning-light); color: var(--warning); }
    .badge-posted { background: var(--success-light); color: var(--success); }
    .badge-paid { background: var(--purple-light); color: var(--purple); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('purchase-invoices.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="رقم الفاتورة..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
        </form>
    </div>
    <a href="{{ route('purchase-invoices.create') }}" class="btn" style="background: var(--success); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-file-earmark-arrow-down"></i> إنشاء فاتورة مشتريات
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>رقم الفاتورة</th>
                    <th>المورد</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; font-weight: 600; color: var(--text-primary);">{{ $invoice->invoice_number }}</td>
                    <td style="font-weight: bold;">{{ $invoice->supplier->name ?? 'مورد غير معروف' }}</td>
                    <td style="font-family: monospace; font-weight: bold; color: var(--success);">{{ number_format($invoice->total, 2) }}</td>
                    <td>
                        @if($invoice->status == 'draft') <span class="badge badge-draft">مسودة</span>
                        @elseif($invoice->status == 'posted') <span class="badge badge-posted">مرحلة (غير مسددة)</span>
                        @else <span class="badge badge-paid">مسددة</span> @endif
                    </td>
                    <td>
                        <a href="{{ route('purchase-invoices.show', $invoice) }}" class="btn btn-sm" style="color:var(--accent); font-size: 18px;" title="عرض">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-file-earmark-x" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد فواتير مشتريات بعد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $invoices->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
