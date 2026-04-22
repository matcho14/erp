@extends('layouts.app')

@section('title', 'المصروفات')
@section('header', 'إدارة المصروفات')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-paid { background: rgba(63,185,80,0.12); color: var(--success); }
    .badge-unpaid { background: rgba(248,81,73,0.12); color: var(--danger); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('expenses.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="رقم المرجع، البيان..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
        </form>
    </div>
    <a href="{{ route('expenses.create') }}" class="btn" style="background: var(--warning); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-wallet2"></i> تسجيل مصروف جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>المرجع</th>
                    <th>حساب المصروف</th>
                    <th>البيان</th>
                    <th>المبلغ</th>
                    <th>الدفع من</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; color: var(--text-primary);">{{ $expense->reference }}</td>
                    <td style="font-weight: bold;">{{ $expense->expenseAccount->name ?? 'غير محدد' }}</td>
                    <td>{{ Str::limit($expense->description, 40) }}</td>
                    <td style="font-family: monospace; font-weight: bold; color: var(--warning);">{{ number_format($expense->amount, 2) }}</td>
                    <td>{{ $expense->paymentAccount->name ?? 'غير محدد' }}</td>
                    <td>
                        @if($expense->status == 'paid') <span class="badge badge-paid">مدفوع</span>
                        @else <span class="badge badge-unpaid">غير مدفوع (مستحق)</span> @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-wallet2" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد مصروفات مسجلة بعد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($expenses->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $expenses->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
