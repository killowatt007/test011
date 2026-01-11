<?php

namespace BS\DL\Modules\Client\App\Models;

use BS\DL\Modules\Accrual\App\Models\Accrual;
use BS\DL\Modules\Building\App\Models\Building;
use BS\DL\Modules\Core\App\Enums\StatusEnum;
use BS\DL\Modules\Payment\App\Enums\PaymentTypeEnum;
use BS\DL\Modules\Payment\App\Models\Payment;
use BS\DL\Modules\Request\App\Models\RequestItem;
use BS\DL\Modules\Settings\Catalog\Rate\App\Models\Rate;
use BS\Modules\Core\app\BaseModel;
use BS\Modules\Core\app\Traits\HasTags;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Client extends BaseModel
{
    use HasTags;

    static protected ?string $label = 'Абонент';

    public static array $statusesForRemoveTagDebtPay = [
        StatusEnum::Enabled
    ];

    protected $attributes = [
        'status_id' => StatusEnum::Enabled->value, // @@@
        'balance' => 0
    ];

    protected $fillable = [
        'account_number',
        'name',
        'surname',
        'patronymic',
        'flat_number',
        'building_id',
        'rate_id',
        'status_id',
        'phone',
        'email',
        'connection_at',
        'balance',
        'tag'
    ];

    protected function casts(): array
    {
        return [
            'connection_at' => 'datetime',
            'disabled_at' => 'datetime'
        ];
    }

    public function getFioAttribute(): string
    {
        return trim("{$this->surname} {$this->name} {$this->patronymic}");
    }

    public function getAddressAttribute(): string
    {
        return "{$this->building->address}" . ($this->flat_number ? ", кв {$this->flat_number}" : '');
    }

    public function building(): BelongsTo { return $this->belongsTo(Building::class); }
    public function rate(): BelongsTo { return $this->belongsTo(Rate::class); }
    public function accrual(): HasMany { return $this->hasMany(Accrual::class); }
    public function payment(): HasMany { return $this->hasMany(Payment::class); }
    public function requestItem(): ?HasMany { return $this->hasMany(RequestItem::class); }
    public function lastPayment(): HasOne
    {
        return $this->hasOne(Payment::class)
            ->where('type', PaymentTypeEnum::Client->value)
            ->orderByDesc('created_at')
            ->limit(1);
    }

    protected function onDeleting()
    {
        $this->accrual->each(fn($item) => $item->delete());
        $this->payment->each(fn($item) => $item->delete());
        $this->requestItem->each(fn($item) => $item->delete());
    }
}
