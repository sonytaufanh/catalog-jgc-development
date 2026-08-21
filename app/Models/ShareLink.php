<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShareLink extends Model
{
    protected $table = 'share_links';
    protected $fillable = ['code', 'product_uuid', 'sales_id', 'sales_name', 'sales_phone', 'customer_name', 'customer_phone', 'views', 'is_active'];

    public function sales()
    {
        return $this->belongsTo(Sales::class, 'sales_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_uuid', 'uuid');
    }
}
