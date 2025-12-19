@extends('layouts.app')

@section('content')
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-bold mb-4">Innovations</h1>
        <p class="text-gray-700 mb-4">
            Rudra Grow continually develops new grades and customised solutions in cheese powders, tomato powders,
            natural colours and functional ingredient systems to meet changing market needs.
        </p>
        <p class="text-gray-700 mb-8">
            Dedicated R&amp;D and application teams work closely with customers to create innovative ingredients
            that deliver desired taste, colour, texture and nutrition in finished products.
        </p>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-2">Cheese Powder Range</h2>
                <p class="text-sm text-gray-700">
                    New grades and flavour profiles designed for snacks, seasonings and ready-to-eat products.
                </p>
            </div>
            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-2">Natural Colour Solutions</h2>
                <p class="text-sm text-gray-700">
                    Stable natural colour systems for beverages, confectionery and dairy applications.
                </p>
            </div>
            <div class="bg-gray-50 border rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-2">Custom Functional Systems</h2>
                <p class="text-sm text-gray-700">
                    Tailor-made ingredient systems developed jointly with customers for specific applications.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
