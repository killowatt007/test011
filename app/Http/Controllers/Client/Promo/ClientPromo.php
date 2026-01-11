<?php

namespace App\Http\Controllers\Client\Promo;

use App\Forms\PromoForm;
use App\Http\Requests\Client\Promo\ClientPromoFromRequest;
use App\Models\Promo;
use App\Models\PromoItem;
use BS\Modules\Core\App\Controllers\Controller;
use BS\Modules\Core\app\Services\OpenPanelService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ClientPromo extends Controller
{
    public function __construct(
        protected OpenPanelService $openPanelService,
    ) {}

    public function index(): Response
    {
        function mapPromo(Promo $promo): array
        {
            return [
                'id' => $promo->id,
                'name' => $promo->name,
                'is_active' => $promo->is_active ? 1 : 0,
                'starts_at' => $promo->starts_at->toDateString(),
                'expires_at' => $promo->expires_at->toDateString(),
                'created_at' => $promo->created_at->toDateString()
            ];
        }

        $open = Promo::query()
            ->whereDate('expires_at', '>=', now()->toDateString())
            ->get()->map(fn ($item) => mapPromo($item));
        $completed = Promo::query()
            ->whereDate('expires_at', '<', now()->toDateString())
            ->get()->map(fn ($item) => mapPromo($item));

        return Inertia::render('Client/Promo/ClientPromo', [
            'data' => [
                'open' => $open,
                'completed' => $completed
            ],
            'openPanel' => [
                'label' => 'Акции'
            ]
        ]);
    }

    public function create(): Response
    {
        $data = (new PromoForm())->get();
        return Inertia::render('Client/Promo/ClientPromoCreate', [
            'data' => $data,
            'openPanel' => [
                'label' => 'Акция',
                'sub' => '- Нов. запись -'
            ]
        ]);
    }

    public function edit(int $promo_id): Response
    {
        $data = (new PromoForm($promo_id))->get();
        return Inertia::render('Client/Promo/ClientPromoEdit', [
            'data' => $data,
            'openPanel' => [
                'label' => 'Акция',
                'sub' => $data['values']['name']
            ]
        ]);
    }

    public function store(ClientPromoFromRequest $request): void
    {
        DB::transaction(function () use ($request) {
            $promo = new Promo($request->except('items'));
            $promo->save();

            $this->storeItems($promo, $request->get('items'));
        });
    }

    public function update(ClientPromoFromRequest $request, int $promo_id): void
    {
        DB::transaction(function () use ($request, $promo_id) {
            $promo = Promo::query()->find($promo_id);
            $promo->update($request->except('items'));

            $this->storeItems($promo, $request->get('items'));
        });
    }

    private function storeItems($promo, $itemsData): void
    {
        $existingItemIds = [];
        foreach ($itemsData as $rateId => $item)
        {
            $data = [
                'rate_id' => $rateId,
                'required_payment' => $item['required_payment'],
                'promo_amount' => $item['promo_amount'],
            ];

            if (!empty($item['id'])) {
                $promoItem = PromoItem::query()->first($item['id']);
                $promoItem->update($data);
            } else {
                $promoItem = $promo->items()->create($data);
            }

            $existingItemIds[] = $promoItem->id;
        }

        $promo->items()
            ->whereNotIn('id', $existingItemIds)
            ->delete();
    }
}
