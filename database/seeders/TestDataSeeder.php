<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
//        foreach ([
//            ['name' => 'Московский'],
//            ['name' => 'Игнатьева']
//        ] as $data) {
//            (new District($data))->save();
//        }

//        foreach ([
//            ['district_id' => 1, 'name' => 'Княжеская'],
//            ['district_id' => 1, 'name' => 'Ильинская'],
//            ['district_id' => 2, 'name' => 'Березовая'],
//            ['district_id' => 2, 'name' => 'Пушкинская'],
//        ] as $data) {
//            (new Street($data))->save();
//        }

//        foreach ([
//            ['district_id' => 1, 'street_id' => 1, 'house_number' => '10', 'entrance' => '1А'],
//            ['district_id' => 1, 'street_id' => 2, 'house_number' => '15', 'entrance' => '76'],
//            ['district_id' => 2, 'street_id' => 3, 'house_number' => '20', 'entrance' => '7'],
//            ['district_id' => 2, 'street_id' => 4, 'house_number' => '2Б'],
//            ['district_id' => 2, 'street_id' => 3, 'house_number' => '15', 'entrance' => '87'],
//            ['district_id' => 2, 'street_id' => 3, 'house_number' => '15', 'entrance' => '6'],
//        ] as $data) {
//            (new Building($data))->save();
//        }

//        foreach ([
//            ['name' => '50', 'value' => 50],
//            ['name' => '80', 'value' => 80]
//        ] as $data) {
//            (new Rate($data))->save();
//        }

