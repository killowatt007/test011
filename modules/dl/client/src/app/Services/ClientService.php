<?php

namespace BS\DL\Modules\Client\app\Services;

use BS\DL\Modules\Client\App\Models\Client;
use Illuminate\Support\Collection;

class ClientService
{
    static public function searchOptions($value, $byId = false): Collection
    {
        if (!$value) {
            return collect();
        }

        $query = Client::query();

        if ($byId) {
            $query
                ->where('id', $value);
        } else {
            $words = preg_split('/\s+/', trim($value));
            $query
                ->where('account_number', 'LIKE', "%$value%")
                ->orWhere(function ($q) use ($words) {
                    foreach ($words as $word) {
                        $q->whereRaw("
                        LOWER(CONCAT_WS(' ',
                            surname,
                            name,
                            patronymic
                        )) LIKE ?", ['%' . mb_strtolower($word) . '%']);
                    }
                });
        }

        return $query
            ->orderBy('id')
            ->get()
                ->map(fn ($item) => [
                    'value' => $item->id,
                    'label' => "$item->fio #$item->account_number"
                ]);
    }

    static public function getContactInfo(int $id): Collection
    {
        $client = Client::query()
            ->where('id', $id)
            ->first();

        return collect([
            'address' => $client->address,
            'phone' => $client->phone
        ]);
    }
}
