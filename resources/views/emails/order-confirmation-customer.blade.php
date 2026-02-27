<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Подтверждение заказа</title>
</head>
<body>
    <h1>Спасибо за заказ!</h1>
    <p>Ваш заказ #{{ $order->number }} принят.</p>
    <p>Коробок: {{ $order->total_boxes }}, штук: {{ $order->total_units }}, сумма: {{ number_format($order->subtotal, 0, ',', ' ') }} ₸.</p>
    <p>Накладная во вложении. Мы свяжемся с вами в ближайшее время.</p>
</body>
</html>
