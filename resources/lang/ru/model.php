<?php

$created_at = 'Создание';
$updated_at = 'Изменение';

return [
    'Client' => [
        'account_number' => 'Счет',
        'name' => 'Имя',
        'surname' => 'Фамилия',
        'patronymic' => 'Отчество',
        'flat_number' => 'Кв',
        'balance' => 'Баланс',
        'rate_ifxd' => 'Абонплата',
        'building_id' => 'Объект',
        'rate_id' => 'Абонплата',
        'status_id' => 'Статус',
        'phone' => 'Телефон',
        'email' => 'Email',
        'connection_at' => 'Подключения',
        'disabled_at' => 'Отключения',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'District' => [
        'name' => 'Название',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Street' => [
        'district_id' => 'Раойн',
        'name' => 'Название',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Building' => [
        'number' => 'Номер',
        'district_id' => 'Район',
        'street_id' => 'Улица',
        'house_number' => 'Дом',
        'entrance' => 'Подъезд',
        'companies' => 'Организация',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Rate' => [
        'name' => 'Название',
        'value' => 'Сумма',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Accrual' => [
        'amount' => 'Сумма',
        'client_id' => 'Абонент',
        'period_from_at' => 'Период С',
        'period_to_at' => 'Период По',
        'accrual_at' => 'Начисления',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Payment' => [
        'amount' => 'Сумма',
        'client_id' => 'Абонент',
        'method_id' => 'Метод оплаты',
        'type' => 'Тип платежа',
        'payment_at' => 'Оплата',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Payment_short' => [
        'method_id' => 'Метод',
        'type' => 'Тип',
    ],
    'RequestItem' => [
        'number' => 'Номер',
        'assignee_id' => 'Исполнитель',
        'contact_source' => 'Контакт',
        'custom_address' => 'Адрес',
        'note' => 'Описание',
        'phone' => 'Телефон',
        'priority' => 'Приоритет',
        'client_id' => 'Абонент',
        'building_id' => 'Объект',
        'status_id' => 'Статус',
        'canceled_at' => 'Отменена',
        'completed_at' => 'Выполнена',
        'send_at' => 'Отправлена',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Note' => [
        'note' => 'Текст',
        'user_id' => 'Сотрудник',
        'entity' => 'Сущьность',
        'type' => 'Тип',
        'entity_id' => 'ID сущьности',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'RegistryFormat' => [
        'name' => 'Название',
        'payment_type_id' => 'Метод оплаты',
        'placeholder_data' => 'Пример данных из файла',
        'row_first_line' => 'Первая строка',
        'col_account_number' => 'Счет',
        'col_amount' => 'Сумма платежа',
        'col_date' => 'Дата платежа',
        'col_fio' => 'ФИО',
        'col_address' => 'Адрес',
        'col_purpose' => 'Назначение',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'ReceiptTemplate' => [
        'name' => 'Название',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'Promo' => [
        'name' => 'Название',
        'is_active' => 'Активный',
        'starts_at' => 'Начало',
        'expires_at' => 'Окончание',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'PromoItem' => [
        'rate_id' => 'Абонплата',
        'required_payment' => 'Сумма оплаты',
        'promo_amount' => 'Сумма акции',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'User' => [
        'name' => 'Имя',
        'login' => 'Логин',
        'role' => 'Роль',
        'password' => 'Пароль',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ],
    'PaymentMethod' => [
        'name' => 'Имя',
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ]
];