//        foreach (array_reverse([
//            ['account_number' => 403002, 'name' => 'Михаил', 'surname' => 'Мавроди', 'patronymic' => 'Юрьевич', 'flat_number' => '3', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78767776466', 'email' => 'ttr45@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 403003, 'name' => 'Анна', 'surname' => 'Садова', 'patronymic' => 'Ильинична', 'flat_number' => '4', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 2, 'balance' => 0, 'phone' => '+78887778675', 'email' => 'mulit778@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 389020, 'name' => 'Светлана', 'surname' => 'Алексеева', 'patronymic' => 'Леонидовна', 'flat_number' => '5', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'oleg445@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 389021, 'name' => 'Юлия', 'surname' => 'Юрченко', 'patronymic' => 'Юрьевна', 'flat_number' => '6', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988898776', 'email' => 'igor5556@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 403002989, 'name' => 'Татьяна', 'surname' => 'Ятченко', 'patronymic' => 'Алексеевна', 'flat_number' => '3', 'building_id' => 3, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78898897889', 'email' => 'tesdf44@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 233012, 'name' => 'Екатерина', 'surname' => 'Ефременко', 'patronymic' => 'Богдановна', 'flat_number' => '8', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78895567667', 'email' => 'colin22@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 233013, 'name' => 'Алексей', 'surname' => 'Логинов', 'patronymic' => 'Львович', 'flat_number' => '12', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+9876676565', 'email' => 'igorina@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 233014, 'name' => 'Алла', 'surname' => 'Бондаренко', 'patronymic' => 'Феодосеевна', 'flat_number' => '9', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'seritou@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 196039, 'name' => 'Светлана', 'surname' => 'Клименко', 'patronymic' => 'Валентиновна', 'flat_number' => '32', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988898', 'email' => 'gorit@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 196040, 'name' => 'Иван', 'surname' => 'Ловинов', 'patronymic' => 'Юрьев', 'flat_number' => '33', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988498', 'email' => 'inan2000@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//
//            ['account_number' => 4030011, 'name' => 'Наталья', 'surname' => 'Сазонова', 'patronymic' => 'Григорьевна', 'flat_number' => '1', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79784465784', 'email' => 'iavn@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 4030022, 'name' => 'Михаил', 'surname' => 'Мавроди', 'patronymic' => 'Юрьевич', 'flat_number' => '3', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78767776466', 'email' => 'ttr45@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 4030033, 'name' => 'Анна', 'surname' => 'Садова', 'patronymic' => 'Ильинична', 'flat_number' => '4', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 2, 'balance' => 0, 'phone' => '+78887778675', 'email' => 'mulit778@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 3890204, 'name' => 'Светлана', 'surname' => 'Алексеева', 'patronymic' => 'Леонидовна', 'flat_number' => '5', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'oleg445@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 3890215, 'name' => 'Юлия', 'surname' => 'Юрченко', 'patronymic' => 'Юрьевна', 'flat_number' => '6', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988898776', 'email' => 'igor5556@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2890386, 'name' => 'Татьяна', 'surname' => 'Ятченко', 'patronymic' => 'Алексеевна', 'flat_number' => '3', 'building_id' => 3, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78898897889', 'email' => 'tesdf44@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330127, 'name' => 'Екатерина', 'surname' => 'Ефременко', 'patronymic' => 'Богдановна', 'flat_number' => '8', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78895567667', 'email' => 'colin22@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330138, 'name' => 'Алексей', 'surname' => 'Логинов', 'patronymic' => 'Львович', 'flat_number' => '12', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+9876676565', 'email' => 'igorina@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330149, 'name' => 'Алла', 'surname' => 'Бондаренко', 'patronymic' => 'Феодосеевна', 'flat_number' => '9', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'seritou@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 1960391, 'name' => 'Светлана', 'surname' => 'Клименко', 'patronymic' => 'Валентиновна', 'flat_number' => '32', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988898', 'email' => 'gorit@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//
//            ['account_number' => 403101, 'name' => 'Юлия', 'surname' => 'Сазонова', 'patronymic' => 'Григорьевна', 'flat_number' => '1', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79784465784', 'email' => 'iavn@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 403202, 'name' => 'Михаил', 'surname' => 'Мавроди', 'patronymic' => 'Юрьевич', 'flat_number' => '3', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78767776466', 'email' => 'ttr45@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 4030034, 'name' => 'Анна', 'surname' => 'Садова', 'patronymic' => 'Ильинична', 'flat_number' => '4', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 2, 'balance' => 0, 'phone' => '+78887778675', 'email' => 'mulit778@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 3890205, 'name' => 'Светлана', 'surname' => 'Алексеева', 'patronymic' => 'Леонидовна', 'flat_number' => '5', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'oleg445@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 3890216, 'name' => 'Юлия', 'surname' => 'Юрченко', 'patronymic' => 'Юрьевна', 'flat_number' => '6', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988898776', 'email' => 'igor5556@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2890387, 'name' => 'Татьяна', 'surname' => 'Ятченко', 'patronymic' => 'Алексеевна', 'flat_number' => '3', 'building_id' => 3, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78898897889', 'email' => 'tesdf44@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330128, 'name' => 'Екатерина', 'surname' => 'Ефременко', 'patronymic' => 'Богдановна', 'flat_number' => '8', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78895567667', 'email' => 'colin22@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330139, 'name' => 'Алексей', 'surname' => 'Логинов', 'patronymic' => 'Львович', 'flat_number' => '12', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+9876676565', 'email' => 'igorina@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 2330141, 'name' => 'Алла', 'surname' => 'Бондаренко', 'patronymic' => 'Феодосеевна', 'flat_number' => '9', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'seritou@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 1960392, 'name' => 'Светлана', 'surname' => 'Клименко', 'patronymic' => 'Валентиновна', 'flat_number' => '32', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988898', 'email' => 'gorit@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//
//            ['account_number' => 406300143, 'name' => 'Светлана', 'surname' => 'Сазонова', 'patronymic' => 'Григорьевна', 'flat_number' => '1', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79784465784', 'email' => 'iavn@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 406300243, 'name' => 'Михаил', 'surname' => 'Мавроди', 'patronymic' => 'Юрьевич', 'flat_number' => '3', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78767776466', 'email' => 'ttr45@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 408300343, 'name' => 'Анна', 'surname' => 'Садова', 'patronymic' => 'Ильинична', 'flat_number' => '4', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 2, 'balance' => 0, 'phone' => '+78887778675', 'email' => 'mulit778@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 389902043, 'name' => 'Светлана', 'surname' => 'Алексеева', 'patronymic' => 'Леонидовна', 'flat_number' => '5', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'oleg445@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 388902143, 'name' => 'Юлия', 'surname' => 'Юрченко', 'patronymic' => 'Юрьевна', 'flat_number' => '6', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988898776', 'email' => 'igor5556@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 287903843, 'name' => 'Татьяна', 'surname' => 'Ятченко', 'patronymic' => 'Алексеевна', 'flat_number' => '3', 'building_id' => 3, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78898897889', 'email' => 'tesdf44@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 236301243, 'name' => 'Екатерина', 'surname' => 'Ефременко', 'patronymic' => 'Богдановна', 'flat_number' => '8', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78895567667', 'email' => 'colin22@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 235301343, 'name' => 'Алексей', 'surname' => 'Логинов', 'patronymic' => 'Львович', 'flat_number' => '12', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+9876676565', 'email' => 'igorina@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 236301443, 'name' => 'Алла', 'surname' => 'Бондаренко', 'patronymic' => 'Феодосеевна', 'flat_number' => '9', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'seritou@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 197603943, 'name' => 'Наталья', 'surname' => 'Клименко', 'patronymic' => 'Валентиновна', 'flat_number' => '32', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988898', 'email' => 'gorit@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//
//            ['account_number' => 40300143, 'name' => 'Светлана', 'surname' => 'Сазонова', 'patronymic' => 'Григорьевна', 'flat_number' => '1', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79784465784', 'email' => 'iavn@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 40300243, 'name' => 'Михаил', 'surname' => 'Мавроди', 'patronymic' => 'Юрьевич', 'flat_number' => '3', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78767776466', 'email' => 'ttr45@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 40300343, 'name' => 'Анна', 'surname' => 'Садова', 'patronymic' => 'Ильинична', 'flat_number' => '4', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 2, 'balance' => 0, 'phone' => '+78887778675', 'email' => 'mulit778@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 38902043, 'name' => 'Светлана', 'surname' => 'Алексеева', 'patronymic' => 'Леонидовна', 'flat_number' => '5', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'oleg445@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 38902143, 'name' => 'Юлия', 'surname' => 'Юрченко', 'patronymic' => 'Юрьевна', 'flat_number' => '6', 'building_id' => 2, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988898776', 'email' => 'igor5556@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 28903843, 'name' => 'Татьяна', 'surname' => 'Ятченко', 'patronymic' => 'Алексеевна', 'flat_number' => '3', 'building_id' => 3, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78898897889', 'email' => 'tesdf44@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 23301243, 'name' => 'Екатерина', 'surname' => 'Ефременко', 'patronymic' => 'Богдановна', 'flat_number' => '8', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+78895567667', 'email' => 'colin22@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 23301343, 'name' => 'Алексей', 'surname' => 'Логинов', 'patronymic' => 'Львович', 'flat_number' => '12', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+9876676565', 'email' => 'igorina@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 23301443, 'name' => 'Алла', 'surname' => 'Бондаренко', 'patronymic' => 'Феодосеевна', 'flat_number' => '9', 'building_id' => 4, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988897876', 'email' => 'seritou@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null],
//            ['account_number' => 19603943, 'name' => 'Светлана', 'surname' => 'Клименко', 'patronymic' => 'Валентиновна', 'flat_number' => '32', 'building_id' => 1, 'rate_id' => 1, 'status_id' => 1, 'balance' => 0, 'phone' => '+79988988898', 'email' => 'gorit@mail.ru', 'connection_at' => '2023-12-10', 'disabled_at' => null]
//        ]) as $data) {
//            (new Client($data))->save();
//        }

