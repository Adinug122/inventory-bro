<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Unit extends Model
{
    protected $fillable = ['name', 'symbol', 'description'];

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }
    public function materialOuts()
    {
        return $this->hasMany(MaterialOut::class);
    }
}
