<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'barcode', 'name', 'name_en', 'category_id', 'type',
        'unit', 'cost_price', 'selling_price', 'current_stock',
        'min_stock', 'max_stock', 'inventory_account_id', 'sales_account_id',
        'cogs_account_id', 'purchase_account_id', 'tax_id',
        'description', 'image', 'is_active', 'track_inventory',
    ];

    protected $casts = [
        'cost_price'    => 'decimal:4',
        'selling_price' => 'decimal:4',
        'current_stock' => 'decimal:4',
        'min_stock'     => 'decimal:4',
        'max_stock'     => 'decimal:4',
        'is_active'     => 'boolean',
        'track_inventory' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }

    public function inventoryAccount()
    {
        return $this->belongsTo(Account::class, 'inventory_account_id');
    }

    public function salesAccount()
    {
        return $this->belongsTo(Account::class, 'sales_account_id');
    }

    public function cogsAccount()
    {
        return $this->belongsTo(Account::class, 'cogs_account_id');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->track_inventory && $this->current_stock <= $this->min_stock;
    }

    public function getStockValueAttribute(): float
    {
        return $this->current_stock * $this->cost_price;
    }

    // تحديث المتوسط المتحرك للتكلفة
    public function updateAverageCost(float $newQty, float $newCost): void
    {
        $oldQty   = $this->current_stock;
        $oldCost  = $this->cost_price;
        $totalQty = $oldQty + $newQty;

        if ($totalQty > 0) {
            $avgCost = (($oldQty * $oldCost) + ($newQty * $newCost)) / $totalQty;
            $this->update(['cost_price' => $avgCost, 'current_stock' => $totalQty]);
        }
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->where('track_inventory', true)
                     ->whereColumn('current_stock', '<=', 'min_stock');
    }
}
