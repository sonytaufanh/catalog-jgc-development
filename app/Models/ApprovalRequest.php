<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $table = 'approval_requests';
    protected $fillable = ['product_uuid', 'requested_by', 'status', 'handled_by', 'rejection_note'];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_uuid', 'uuid');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
