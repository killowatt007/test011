<?php

use BS\DL\Modules\Client\App\Http\Controllers\ClientController;
use BS\DL\Modules\Client\App\Http\Controllers\ClientInfoController;
use Illuminate\Support\Facades\Route;

Route::controller(ClientController::class)->group(function () {
    Route::get('', 'index')->name('.index');
    Route::get('create', 'create')->name('.create');
    Route::get('{client_id}/edit', 'edit')->name('.edit');
    Route::post('store', 'store')->name('.store');
    Route::post('{client_id}/update', 'update')->name('.update');
    Route::post('search', 'search')->name('.search');
    Route::post('{client_id}/leave-disabled', 'leaveDisabled')->name('.leaveDisabled');
    Route::post('{client_id}/update-status', 'updateStatus')->name('.updateStatus');
});

Route::group([
    'controller' => ClientInfoController::class,
    'as' => '.info',
], function () {
    Route::get('{client_id}/info', 'index')->name('.index');
});

