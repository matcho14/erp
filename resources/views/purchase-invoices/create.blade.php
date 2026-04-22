@extends('layouts.app')

@section('title', 'إنشاء فاتورة مشتريات')
@section('header', 'فاتورة مشتريات جديدة')

@section('breadcrumb')
<a href="{{ route('purchase-invoices.index') }}" style="color: var(--text-muted); text-decoration: none;">المشتريات</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>إنشاء فاتورة</span>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 8px; }
    .form-control { width: 100%; background: var(--bg-hover); border: 1px solid var(--border-color); color: var(--text-primary); padding: 10px 14px; border-radius: 8px; font-family: 'Cairo', sans-serif; font-size: 13px; }
    .form-control:focus { outline: none; border-color: var(--success); }
    
    .table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .table th { background: rgba(22, 27, 34, 0.5); padding: 10px; border: 1px solid var(--border-color); color: var(--text-muted); }
    .table td { padding: 8px; border: 1px solid var(--border-color); }
    .table input { width: 100%; background: transparent; border: none; color: var(--text-primary); text-align: center; }
    .table input:focus { outline: none; background: var(--bg-hover); }
    
    .select2-container--default .select2-selection--single { background-color: var(--bg-hover); border: 1px solid var(--border-color); border-radius: 8px; height: 38px; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--text-primary); line-height: 38px; }
    .select2-dropdown { background-color: var(--bg-card); border: 1px solid var(--border-color); }
    .select2-search__field { background-color: var(--bg-hover) !important; color: white !important; }
</style>
@endpush

@section('content')
<form action="{{ route('purchase-invoices.store') }}" method="POST">
    @csrf

    <div class="card">
        <h4 style="margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">بيانات المورد والفاتورة</h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">المورد <span style="color:var(--danger)">*</span></label>
                <select name="contact_id" class="form-control select2" required>
                    <option value="">-- اختر المورد --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">المستودع (دخول البضاعة) <span style="color:var(--danger)">*</span></label>
                <select name="warehouse_id" class="form-control select2" required>
                    @foreach($warehouses as $w)
                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">تاريخ الفاتورة <span style="color:var(--danger)">*</span></label>
                <input type="date" name="invoice_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>
    </div>

    <div class="card">
        <h4 style="margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">أصناف الفاتورة</h4>
        <table class="table" id="itemsTable">
            <thead>
                <tr>
                    <th style="width:40%">الصنف</th>
                    <th style="width:15%">الكمية</th>
                    <th style="width:20%">سعر الوحدة</th>
                    <th style="width:20%">الإجمالي</th>
                    <th style="width:5%"></th>
                </tr>
            </thead>
            <tbody id="itemsBody">
                <tr>
                    <td>
                        <select name="items[0][product_id]" class="form-control product-select select2" required>
                            <option value="">-- اختر الصنف --</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-price="{{ $p->cost_price }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="number" step="1" min="1" name="items[0][quantity]" class="qty-input" value="1" required></td>
                    <td><input type="number" step="0.01" min="0" name="items[0][unit_price]" class="price-input" value="0" required></td>
                    <td><input type="text" class="subtotal-display" value="0.00" readonly style="color:var(--success); font-weight:bold;"></td>
                    <td><button type="button" class="btn-remove" style="color:var(--danger); background:none; border:none; cursor:pointer;"><i class="bi bi-trash"></i></button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5">
                        <button type="button" id="addItemBtn" class="btn" style="background:var(--bg-hover); color:var(--text-primary); border:1px solid var(--border-color); padding:6px 12px; border-radius:6px; font-size:12px; margin-top:10px;"><i class="bi bi-plus"></i> إضافة صنف أخر</button>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:left; font-weight:bold; padding:15px;">الإجمالي الكلي:</td>
                    <td colspan="2" style="font-weight:bold; font-size:16px; color:var(--success); padding:15px;"><span id="grandTotal">0.00</span> ج.م</td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div style="display: flex; gap: 15px;">
        <button type="submit" class="btn" style="background: var(--success); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">حفظ كمسودة</button>
        <a href="{{ route('purchase-invoices.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; text-align: center; flex: 1;">إلغاء</a>
    </div>
</form>

<template id="itemTemplate">
    <tr>
        <td>
            <select name="items[X][product_id]" class="form-control select2-new product-select" required>
                <option value="">-- اختر الصنف --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" data-price="{{ $p->cost_price }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" step="1" min="1" name="items[X][quantity]" class="qty-input" value="1" required></td>
        <td><input type="number" step="0.01" min="0" name="items[X][unit_price]" class="price-input" value="0" required></td>
        <td><input type="text" class="subtotal-display" value="0.00" readonly style="color:var(--success); font-weight:bold;"></td>
        <td><button type="button" class="btn-remove" style="color:var(--danger); background:none; border:none; cursor:pointer;"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ dir: "rtl", width: '100%' });
    
    let itemIndex = 1;

    $('#addItemBtn').click(function() {
        let tpl = $('#itemTemplate').html().replace(/\[X\]/g, '[' + itemIndex + ']');
        $('#itemsBody').append(tpl);
        $('#itemsBody tr:last-child .select2-new').select2({ dir: "rtl", width:'100%' }).removeClass('select2-new').addClass('select2');
        itemIndex++;
    });

    $(document).on('click', '.btn-remove', function() {
        if($('#itemsBody tr').length > 1) {
            $(this).closest('tr').remove();
            calcTotal();
        }
    });

    $(document).on('change', '.product-select', function() {
        let price = $(this).find(':selected').data('price') || 0;
        $(this).closest('tr').find('.price-input').val(price);
        calcTotal();
    });

    $(document).on('input', '.qty-input, .price-input', calcTotal);

    function calcTotal() {
        let grandTotal = 0;
        $('#itemsBody tr').each(function() {
            let qty = parseFloat($(this).find('.qty-input').val()) || 0;
            let price = parseFloat($(this).find('.price-input').val()) || 0;
            let sub = qty * price;
            $(this).find('.subtotal-display').val(sub.toFixed(2));
            grandTotal += sub;
        });
        $('#grandTotal').text(grandTotal.toFixed(2));
    }
});
</script>
@endpush
