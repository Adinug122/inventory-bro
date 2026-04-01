<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    protected $fillable = ['purchase_id', 'material_id', 'unit_id', 'quantity', 'price', 'subtotal'];
    protected $casts = ['quantity' => 'decimal:2', 'price' => 'decimal:2', 'subtotal' => 'decimal:2'];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    protected static function booted(): void
    {
        // Auto-calculate subtotal
        static::saving(function ($detail) {
            $detail->subtotal = $detail->quantity * $detail->price;
        });

        // Recalculate purchase total after save
        static::saved(function ($detail) {
            $detail->purchase->recalculateTotal();
        });

        static::deleted(function ($detail) {
            $detail->purchase->recalculateTotal();
        });
    }
}
