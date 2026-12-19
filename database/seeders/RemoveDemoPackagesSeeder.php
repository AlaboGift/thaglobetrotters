<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class RemoveDemoPackagesSeeder extends Seeder
{
    public function run(): void
    {
        $slugs = array_map(fn ($trip) => DemoPackagesSeeder::slug($trip[0]), DemoPackagesSeeder::TRIPS);

        // Trips that have bookings are kept.
        foreach (Package::whereIn('slug', $slugs)->doesntHave('bookings')->get() as $package) {
            $package->images()->delete();
            $package->itineraries()->delete();
            $package->reviews()->delete();
            $package->delete();
        }
    }
}
