@extends('layouts.app')

@section('title', 'عرض السند المالي')
@section('header', 'تفاصيل السند (' . $voucher->voucher_number . ')')

@section('breadcrumb')
<a href="{{ route('payment-vouchers.index') }}" style="color: var(--text-muted); text-decoration: none;">السندات المالية</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>عرض السند</span>
@endsection

@push('styles')
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 30px; margin-bottom: 24px; max-width: 800px; margin-left: auto; margin-right: auto; position: relative; }
    .voucher-header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px dashed var(--border-color); }
    .voucher-title { font-size: 24px; font-weight: 800; color: var(--text-primary); margin-bottom: 10px; }
    .voucher-title.receipt { color: var(--success); }
    .voucher-title.payment { color: var(--danger); }
    
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
    .info-item { background: var(--bg-hover); padding: 15px; border-radius: 8px; border: 1px solid var(--border-color); }
    .info-item .label { font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; }
    .info-item .value { font-size: 15px; font-weight: 700; color: var(--text-primary); }
    
    .amount-box { text-align: center; padding: 25px; background: rgba(22, 27, 34, 0.5); border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 30px; }
    .amount-box .amount { font-size: 32px; font-weight: 900; font-family: monospace; }
    .amount-box .amount.receipt { color: var(--success); }
    .amount-box .amount.payment { color: var(--danger); }
    
    .signatures { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 50px; text-align: center; }
    .sig-line { border-top: 1px solid var(--border-color); margin-top: 40px; padding-top: 10px; font-size: 12px; color: var(--text-secondary); }
    
    .print-btn { position: absolute; top: 20px; left: 20px; }
</style>
@endpush

@section('content')

<div class="card">
    <button onclick="window.print()" class="btn print-btn" style="background: var(--bg-hover); color: var(--text-primary); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border-color); cursor: pointer; font-size: 13px;">
        <i class="bi bi-printer"></i> طباعة
    </button>

    <div class="voucher-header">
        <div class="voucher-title {{ $voucher->type }}">
            {{ $voucher->type == 'receipt' ? 'سند قبض నقدية' : 'سند صرف نقدية' }}
        </div>
        <div style="color: var(--text-secondary); font-family: monospace; font-size: 14px;">NO: <strong>{{ $voucher->voucher_number }}</strong></div>
        <div style="color: var(--text-secondary); font-size: 13px; margin-top: 5px;">التاريخ: {{ \Carbon\Carbon::parse($voucher->voucher_date)->format('Y-m-d') }}</div>
    </div>

    <div class="amount-box">
        <div style="font-size: 13px; color: var(--text-secondary); margin-bottom: 10px;">المبلغ (ج.م)</div>
        <div class="amount {{ $voucher->type }}">{{ number_format($voucher->amount, 2) }}</div>
    </div>

    <div class="info-grid">
        <div class="info-item" style="grid-column: 1 / -1;">
            <div class="label">{{ $voucher->type == 'receipt' ? 'استلمنا من السيد / السادة' : 'يصرف للسيد / السادة' }}</div>
            <div class="value">{{ $voucher->contact->name ?? 'غير معروف' }}</div>
        </div>
        
        <div class="info-item" style="grid-column: 1 / -1;">
            <div class="label">وذلك عن (البيان)</div>
            <div class="value">{{ $voucher->description }}</div>
        </div>

        <div class="info-item">
            <div class="label">الحساب المالي (صندوق/بنك)</div>
            <div class="value">{{ $voucher->account->name ?? 'غير محدد' }}</div>
        </div>

        <div class="info-item">
            <div class="label">رقم المرجع (شيك/حوالة)</div>
            <div class="value" dir="ltr" style="text-align: right;">{{ $voucher->reference ?? '---' }}</div>
        </div>
    </div>

    <div class="signatures">
        <div>
            <div class="sig-line">المستلم</div>
        </div>
        <div>
            <div class="sig-line">المحاسب ({{ $voucher->createdBy->name ?? 'النظام' }})</div>
        </div>
        <div>
            <div class="sig-line">المدير المالي / الاعتماد</div>
        </div>
    </div>
</div>

@endsection
