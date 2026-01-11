<?php

use BS\DL\Modules\Client\DP\ChangeStatus\App\Http\Controllers\ClientChangeStatus;
use Illuminate\Support\Facades\Route;

Route::controller(ClientChangeStatus::class)->group(function () {
    Route::match(['get', 'post'],'disabled', 'disabled')->name('.disabled');
    Route::match(['get', 'post'],'enabled', 'enabled')->name('.enabled');
    Route::post('process', 'process')->name('.process');
});
