<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::truncate();

        Product::create([
            'name' => 'Tomato Powder',
            'slug' => 'tomato-powder',
            'category' => 'Fruit & Vegetable Powders',
            'icon' => '🍅',
            'short_description' => 'Spray dried tomato powder for soups, sauces and mixes.',
            'description' => 'Premium spray dried tomato powder with rich colour and flavour suitable for soups, sauces, seasonings and ready mixes.',
        ]);

        Product::create([
            'name' => 'Cheese Powder',
            'slug' => 'cheese-powder',
            'category' => 'Cheese Powders',
            'icon' => '🧀',
            'short_description' => 'Cheese powders for snacks and seasonings.',
            'description' => 'Functional cheese powder designed for snack coatings, seasonings and culinary applications.',
        ]);

        // add more if you like
    }
}
