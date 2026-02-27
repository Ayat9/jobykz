<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Новый заказ</title>
</head>
<body>
    <h1>Новый заказ #{{ $order->number }}</h1>
    <p><strong>Клиент:</strong> {{ $order->customer_name }}</p>
    @if($order->company_name)<p><strong>Компания:</strong> {{ $order->company_name }}</p>@endif
    <p><strong>Телефон:</strong> {{ $order->phone }}</p>
    @if($order->email)<p><strong>Email:</strong> {{ $order->email }}</p>@endif
    @if($order->city)<p><strong>Город:</strong> {{ $order->city }}</p>@endif
    @if($order->address)<p><strong>Адрес:</strong> {{ $order->address }}</p>@endif
    @if($order->comment)<p><strong>Комментарий:</strong> {{ $order->comment }}</p>@endif
    <p><strong>Коробок:</strong> {{ $order->total_boxes }}, <strong>Штук:</strong> {{ $order->total_units }}, <strong>Вес (кг):</strong> {{ $order->total_weight_kg }}, <strong>Объём (м³):</strong> {{ $order->total_volume_m3 }}</p>
    <p><strong>Сумма:</strong> {{ number_format($order->subtotal, 0, ',', ' ') }} ₸</p>
    <p>Накладная во вложении.</p>
</body>
</html>
