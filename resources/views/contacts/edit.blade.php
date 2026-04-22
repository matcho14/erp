@extends('layouts.app')

@section('title', 'تعديل جهة اتصال')
@section('header', 'تعديل بيانات: ' . $contact->name)

@section('breadcrumb')
<a href="{{ route('contacts.index') }}" style="color: var(--text-muted); text-decoration: none;">جهات الاتصال</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>تعديل</span>
@endsection

@push('styles')
<style>
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }
    .form-control {
        width: 100%;
        background: var(--bg-hover);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        padding: 10px 14px;
        border-radius: 8px;
        font-family: 'Cairo', sans-serif;
        font-size: 13px;
        transition: border-color 0.2s;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--accent);
    }
    select.form-control option { background: var(--bg-card); }
</style>
@endpush

@section('content')

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('contacts.update', $contact) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">النوع <span style="color:var(--danger)">*</span></label>
                <select name="type" class="form-control" required>
                    <option value="customer" {{ old('type', $contact->type) == 'customer' ? 'selected' : '' }}>عميل</option>
                    <option value="supplier" {{ old('type', $contact->type) == 'supplier' ? 'selected' : '' }}>مورد</option>
                </select>
                @error('type') <span style="color:var(--danger); font-size: 11px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">اسم الشخص / الجهة <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
                @error('name') <span style="color:var(--danger); font-size: 11px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">اسم الشركة</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $contact->company_name) }}">
            </div>

            <div class="form-group">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">رقم الهاتف</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone) }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">الرقم الضريبي</label>
                <input type="text" name="tax_number" class="form-control" value="{{ old('tax_number', $contact->tax_number) }}" dir="ltr">
            </div>
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label class="form-label">العنوان</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $contact->address) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $contact->notes) }}</textarea>
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $contact->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--accent);">
            <label for="is_active" style="font-size: 13px; color: var(--text-primary); cursor: pointer;">حساب نشط (يمكن التعامل معه)</label>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">
                حفظ التعديلات
            </button>
            <a href="{{ route('contacts.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; text-align: center; flex: 1;">
                إلغاء
            </a>
        </div>
    </form>
</div>

@endsection
