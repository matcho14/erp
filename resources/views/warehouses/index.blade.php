@extends('layouts.app')

@section('title', 'المستودعات')
@section('header', 'إدارة المستودعات')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-active { background: var(--success-light); color: var(--success); }
    .badge-inactive { background: var(--danger-light); color: var(--danger); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('warehouses.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث باسم المستودع..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
            @if(request('search'))
                <a href="{{ route('warehouses.index') }}" class="btn" style="background: transparent; color: var(--text-muted); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); text-decoration: none; font-size: 13px;">إلغاء</a>
            @endif
        </form>
    </div>
    <a href="{{ route('warehouses.create') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-plus-lg"></i> مستودع جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المستودع</th>
                    <th>الموقع</th>
                    <th>أمين المستودع</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warehouses as $warehouse)
                <tr>
                    <td style="font-weight: 600; color: var(--text-primary);">{{ $warehouse->name }}</td>
                    <td>{{ $warehouse->location ?? '-' }}</td>
                    <td>{{ $warehouse->manager_name ?? '-' }}</td>
                    <td>
                        @if($warehouse->is_active)
                            <span class="badge badge-active">مفعل</span>
                        @else
                            <span class="badge badge-inactive">متوقف</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-sm" style="color:var(--warning); font-size: 18px;"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: none; border: none; color:var(--danger); font-size: 18px; cursor: pointer;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد مستودعات.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($warehouses->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $warehouses->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
