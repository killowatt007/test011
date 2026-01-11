<?php

namespace Database\Seeders;

use BS\DL\Modules\Bank\LoadingRegistry\App\Models\RegistryFormat;
use BS\DL\Modules\Payment\App\Models\PaymentMethod;
use BS\DL\Modules\Settings\Staff\App\Models\User;
use BS\DL\Modules\Settings\System\App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        (new Setting([
            'rate_invoice_type' => 'month',
            'sum_invoice_type' => 'all',
            'request_expired_days_low' => 7,
            'request_expired_days_medium' => 4,
            'request_expired_days_high' => 2,
            'time_zone' => 'Europe/Moscow'
        ]))->save();

        foreach ([
            ['name' => 'ПСБ'],
            ['name' => 'Офис', 'undeletable' => 1]
        ] as $data) {
            (new PaymentMethod($data))->save();
        }

        foreach ([
            ['name' => 'ПСБ', 'payment_type_id' => 1, 'placeholder_data' => null, 'row_first_line' => 1, 'col_account_number' => 1, 'col_amount' => 7, 'col_date' => 4, 'col_fio' => 3, 'col_address' => 2, 'col_purpose' => null, 'created_at' => '2025-05-15 17:15:42', 'updated_at' => null]
        ] as $data) {
            (new RegistryFormat($data))->save();
        }

        User::factory()->create([
            'name' => 'Денис',
            'login' => 'denis',
            'role' => 'operator',
            'email' => 'denis@mail.ru',
            'password' => bcrypt('mhg33nNGF978'),
        ]);

        User::factory()->create([
            'name' => 'Яна',
            'login' => 'lana',
            'role' => 'operator',
            'email' => 'lana@mail.ru',
            'password' => bcrypt('lana43212341'),
        ]);

        User::factory()->create([
            'name' => 'Игорь',
            'login' => 'igor',
            'role' => 'operator',
            'email' => 'igor@mail.ru',
            'password' => bcrypt('vfwUFb8xFpnK'),
        ]);

        $this->call(TestDataSeeder::class);
    }
}
