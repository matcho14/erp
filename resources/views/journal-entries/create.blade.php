@extends('layouts.app')

@section('title', 'إضافة قيد يومية جديد')
@section('header', 'قيد يومية جديد')

@section('breadcrumb')
<a href="{{ route('journal-entries.index') }}" style="color: var(--text-muted); text-decoration: none;">القيود اليومية</a>
<i class="bi bi-chevron-left" style="font-size:10px"></i>
<span>إضافة</span>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .form-group {
        margin-bottom: 16px;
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
    .lines-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 13px;
    }
    .lines-table th, .lines-table td {
        padding: 10px;
        border: 1px solid var(--border-color);
    }
    .lines-table th {
        background: rgba(22, 27, 34, 0.5);
        color: var(--text-muted);
        font-weight: 600;
        text-align: right;
    }
    .lines-table td {
        background: var(--bg-card);
    }
    .lines-table .form-control {
        border: none;
        background: transparent;
        padding: 5px;
        border-radius: 4px;
    }
    .lines-table .form-control:focus {
        background: var(--bg-hover);
    }
    .btn-remove-line {
        color: var(--danger);
        background: transparent;
        border: none;
        cursor: pointer;
        font-size: 18px;
    }
    .totals-row td {
        font-weight: 700;
        background: rgba(22, 27, 34, 0.5) !important;
    }

    /* Select2 Dark Theme Match */
    .select2-container--default .select2-selection--single {
        background-color: var(--bg-hover);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        height: 40px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--text-primary);
        line-height: 40px;
        padding-right: 14px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }
    .select2-dropdown {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        background-color: var(--bg-hover);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
    }
    .select2-container--default .select2-results__option--selected {
        background-color: var(--accent-light);
        color: var(--accent);
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: var(--accent);
        color: white;
    }
</style>
@endpush

@section('content')

<form action="{{ route('journal-entries.store') }}" method="POST" id="journalEntryForm">
    @csrf

    <div class="card">
        <h4 style="font-size: 16px; margin-bottom: 20px; color: var(--text-primary); border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">البيانات الأساسية</h4>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
            <div class="form-group">
                <label class="form-label">تاريخ القيد <span style="color:var(--danger)">*</span></label>
                <input type="date" name="entry_date" class="form-control" value="{{ old('entry_date', date('Y-m-d')) }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">البيان / الوصف <span style="color:var(--danger)">*</span></label>
                <input type="text" name="description" class="form-control" value="{{ old('description') }}" placeholder="وصف سبب القيد المحاسبي..." required>
            </div>
        </div>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; margin-bottom: 20px;">
            <h4 style="font-size: 16px; color: var(--text-primary); margin: 0;">تفاصيل القيد</h4>
            <button type="button" class="btn" id="addLineBtn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 6px 12px; border-radius: 6px; font-size: 12px; cursor: pointer;">
                <i class="bi bi-plus-circle"></i> سطر جديد
            </button>
        </div>

        <table class="lines-table" id="linesTable">
            <thead>
                <tr>
                    <th style="width: 35%">الحساب</th>
                    <th style="width: 30%">شرح السطر</th>
                    <th style="width: 15%">مدين</th>
                    <th style="width: 15%">دائن</th>
                    <th style="width: 5%"></th>
                </tr>
            </thead>
            <tbody id="linesBody">
                <!-- Line 1 -->
                <tr>
                    <td>
                        <select name="lines[0][account_id]" class="form-control select2-account" required>
                            <option value="">-- اختر الحساب --</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="lines[0][description]" class="form-control" placeholder="اختياري"></td>
                    <td><input type="number" step="0.01" min="0" name="lines[0][debit]" class="form-control debit-input" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="lines[0][credit]" class="form-control credit-input" placeholder="0.00"></td>
                    <td style="text-align: center;"><button type="button" class="btn-remove-line"><i class="bi bi-trash"></i></button></td>
                </tr>
                <!-- Line 2 -->
                <tr>
                    <td>
                        <select name="lines[1][account_id]" class="form-control select2-account" required>
                            <option value="">-- اختر الحساب --</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input type="text" name="lines[1][description]" class="form-control" placeholder="اختياري"></td>
                    <td><input type="number" step="0.01" min="0" name="lines[1][debit]" class="form-control debit-input" placeholder="0.00"></td>
                    <td><input type="number" step="0.01" min="0" name="lines[1][credit]" class="form-control credit-input" placeholder="0.00"></td>
                    <td style="text-align: center;"><button type="button" class="btn-remove-line"><i class="bi bi-trash"></i></button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="totals-row">
                    <td colspan="2" style="text-align: left; color: var(--text-secondary);">الإجماليات:</td>
                    <td class="total-debit" style="color: var(--accent); font-family: monospace;">0.00</td>
                    <td class="total-credit" style="color: var(--danger); font-family: monospace;">0.00</td>
                    <td></td>
                </tr>
                <tr id="balanceAlertRow" style="display: none;">
                    <td colspan="5" style="text-align: center; color: var(--danger); padding: 10px; background: var(--danger-light); border: 1px solid var(--danger);">
                        القيد غير متوازن! الفرق: <span id="balanceDiff" style="font-weight: bold; font-family: monospace;">0.00</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div style="display: flex; gap: 15px; margin-top: 20px;">
        <button type="submit" id="submitBtn" class="btn" style="background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-size: 14px; font-weight: 700; cursor: pointer; flex: 1;">
            حفظ القيد (كمسودة)
        </button>
        <a href="{{ route('journal-entries.index') }}" class="btn" style="background: var(--bg-hover); color: var(--text-primary); border: 1px solid var(--border-color); padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; text-align: center; flex: 1;">
            إلغاء
        </a>
    </div>

