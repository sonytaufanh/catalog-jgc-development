<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MySlider extends Model
{
    protected $table = 'my_sliders';

    protected $fillable = [
        'title',
        'description',
        'action',
        'action_link',
        'image',
        'order',
    ];
}