//        foreach ([
//            [ 'amount' => 33, 'client_id' => 48, 'period_from_at' => '2025-01-28', 'period_to_at' => '2025-01-31', 'accrual_at' => '2025-01-10' ],
//            [ 'amount' => 50, 'client_id' => 48, 'period_from_at' => '2025-02-01', 'period_to_at' => '2025-02-30', 'accrual_at' => '2025-02-10' ],
//            [ 'amount' => 50, 'client_id' => 48, 'period_from_at' => '2025-03-01', 'period_to_at' => '2025-03-31', 'accrual_at' => '2025-03-10' ],
//            [ 'amount' => 50, 'client_id' => 49, 'period_from_at' => '2025-01-01', 'period_to_at' => '2025-01-31', 'accrual_at' => '2025-01-10' ],
//            [ 'amount' => 50, 'client_id' => 49, 'period_from_at' => '2025-02-01', 'period_to_at' => '2025-02-30', 'accrual_at' => '2025-02-10' ],
//            [ 'amount' => 50, 'client_id' => 49, 'period_from_at' => '2025-03-01', 'period_to_at' => '2025-03-31', 'accrual_at' => '2025-03-10' ],
//            [ 'amount' => 50, 'client_id' => 50, 'period_from_at' => '2025-01-01', 'period_to_at' => '2025-01-31', 'accrual_at' => '2025-01-10' ],
//            [ 'amount' => 50, 'client_id' => 50, 'period_from_at' => '2025-02-01', 'period_to_at' => '2025-02-30', 'accrual_at' => '2025-02-10' ],
//            [ 'amount' => 50, 'client_id' => 50, 'period_from_at' => '2025-03-01', 'period_to_at' => '2025-03-31', 'accrual_at' => '2025-03-10' ]
//        ] as $data) {
//            (new Accrual($data))->save();
//        }

