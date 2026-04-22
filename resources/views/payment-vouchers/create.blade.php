@extends('layouts.app')

@section('title', 'إنشاء سند مالي')
@section('header', 'سند قبض / صرف جديد')

@section('breadcrumb')
<a href="{{ route('payment-vouchers.index') }}" style="color: var(--text-muted); text-decoration: none;">السندات المالية</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>إنشاء سند</span>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
    .form-control { width: 100%; background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 10px 14px; border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 13px; }
    .form-control:focus { outline: none; border-color: var(--accent); }
    
    .select2-container--default .select2-selection--single { background-color: var(--bg-hover); border: 1px solid var(--border-color); border-radius: 8px; height: 38px; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--text-primary); line-height: 38px; }
    .select2-dropdown { background-color: var(--bg-card); border: 1px solid var(--border-color); }
    .select2-search__field { background-color: var(--bg-hover) !important; color: white !important; }
</style>
@endpush

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('payment-vouchers.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">نوع السند <span style="color:var(--danger)">*</span></label>
                <select name="type" class="form-control" id="voucherType" required>
                    <option value="receipt" {{ old('type') == 'receipt' ? 'selected' : '' }}>سند قبض (استلام نقدية)</option>
                    <option value="payment" {{ old('type') == 'payment' ? 'selected' : '' }}>سند صرف (دفع نقدية)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">تاريخ السند <span style="color:var(--danger)">*</span></label>
                <input type="date" name="voucher_date" class="form-control" value="{{ old('voucher_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">الجهة / الشخص (من/إلى) <span style="color:var(--danger)">*</span></label>
                <select name="contact_id" class="form-control select2" required>
                    <option value="">-- اختر الجهة --</option>
                    @foreach($contacts as $contact)
                        <option value="{{ $contact->id }}" {{ old('contact_id') == $contact->id ? 'selected' : '' }}>{{ $contact->name }} ({{ $contact->type == 'customer' ? 'عميل' : 'مورد' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" id="accountLabel">حساب الصندوق / البنك <span style="color:var(--danger)">*</span></label>
                <select name="account_id" class="form-control select2" required>
                    <option value="">-- اختر الحساب --</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->name }} - {{ $acc->code }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">المبلغ (ج.م) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount') }}" required style="font-weight: bold; font-family: monospace; font-size: 16px;">
            </div>

            <div class="form-group">
                <label class="form-label">رقم المرجع (رقم شيك، حوالة..)</label>
                <input type="text" name="reference" class="form-control" value="{{ old('reference') }}" dir="ltr">
            </div>
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label class="form-label">البيان / تفاصيل السند <span style="color:var(--danger)">*</span></label>
            <textarea name="description" class="form-control" rows="2" required>{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ السند المالي</button>
            <a href="{{ route('payment-vouchers.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; flex: 1;">إلغاء</a>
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
    
    $('#voucherType').change(function() {
        if($(this).val() == 'receipt') {
            $('#accountLabel').html('إيداع في حساب (الصندوق / البنك) <span style="color:var(--danger)">*</span>');
        } else {
            $('#accountLabel').html('سحب من حساب (الصندوق / البنك) <span style="color:var(--danger)">*</span>');
        }
    }).trigger('change');
});
</script>
@endpush
