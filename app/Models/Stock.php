<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use function Symfony\Component\Clock\now;

class Stock extends Model {
    protected $fillable = ['material_id', 'quantity', 'last_updated'];
    protected $casts = ['last_updated' => 'datetime', 'quantity' => 'decimal:2'];


    public function material(){
        return $this->belongsTo(Material::class);
    }
      public function addStock(float $qty): void {
        $this->quantity += $qty;
        $this->last_updated = now();
        $this->save();
    }

    public function reduceStock(float $qty): bool {
        if ($this->quantity < $qty) return false;
        $this->quantity -= $qty;
        $this->last_updated = now();
        $this->save();
        return true;
    }

}