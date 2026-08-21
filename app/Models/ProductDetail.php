<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    protected $table = 'product_details';

    protected $fillable = [
        'parent_id',
        'floor',
        'electricity',
        'land_length',
        'land_width',
        'building_length',
        'building_width',
        'luas_tanah',
        'luas_bangunan',
        'luas_unit',
        'panjang_tanah',
        'lebar_tanah',
        'bedroom',
        'bedroom_bonus',
        'bathroom',
        'bathroom_bonus',
        'garage',
        'garage_bonus',
        'carport',
        'kitchen',
        'kitchen_bonus',
        'living_room',
        'living_room_bonus',
        'ruang_keluarga',
        'ruang_usaha',
        'additional_room',
        'additional_room_bonus',
        'sumber_air',
        'furnished',
        'view_direction',
        'tower',
        'balkon',
        'parkir',
        'parkir_bayar',
        'kontur_tanah',
        'bentuk_tanah',
        'stock_status',
        'map_embed_code',
        'cluster_logo_path',
        'is_visible',
        'created_by',
        'updated_by',
    ];
}
