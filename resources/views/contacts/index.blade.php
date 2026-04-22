@extends('layouts.app')

@php
    $type = request('type');
    $title = $type == 'customer' ? 'العملاء' : ($type == 'supplier' ? 'الموردين' : 'جهات الاتصال');
@endphp

@section('title', $title)
@section('header', $title)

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
    .badge-customer { background: rgba(79,142,247,0.1); color: var(--accent); }
    .badge-supplier { background: rgba(139,92,246,0.1); color: var(--purple); }
    .badge-active { background: var(--success-light); color: var(--success); }
    .badge-inactive { background: var(--danger-light); color: var(--danger); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('contacts.index') }}" method="GET" style="display: flex; gap: 10px;">
            @if($type) <input type="hidden" name="type" value="{{ $type }}"> @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بالاسم، أو الهاتف..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
            @if(request('search') || request('type'))
                <a href="{{ route('contacts.index') }}" class="btn" style="background: transparent; color: var(--text-muted); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); text-decoration: none; font-size: 13px;">إلغاء</a>
            @endif
        </form>
    </div>
    <a href="{{ route('contacts.create') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-person-plus"></i>
        إضافة جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>النوع</th>
                    <th>الهاتف</th>
                    <th>الشركة</th>
                    <th>الرصيد الافتتاحي</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr>
                    <td style="font-weight: 600; color: var(--text-primary);">{{ $contact->name }}</td>
                    <td>
                        @if($contact->type == 'customer')
                            <span class="badge badge-customer">عميل</span>
                        @else
                            <span class="badge badge-supplier">مورد</span>
                        @endif
                    </td>
                    <td style="font-family: monospace;">{{ $contact->phone ?? '-' }}</td>
                    <td>{{ $contact->company_name ?? '-' }}</td>
                    <td style="font-family: monospace; font-weight: 600;">{{ number_format($contact->opening_balance, 2) }}</td>
                    <td>
                        @if($contact->is_active)
                            <span class="badge badge-active">نشط</span>
                        @else
                            <span class="badge badge-inactive">متوقف</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm" style="color:var(--warning); font-size: 18px;" title="تعديل"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: none; border: none; color:var(--danger); font-size: 18px; cursor: pointer;" title="حذف"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-people" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد بيانات حالياً.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $contacts->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
