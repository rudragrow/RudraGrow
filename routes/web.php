<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Home page with products teaser
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $products = [
        ['icon' => '🍅', 'name' => 'Tomato Powder',                'desc' => 'Spray dried tomato powder for soups, sauces and mixes.'],
        ['icon' => '🍓', 'name' => 'Fruit & Vegetable Powders',    'desc' => 'Natural fruit and vegetable powders.'],
        ['icon' => '🧀', 'name' => 'Cheese Powders',               'desc' => 'Cheese powders for snacks and seasonings.'],
        ['icon' => '🥛', 'name' => 'Dairy Ingredients',            'desc' => 'Dairy powders and blends.'],
        ['icon' => '🎨', 'name' => 'Natural Food Colours',         'desc' => 'Plant-based colours for clean label products.'],
        ['icon' => '⚙️', 'name' => 'Specialty Ingredients',        'desc' => 'Enzyme modified and functional systems.'],
    ];

    // home.blade.php should use @foreach($products as $product)
    return view('home', compact('products'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Static pages
|--------------------------------------------------------------------------
*/

Route::view('/about-us', 'about')->name('about');

Route::view('/products', 'products')->name('products');

Route::view('/applications', 'applications')->name('applications');

Route::view('/quality', 'quality')->name('quality');

Route::view('/innovations', 'innovations')->name('innovations');

Route::view('/career', 'career')->name('career');

Route::view('/past-exhibition', 'past-exhibition')->name('past.exhibition');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Contact Form Controller
Route::post('/contact', [ContactFormController::class, 'submit'])
    ->name('contact.submit');


// Product Controller
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');