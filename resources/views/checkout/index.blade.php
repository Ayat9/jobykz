@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Оформление заказа</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <form action="{{ route('checkout.store') }}" method="post" class="space-y-4">
                @csrf
                <div>
                    <label for="customer_name" class="block font-medium text-gray-700 mb-1">ФИО *</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('customer_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="company_name" class="block font-medium text-gray-700 mb-1">Компания</label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('company_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="block font-medium text-gray-700 mb-1">Телефон *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="city" class="block font-medium text-gray-700 mb-1">Город</label>
                    <input type="text" name="city" id="city" value="{{ old('city') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('city')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="address" class="block font-medium text-gray-700 mb-1">Адрес</label>
                    <textarea name="address" id="address" rows="2" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('address') }}</textarea>
                    @error('address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="comment" class="block font-medium text-gray-700 mb-1">Комментарий</label>
                    <textarea name="comment" id="comment" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('comment') }}</textarea>
                    @error('comment')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-gray-800">Подтвердить заказ</button>
            </form>
        </div>
        <div>
            <div class="p-6 bg-gray-100 rounded-lg">
                <h2 class="font-semibold mb-4">Состав заказа</h2>
                <ul class="space-y-2 mb-4">
                    @foreach($items as $item)
                        <li>{{ $item['product']->name }} — {{ $item['boxes'] }} кор. ({{ $item['total_units'] }} шт) — {{ number_format($item['line_total'], 0, ',', ' ') }} ₸</li>
                    @endforeach
                </ul>
                <p class="border-t pt-2">Коробок: <strong>{{ $totals['total_boxes'] }}</strong>, штук: <strong>{{ $totals['total_units'] }}</strong></p>
                <p>Вес: <strong>{{ $totals['total_weight_kg'] }} кг</strong>, объём: <strong>{{ $totals['total_volume_m3'] }} м³</strong></p>
                <p class="text-lg font-semibold mt-2">Итого: {{ number_format($totals['subtotal'], 0, ',', ' ') }} ₸</p>
            </div>
        </div>
    </div>
@endsection
