<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Client\Promo\ClientPromo;
use App\Http\Controllers\Client\Report\ClientReportPaymentAnalysis;
use App\Http\Controllers\OpenPanelController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect(route('login'));
    });
});

Route::group(['controller' => AuthenticatedSessionController::class], function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', 'create')->name('login');
        Route::post('login', 'store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', 'destroy')->name('logout');
    });
});

Route::middleware('auth')->group(function () {
//    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/openpanel/closetab', [OpenPanelController::class, 'closeTab'])->name('openpanel.closeTab');

    Route::group([
        'controller' => SystemController::class,
        'prefix' => 'system',
        'as' => 'system'
    ], function () {
        Route::post('search-options', 'searchOptions')->name('.searchOptions');
        Route::post('delete', 'delete')->name('.delete');
    });

    // Клиенты
    Route::group(['prefix' => 'clients', 'as' => 'clients'], function () {
//        Route::controller(ClientController::class)->group(function () {
//            Route::get('/', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('{client_id}/edit', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('{client_id}/update', 'update')->name('.update');
//            Route::post('search', 'search')->name('.search');
//            Route::post('update-status/{client_id}', 'updateStatus')->name('.updateStatus');
//            Route::post('leave-disabled/{client_id}', 'leaveDisabled')->name('.leaveDisabled');
//            Route::get('{client_id}/request-item/create', 'requestItemCreate')->name('.requestItem.create');
//            Route::get('{client_id}/accrual/create', 'accrualCreate')->name('.accrual.create');
//            Route::get('{client_id}/payment/create', 'paymentCreate')->name('.payment.create');
//        });

//        Route::group([
//            'controller' => ClientInfoController::class,
//            'as' => '.info',
//        ], function () {
//            Route::get('{client_id}/info', 'index')->name('');
//            Route::post('info/search-request-item', 'searchRequestItem')->name('.searchRequestItem');
//        });

        // Квитанция
//        Route::group([
//            'controller' => ClientReceiptController::class,
//            'prefix' => 'receipt',
//            'as' => '.receipt',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::match(['get', 'post'], 'generate', 'generate')->name('.generate');
//            Route::post('search', 'search')->name('.search');
//            Route::post('print', 'print')->name('.print');
//        });

        // Акции
        Route::group([
            'controller' => ClientPromo::class,
            'prefix' => 'promo',
            'as' => '.promo',
        ], function () {
            Route::match(['get', 'post'],'', 'index')->name('');
            Route::get('create', 'create')->name('.create');
            Route::get('{promo_id}/edit', 'edit')->name('.edit');
            Route::post('store', 'store')->name('.store');
            Route::post('{promo_id}/update', 'update')->name('.update');
        });

        // Обработки
        Route::group([
            'prefix' => 'dp',
            'as' => '.dp'
        ], function () {
//            Route::group([
//                'controller' => ClientDpAccrualsPeriod::class,
//                'prefix' => 'accruals-period',
//                'as' => '.accrualsPeriod',
//            ], function () {
//                Route::match(['get', 'post'],'', 'index')->name('');
//                Route::post('store', 'store')->name('.store');
//            });

//            Route::group([
//                'controller' => ClientDpStatus::class,
//                'prefix' => 'status',
//                'as' => '.status',
//            ], function () {
//                Route::match(['get', 'post'],'disabled', 'disabled')->name('.disabled');
//                Route::match(['get', 'post'],'enabled', 'enabled')->name('.enabled');
//                Route::post('store', 'store')->name('.store');
//            });
        });

        // Отчеты
        Route::group([
            'prefix' => 'report',
            'as' => '.report'
        ], function () {
//            Route::get('reconciliation', [ClientReportReconciliation::class, 'index'])->name('.reconciliation');
//            Route::post('balance-sheet', [ClientReportBalanceSheetController::class, 'index'])->name('.balanceSheet');

            Route::group([
                'prefix' => 'payment-analysis',
                'as' => '.paymentAnalysis'
            ], function () {
                Route::match(['get', 'post'],'/', [ClientReportPaymentAnalysis::class, 'index'])->name('');
                Route::post('search', [ClientReportPaymentAnalysis::class, 'search'])->name('.search');
            });
        });
    });

    // Объект
//    Route::group(['prefix' => 'building', 'as' => 'building'], function () {
//        Route::controller(BuildingController::class)->group(function () {
//            Route::get('/', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('edit/{building_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{building_id}', 'update')->name('.update');
//            Route::post('search', 'search')->name('.search');
//        });
//    });

//    // Заявки
//    Route::group(['prefix' => 'request-items', 'as' => 'requestItems'], function () {
//        Route::controller(RequestItemController::class)->group(function () {
//            Route::get('/', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('edit/{request_item_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{request_item_id}', 'update')->name('.update');
//            Route::post('search', 'search')->name('.search');
//            Route::post('search-single', 'searchSingle')->name('.searchSingle');
//            Route::post('update-status/{request_item_id}', 'updateStatus')->name('.updateStatus');
//            Route::post('get-client-contact-info', 'getClientContactInfo')->name('.getClientContactInfo');
//        });
//
//        Route::group([
//            'controller' => RequestItemInfoController::class,
//            'prefix' => 'info',
//            'as' => '.info',
//        ], function () {
//            Route::get('{request_item_id}', 'index')->name('');
//        });
//    });

    // Начисление
//    Route::group(['prefix' => 'accruals', 'as' => 'accruals'], function () {
//        Route::controller(AccrualController::class)->group(function () {
//            Route::get('edit/{accrual_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{accrual_id}', 'update')->name('.update');
//        });
//    });

    // Платежи
//    Route::group(['prefix' => 'payments', 'as' => 'payments'], function () {
//        Route::controller(PaymentController::class)->group(function () {
//            Route::get('edit/{payment_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{payment_id}', 'update')->name('.update');
//        });
//    });

    // Заметки
//    Route::group(['prefix' => 'notes', 'as' => 'notes'], function () {
//        Route::controller(NoteController::class)->group(function () {
//            Route::post('search', 'search')->name('.search');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{note_id}', 'update')->name('.update');
//            Route::post('warning/{note_id}', 'warning')->name('.warning');
//        });
//    });

    // Настройки
    Route::group(['prefix' => 'settings', 'as' => 'settings'], function () {
        // Системные
//        Route::group([
//            'controller' => SettingsSystemController::class,
//            'prefix' => 'system',
//            'as' => '.system',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::post('update', 'update')->name('.update');
//        });

//        // Сотрудники
//        Route::group(['prefix' => 'users', 'as' => '.users'], function () {
//            Route::controller(SettingsStaffController::class)->group(function () {
//                Route::get('/', 'index')->name('');
//                Route::get('create', 'create')->name('.create');
//                Route::get('edit/{user_id}', 'edit')->name('.edit');
//                Route::post('store', 'store')->name('.store');
//                Route::post('update/{user_id}', 'update')->name('.update');
//            });
//        });

        // Форматы реестра
//        Route::group([
//            'controller' => RegistryFormatController::class,
//            'prefix' => 'registry-format',
//            'as' => '.registryFormat',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('edit/{registry_format_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{registry_format_id}', 'update')->name('.update');
//            Route::post('upload-placeholder', 'uploadPlaceholder')->name('.uploadPlaceholder');
//        });

        // Шаблоны квитанций
//        Route::group([
//            'controller' => ReceiptTemplateController::class,
//            'prefix' => 'receipt-template',
//            'as' => '.receiptTemplate',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('edit/{receipt_template_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{receipt_template_id}', 'update')->name('.update');
//        });

        // Абонплата
//        Route::group([
//            'controller' => RateController::class,
//            'prefix' => 'client/rate',
//            'as' => '.client.rate',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::get('create', 'create')->name('.create');
//            Route::get('edit/{rate_id}', 'edit')->name('.edit');
//            Route::post('store', 'store')->name('.store');
//            Route::post('update/{rate_id}', 'update')->name('.update');
//            Route::match(['get', 'post'], 'detailing/{rate_id}', 'detailing')->name('.detailing');
//        });

        // Справочники
        Route::group([
            'prefix' => 'directory',
            'as' => '.directory',
        ], function () {
//            Route::group([
//                'controller' => SettingsCatalogStreetController::class,
//                'prefix' => 'street',
//                'as' => '.street',
//            ], function () {
//                Route::get('', 'index')->name('');
//                Route::get('create', 'create')->name('.create');
//                Route::get('edit/{street_id}', 'edit')->name('.edit');
//                Route::post('store', 'store')->name('.store');
//                Route::post('update/{street_id}', 'update')->name('.update');
//            });

//            Route::group([
//                'controller' => PaymentMethodController::class,
//                'prefix' => 'payment-method',
//                'as' => '.paymentMethod',
//            ], function () {
//                Route::get('', 'index')->name('');
//                Route::get('create', 'create')->name('.create');
//                Route::get('edit/{payment_method_id}', 'edit')->name('.edit');
//                Route::post('store', 'store')->name('.store');
//                Route::post('update/{payment_method_id}', 'update')->name('.update');
//            });
        });
    });

    // Банк и касса
//    Route::group(['prefix' => 'bank', 'as' => 'bank'], function () {
//        // Загрузка реестра
//        Route::group([
//            'controller' => LoadingRegistryController::class,
//            'prefix' => 'loading-registry',
//            'as' => '.loadingRegistry',
//        ], function () {
//            Route::get('', 'index')->name('');
//            Route::match(['get', 'post'],'payments-data', 'paymentsData')->name('.paymentsData');
//            Route::post('get-payments-data', 'getPaymentsData')->name('.getPaymentsData');
//            Route::post('make-payments', 'makePayments')->name('.makePayments');
//            Route::match(['get', 'post'],'information', 'information')->name('.information');
//            Route::post('check-client', 'checkClient')->name('.checkClient');
//        });
//    });

//    // Журнал событий
//    Route::group([
//        'controller' => JournalEventController::class,
//        'prefix' => 'journal-event',
//        'as' => 'journalEvent',
//    ], function () {
//        Route::get('/', 'index')->name('');
//        Route::post('search', 'search')->name('.search');
//        Route::post('search-single', 'searchSingle')->name('.searchSingle');
//    });

    // Уведомления
//    Route::group([
//        'controller' => NotificationController::class,
//        'prefix' => 'notifications',
//        'as' => 'notifications',
//    ], function () {
//        Route::post('search', 'search')->name('.search');
//        Route::post('update-status/{notification_id}', 'updateStatus')->name('.updateStatus');
//    });
});
