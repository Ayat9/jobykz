@extends('layouts.app')

@section('title', 'Заказ оформлен')

@section('content')
    <div class="max-w-xl mx-auto text-center py-12">
        <h1 class="text-3xl font-bold mb-4">Спасибо за заказ!</h1>
        @if($orderNumber ?? null)
            <p class="text-lg text-gray-600 mb-6">Ваш заказ <strong>#{{ $orderNumber }}</strong> принят. Мы свяжемся с вами в ближайшее время.</p>
        @else
            <p class="text-lg text-gray-600 mb-6">Ваш заказ принят.</p>
        @endif
        <a href="{{ route('catalog.index') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800">Вернуться в каталог</a>
    </div>
@endsection
