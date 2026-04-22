@extends('layouts.app')

@section('title', 'المنتجات والأصناف')
@section('header', 'إدارة المنتجات والأصناف')

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; overflow: hidden; }
    .table-container { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); color: var(--text-muted); font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 12px 20px; text-align: right; border-bottom: 1px solid var(--border-color); }
    .table td { padding: 12px 20px; border-bottom: 1px solid rgba(48,54,61,0.5); color: var(--text-secondary); vertical-align: middle; }
    .table tr:hover td { background: var(--bg-hover); color: var(--text-primary); }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
    .badge-inv { background: rgba(79,142,247,0.1); color: var(--accent); }
    .badge-srv { background: rgba(139,92,246,0.1); color: var(--purple); }
    .badge-ast { background: rgba(210,153,34,0.1); color: var(--warning); }
</style>
@endpush

@section('content')

<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث باسم الصنف، الباركود، الكود..." style="background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px 12px; border-radius: 8px; font-family: 'Cairo', sans-serif; width: 300px; font-size: 13px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px;">بحث</button>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="btn" style="background: transparent; color: var(--text-muted); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); text-decoration: none; font-size: 13px;">إلغاء</a>
            @endif
        </form>
    </div>
    <a href="{{ route('products.create') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <i class="bi bi-box-seam"></i> إضافة صنف 
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>الكود / الباركود</th>
                    <th>اسم الصنف</th>
                    <th>النوع</th>
                    <th>التصنيف</th>
                    <th>سعر البيع</th>
                    <th>المخزون الحالي</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="font-family: monospace;">{{ $product->sku ?? $product->barcode ?? '-' }}</td>
                    <td style="font-weight: 600; color: var(--text-primary);">{{ $product->name }}</td>
                    <td>
                        @if($product->type == 'inventory') <span class="badge badge-inv">مخزون</span>
                        @elseif($product->type == 'service') <span class="badge badge-srv">خدمة</span>
                        @else <span class="badge badge-ast">أصل مباشر</span> @endif
                    </td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td style="font-weight: 600; font-family: monospace; color: var(--success);">{{ number_format($product->sale_price, 2) }}</td>
                    <td>
                        @if($product->type == 'inventory')
                            <span style="font-family: monospace; font-weight: bold; color: {{ $product->current_stock <= $product->min_stock ? 'var(--danger)' : 'var(--text-primary)' }}">{{ $product->current_stock }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm" style="color:var(--warning); font-size: 18px;"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: none; border: none; color:var(--danger); font-size: 18px; cursor: pointer;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد أصناف حالياً.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div style="padding: 15px; border-top: 1px solid var(--border-color);">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
