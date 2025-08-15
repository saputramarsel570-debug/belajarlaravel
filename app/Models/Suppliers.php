<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suppliers extends Model
{
    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'address',
        'province',
        'city',
        'postcode',
        'phone',
        'fax',
    ];

    public function product()
    {
        return $this->hasMany(Product::class, 'suppliers_id','id');
    }
}
