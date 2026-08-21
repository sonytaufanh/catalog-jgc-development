<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasTransaction extends Model
{
    protected $table = 'fasilitas_transactions';

    protected $fillable = [
        'parent_id',
        'fasilitas_id',
        'created_by',
        'updated_by',
    ];

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'fasilitas_id', 'id');
    }
}