</form>

{{-- template for new rows --}}
<template id="lineTemplate">
    <tr>
        <td>
            <select name="lines[X][account_id]" class="form-control select2-account-new" required>
                <option value="">-- اختر الحساب --</option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="text" name="lines[X][description]" class="form-control" placeholder="اختياري"></td>
        <td><input type="number" step="0.01" min="0" name="lines[X][debit]" class="form-control debit-input" placeholder="0.00"></td>
        <td><input type="number" step="0.01" min="0" name="lines[X][credit]" class="form-control credit-input" placeholder="0.00"></td>
        <td style="text-align: center;"><button type="button" class="btn-remove-line"><i class="bi bi-trash"></i></button></td>
    </tr>
</template>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        function initSelect2() {
            $('.select2-account').select2({
                width: '100%',
                dir: 'rtl'
            });
        }
        initSelect2();

        let lineIndex = 2; // starting index for new lines

        // Add line
        $('#addLineBtn').click(function() {
            let template = $('#lineTemplate').html().replace(/\[X\]/g, '[' + lineIndex + ']');
            $('#linesBody').append(template);
            
            // initialize select2 for the new row specifically
            $('#linesBody tr:last-child .select2-account-new').select2({
                width: '100%',
                dir: 'rtl'
            }).removeClass('select2-account-new').addClass('select2-account');

            lineIndex++;
            calculateTotals();
        });

        // Remove line
        $(document).on('click', '.btn-remove-line', function() {
            if ($('#linesBody tr').length > 2) {
                $(this).closest('tr').remove();
                calculateTotals();
            } else {
                alert('يجب أن يحتوي القيد على سطرين على الأقل.');
            }
        });

        // Update totals on input
        $(document).on('input', '.debit-input, .credit-input', function() {
            // Prevent entering both debit and credit
            let tr = $(this).closest('tr');
            if ($(this).hasClass('debit-input') && $(this).val() > 0) {
                tr.find('.credit-input').val('');
            } else if ($(this).hasClass('credit-input') && $(this).val() > 0) {
                tr.find('.debit-input').val('');
            }
            calculateTotals();
        });

        function calculateTotals() {
            let totalDebit = 0;
            let totalCredit = 0;

            $('.debit-input').each(function() {
                let val = parseFloat($(this).val()) || 0;
                totalDebit += val;
            });

            $('.credit-input').each(function() {
                let val = parseFloat($(this).val()) || 0;
                totalCredit += val;
            });

            $('.total-debit').text(totalDebit.toFixed(2));
            $('.total-credit').text(totalCredit.toFixed(2));

            let diff = Math.abs(totalDebit - totalCredit);
            
            if (diff > 0.001 || totalDebit === 0) { // Unbalanced or zero
                $('#balanceAlertRow').show();
                $('#balanceDiff').text(diff.toFixed(2));
                $('#submitBtn').css('opacity', '0.5').css('cursor', 'not-allowed');
            } else { // Balanced
                $('#balanceAlertRow').hide();
                $('#submitBtn').css('opacity', '1').css('cursor', 'pointer');
            }
        }

        // Form submission validation
        $('#journalEntryForm').submit(function(e) {
            let totalDebit = 0;
            let totalCredit = 0;

            $('.debit-input').each(function() { totalDebit += parseFloat($(this).val()) || 0; });
            $('.credit-input').each(function() { totalCredit += parseFloat($(this).val()) || 0; });

            if (Math.abs(totalDebit - totalCredit) > 0.001) {
                e.preventDefault();
                alert('القيد غير متوازن! يرجى مراجعة المبالغ.');
            } else if (totalDebit === 0) {
                e.preventDefault();
                alert('لا يمكن إدخال قيد بقيمة صفر!');
            }
        });
    });
</script>
@endpush
