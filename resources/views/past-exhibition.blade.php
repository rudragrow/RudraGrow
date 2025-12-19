@extends('layouts.app')

@section('content')
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-bold mb-4">Past Exhibition</h1>
        <p class="text-gray-700 mb-8">
            Over the years, Rudra Grow has participated in various national and international exhibitions to
            showcase its portfolio of natural food ingredients and connect with customers and partners.
        </p>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-sm font-semibold mb-1">Food Ingredients Asia</h2>
                <p class="text-xs text-gray-700 mb-2">
                    Participation at key Fi events to highlight tomato powders, natural colours and cheese powders.
                </p>
                <p class="text-[11px] text-gray-500">
                    Example entry based on recent listings.
                </p>
            </div>

            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-sm font-semibold mb-1">Snack &amp; Dairy Exhibitions</h2>
                <p class="text-xs text-gray-700 mb-2">
                    Showcasing functional cheese powders and dairy ingredients for snacks and bakery.
                </p>
                <p class="text-[11px] text-gray-500">
                    Represents multiple category-focused trade fairs.
                </p>
            </div>

            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-sm font-semibold mb-1">Other Trade Fairs</h2>
                <p class="text-xs text-gray-700 mb-2">
                    Presence at specialised food ingredient events and buyer–seller meets in India and abroad.
                </p>
                <p class="text-[11px] text-gray-500">
                    You can later replace these cards with real event details.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
