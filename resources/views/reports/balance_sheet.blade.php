@extends('layouts.app')

@section('title', 'الميزانية العمومية')
@section('header', 'الميزانية العمومية (Balance Sheet)')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .filter { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
    .section { margin-top: 30px; }
    .section h4 { margin-bottom: 10px; color: var(--text-primary); }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22,27,34,0.5); color: var(--text-muted); padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    .total { font-weight: 700; font-size: 16px; color: var(--accent); }
</style>
@endpush

@section('content')
<div class="card">
    <form method="GET" class="filter">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <button type="submit" class="btn" style="background: var(--accent); color:white; padding:6px 12px; border-radius:6px; border:none;">بحث</button>
    </form>

    <div class="section">
        <h4>الأصول</h4>
        <table class="table">
            <tbody>
                <tr><td>إجمالي الأصول</td><td class="total">{{ number_format($totalAssets,2) }} ج.م</td></tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h4>الالتزامات</h4>
        <table class="table">
            <tbody>
                <tr><td>إجمالي الالتزامات</td><td class="total">{{ number_format($totalLiabilities,2) }} ج.م</td></tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h4>حقوق الملكية</h4>
        <table class="table">
            <tbody>
                <tr><td>إجمالي حقوق الملكية</td><td class="total">{{ number_format($totalEquity,2) }} ج.م</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
