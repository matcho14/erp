@extends('layouts.app')

@section('title', 'تسجيل مصروف')
@section('header', 'تسجيل مصروف جديد')

@section('breadcrumb')
<a href="{{ route('expenses.index') }}" style="color: var(--text-muted); text-decoration: none;">المصروفات</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>تسجيل مصروف</span>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
    .form-control { width: 100%; background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 10px 14px; border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 13px; }
    .form-control:focus { outline: none; border-color: var(--warning); }
    
    .select2-container--default .select2-selection--single { background-color: var(--bg-hover); border: 1px solid var(--border-color); border-radius: 8px; height: 38px; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--text-primary); line-height: 38px; }
    .select2-dropdown { background-color: var(--bg-card); border: 1px solid var(--border-color); }
    .select2-search__field { background-color: var(--bg-hover) !important; color: white !important; }
</style>
@endpush

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('expenses.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">حساب المصروف تصنيف) <span style="color:var(--danger)">*</span></label>
                <select name="expense_account_id" class="form-control select2" required>
                    <option value="">-- اختر حساب المصروف --</option>
                    @foreach($expenseAccounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('expense_account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">حساب الدفع (صندوق/بنك أو دائنون) <span style="color:var(--danger)">*</span></label>
                <select name="payment_account_id" class="form-control select2" required>
                    <option value="">-- اختر حساب الدفع --</option>
                    @foreach($paymentAccounts as $acc)
                        <option value="{{ $acc->id }}" {{ old('payment_account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">تاريخ المصروف <span style="color:var(--danger)">*</span></label>
                <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">رقم المرجع (فاتورة / إيصال)</label>
                <input type="text" name="reference" class="form-control" value="{{ old('reference') }}" dir="ltr">
            </div>

            <div class="form-group">
                <label class="form-label">المبلغ (ج.م) <span style="color:var(--danger)">*</span></label>
                <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount') }}" required style="font-weight: bold; font-family: monospace; font-size: 16px; color:var(--warning);">
            </div>

            <div class="form-group">
                <label class="form-label">حالة الدفع <span style="color:var(--danger)">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>مدفوع (تم صرفه من الحساب)</option>
                    <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : '' }}>غير مدفوع (استحقاق يسجل كدين)</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label class="form-label">البيان / تفاصيل المصروف <span style="color:var(--danger)">*</span></label>
            <textarea name="description" class="form-control" rows="2" required placeholder="مثال: فاتورة كهرباء شهر 10، صيانة سيارة الإدارة..">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn" style="background: var(--warning); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ المصروف</button>
            <a href="{{ route('expenses.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; flex: 1;">إلغاء</a>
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
