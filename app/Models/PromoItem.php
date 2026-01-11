<?php

namespace App\Models;

use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;
use BS\Modules\Core\app\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoItem extends BaseModel
{
    protected $fillable = [
        'rate_id',
        'required_payment',
        'promo_amount',
        'promo_id'
    ];

    public function rate(): BelongsTo { return $this->belongsTo(Rate::class); }
    public function promo(): BelongsTo { return $this->belongsTo(Promo::class); }
}
