<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['code', 'name', 'phone', 'email', 'address', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

  protected static function booted(): void
{
    static::creating(function ($supplier) {
        if (empty($supplier->code)) {

            do {
                $lastCode = static::max('code');

                $num = $lastCode
                    ? (int) substr($lastCode, 4) + 1
                    : 1;

                $code = 'SUP-' . str_pad($num, 3, '0', STR_PAD_LEFT);

            } while (static::where('code', $code)->exists());

            $supplier->code = $code;
        }
    });
}
}
