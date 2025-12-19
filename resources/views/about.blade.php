@extends('layouts.app')

@section('content')
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        {{-- Text side --}}
        <div>
            <h1 class="text-3xl md:text-4xl font-bold mb-4">About Us</h1>
            <p class="text-gray-700 mb-4">
                Rudra Grow Food Products Ltd is a leading manufacturer of Natural Food Ingredients and Additives that give
                taste, color, texture and nutrition to a wide variety of food &amp; beverage products.
            </p>
            <p class="text-gray-700 mb-4">
                Its diverse yet harmonious product portfolio consists of spray dried ingredients like Tomato Powder,
                Fruit &amp; Vegetable Powders, Cheese Powders, Non-Dairy Creamers and Fat Powders, Dairy Ingredients,
                Enzyme Modified Ingredients, Natural Food Colours and a multitude of Specialty Ingredients.
            </p>
            <p class="text-gray-700">
                The company is committed to harnessing nature's potential, using innovative technologies and strong
                quality systems to serve customers in India and across global markets.
            </p>
        </div>

        {{-- Image side --}}
        <div class="relative h-72 md:h-80 rounded-2xl overflow-hidden shadow-lg">
            <img src="{{ asset('images/test/img - 1.jpg') }}"
                 alt="Rudra Grow facility"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
                <p class="text-sm uppercase tracking-wide">Harnessing Nature's Potential</p>
                <p class="text-lg font-semibold">Natural &amp; Functional Ingredients</p>
            </div>
        </div>
    </div>
</section>
@endsection
