@extends('layouts.app')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-6">
        <a href="{{ route('products') }}" class="text-sm text-green-600 hover:underline mb-4 inline-block">
            ← Back to Products
        </a>

        <div class="bg-white shadow-sm rounded-2xl p-6 md:p-8">
            <div class="flex items-center gap-3 mb-4">
                <span class="text-4xl">{{ $product->icon ?? '🌿' }}</span>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">{{ $product->name }}</h1>
                    @if($product->category)
                        <p class="text-sm text-gray-500">{{ $product->category }}</p>
                    @endif
                </div>
            </div>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-64 object-cover rounded-xl mb-6">
            @endif

            @if($product->description)
                <p class="text-gray-700 leading-relaxed">
                    {{ $product->description }}
                </p>
            @endif
        </div>
    </div>
</section>
@endsection
