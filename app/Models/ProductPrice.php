<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    protected $table = 'product_prices';

    protected $fillable = [
        'parent_id',
        'prefix',
        'price',
        'created_by',
        'updated_by',
    ];
}
