<?php

use BS\DL\Modules\Client\Receipt\App\Http\Controllers\ClientReceiptController;
use Illuminate\Support\Facades\Route;

Route::controller(ClientReceiptController::class)->group(function () {
    Route::match(['get', 'post'], '', 'index')->name('.index');
    Route::post('search', 'search')->name('.search');
    Route::post('print', 'print')->name('.print');
});
