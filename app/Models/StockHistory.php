<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'previous_stock',
        'current_stock',
        'reference',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'previous_stock' => 'integer',
        'current_stock' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'in' => 'Stok Masuk / Restock',
            'out' => 'Stok Keluar Manual',
            'adjustment' => 'Penyesuaian Fisik',
            'sale' => 'Penjualan Pesanan',
            'cancellation' => 'Pengembalian Batal',
            default => ucfirst($this->type),
        };
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return match($this->type) {
            'in' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'out' => 'bg-amber-100 text-amber-800 border-amber-200',
            'adjustment' => 'bg-blue-100 text-blue-800 border-blue-200',
            'sale' => 'bg-purple-100 text-purple-800 border-purple-200',
            'cancellation' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}
