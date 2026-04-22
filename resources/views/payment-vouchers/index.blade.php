@extends('layouts.app')

@section('title', 'سندات القبض والصرف')
@section('header', 'إدارة السندات المالية')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-receipt { background: rgba(63,185,80,0.12); color: var(--success); }
    .badge-payment { background: rgba(248,81,73,0.12); color: var(--danger); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('payment-vouchers.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="رقم السند أو البيان..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
        </form>
    </div>
    <a href="{{ route('payment-vouchers.create') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-plus-lg"></i> إنشاء سند جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>رقم السند</th>
                    <th>النوع</th>
                    <th>الجهة / الشخص</th>
                    <th>المبلغ</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $voucher)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($voucher->voucher_date)->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; font-weight: 600; color: var(--text-primary);">{{ $voucher->voucher_number }}</td>
                    <td>
                        @if($voucher->type == 'receipt') <span class="badge badge-receipt">سند قبض</span>
                        @else <span class="badge badge-payment">سند صرف</span> @endif
                    </td>
                    <td style="font-weight: bold;">{{ $voucher->contact->name ?? 'غير معروف' }}</td>
                    <td style="font-family: monospace; font-weight: bold; color: {{ $voucher->type == 'receipt' ? 'var(--success)' : 'var(--danger)' }};">{{ number_format($voucher->amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $voucher->status == 'draft' ? 'badge-draft' : 'badge-posted' }}">{{ $voucher->status == 'draft' ? 'مسودة' : 'مرحل' }}</span>
                    </td>
                    <td>
                        <a href="{{ route('payment-vouchers.show', $voucher) }}" class="btn btn-sm" style="color:var(--accent); font-size: 18px;" title="عرض التفاصيل">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-cash-stack" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد سندات مالية بعد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vouchers->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $vouchers->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
