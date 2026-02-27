<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Каталог') — {{ $settings->company_name ?? 'Оптовый каталог' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">
    <header class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-semibold">{{ $settings->company_name ?? 'Каталог' }}</a>
            <nav class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Главная</a>
                <a href="{{ route('catalog.index') }}" class="text-gray-600 hover:text-gray-900">Каталог</a>
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900">
                    Заказ ({{ $cartBoxCount ?? 0 }})
                </a>
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="container mx-auto px-4 py-2">
            <p class="text-green-600 bg-green-50 border border-green-200 rounded px-3 py-2">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="container mx-auto px-4 py-2">
            <p class="text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2">{{ session('error') }}</p>
        </div>
    @endif

    <main class="container mx-auto px-4 py-8 flex-1">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-300 mt-auto">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-semibold text-white mb-2">{{ $settings->company_name ?? 'Компания' }}</h3>
                    @if($settings->address ?? null)
                        <p>{{ $settings->address }}</p>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-2">Контакты</h3>
                    @if($settings->phone ?? null)
                        <p><a href="tel:{{ $settings->phone }}" class="hover:text-white">{{ $settings->phone }}</a></p>
                    @endif
                    @if($settings->email ?? null)
                        <p><a href="mailto:{{ $settings->email }}" class="hover:text-white">{{ $settings->email }}</a></p>
                    @endif
                    @if($settings->whatsapp_url ?? null)
                        <p><a href="{{ $settings->whatsapp_url }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp</a></p>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-white mb-2">Соцсети</h3>
                    <div class="flex gap-3">
                        @if($settings->instagram_url ?? null)
                            <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener" class="hover:text-white" aria-label="Instagram">Instagram</a>
                        @endif
                        @if($settings->tiktok_url ?? null)
                            <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener" class="hover:text-white" aria-label="TikTok">TikTok</a>
                        @endif
                    </div>
                </div>
            </div>
            <p class="mt-6 text-sm text-gray-500">&copy; {{ date('Y') }} {{ $settings->company_name ?? 'Каталог' }}</p>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
