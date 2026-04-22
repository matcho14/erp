@extends('layouts.app')

@section('title', 'قائمة الدخل')
@section('header', 'قائمة الدخل (Income Statement)')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .filter { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
    .summary { display: flex; flex-direction: column; gap: 8px; margin-top: 20px; }
    .summary div { font-size: 14px; }
    .summary .total { font-weight: 700; font-size: 16px; }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-revenue { background: rgba(63,185,80,0.12); color: var(--success); }
    .badge-expense { background: rgba(248,81,73,0.12); color: var(--danger); }
    .badge-net { background: rgba(30,144,255,0.12); color: var(--accent); }
</style>
@endpush

@section('content')
<div class="card">
    <form method="GET" class="filter">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <button type="submit" class="btn" style="background: var(--accent); color:white; padding:6px 12px; border-radius:6px; border:none;">بحث</button>
    </form>
    <div class="summary">
        <div><span class="badge badge-revenue">الإيرادات</span> : <strong>{{ number_format($totalRevenue,2) }} ج.م</strong></div>
        <div><span class="badge badge-expense">المصروفات</span> : <strong>{{ number_format($totalExpense,2) }} ج.م</strong></div>
        <div class="total"><span class="badge badge-net">صافي الربح</span> : <strong style="color:{{ $net>=0 ? 'var(--success)' : 'var(--danger)' }};">{{ number_format($net,2) }} ج.م</strong></div>
    </div>
</div>
@endsection
