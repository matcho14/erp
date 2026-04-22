@extends('layouts.app')

@section('title', 'تعديل صنف')
@section('header', 'تعديل الصنف: ' . $product->name)

@section('breadcrumb')
<a href="{{ route('products.index') }}" style="color: var(--text-muted); text-decoration: none;">الأصناف</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>تعديل</span>
@endsection

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
    .form-control { width: 100%; background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 10px 14px; border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 13px; }
    .form-control:focus { outline: none; border-color: var(--accent); }
    select.form-control option { background: var(--bg-card); }
</style>
@endpush

@section('content')

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">اسم الصنف / المنتج <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">النوع <span style="color:var(--danger)">*</span></label>
                <select name="type" class="form-control" required>
                    <option value="inventory" {{ old('type', $product->type) == 'inventory' ? 'selected' : '' }}>منتج مخزني (له كمية بالمخزن)</option>
                    <option value="service" {{ old('type', $product->type) == 'service' ? 'selected' : '' }}>خدمة (ليس له مخزون)</option>
                    <option value="asset" {{ old('type', $product->type) == 'asset' ? 'selected' : '' }}>أصل مباشر</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">كود الصنف (SKU)</label>
                <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">الباركود (Barcode)</label>
                <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">التصنيف</label>
                <select name="product_category_id" class="form-control">
                    <option value="">-- بدون تصنيف --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('product_category_id', $product->product_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">الحد الأدنى للمخزون (للتنبيه)</label>
                <input type="number" step="1" min="0" name="min_stock" class="form-control" value="{{ old('min_stock', $product->min_stock) }}">
            </div>

            <div class="form-group">
                <label class="form-label">سعر البيع الافتراضي <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.01" min="0" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">التكلفة (للعرض فقط - تعتمد على المتوسط المتحرك)</label>
                <input type="number" class="form-control" value="{{ $product->cost_price }}" disabled style="opacity: 0.7;">
            </div>
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label class="form-label">وصف المنتج</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--accent);">
            <label for="is_active" style="font-size: 13px; color: var(--text-primary); cursor: pointer;">صنف نشط في المبيعات والمشتريات</label>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ التعديلات</button>
            <a href="{{ route('products.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; text-align: center; flex: 1;">إلغاء</a>
        </div>
    </form>
</div>

@endsection
