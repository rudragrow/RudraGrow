<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rudra Grow Clone</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
<nav class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-600">
            Rudra Grow
        </a>

        {{-- Desktop links --}}
        <div class="hidden md:flex space-x-6 text-sm font-medium">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Home
            </a>
            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                About Us
            </a>
            <a href="{{ route('products') }}"
               class="{{ request()->routeIs('products') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Products
            </a>
            <a href="{{ route('applications') }}"
               class="{{ request()->routeIs('applications') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Applications
            </a>
            <a href="{{ route('quality') }}"
               class="{{ request()->routeIs('quality') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Quality
            </a>
            <a href="{{ route('innovations') }}"
               class="{{ request()->routeIs('innovations') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Innovations
            </a>
            <a href="{{ route('career') }}"
               class="{{ request()->routeIs('career') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Career
            </a>
            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Contact
            </a>
        </div>

        {{-- Mobile button --}}
        <button
            class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-green-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-green-500"
            type="button"
            onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
        >
            <span class="sr-only">Open main menu</span>
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-nav" class="md:hidden hidden border-t border-gray-100 bg-white">
        <div class="px-4 pt-3 pb-4 space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}"
               class="block py-2 {{ request()->routeIs('home') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Home
            </a>
            <a href="{{ route('about') }}"
               class="block py-2 {{ request()->routeIs('about') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                About Us
            </a>
            <a href="{{ route('products') }}"
               class="block py-2 {{ request()->routeIs('products') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Products
            </a>
            <a href="{{ route('applications') }}"
               class="block py-2 {{ request()->routeIs('applications') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Applications
            </a>
            <a href="{{ route('quality') }}"
               class="block py-2 {{ request()->routeIs('quality') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Quality
            </a>
            <a href="{{ route('innovations') }}"
               class="block py-2 {{ request()->routeIs('innovations') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Innovations
            </a>
            <a href="{{ route('career') }}"
               class="block py-2 {{ request()->routeIs('career') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Career
            </a>
            <a href="{{ route('contact') }}"
               class="block py-2 {{ request()->routeIs('contact') ? 'text-green-600 font-semibold' : 'text-gray-700 hover:text-green-600' }}">
                Contact
            </a>
        </div>
    </div>
</nav>

@yield('content')

<footer class="bg-gray-900 text-white py-10 mt-16">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h3 class="text-2xl font-bold mb-3 text-green-400">
            Harnessing Nature's Potential
        </h3>
        <p class="text-sm text-gray-300 mb-4">
            Premier manufacturer of Natural &amp; Functional Food Ingredients and Additives for food &amp; beverage applications.
        </p>
        <p class="text-xs text-gray-500">&copy; 2025 Rudra Grow Clone. Built with Laravel.</p>
    </div>
</footer>
</body>
</html>
