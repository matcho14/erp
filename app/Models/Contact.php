<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type', 'code', 'name', 'commercial_name', 'tax_number',
        'commercial_register', 'phone', 'mobile', 'email', 'website',
        'address', 'city', 'country', 'credit_limit', 'credit_days',
        'opening_balance', 'opening_balance_type', 'account_id', 'is_active', 'notes',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'credit_limit'   => 'decimal:4',
        'opening_balance'=> 'decimal:4',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function salesInvoices()
    {
        return $this->hasMany(SalesInvoice::class, 'customer_id');
    }

    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class, 'supplier_id');
    }

    public function paymentVouchers()
    {
        return $this->hasMany(PaymentVoucher::class);
    }

    // الرصيد المستحق
    public function getBalanceAttribute(): float
    {
        if ($this->type === 'customer') {
            $totalInvoiced = $this->salesInvoices()->where('status', '!=', 'cancelled')->sum('total');
            $totalPaid     = $this->salesInvoices()->where('status', '!=', 'cancelled')->sum('paid_amount');
        } else {
            $totalInvoiced = $this->purchaseInvoices()->where('status', '!=', 'cancelled')->sum('total');
            $totalPaid     = $this->purchaseInvoices()->where('status', '!=', 'cancelled')->sum('paid_amount');
        }
        return $totalInvoiced - $totalPaid + $this->opening_balance;
    }

    public function scopeCustomers($query)
    {
        return $query->whereIn('type', ['customer', 'both']);
    }

    public function scopeSuppliers($query)
    {
        return $query->whereIn('type', ['supplier', 'both']);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // توليد كود تلقائي
    public static function generateCode(string $type): string
    {
        $prefix = $type === 'customer' ? 'CUST' : 'SUPP';
        $last   = self::where('type', $type)->orWhere('type', 'both')->max('code');
        $num    = $last ? intval(substr($last, 4)) + 1 : 1;
        return $prefix . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}
