<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class MaterialOut extends Model
{
    protected $fillable = [
        'code',
        'out_date',
        'material_id',
        'unit_id',
        'quantity',
        'requested_by',
        'department',
        'purpose',
        'notes'
    ];
    protected $casts = ['out_date' => 'date', 'quantity' => 'decimal:2'];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($out) {
            if (empty($out->code)) {
                $date = now()->format('Ymd');
                $count = static::whereDate('created_at', today())->count() + 1;
                $out->code = 'OUT-' . $date . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });

        static::created(function ($out) {
            $stock = Stock::where('material_id', $out->material_id)->first();
            if (!$stock || $stock->quantity < $out->quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi! Stok tersedia: ' . ($stock?->quantity ?? 0),
                ]);
            }
            $stock->reduceStock($out->quantity);
        });
    }
}
