@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Каталог</h1>

    <form method="get" action="{{ route('catalog.index') }}" class="flex flex-wrap gap-4 mb-6">
        <select name="category" class="border border-gray-300 rounded px-3 py-2">
            <option value="">Все категории</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Поиск..." class="border border-gray-300 rounded px-3 py-2 flex-1 min-w-[200px]">
        <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded">Найти</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($products as $product)
            <a href="{{ route('product.show', $product->slug) }}" class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg flex flex-col">
                @if($product->images && count($product->images))
                    <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Нет фото</div>
                @endif
                <div class="p-4 flex-1 flex flex-col">
                    <h2 class="font-semibold">{{ $product->name }}</h2>
                    @if($product->sku)
                        <p class="text-sm text-gray-500">{{ $product->sku }}</p>
                    @endif
                    <p class="mt-2 text-gray-700">{{ number_format($product->price_per_box, 0, ',', ' ') }} ₸ / коробка</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $product->units_per_box }} шт/кор</p>
                </div>
            </a>
        @empty
            <p class="col-span-full text-gray-500">Товаров не найдено.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
@endsection
