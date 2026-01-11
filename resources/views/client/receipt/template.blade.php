<?php
$header = 'Помните, мы поддерживаем надёжность и стабильность работы оборудования в течении всего периода обслуживания.
Справки по телефону: +7 978 556 76 65 (пн-пт 9:00-18:00, сб 10:00-14:00)';
$header2 = '';

$client_left_side = 'Оплата принимается:
Сбербанк, во всех
отделениях Почты
Абонентская плата.';
$client_left_info2 = '';

$client_cont_info = 'Домофон ИП Калинский';
$client_cont_info2 = 'Квитанция от '. $dates['full'] .' г.';

$vendor_cont_info  = 'Домофон ИП Калинский';
$vendor_cont_info2 = 'Квитанция от '. $dates['full'] .' г.';
?>

<div class="receipt" data-id="{{ $item['id'] }}">
    <div class="a header t-center">
        <pre id="header" class="field" contenteditable="true">{{ $fieldsGroupData->get('header', $header) }}</pre>
        <pre id="header2" class="field" contenteditable="true">{{ $fieldsGroupData->get('header2', $header2) }}</pre>
    </div>
    <div class="a section client">
        <div class="a left-side">
            <div class="wrapper-center">
                <pre id="client_left_info" class="field" contenteditable="true">{{ $fieldsGroupData->get('client_left_info', $client_left_side) }}</pre>
                <pre id="client_left_info2" class="field" contenteditable="true">{{ $fieldsGroupData->get('client_left_info2', $client_left_info2) }}</pre>
            </div>
        </div>
        <div class="a cont">
            <div class="a block block1 bold text-xl">
                <div class="a left">Назначение платежа: обслуживание домофона</div>
                <div class="a right t-right">Лицевой счет {{ $item['account_number'] }}</div>
            </div>
            <div class="a block block2">
                <div class="a left bold text-s">
                    <span>ИП Дмитрий Калинский Юрьевич</span> <br/>
                    БИК: <span>556477463 ПАО Сбербанк</span> <br/>
                    Р\с: <span>40908899848838372565</span> <br/>
                    ИНН: <span>910388000382</span>
                </div>
                <div class="a right t-right">
                    <pre id="client_cont_info" class="field text-xxl bold" contenteditable="true">{{ $fieldsGroupData->get('client_cont_info', $client_cont_info) }}</pre>
                    <pre id="client_cont_info2" class="field" contenteditable="true">{{ $fieldsGroupData->get('client_cont_info2', $client_cont_info2) }}</pre>
                </div>
            </div>
            <div class="a block block3">
                <div class="wrapper">
                    <div>Адрес: {{ $item['address'] }}</div>
                    <div class="bold">ФИО: {{ $item['fio'] }}</div>
                </div>
            </div>
            <div class="a block block4">
                <div class="a left">
                    <div class="bold">Задолженность за обслуживание предыдущих периодов</div>
                    <div>Аванс на начало расчетного периода</div>
                    <div>Начислено за {{ $dates['period'] }} {{ $dates['year'] }} г.</div>
                    <div class="bold">Итого к оплате</div>
                </div>
                <div class="a right">
                    <div class="bold">{{ $item['sums']['debt_previous_periods'] }} руб.</div>
                    <div>{{ $item['sums']['overpayment'] }} руб.</div>
                    <div>{{ $item['sums']['accruals_last_period'] }} руб.</div>
                    <div class="bold">{{ $item['sums']['to_paid'] }} руб.</div>
                </div>
            </div>
        </div>
    </div>
    <div class="a divider"></div>
    <div class="a section vendor">
        <div class="a left-side">
            <div class="wrapper-center">
                <img class="qr" src="/public/images/qr.jpg">
            </div>
        </div>
        <div class="a cont">
            <div class="a block block1 bold text-xl">
                <div class="a left">Назначение платежа: обслуживание домофона</div>
                <div class="a right t-right">Лицевой счет {{ $item['account_number'] }}</div>
            </div>
            <div class="a block block2">
                <div class="a left bold text-s">
                    <span>ИП Дмитрий Калинский Юрьевич</span> <br/>
                    БИК: <span>556477463 ПАО Сбербанк</span> <br/>
                    Р\с: <span>40908899848838372565</span> <br/>
                    ИНН: <span>910388000382</span>
                </div>
                <div class="a right t-right">
                    <pre id="vendor_cont_info" class="field text-xxl bold" contenteditable="true">{{ $fieldsGroupData->get('vendor_cont_info', $vendor_cont_info) }}</pre>
                    <pre id="vendor_cont_info2" class="field" contenteditable="true">{{ $fieldsGroupData->get('vendor_cont_info2', $vendor_cont_info2) }}</pre>
                </div>
            </div>
            <div class="a block block3">
                <div class="wrapper">
                    <div>Адрес: {{ $item['address'] }}</div>
                    <div class="bold">ФИО: {{ $item['fio'] }}</div>
                </div>
            </div>
            <div class="a block block4">
                <div class="a left">
                    <div class="bold">Задолженность за обслуживание предыдущих периодов</div>
                    <div>Аванс на начало расчетного периода</div>
                    <div>Начислено за {{ $dates['period'] }} {{ $dates['year'] }} г.</div>
                    <div class="bold">Итого к оплате</div>
                </div>
                <div class="a right">
                    <div class="bold">{{ $item['sums']['debt_previous_periods'] }} руб.</div>
                    <div>{{ $item['sums']['overpayment'] }} руб.</div>
                    <div>{{ $item['sums']['accruals_last_period'] }} руб.</div>
                    <div class="bold">{{ $item['sums']['to_paid'] }} руб.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
</script>
