<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Накладная {{ $order->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        .header { margin-bottom: 20px; }
        .totals { margin-top: 15px; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $settings->company_name ?? 'Компания' }}</h2>
        @if($settings->bin)<p>БИН: {{ $settings->bin }}</p>@endif
        @if($settings->address)<p>{{ $settings->address }}</p>@endif
        @if($settings->phone)<p>Тел: {{ $settings->phone }}</p>@endif
        @if($settings->email)<p>Email: {{ $settings->email }}</p>@endif
    </div>

    <h3>Накладная № {{ $order->number }} от {{ $order->created_at->format('d.m.Y H:i') }}</h3>

    <p><strong>Покупатель:</strong> {{ $order->customer_name }}</p>
    @if($order->company_name)<p><strong>Компания:</strong> {{ $order->company_name }}</p>@endif
    <p><strong>Телефон:</strong> {{ $order->phone }}</p>
    @if($order->email)<p><strong>Email:</strong> {{ $order->email }}</p>@endif
    @if($order->city)<p><strong>Город:</strong> {{ $order->city }}</p>@endif
    @if($order->address)<p><strong>Адрес:</strong> {{ $order->address }}</p>@endif
    @if($order->comment)<p><strong>Комментарий:</strong> {{ $order->comment }}</p>@endif

    <table>
        <thead>
            <tr>
                <th>№</th>
                <th>Товар</th>
                <th>Артикул</th>
                <th>Коробок</th>
                <th>Шт/кор</th>
                <th>Итого шт</th>
                <th>Вес кор (кг)</th>
                <th>Итого вес (кг)</th>
                <th>Объём кор (м³)</th>
                <th>Итого объём (м³)</th>
                <th>Цена</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product_name_snapshot }}</td>
                <td>{{ $item->sku_snapshot ?? '—' }}</td>
                <td>{{ $item->boxes }}</td>
                <td>{{ $item->units_per_box_snapshot }}</td>
                <td>{{ $item->total_units }}</td>
                <td>{{ $item->box_weight_kg_snapshot ? number_format($item->box_weight_kg_snapshot, 2) : '—' }}</td>
                <td>{{ number_format($item->total_weight_kg, 2) }}</td>
                <td>{{ $item->box_volume_m3_snapshot ? number_format($item->box_volume_m3_snapshot, 6) : '—' }}</td>
                <td>{{ number_format($item->total_volume_m3, 6) }}</td>
                <td>{{ number_format($item->price_per_box_snapshot, 0, ',', ' ') }} ₸</td>
                <td>{{ number_format($item->line_total, 0, ',', ' ') }} ₸</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p>Всего коробок: {{ $order->total_boxes }}</p>
        <p>Всего штук: {{ $order->total_units }}</p>
        <p>Общий вес: {{ number_format($order->total_weight_kg, 2) }} кг ({{ number_format($order->total_weight_tonnes, 3) }} т)</p>
        <p>Общая кубатура: {{ number_format($order->total_volume_m3, 6) }} м³</p>
        <p>Итого к оплате: {{ number_format($order->subtotal, 0, ',', ' ') }} ₸</p>
    </div>
</body>
</html>
