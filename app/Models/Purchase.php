<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['code', 'supplier_id', 'purchase_date', 'notes', 'total_amount', 'status'];
    protected $casts = ['purchase_date' => 'date', 'total_amount' => 'decimal:2'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function recalculateTotal(): void
    {
        $this->total_amount = $this->details()->sum('subtotal');
        $this->save();
    }

    protected static function booted(): void
    {
        static::creating(function ($purchase) {
            if (empty($purchase->code)) {
                $date = now()->format('Ymd');
                $count = static::whereDate('created_at', today())->count() + 1;
                $purchase->code = 'PO-' . $date . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
