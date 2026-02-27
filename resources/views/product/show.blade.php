@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav class="text-sm text-gray-500 mb-4">
        <a href="{{ route('catalog.index') }}" class="hover:text-gray-700">Каталог</a>
        <span class="mx-1">/</span>
        <span>{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            @if($product->images && count($product->images))
                <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full rounded-lg border border-gray-200">
            @else
                <div class="w-full aspect-square bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">Нет фото</div>
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
            @if($product->sku)
                <p class="text-gray-500 mb-4">Артикул: {{ $product->sku }}</p>
            @endif
            @if($product->description)
                <div class="prose mb-6">{!! nl2br(e($product->description)) !!}</div>
            @endif

            <ul class="space-y-2 mb-6">
                <li><strong>Цена за коробку:</strong> {{ number_format($product->price_per_box, 0, ',', ' ') }} ₸</li>
                <li><strong>Штук в коробке:</strong> {{ $product->units_per_box }}</li>
                @if($product->box_weight_kg)
                    <li><strong>Вес коробки:</strong> {{ $product->box_weight_kg }} кг</li>
                @endif
                @if($product->box_length_cm && $product->box_width_cm && $product->box_height_cm)
                    <li><strong>Габариты коробки:</strong> {{ $product->box_length_cm }} × {{ $product->box_width_cm }} × {{ $product->box_height_cm }} см</li>
                    <li><strong>Объём коробки:</strong> {{ number_format($product->box_volume_m3, 6) }} м³</li>
                @endif
            </ul>

            <form action="{{ route('cart.add') }}" method="post" class="flex flex-wrap items-end gap-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div>
                    <label for="boxes" class="block text-sm font-medium text-gray-700 mb-1">Количество коробок</label>
                    <input type="number" name="boxes" id="boxes" value="1" min="1" max="9999" class="border border-gray-300 rounded px-3 py-2 w-24">
                </div>
                <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-lg hover:bg-gray-800">Добавить в заказ</button>
            </form>
        </div>
    </div>
@endsection
