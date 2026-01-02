<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'transaction_date',
        'transaction_time',
        'subtotal',
        'tax',
        'total',
        'payment_method',
        'status',
        'customer_name',
        'user_id',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate invoice number
        static::creating(function ($transaction) {
            if (empty($transaction->invoice_number)) {
                $year = date('Y');
                $lastTransaction = self::whereYear('created_at', $year)
                    ->orderBy('id', 'desc')
                    ->first();
                
                $lastNumber = $lastTransaction 
                    ? intval(substr($lastTransaction->invoice_number, -3)) 
                    : 0;
                
                $transaction->invoice_number = "INV-{$year}-" . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relationship with transaction items
     */
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Relationship with user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get payment method label
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'ewallet' => 'E-Wallet',
            default => $this->payment_method,
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => $this->status,
        };
    }

    /**
     * Scope for today's transactions
     */
    public function scopeToday($query)
    {
        return $query->whereDate('transaction_date', today());
    }

    /**
     * Scope for this week
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('transaction_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    /**
     * Scope for this month
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('transaction_date', now()->month)
                     ->whereYear('transaction_date', now()->year);
    }

    /**
     * Scope for completed transactions
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'selesai');
    }
}
