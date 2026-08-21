<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';

    protected $fillable = [
        'parent_id',
        'image',
        'type',
        'description',
        'position',
        'created_by',
        'updated_by',
    ];
}
