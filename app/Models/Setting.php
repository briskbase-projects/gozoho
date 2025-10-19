<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'value',
        'meta_data'
    ];

    protected $casts = [
        'meta_data' => 'array',
    ];
}
