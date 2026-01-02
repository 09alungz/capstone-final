<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'price',
        'cost',
        'stock',
        'margin',
        'min_stock',
        'last_restock',
        'image',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost' => 'decimal:2',
        'margin' => 'decimal:2',
        'last_restock' => 'date',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-calculate margin when creating or updating
        static::saving(function ($product) {
            if ($product->price > 0 && $product->cost > 0) {
                $product->margin = round((($product->price - $product->cost) / $product->price) * 100, 2);
            }
        });
    }

    /**
     * Get stock status
     */
    public function getStatusAttribute(): string
    {
        $criticalThreshold = $this->min_stock * 0.5;
        
        if ($this->stock < $criticalThreshold) {
            return 'Kritis';
        } elseif ($this->stock < $this->min_stock) {
            return 'Rendah';
        }
        return 'Baik';
    }

    /**
     * Check if stock is low
     */
    public function isLowStock(): bool
    {
        return $this->stock < $this->min_stock;
    }

    /**
     * Check if stock is critical
     */
    public function isCriticalStock(): bool
    {
        return $this->stock < ($this->min_stock * 0.5);
    }

    /**
     * Relationship with transaction items
     */
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Scope for low stock products
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock < min_stock');
    }

    /**
     * Scope for critical stock products
     */
    public function scopeCriticalStock($query)
    {
        return $query->whereRaw('stock < (min_stock * 0.5)');
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%");
        });
    }
}
