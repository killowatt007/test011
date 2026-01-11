<?php

use BS\DL\Modules\Client\DP\AccrualsPeriod\App\Http\Controllers\ClientAccrualsPeriod;
use Illuminate\Support\Facades\Route;

Route::controller(ClientAccrualsPeriod::class)->group(function () {
    Route::match(['get', 'post'],'', 'index')->name('.index');
    Route::post('process', 'process')->name('.process');
});
