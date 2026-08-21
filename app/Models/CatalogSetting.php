<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogSetting extends Model
{
    protected $table = 'catalog_settings';

    protected $fillable = [
        'key',
        'value',
        'updated_by',
    ];

    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value, $updatedBy = null)
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_by' => $updatedBy]
        );
    }
}
