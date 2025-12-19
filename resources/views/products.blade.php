@extends('layouts.app')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Products</h1>
        <p class="text-gray-700 mb-8">
            A diverse yet harmonious product portfolio consisting of spray dried ingredients, dairy ingredients,
            natural food colours and specialty ingredients.
        </p>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->slug) }}"
                   class="bg-white shadow rounded-lg p-5 hover:shadow-md transition block">
                    <div class="text-3xl mb-3">
                        {{ $product->icon ?? '🌿' }}
                    </div>
                    <h2 class="text-lg font-semibold mb-2">
                        {{ $product->name }}
                    </h2>
                    @if($product->category)
                        <p class="text-xs text-gray-500 mb-1">
                            {{ $product->category }}
                        </p>
                    @endif
                    <p class="text-sm text-gray-600">
                        {{ $product->short_description }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
