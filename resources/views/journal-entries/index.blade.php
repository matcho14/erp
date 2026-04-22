@extends('layouts.app')

@section('title', 'القيود اليومية')
@section('header', 'القيود اليومية (Journal Entries)')

@push('styles')
<style>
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

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('journal-entries.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث برقم القيد أو الوصف..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
        </form>
    </div>
    <a href="{{ route('journal-entries.create') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-plus-lg"></i>
        إضافة قيد جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>تاريخ القيد</th>
                    <th>رقم المرجع</th>
                    <th>الوصف</th>
                    <th>المبلغ الإجمالي</th>
                    <th>بواسطة</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($entry->entry_date)->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; font-weight: 600; color: var(--text-primary);">{{ $entry->reference }}</td>
                    <td>{{ Str::limit($entry->description, 50) }}</td>
                    <td style="font-family: monospace; color: var(--text-primary); font-weight: 600;">{{ number_format($entry->total_amount, 2) }}</td>
                    <td>{{ $entry->createdBy->name ?? 'النظام' }}</td>
                    <td>
                        @if($entry->status == 'draft')
                            <span class="badge badge-draft">مسودة</span>
                        @else
                            <span class="badge badge-posted">مرحل</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('journal-entries.show', $entry) }}" class="btn btn-sm" style="color:var(--accent); font-size: 18px;" title="عرض التفاصيل"><i class="bi bi-eye"></i></a>
                            @if($entry->status == 'draft')
                            <form action="{{ route('journal-entries.post', $entry) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من ترحيل القيد؟ لا يمكن التعديل بعد الترحيل.');">
                                @csrf
                                <button type="submit" style="background: none; border: none; color:var(--success); font-size: 18px; cursor: pointer;" title="ترحيل القيد"><i class="bi bi-check-circle"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-journal-x" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد قيود يومية، قم بإضافة قيد جديد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($entries->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $entries->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
