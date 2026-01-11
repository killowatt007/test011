<?php

namespace App\Models;

use BS\Modules\Core\app\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends BaseModel
{
    protected $fillable = [
        'name',
        'is_active',
        'starts_at',
        'expires_at'
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'bool'
        ];
    }

    public function items(): HasMany { return $this->hasMany(PromoItem::class); }
}
