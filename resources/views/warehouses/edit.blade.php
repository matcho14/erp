@extends('layouts.app')

@section('title', 'تعديل مستودع')
@section('header', 'تعديل بيانات: ' . $warehouse->name)

@section('breadcrumb')
<a href="{{ route('warehouses.index') }}" style="color: var(--text-muted); text-decoration: none;">المستودعات</a>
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
</style>
@endpush

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">اسم المستودع <span style="color:var(--danger)">*</span></label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $warehouse->name) }}">
        </div>
        <div class="form-group">
            <label class="form-label">الموقع</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $warehouse->location) }}">
        </div>
        <div class="form-group">
            <label class="form-label">اسم أمين المستودع</label>
            <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', $warehouse->manager_name) }}">
        </div>
        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $warehouse->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--accent);">
            <label for="is_active" style="font-size: 13px; color: var(--text-primary); cursor: pointer;">مستودع مفعل</label>
        </div>
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ التعديلات</button>
            <a href="{{ route('warehouses.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; text-align: center; flex: 1;">إلغاء</a>
        </div>
    </form>
</div>
@endsection
