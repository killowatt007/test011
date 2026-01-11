<?php
$header = 'Адрес офиса: п-кт 50 л. Победы 22, 2 эт. оф 3
Тел. +7990-02-03-809, +7 (810) 929-05-98 (беспл.)';

$client_cont_info = 'Домофон ИП Калинский';
$client_cont_info2 = 'Квитанция от '. $dates['full'] .' г.';

$vendor_cont_info  = 'Домофон ИП Калинский';
$vendor_cont_info2 = 'Квитанция от '. $dates['full'] .' г.';

$ip = 'Гетьман Игорь Александрович';
$bik = '044525555';
$rs = '40802810700000138214';
$bank = 'Московский филиал ПАО «Промсвязьбанк»';
$inn = '900105773877';
?>

<div class="receipt" data-id="{{ $item['id'] }}">
    <div class="a header t-center">
        <pre id="header" class="field" contenteditable="true">{{ $fieldsGroupData->get('header', $header) }}</pre>
    </div>
    <div class="a section client">
        <div class="a cont">
            <div class="a block block1 bold text-xl">
                <div class="a left">Назначение платежа: {{ $item['account_number'] }}</div>
            </div>
            <div class="a block block2">
                <div class="a left bold text-s">
                    <span>ИП {{ $ip }}</span> <br/>
                    БИК: <span>{{ $bik }} {{ $bank }}</span> <br/>
                    Р\с: <span>{{ $rs }}</span> <br/>
                    ИНН: <span>{{ $inn }}</span>
                </div>
            </div>
            <div class="a block block3">
                <div class="wrapper">
                    <div>Адрес: {{ $item['address'] }}</div>
                </div>
            </div>
            <div class="a block block4">
                <div class="a left">
                    <div class="bold">Итого к оплате по {{ $dates['period'] }} {{ $dates['year'] }} г. включительно </div>
                </div>
                <div class="a right">
                    <div class="bold">{{ $item['sums']['to_paid'] }} руб.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
</script>
