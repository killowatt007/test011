<?php

namespace App\Http\Controllers;

use App\Enums\ModelEnum;
use BS\DL\Modules\Building\App\Services\BuildingService;
use BS\DL\Modules\Client\app\Services\ClientService;
use BS\Modules\Core\App\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemController extends Controller
{
    private array $mapDeleteModels = [
        ModelEnum::Note,
        ModelEnum::Client,
        ModelEnum::Accrual,
        ModelEnum::Payment,
        ModelEnum::RequestItem,
        ModelEnum::Building,
        ModelEnum::Promo
    ];

    private array $serviceMap = [
        'client' => ClientService::class,
        'building' => BuildingService::class
    ];

    public function searchOptions(Request $request): JsonResponse
    {
        $service = $request->get('service');
        $serviceClass = $this->serviceMap[$service];

        $options = (new $serviceClass())->searchOptions($request->get('value'));

        return response()->json([
            'options' => $options
        ]);
    }

    public function delete(Request $request): void
    {
        $found = collect($this->mapDeleteModels)->first(fn(ModelEnum $enum) => $enum->value === $request->get('model'));

        DB::transaction(fn () =>
            $found->className()::query()
                ->find($request->get('id'))
                ->delete()
        );
    }
}
