@extends('layouts.app')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 md:px-6">
        <h1 class="text-3xl md:text-4xl font-bold text-center mb-2">Contact Us</h1>
        <p class="text-center text-gray-600 mb-10">
            Got a question? Send us a message and we'll respond soon.
        </p>

        <div class="grid md:grid-cols-2 gap-10">
            <div class="bg-white shadow-md rounded-xl p-6 md:p-8">
                <h2 class="text-xl font-semibold mb-4">Inquiry</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Request free quote or share your requirements.
                </p>

                {{-- LARAVEL FORM START --}}
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    @if(session('success'))
                        <div class="bg-green-50 text-green-700 text-sm px-4 py-2 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Full Name <span class="text-red-500">(Required)</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-500 @enderror">
                        @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Email <span class="text-red-500">(Required)</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm @error('email') border-red-500 @enderror">
                        @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Contact
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Company
                        </label>
                        <input type="text" name="company" value="{{ old('company') }}"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            Message <span class="text-red-500">(Required)</span>
                        </label>
                        <textarea name="message" rows="4"
                                  class="w-full border rounded-lg px-3 py-2 text-sm @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-2.5 rounded-full">
                        Submit
                    </button>
                </form>
                {{-- LARAVEL FORM END --}}
            </div>

            <div class="space-y-6">
                <div class="bg-white shadow-md rounded-xl p-6 md:p-7">
                    <h3 class="text-lg font-semibold mb-2">Marketing Office</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">
                        C - 1107 / 1108, 11th Floor, Titanium Square, Thaltej Cross Road,<br>
                        S. G. Highway, Thaltej,<br>
                        Ahmedabad - 380054, Gujarat (INDIA).
                    </p>
                    <p class="mt-3 text-sm text-gray-700">
                        Phone: +91 79 40053301 / 02<br>
                        Board Line: +91 79 40053300
                    </p>
                </div>

                <div class="bg-white shadow-md rounded-xl p-6 md:p-7">
                    <h3 class="text-lg font-semibold mb-2">Manufacturing Unit</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Block No. 634, Laxmi Industrial Estate, Ranchhodpura Road,<br>
                        Nr. Bhadaj, Rakanpur, Tal. Kalol,<br>
                        Dist. Gandhinagar - 382721, Gujarat (INDIA).
                    </p>
                    <p class="mt-3 text-sm text-gray-700">
                        Phone: +91 9909943414<br>
                        Phone: +91 9925005713
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
