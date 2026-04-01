<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Material extends Model
{
    protected $fillable = ['code', 'name', 'unit_id', 'description', 'minimum_stock', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

   public function unit(): BelongsTo
{
    return $this->belongsTo(Unit::class);
}

public function stock(): HasOne
{
    return $this->hasOne(Stock::class);
}

public function purchaseDetails(): HasMany
{
    return $this->hasMany(PurchaseDetail::class);
}

public function materialOuts(): HasMany
{
    return $this->hasMany(MaterialOut::class);
}

    public function getCurrentStock(): float
    {
        return $this->stock?->quantity ?? 0;
    }

    public function isLowStock(): bool
    {
        return $this->getCurrentStock() <= $this->minimum_stock;
    }

protected static function booted(): void
{
    static::creating(function ($material) {
        if (empty($material->code)) {

            do {
                $lastCode = static::max('code');

                $num = $lastCode
                    ? (int) substr($lastCode, 4) + 1
                    : 1;

                $code = 'MAT-' . str_pad($num, 3, '0', STR_PAD_LEFT);

            } while (static::where('code', $code)->exists());

            $material->code = $code;
        }
    });

    static::created(function ($material) {
        Stock::create([
            'material_id' => $material->id,
            'quantity' => 0
        ]);
    });
}
}
