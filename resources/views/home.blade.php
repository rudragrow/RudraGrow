@extends('layouts.app')

@section('content')
{{-- Hero with background image --}}
<section class="relative h-[450px] md:h-[520px] overflow-hidden">
    <img src="{{ asset('images/test/img - 10.jpg') }}"
         alt="Hero"
         class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 h-full flex items-center justify-center text-center text-white px-6">
        <div class="max-w-4xl">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 leading-tight">
                Manufacturer of Natural &amp; Functional Food Ingredients and Additives
            </h1>
            <p class="text-lg md:text-2xl mb-6">
                Rudra Grow Food Products Ltd is a leading manufacturer of Natural Food Ingredients and Additives that give taste, color, texture and nutrition to a wide variety of food &amp; beverage products.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('products') }}" class="bg-orange-500 hover:bg-orange-600 px-8 py-3 rounded-full font-semibold">
                    Explore Products
                </a>
                <a href="{{ route('applications') }}" class="border border-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-black transition">
                    View Applications
                </a>
            </div>
        </div>
    </div>
</section>

<section id="products" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">Product Portfolio</h2>
            <p class="text-gray-600">
                Our diverse yet harmonious product portfolio consists of Spray Dried Ingredients like Tomato Powder, Fruit &amp; Vegetable Powders, Cheese Powders, Non-Dairy Creamers and Fat Powders, Dairy Ingredients, Enzyme Modified Ingredients, Natural Food Colours and a multitude of Specialty Ingredients.
            </p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center mb-4 text-2xl">
                        {{ $product['icon'] }}
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">{{ $product['name'] }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ $product['desc'] }}</p>
                    <a href="{{ route('products') }}" class="text-green-600 text-sm font-semibold hover:underline">Learn more →</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="applications" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
    <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">
        Applications
    </h2>
    <p class="text-xl md:text-2xl font-semibold text-center mb-10">
        A healthy and convenient substitute for actual<br class="hidden md:block">
        fruits and vegetables in different applications
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @php
            $apps = [
                ['img' => 'images/test/img - 1.jpg', 'label' => "Baby\nFoods"],
                ['img' => 'images/test/img - 2.jpg', 'label' => "Beverage\nPremixes"],
                ['img' => 'images/test/img - 3.jpg', 'label' => "Desserts"],
                ['img' => 'images/test/img - 4.jpg', 'label' => "Instant\nFood Products"],
            ];
        @endphp

        @foreach($apps as $app)
            <div class="flex flex-col bg-white shadow-md overflow-hidden h-[360px]">
                <img src="{{ asset($app['img']) }}"
                    alt="Application"
                    class="w-full h-[240px] object-cover">
                <div class="flex-1 bg-orange-500 flex items-center justify-center">
                    <p class="whitespace-pre-line text-center text-lg font-bold text-white leading-tight">
                        {{ $app['label'] }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>
</section>

@endsection