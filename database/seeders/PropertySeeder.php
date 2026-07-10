<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        Property::query()->delete();

        Property::create([
            'title' => 'Modern Apartment in Istanbul',
            'description' => 'A beautiful modern apartment located near public transportation, schools and shopping centers.',
            'price' => 3500000,
            'property_type' => 'apartment',
            'listing_type' => 'sale',
            'city' => 'Istanbul',
            'district' => 'Esenyurt',
            'address' => 'Esenyurt, Istanbul',
            'area' => 120,
            'rooms' => 3,
            'bathrooms' => 2,
            'status' => 'available',
        ]);

        Property::create([
            'title' => 'Luxury Villa with Garden',
            'description' => 'A spacious villa with a private garden, parking area and modern interior design.',
            'price' => 8500000,
            'property_type' => 'villa',
            'listing_type' => 'sale',
            'city' => 'Istanbul',
            'district' => 'Beylikduzu',
            'address' => 'Beylikduzu, Istanbul',
            'area' => 280,
            'rooms' => 5,
            'bathrooms' => 3,
            'status' => 'available',
        ]);

        Property::create([
            'title' => 'Cozy Apartment for Rent',
            'description' => 'A clean and comfortable apartment suitable for students or small families.',
            'price' => 18000,
            'property_type' => 'apartment',
            'listing_type' => 'rent',
            'city' => 'Istanbul',
            'district' => 'Avcilar',
            'address' => 'Avcilar, Istanbul',
            'area' => 90,
            'rooms' => 2,
            'bathrooms' => 1,
            'status' => 'available',
        ]);

        Property::create([
            'title' => 'Commercial Shop in City Center',
            'description' => 'A well-located commercial shop suitable for business and investment.',
            'price' => 32000,
            'property_type' => 'shop',
            'listing_type' => 'rent',
            'city' => 'Istanbul',
            'district' => 'Fatih',
            'address' => 'Fatih, Istanbul',
            'area' => 70,
            'rooms' => 1,
            'bathrooms' => 1,
            'status' => 'available',
        ]);

        Property::create([
            'title' => 'Land for Sale',
            'description' => 'A valuable land opportunity suitable for construction or investment.',
            'price' => 2500000,
            'property_type' => 'land',
            'listing_type' => 'sale',
            'city' => 'Ankara',
            'district' => 'Cankaya',
            'address' => 'Cankaya, Ankara',
            'area' => 500,
            'rooms' => 0,
            'bathrooms' => 0,
            'status' => 'available',
        ]);

        Property::create([
            'title' => 'Family Apartment Near Metrobus',
            'description' => 'A family-friendly apartment close to Metrobus, markets, schools and hospitals.',
            'price' => 2700000,
            'property_type' => 'apartment',
            'listing_type' => 'sale',
            'city' => 'Istanbul',
            'district' => 'Kucukcekmece',
            'address' => 'Kucukcekmece, Istanbul',
            'area' => 110,
            'rooms' => 3,
            'bathrooms' => 1,
            'status' => 'available',
        ]);
    }
}