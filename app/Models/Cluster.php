<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cluster extends Model
{
    protected $table = 'clusters';

    protected $fillable = [
        'name',
        'category',
        'logo_path',
        'description',
        'status',
        'created_by',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'cluster_id');
    }

    public function fasilitasTransactions()
    {
        return $this->hasMany(FasilitasTransaction::class, 'parent_id', 'id');
    }
}
