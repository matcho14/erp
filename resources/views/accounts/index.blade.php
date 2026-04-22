@extends('layouts.app')

@section('title', 'شجرة الحسابات')
@section('header', 'شجرة الحسابات (Chart of Accounts)')

@push('styles')
<style>
    .filter-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    .filter-btn {
        padding: 8px 16px;
        border-radius: 8px;
        background: var(--bg-hover);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .filter-btn:hover, .filter-btn.active {
        background: var(--accent-light);
        border-color: var(--accent);
        color: var(--accent);
    }
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }
    .table-container {
        overflow-x: auto;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .table th {
        background: rgba(22, 27, 34, 0.5);
        color: var(--text-muted);
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 12px 20px;
        text-align: right;
        border-bottom: 1px solid var(--border-color);
    }
    .table td {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(48,54,61,0.5);
        color: var(--text-secondary);
        vertical-align: middle;
    }
    .table tr:hover td {
        background: var(--bg-hover);
        color: var(--text-primary);
    }
    .account-main { font-weight: 700; color: var(--accent); }
    .account-sub { font-weight: 600; color: var(--text-primary); padding-right: 15px; }
    .account-detail { padding-right: 30px; }

    .badge-nature {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
    }
    .badge-debit { background: rgba(79,142,247,0.1); color: var(--accent); }
    .badge-credit { background: rgba(248,81,73,0.1); color: var(--danger); }
</style>
@endpush

@section('content')

<div class="filter-bar">
    <a href="{{ route('accounts.index') }}" class="filter-btn {{ !request('type') ? 'active' : '' }}">الكل</a>
    <a href="{{ route('accounts.index', ['type' => 'asset']) }}" class="filter-btn {{ request('type') == 'asset' ? 'active' : '' }}">الأصول</a>
    <a href="{{ route('accounts.index', ['type' => 'liability']) }}" class="filter-btn {{ request('type') == 'liability' ? 'active' : '' }}">الخصوم</a>
    <a href="{{ route('accounts.index', ['type' => 'equity']) }}" class="filter-btn {{ request('type') == 'equity' ? 'active' : '' }}">حقوق الملكية</a>
    <a href="{{ route('accounts.index', ['type' => 'revenue']) }}" class="filter-btn {{ request('type') == 'revenue' ? 'active' : '' }}">الإيرادات</a>
    <a href="{{ route('accounts.index', ['type' => 'expense']) }}" class="filter-btn {{ request('type') == 'expense' ? 'active' : '' }}">المصروفات</a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>الكود</th>
                    <th>اسم الحساب</th>
                    <th>النوع</th>
                    <th>المستوى</th>
                    <th>طبيعة الحساب</th>
                    <th>الرصيد الحالي</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($accounts as $account)
                <tr>
                    <td style="font-family: monospace;">{{ $account->code }}</td>
                    <td class="
                        {{ $account->level === 'main' ? 'account-main' : '' }}
                        {{ $account->level === 'sub' ? 'account-sub' : '' }}
                        {{ $account->level === 'detail' ? 'account-detail' : '' }}
                    ">
                        @if($account->level === 'main')
                            <i class="bi bi-folder2-open" style="margin-left: 5px;"></i>
                        @elseif($account->level === 'sub')
                            <i class="bi bi-folder" style="margin-left: 5px; color: var(--text-muted);"></i>
                        @else
                            <i class="bi bi-file-earmark-text" style="margin-left: 5px; color: var(--text-muted);"></i>
                        @endif
                        {{ $account->name }}
                    </td>
                    <td>{{ $account->type_arabic }}</td>
                    <td>
                        {{ $account->level === 'main' ? 'رئيسي' : ($account->level === 'sub' ? 'فرعي' : 'تفصيلي') }}
                    </td>
                    <td>
                        <span class="badge-nature {{ $account->nature === 'debit' ? 'badge-debit' : 'badge-credit' }}">
                            {{ $account->nature === 'debit' ? 'مدين' : 'دائن' }}
                        </span>
                    </td>
                    <td style="font-family: monospace; font-weight: 600;">
                        {{ number_format($account->current_balance, 2) }}
                    </td>
                    <td>
                        <a href="#" class="btn btn-sm" style="color:var(--text-muted)"><i class="bi bi-pencil-square"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($accounts->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $accounts->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