//        foreach ([
//            [ 'amount' => 50, 'client_id' => 48, 'method_id' => 1, 'payment_at' => '2025-01-20' ],
//            [ 'amount' => 50, 'client_id' => 48, 'method_id' => 1, 'payment_at' => '2025-02-20' ],
//            [ 'amount' => 50, 'client_id' => 48, 'method_id' => 1, 'payment_at' => '2025-03-25' ],
//            [ 'amount' => 50, 'client_id' => 48, 'method_id' => 1, 'payment_at' => '2025-03-29' ],
//            [ 'amount' => 50, 'client_id' => 49, 'method_id' => 1, 'payment_at' => '2025-01-20' ],
//            [ 'amount' => 50, 'client_id' => 49, 'method_id' => 1, 'payment_at' => '2025-02-20' ],
//            [ 'amount' => 50, 'client_id' => 49, 'method_id' => 1, 'payment_at' => '2025-03-25' ]
//        ] as $data) {
//            (new Payment($data))->save();
//        }

//        foreach ([
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Постоянно пищит кнопка выхода внутри подъезда и не происходит закрытие двери', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Включить трубку', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'не закрывается дверь , пищит постоянно', 'client_id' => 49, 'status_id' => 4],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не идет гудок в трубку', 'client_id' => 49,'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Сломан доводчик', 'client_id' => 50, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не закрывается дверь, рассыпается', 'client_id' => 50, 'status_id' => 6, 'canceled_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'После установки нового домофона, замок открывается любой таблеткой. Проверили 3мя разными, рассыпается', 'client_id' => 50, 'status_id' => 7, 'canceled_at' => '2023-12-20 10:10:10', 'send_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Постоянно пищит кнопка выхода внутри подъезда и не происходит закрытие двери', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Включить трубку', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'не закрывается дверь , пищит постоянно', 'client_id' => 49, 'status_id' => 4],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не идет гудок в трубку', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Сломан доводчик', 'client_id' => 50, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не закрывается дверь, рассыпается', 'client_id' => 50, 'status_id' => 6, 'canceled_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'После установки нового домофона, замок открывается любой таблеткой. Проверили 3мя разными, рассыпается', 'client_id' => 50, 'status_id' => 4, 'send_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Постоянно пищит кнопка выхода внутри подъезда и не происходит закрытие двери', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Включить трубку', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'не закрывается дверь , пищит постоянно', 'client_id' => 49, 'status_id' => 4],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не идет гудок в трубку', 'client_id' => 49, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Сломан доводчик', 'client_id' => 50, 'status_id' => 5, 'completed_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'Не закрывается дверь, рассыпается', 'client_id' => 50, 'status_id' => 6, 'canceled_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'После установки нового домофона, замок открывается любой таблеткой. Проверили 3мя разными, рассыпается', 'client_id' => 50, 'status_id' => 4, 'send_at' => '2023-12-20 10:10:10'],
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'client', 'phone' => '+79785568798', 'note' => 'просят заменить трубку, рассыпается', 'client_id' => 50, 'status_id' => 3],
//
//            ['priority' => 2, 'assignee_id' => 2, 'contact_source' => 'custom', 'phone' => '+79785568798', 'custom_address' => 'ул. Садовая, дом 4, кв 7', 'note' => 'подключить абонента', 'status_id' => 3]
//        ] as $data) {
//            (new RequestItem($data))->save();
//        }

//        foreach ([
//            ['name' => 'Шаблон 1'],
//            ['name' => 'Шаблон 2']
//        ] as $data) {
//            (new ReceiptTemplate($data))->save();
//        }
    }
}
