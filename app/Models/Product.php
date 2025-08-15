<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product';

    protected $fillable = [
        'suppliers_id',
        'name',
        'images',
        'stock',
        'unit',
        'price',
        'discount',
        'description',
    ];

    public function suppliers()
    {
        return $this->belongsTo(Suppliers::class,'suppliers_id','id');
    }
}
