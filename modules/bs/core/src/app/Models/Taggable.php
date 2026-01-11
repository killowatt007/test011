<?php

namespace BS\Modules\Core\app\Models;

use BS\Modules\Core\app\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Taggable extends BaseModel
{
    protected $fillable = [
        'tag',
        'taggable_id',
        'taggable_type'
    ];

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }
}
