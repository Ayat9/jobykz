@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <section class="mb-12">
        <h1 class="text-3xl font-bold mb-2">Продукция компании</h1>
        <p class="text-gray-600 mb-6">Оптовые поставки. Заказ в коробках с расчётом штук, веса и кубатуры.</p>
        <a href="{{ route('catalog.index') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800">Каталог</a>
    </section>

    @if($categories->isNotEmpty())
        <section class="mb-12">
            <h2 class="text-2xl font-semibold mb-4">Категории</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="border border-gray-200 rounded-lg p-4 hover:border-gray-400 hover:shadow">
                        <span class="font-medium">{{ $cat->name }}</span>
                        <span class="text-gray-500 text-sm">({{ $cat->products_count }})</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if($featuredProducts->isNotEmpty())
        <section class="mb-12">
            <h2 class="text-2xl font-semibold mb-4">Товары</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('product.show', $product->slug) }}" class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg">
                        @if($product->images && count($product->images))
                            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Нет фото</div>
                        @endif
                        <div class="p-3">
                            <h3 class="font-medium">{{ $product->name }}</h3>
                            <p class="text-gray-600">{{ number_format($product->price_per_box, 0, ',', ' ') }} ₸ / коробка</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="{{ route('catalog.index') }}" class="text-gray-600 hover:text-gray-900">Все товары →</a>
            </div>
        </section>
    @endif

    <section class="mb-12 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-xl font-semibold mb-2">Контакты</h2>
            @if($settings->phone ?? null)
                <p>Тел: <a href="tel:{{ $settings->phone }}" class="text-blue-600 hover:underline">{{ $settings->phone }}</a></p>
            @endif
            @if($settings->whatsapp_url ?? null)
                <p><a href="{{ $settings->whatsapp_url }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">WhatsApp</a></p>
            @endif
            @if($settings->email ?? null)
                <p>Email: <a href="mailto:{{ $settings->email }}" class="text-blue-600 hover:underline">{{ $settings->email }}</a></p>
            @endif
            @if($settings->address ?? null)
                <p>Адрес: {{ $settings->address }}</p>
            @endif
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-2">Соцсети</h2>
            <div class="flex gap-4">
                @if($settings->instagram_url ?? null)
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener" class="text-gray-600 hover:text-gray-900">Instagram</a>
                @endif
                @if($settings->tiktok_url ?? null)
                    <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener" class="text-gray-600 hover:text-gray-900">TikTok</a>
                @endif
            </div>
        </div>
    </section>

    @if($settings->map_iframe ?? null)
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-2">Карта</h2>
            <div class="aspect-video max-w-3xl rounded overflow-hidden border border-gray-200">
                {!! $settings->map_iframe !!}
            </div>
        </section>
    @endif
@endsection
