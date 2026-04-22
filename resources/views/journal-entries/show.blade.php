@extends('layouts.app')

@section('title', 'عرض قيد يومية')
@section('header', 'عرض قيد اليومية (' . $journalEntry->reference . ')')

@section('breadcrumb')
<a href="{{ route('journal-entries.index') }}" style="color: var(--text-muted); text-decoration: none;">القيود اليومية</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>عرض القيد</span>
@endsection

@push('styles')
<style>
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    .info-item .label {
        font-size: 12px;
        color: var(--text-secondary);
        margin-bottom: 5px;
    }
    .info-item .value {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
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
        color: var(--text-primary);
        vertical-align: middle;
    }
    .table .debit, .table .credit {
        font-family: monospace;
        font-weight: 600;
        font-size: 14px;
    }
    .table .debit { color: var(--accent); }
    .table .credit { color: var(--danger); }
    
    .badge {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
    }
    .badge-draft { background: var(--warning-light); color: var(--warning); }
    .badge-posted { background: var(--success-light); color: var(--success); }
</style>
@endpush

@section('content')

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
        <div>
            <h3 style="margin: 0; color: var(--text-primary);">قيد يومية رقم: {{ $journalEntry->reference }}</h3>
            <div style="margin-top: 10px;">
                @if($journalEntry->status == 'draft')
                    <span class="badge badge-draft">مسودة (غير مرحل)</span>
                @else
                    <span class="badge badge-posted">مرحل</span>
                @endif
            </div>
        </div>
        <div>
            @if($journalEntry->status == 'draft')
            <form action="{{ route('journal-entries.post', $journalEntry) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn" style="background: var(--success); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: bold;">
                    ترحيل القيد <i class="bi bi-check-circle"></i>
                </button>
            </form>
            @endif
            <button onclick="window.print()" class="btn" style="background: var(--bg-hover); color: var(--text-primary); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); cursor: pointer; font-size: 13px; margin-right: 10px;">
                طباعة <i class="bi bi-printer"></i>
            </button>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <div class="label">تاريخ القيد</div>
            <div class="value">{{ \Carbon\Carbon::parse($journalEntry->entry_date)->format('Y-m-d') }}</div>
        </div>
        <div class="info-item">
            <div class="label">المبلغ الإجمالي</div>
            <div class="value" style="font-family: monospace;">{{ number_format($journalEntry->total_amount, 2) }} ج.م</div>
        </div>
        <div class="info-item">
            <div class="label">منشئ القيد</div>
            <div class="value">{{ $journalEntry->createdBy->name ?? 'النظام' }}</div>
        </div>
        <div class="info-item" style="grid-column: span 2;">
            <div class="label">البيان / الوصف</div>
            <div class="value">{{ $journalEntry->description }}</div>
        </div>
    </div>

    <h4 style="font-size: 14px; margin-bottom: 15px; color: var(--text-secondary); border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">سطور القيد</h4>
    
    <div style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>الكود</th>
                    <th>اسم الحساب</th>
                    <th>البيان السطري</th>
                    <th>مدين (Debit)</th>
                    <th>دائن (Credit)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($journalEntry->lines as $line)
                <tr>
                    <td style="font-family: monospace; color: var(--text-muted);">{{ $line->account->code }}</td>
                    <td style="font-weight: bold;">{{ $line->account->name }}</td>
                    <td>{{ $line->description }}</td>
                    <td class="debit">{{ $line->debit > 0 ? number_format($line->debit, 2) : '-' }}</td>
                    <td class="credit">{{ $line->credit > 0 ? number_format($line->credit, 2) : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: left; font-weight: bold; background: rgba(22, 27, 34, 0.5);">الإجمالي:</td>
                    <td class="debit" style="background: rgba(22, 27, 34, 0.5);">{{ number_format($journalEntry->total_amount, 2) }}</td>
                    <td class="credit" style="background: rgba(22, 27, 34, 0.5);">{{ number_format($journalEntry->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>

@endsection
