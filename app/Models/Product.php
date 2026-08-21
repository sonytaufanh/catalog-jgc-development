<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'cluster_id',
        'parent_name',
        'category_name',
        'block_unit',
        'slug',
        'description',
        'promo',
        'status',
        'created_by',
    ];

    // Auto-generate UUID & slug sebelum disimpan
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->parent_name . '-' . $product->category_name . '-' . Str::random(5));
            }
            $product->created_by = Auth::id();
        });
    }

    // Relasi ke cluster
    public function cluster()
    {
        return $this->belongsTo(Cluster::class, 'cluster_id');
    }

    // Relasi ke product_details (pakai uuid sebagai parent_id)
    public function detail()
    {
        return $this->hasOne(ProductDetail::class, 'parent_id', 'uuid');
    }

    // Relasi ke product_prices
    public function price()
    {
        return $this->hasOne(ProductPrice::class, 'parent_id', 'uuid');
    }

    // Relasi ke product_images
    public function images()
    {
        return $this->hasMany(ProductImage::class, 'parent_id', 'uuid');
    }

    // Relasi ke fasilitas_transactions
    public function fasilitasTransactions()
    {
        return $this->hasMany(FasilitasTransaction::class, 'parent_id', 'uuid');
    }

    // Scope: hanya yang published
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope: hanya yang draft
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // Accessor: harga formatted
    public function getPriceFormattedAttribute()
    {
        if ($this->price && $this->price->price) {
            return 'Rp ' . number_format($this->price->price, 0, ',', '.');
        }
        return null;
    }

    // Accessor: prefix harga
    public function getPricePrefixAttribute()
    {
        return $this->price ? $this->price->prefix : null;
    }
}
