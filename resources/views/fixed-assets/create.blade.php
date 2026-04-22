@extends('layouts.app')

@section('title', 'تعريف أصل ثابت')
@section('header', 'تعريف أصل ثابت جديد')

@section('breadcrumb')
<a href="{{ route('fixed-assets.index') }}" style="color: var(--text-muted); text-decoration: none;">الأصول الثابتة</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>تعريف أصل</span>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
    .form-control { width: 100%; background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 10px 14px; border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 13px; }
    .form-control:focus { outline: none; border-color: var(--purple); }
    
    .select2-container--default .select2-selection--single { background-color: var(--bg-hover); border: 1px solid var(--border-color); border-radius: 8px; height: 38px; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--text-primary); line-height: 38px; }
    .select2-dropdown { background-color: var(--bg-card); border: 1px solid var(--border-color); }
    .select2-search__field { background-color: var(--bg-hover) !important; color: white !important; }
</style>
@endpush

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('fixed-assets.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">اسم الأصل <span style="color:var(--danger)">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="سيارة نقل، لابتوب Dell..">
            </div>

            <div class="form-group">
                <label class="form-label">كود الأصل <span style="color:var(--danger)">*</span></label>
                <input type="text" name="asset_code" class="form-control" value="{{ old('asset_code') }}" required dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">حساب الأصل (الميزانية) <span style="color:var(--danger)">*</span></label>
                <select name="asset_account_id" class="form-control select2" required>
                    <option value="">-- اختر حساب الأصل --</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('asset_account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">حساب مصروف الإهلاك <span style="color:var(--danger)">*</span></label>
                <select name="depreciation_account_id" class="form-control select2" required>
                    <option value="">-- اختر حساب م.الإهلاك --</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('depreciation_account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="grid-column: span 2;">
                <hr style="border:0; border-top:1px solid var(--border-color); margin: 10px 0;">
            </div>

            <div class="form-group">
                <label class="form-label">تاريخ الشراء / التركيب <span style="color:var(--danger)">*</span></label>
                <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">تكلفة الشراء (ج.م) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.01" min="0" name="purchase_price" class="form-control" value="{{ old('purchase_price') }}" required style="font-weight: bold; font-family: monospace;">
            </div>

            <div class="form-group">
                <label class="form-label">العمر الإنتاجي (السنوات) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="1" min="1" name="useful_life_years" class="form-control" value="{{ old('useful_life_years', 5) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">القيمة التخريدية (الخردة) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.01" min="0" name="salvage_value" class="form-control" value="{{ old('salvage_value', 0) }}" required>
            </div>

            <div class="form-group" style="grid-column: span 2;">
                <label class="form-label">طريقة الإهلاك <span style="color:var(--danger)">*</span></label>
                <select name="depreciation_method" class="form-control" required>
                    <option value="straight_line" {{ old('depreciation_method') == 'straight_line' ? 'selected' : '' }}>القسط الثابت (Straight Line)</option>
                    <option value="declining_balance" {{ old('depreciation_method') == 'declining_balance' ? 'selected' : '' }}>الرصيد المتناقص (Declining Balance)</option>
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--purple); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ الأصل الثابت</button>
            <a href="{{ route('fixed-assets.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; flex: 1;">إلغاء</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ dir: "rtl", width: '100%' });
});
</script>
@endpush
