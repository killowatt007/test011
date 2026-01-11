<?php

namespace App\Models;


use BS\DL\Modules\Building\App\Models\Building;
use BS\DL\Modules\Client\App\Models\Client;
use BS\Modules\Core\app\BaseModel;

class District extends BaseModel
{
    protected $fillable = [
        'name'
    ];

    public function buildings()
    {
        return $this->hasMany(Building::class);
    }

    public function clients()
    {
        return $this->hasManyThrough(Client::class, Building::class);
    }
}
