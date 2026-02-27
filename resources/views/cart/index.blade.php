@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Ваш заказ</h1>

    @if(empty($items))
        <p class="text-gray-500">Корзина пуста.</p>
        <a href="{{ route('catalog.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">Перейти в каталог</a>
        @return
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="text-left p-3">Товар</th>
                    <th class="text-left p-3">Коробок</th>
                    <th class="text-left p-3">Штук</th>
                    <th class="text-left p-3">Вес (кг)</th>
                    <th class="text-left p-3">Объём (м³)</th>
                    <th class="text-left p-3">Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr class="border-t border-gray-200">
                        <td class="p-3">
                            <a href="{{ route('product.show', $item['product']->slug) }}" class="hover:underline">{{ $item['product']->name }}</a>
                        </td>
                        <td class="p-3">
                            <form action="{{ route('cart.update') }}" method="post" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                <input type="number" name="boxes" value="{{ $item['boxes'] }}" min="1" max="9999" class="w-20 border rounded px-2 py-1" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td class="p-3">{{ $item['total_units'] }}</td>
                        <td class="p-3">{{ number_format($item['total_weight_kg'], 2) }}</td>
                        <td class="p-3">{{ number_format($item['total_volume_m3'], 6) }}</td>
                        <td class="p-3">{{ number_format($item['line_total'], 0, ',', ' ') }} ₸</td>
                        <td class="p-3">
                            <form action="{{ route('cart.remove') }}" method="post" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                <button type="submit" class="text-red-600 hover:underline text-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-8 p-6 bg-gray-100 rounded-lg max-w-md">
        <h2 class="font-semibold mb-2">Итого</h2>
        <p>Коробок: <strong>{{ $totals['total_boxes'] }}</strong></p>
        <p>Штук: <strong>{{ $totals['total_units'] }}</strong></p>
        <p>Вес: <strong>{{ $totals['total_weight_kg'] }} кг</strong> ({{ $totals['total_weight_tonnes'] }} т)</p>
        <p>Кубатура: <strong>{{ $totals['total_volume_m3'] }} м³</strong></p>
        <p class="mt-2 text-lg">Сумма: <strong>{{ number_format($totals['subtotal'], 0, ',', ' ') }} ₸</strong></p>
    </div>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('catalog.index') }}" class="text-gray-600 hover:underline">Продолжить выбор</a>
        <a href="{{ route('checkout.index') }}" class="bg-gray-900 text-white px-6 py-2 rounded-lg hover:bg-gray-800">Оформить заказ</a>
    </div>
@endsection
