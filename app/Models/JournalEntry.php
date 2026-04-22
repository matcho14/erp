<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalEntry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference', 'entry_date', 'description', 'type', 'status',
        'fiscal_year_id', 'created_by', 'posted_by', 'posted_at',
        'source_type', 'source_id', 'notes',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'posted_at'  => 'datetime',
    ];

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class)->orderBy('sort_order');
    }

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function source()
    {
        return $this->morphTo();
    }

    public function getTotalDebitAttribute(): float
    {
        return $this->lines->sum('debit');
    }

    public function getTotalCreditAttribute(): float
    {
        return $this->lines->sum('credit');
    }

    public function getIsBalancedAttribute(): bool
    {
        return abs($this->total_debit - $this->total_credit) < 0.001;
    }

    public function post(): bool
    {
        if (!$this->is_balanced) return false;
        $this->update([
            'status'    => 'posted',
            'posted_by' => auth()->id(),
            'posted_at' => now(),
        ]);
        return true;
    }

    public function getTypeArabicAttribute(): string
    {
        return match ($this->type) {
            'manual'           => 'قيد يدوي',
            'sales_invoice'    => 'فاتورة مبيعات',
            'purchase_invoice' => 'فاتورة مشتريات',
            'payment'          => 'سند دفع / قبض',
            'opening'          => 'قيد افتتاحي',
            'depreciation'     => 'قيد إهلاك',
            'adjustment'       => 'قيد تسوية',
            default            => $this->type,
        };
    }

    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }
}
