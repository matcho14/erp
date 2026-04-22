@extends('layouts.app')

@section('title', 'دفتر الأستاذ')
@section('header', 'دفتر الأستاذ (General Ledger)')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .filter { margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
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
        <select name="account_id" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
            <option value="">-- كل الحسابات --</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="background: var(--bg-hover); border:1px solid var(--border-color); color: var(--text-primary); padding:6px 10px; border-radius:6px;">
        <button type="submit" class="btn" style="background: var(--accent); color:white; padding:6px 12px; border-radius:6px; border:none;">بحث</button>
    </form>

    @if($accountId && $entries->isNotEmpty())
    <table class="table">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>رقم القيد</th>
                <th>النوع</th>
                <th>المبلغ</th>
                <th>البيان</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $e)
            <tr>
                <td>{{ \Carbon\Carbon::parse($e->posted_at)->format('Y-m-d') }}</td>
                <td style="font-family:monospace;">{{ $e->voucher_number ?? $e->entry_id }}</td>
                <td>
                    @if($e->type === 'debit')
                        <span class="badge badge-debit">مدين</span>
                    @else
                        <span class="badge badge-credit">دائن</span>
                    @endif
                </td>
                <td style="font-family:monospace; font-weight:bold;">{{ number_format($e->amount,2) }}</td>
                <td>{{ $e->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @elseif($accountId)
        <p style="text-align:center; color:var(--text-muted); margin-top:30px;">لا توجد حركات لهذا الحساب في الفترة المحددة.</p>
    @else
        <p style="text-align:center; color:var(--text-muted); margin-top:30px;">اختر حسابًا لعرض دفتر الأستاذ.</p>
    @endif
</div>
@endsection
