<?php

namespace App\Models;

use BS\Modules\Core\app\BaseModel;

class ReceiptTemplate extends BaseModel
{
    protected $fillable = [
        'name',
        'data'
    ];

    protected $casts = [
        'data' => 'array'
    ];
}
