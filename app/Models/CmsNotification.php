<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsNotification extends Model
{
    protected $table = 'cms_notifications';
    protected $fillable = ['user_id', 'type', 'title', 'message', 'link', 'is_read'];
}
