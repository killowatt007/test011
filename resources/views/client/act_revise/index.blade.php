<?php

if (!function_exists('getAmount')) {
    function getAmount($item, $key)
    {
        $result = $item[$key] ?: '';

        if (isset($item['count'][$key]) && $item['count'][$key] > 1) {
            $result .= " ({$item['count'][$key]})";
        }

        return $result;
    }
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title></title>
    <style>
        @page {
            margin: 20;
        }
        .page-break {
            page-break-before: always;
        }

        body {
            font-family: "dejavu serif";
            font-size: 12px;
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
            width: 100%;
        }

        .pull-left {
            float: left;
        }
        .pull-right {
            float: right;
        }
        .text-bold {
            font-weight: bold;
        }


        .year {
            margin-bottom: 20px;
        }
        .year.last {
            margin-bottom: 0;
        }
        .year th {
            background: #eee;
        }
        .year table tr th,
        .year table tr td {
            border: 1px solid #000;
            padding: 0 10px;
        }
        .year table tfoot tr th {
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="text-bold">Акт сверки с {{ $from->format('d.m.Y') }} по {{ $to->format('d.m.Y') }}</div>
    <div style="height:30px;">
        <div class="pull-left text-bold">Лицевой счет {{ $client->account_number }}</div>
        <div class="pull-right text-bold">{{ $client->address }}</div>
    </div>

    <?php
    $yearCount = count($dataYears);
    $i = 0;
    foreach ($dataYears as $year => $dataYear) {
    $i++;
    $isLast = $i === $yearCount;
    ?>
    <div class="year {{ $isLast ? 'last' : '' }}">
        <div class="text-bold" style="margin-bottom:4px;">{{ $year }} г.</div>
        <table>
            <thead>
            <tr>
                <th>Мес.</th>
                <th>Начислено</th>
                <th>Акция</th>
                <th>Перер.</th>
                <th>Опл.</th>
                <th>Дата</th>
                <th>Метод оплаты</th>
                <th>Остаток</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($dataYear['items'] as $month => $item) { ?>
            <tr>
                <td>{{ $month }}</td>
                <td>{{ getAmount($item, 'accrual') }}</td>
                <td>{{ getAmount($item, 'payment_Promo') }}</td>
                <td>{{ getAmount($item, 'payment_AdjustmentRate') }}</td>
                <td>{{ getAmount($item, 'payment_Client') }}</td>
                <td>{{ $item['payment_date'] ?: '' }}</td>
                <td>{{ $item['payment_method'] ?: '' }}</td>
                <td>{{ $item['payment'] - $item['accrual'] }}</td>
            </tr>
            <?php } ?>
            </tbody>
            <tfoot>
            <tr>
                <th></th>
                <th>{{ $dataYear['total_accrual'] ?: '' }}</th>
                <th>{{ $dataYear['total_payment_Promo'] ?: '' }}</th>
                <th>{{ $dataYear['total_payment_AdjustmentRate'] ?: '' }}</th>
                <th>{{ $dataYear['total_payment_Client'] ?: '' }}</th>
                <th></th>
                <th></th>
                <th>{{ $dataYear['total_payment'] - $dataYear['total_accrual'] }}</th>
            </tr>
            </tfoot>
        </table>
    </div>
    <?php } ?>
</body>
</html>
