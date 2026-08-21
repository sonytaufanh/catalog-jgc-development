<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalSetting extends Model
{
    protected $table = 'approval_settings';
    protected $fillable = ['pin', 'is_open', 'updated_by'];
}
