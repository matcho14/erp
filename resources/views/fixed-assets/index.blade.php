@extends('layouts.app')

@section('title', 'الأصول الثابتة')
@section('header', 'إدارة الأصول الثابتة وإهلاكاتها')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('fixed-assets.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="الكود، اسم الأصل..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
        </form>
    </div>
    <a href="{{ route('fixed-assets.create') }}" class="btn" style="background: var(--purple); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-building"></i> تعريف أصل جديد
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>الكود</th>
                    <th>اسم الأصل</th>
                    <th>تاريخ الشراء</th>
                    <th>تكلفة الشراء</th>
                    <th>العمر الإنتاجي</th>
                    <th>مجمع الإهلاك</th>
                    <th>القيمة الدفترية الدية</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $asset)
                <tr>
                    <td style="font-family: monospace; color: var(--text-primary); font-weight: bold;">{{ $asset->asset_code }}</td>
                    <td>{{ $asset->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($asset->purchase_date)->format('Y-m-d') }}</td>
                    <td style="font-family: monospace; color: var(--accent);">{{ number_format($asset->purchase_price, 2) }}</td>
                    <td>{{ $asset->useful_life_years }} سنوات</td>
                    <td style="font-family: monospace; color: var(--danger);">{{ number_format($asset->accumulated_depreciation ?? 0, 2) }}</td>
                    <td style="font-family: monospace; font-weight: bold; color: var(--success);">{{ number_format($asset->purchase_price - ($asset->accumulated_depreciation ?? 0), 2) }}</td>
                    <td>
                        <form action="{{ route('fixed-assets.depreciate', $asset) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm" style="background: var(--bg-hover); color: var(--purple); border: 1px solid var(--border-color); padding: 4px 8px; border-radius: 4px; font-size: 11px; cursor: pointer;" title="تسجيل إهلاك الشهر الحالي">
                                إهلاك <i class="bi bi-calculator"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="bi bi-buildings" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                        لا توجد أصول ثابتة مسجلة بعد.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($assets->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $assets->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
