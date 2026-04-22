@extends('layouts.app')

@section('title', 'تقارير النظام')
@section('header', 'تقارير مالية وإدارية')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .report-list { display: flex; flex-direction: column; gap: 12px; }
    .report-item { background: var(--bg-hover); padding: 12px 16px; border-radius: 8px; border: 1px solid var(--border-color); }
    .report-item a { color: var(--accent); font-weight: 600; text-decoration: none; }
    .report-item a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<div class="card">
    <h3 style="margin-bottom: 20px;">قائمة التقارير المتاحة</h3>
    <div class="report-list">
        <div class="report-item"><a href="{{ route('reports.trial-balance') }}">ميزان المراجعة (Trial Balance)</a></div>
        <div class="report-item"><a href="{{ route('reports.income-statement') }}">قائمة الدخل (Income Statement)</a></div>
        <div class="report-item"><a href="{{ route('reports.balance-sheet') }}">الميزانية العمومية (Balance Sheet)</a></div>
        <div class="report-item"><a href="{{ route('reports.ledger') }}">دفتر الأستاذ (General Ledger)</a></div>
    </div>
</div>
@endsection
