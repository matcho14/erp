<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'name_en', 'type', 'nature', 'level',
        'parent_id', 'is_active', 'allow_posting', 'opening_balance',
        'balance_side', 'notes',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'allow_posting'   => 'boolean',
        'opening_balance' => 'decimal:4',
    ];

    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    public function allChildren()
    {
        return $this->hasMany(Account::class, 'parent_id')->with('allChildren');
    }

    public function journalEntryLines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }

    // احسب الرصيد الحالي للحساب
    public function getCurrentBalanceAttribute(): float
    {
        $debit  = $this->journalEntryLines()->whereHas('journalEntry', fn($q) => $q->where('status', 'posted'))->sum('debit');
        $credit = $this->journalEntryLines()->whereHas('journalEntry', fn($q) => $q->where('status', 'posted'))->sum('credit');
        $opening = $this->opening_balance;

        if ($this->nature === 'debit') {
            return ($opening + $debit - $credit);
        } else {
            return ($opening + $credit - $debit);
        }
    }

    // نوع الحساب بالعربية
    public function getTypeArabicAttribute(): string
    {
        return match ($this->type) {
            'asset'     => 'أصول',
            'liability' => 'خصوم',
            'equity'    => 'حقوق الملكية',
            'revenue'   => 'إيرادات',
            'expense'   => 'مصروفات',
            default     => $this->type,
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePostable($query)
    {
        return $query->where('allow_posting', true)->where('is_active', true);
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
