@extends('layouts.app')

@section('title', 'ميزان المراجعة')
@section('header', 'ميزان المراجعة (Trial Balance)')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
    .filter { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22,27,34,0.5); color: var(--text-muted); padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-debit { background: rgba(63,185,80,0.12); color: var(--success); }
    .badge-credit { background: rgba(248,81,73,0.12); color: var(--danger); }
</style>
@endpush

@section('content')
<div class="card">
    <form method="GET" class="filter">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <button type="submit" class="btn" style="background: var(--accent); color:white; padding:6px 12px; border-radius:6px; border:none;">بحث</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>الكود</th>
                <th>اسم الحساب</th>
                <th>مدين (Debit)</th>
                <th>دائن (Credit)</th>
                <th>الرصيد</th>
            </tr>
        </thead>
        <tbody>
            @forelse($balances as $b)
            <tr>
                <td style="font-family:monospace;">{{ $b['account']->code }}</td>
                <td>{{ $b['account']->name }}</td>
                <td style="color:var(--success);">{{ number_format($b['debit'],2) }}</td>
                <td style="color:var(--danger);">{{ number_format($b['credit'],2) }}</td>
                <td style="font-weight:bold; color:{{ $b['balance']>=0 ? 'var(--success)' : 'var(--danger)' }};">{{ number_format($b['balance'],2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:40px; color:var(--text-muted);">لا توجد حسابات لعرضها.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
