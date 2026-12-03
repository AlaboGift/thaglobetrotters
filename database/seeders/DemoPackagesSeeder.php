<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\General\Category;
use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * 50 sample trips with made-up prices and dates. Safe to run more than once.
 * Remove them with: php artisan db:seed --class=RemoveDemoPackagesSeeder
 */
class DemoPackagesSeeder extends Seeder
{
    // title, trip type, sub-category, picture, price, days, start, end, stops
    const TRIPS = [
        ['Lagos Island Heritage Walk', 'NIGERIAN', 'lagos-trips-tours', 'city', 60, 1, 'Freedom Park', 'Tafawa Balewa Square', 'Freedom Park;Brazilian Quarter;Jankara Market'],
        ['Lekki Nature and Art Day', 'NIGERIAN', 'lagos-trips-tours', 'beach', 75, 1, 'Lekki Phase 1', 'Victoria Island', 'Lekki Conservation Centre;Nike Art Gallery;Elegushi Beach'],
        ['Tarkwa Bay Beach Escape', 'NIGERIAN', 'lagos-trips-tours', 'beach', 90, 1, 'CMS Jetty', 'CMS Jetty', 'Boat ride;Beach games;Surf lesson'],
        ['Badagry History Tour', 'NIGERIAN', 'lagos-trips-tours', 'heritage', 85, 1, 'Ikeja', 'Badagry', 'Slave Heritage Museum;First Storey Building;Point of No Return'],
        ['Lagos Nightlife and Food Tour', 'NIGERIAN', 'lagos-trips-tours', 'city', 110, 1, 'Victoria Island', 'Lekki', 'Street food stop;Live music;Rooftop view'],
        ['Epe Mangrove Weekend', 'NIGERIAN', 'lagos-trips-tours', 'lake', 160, 2, 'Lekki', 'Epe', 'Fish market;Mangrove boat ride;Lagoon sunset'],
        ['Olumo Rock Day Trip', 'NIGERIAN', 'ogun-trips-tours', 'mountain', 70, 1, 'Lagos', 'Abeokuta', 'Olumo Rock;Adire market;Local lunch'],
        ['Abeokuta Culture Weekend', 'NIGERIAN', 'ogun-trips-tours', 'heritage', 150, 2, 'Lagos', 'Abeokuta', 'Itoku adire market;Centenary Hall;Ogun River walk'],
        ['Omo Forest Adventure', 'NIGERIAN', 'ogun-trips-tours', 'safari', 210, 2, 'Lagos', 'Omo Forest', 'Forest hike;Elephant camp;Bird watching'],
        ['Ibadan City Discovery', 'NIGERIAN', 'oyo-trips-tours', 'city', 80, 1, 'Lagos', 'Ibadan', 'Mapo Hall;Bower Tower;Amala lunch'],
        ['Old Oyo National Park Safari', 'NIGERIAN', 'oyo-trips-tours', 'safari', 280, 3, 'Ibadan', 'Old Oyo National Park', 'Game drive;Old Oyo ruins;Campfire evening'],
        ['Ado Awaye Suspended Lake Hike', 'NIGERIAN', 'oyo-trips-tours', 'mountain', 120, 1, 'Ibadan', 'Ado Awaye', 'Mountain steps;Iyake Lake;Summit view'],
        ['Ikogosi Warm Springs Retreat', 'NIGERIAN', 'ekiti-trips-tours', 'waterfall', 190, 2, 'Lagos', 'Ikogosi', 'Warm spring swim;Nature walk;Evening bonfire'],
        ['Arinta Waterfall Adventure', 'NIGERIAN', 'ekiti-trips-tours', 'waterfall', 140, 2, 'Akure', 'Ipole Iloro', 'Forest trail;Waterfall climb;Village visit'],
        ['Ekiti Hills Explorer', 'NIGERIAN', 'ekiti-trips-tours', 'mountain', 170, 2, 'Ado Ekiti', 'Efon Alaaye', 'Hill hike;Local market;Sunset point'],
        ['Osun Sacred Grove Tour', 'NIGERIAN', 'osun-trips-tours', 'heritage', 95, 1, 'Ibadan', 'Osogbo', 'Sacred Grove;Art galleries;Dye workshop'],
        ['Erin Ijesha Waterfall Trip', 'NIGERIAN', 'osun-trips-tours', 'waterfall', 110, 1, 'Ibadan', 'Erin Ijesha', 'Seven level climb;Waterfall swim;Picnic lunch'],
        ['Ile Ife Ancient City Tour', 'NIGERIAN', 'osun-trips-tours', 'heritage', 105, 1, 'Ibadan', 'Ile Ife', 'Ife Museum;Opa Oranmiyan;Palace visit'],
        ['Idanre Hills Challenge', 'NIGERIAN', 'ondo-trips-tours', 'mountain', 155, 2, 'Akure', 'Idanre', '660 step climb;Old palace;Hilltop views'],
        ['Ondo Coast Getaway', 'NIGERIAN', 'ondo-trips-tours', 'beach', 220, 3, 'Akure', 'Igbokoda', 'Boat trip;Coastal village;Beach day'],
        ['Akure Family Weekend', 'NIGERIAN', 'ondo-trips-tours', 'lake', 175, 2, 'Akure', 'Akure', 'City tour;Nature park;Family games'],
        ['Owu Falls Expedition', 'NIGERIAN', 'kwara-trips-tours', 'waterfall', 180, 2, 'Ilorin', 'Owa Kajola', 'Village walk;Owu Falls;Forest picnic'],
        ['Ilorin Craft and Culture Tour', 'NIGERIAN', 'kwara-trips-tours', 'heritage', 100, 1, 'Ilorin', 'Ilorin', 'Dada Pottery;Weaving centre;Emir palace area'],
        ['Esie Museum Discovery', 'NIGERIAN', 'kwara-trips-tours', 'heritage', 115, 1, 'Ilorin', 'Esie', 'Esie Museum;Soapstone figures;Village lunch'],
        ['Kainji Lake Safari', 'NIGERIAN', 'kwara-trips-tours', 'safari', 320, 3, 'Ilorin', 'Kainji', 'Game drive;Lake cruise;Wildlife walk'],
        ['Maasai Mara Classic Safari', 'INTERNATIONAL', 'kenya-trips', 'safari', 1450, 5, 'Nairobi', 'Maasai Mara', 'Game drives;Mara River;Maasai village'],
        ['Nairobi and Naivasha Explorer', 'INTERNATIONAL', 'kenya-trips', 'lake', 980, 4, 'Nairobi', 'Naivasha', 'Giraffe Centre;Lake Naivasha;Crescent Island'],
        ['Diani Beach Holiday', 'INTERNATIONAL', 'kenya-trips', 'beach', 1200, 5, 'Mombasa', 'Diani', 'Fort Jesus;Diani Beach;Dhow cruise'],
        ['Cape Town Highlights', 'INTERNATIONAL', 'south-africa-trips', 'mountain', 1650, 6, 'Cape Town', 'Cape Town', 'Table Mountain;Cape Point;Boulders Beach'],
        ['Kruger Safari Adventure', 'INTERNATIONAL', 'south-africa-trips', 'safari', 1800, 5, 'Johannesburg', 'Kruger Park', 'Game drives;Panorama Route;Bush dinner'],
        ['Garden Route Road Trip', 'INTERNATIONAL', 'south-africa-trips', 'beach', 1900, 7, 'Cape Town', 'Knysna', 'Hermanus;Mossel Bay;Knysna lagoon'],
        ['Accra and Cape Coast Tour', 'INTERNATIONAL', 'west-africa-packages', 'heritage', 750, 4, 'Accra', 'Cape Coast', 'Independence Square;Kakum Park;Cape Coast Castle'],
        ['Dakar and Goree Island', 'INTERNATIONAL', 'west-africa-packages', 'beach', 890, 4, 'Dakar', 'Goree Island', 'Goree Island;Pink Lake;Dakar markets'],
        ['Benin Ouidah Heritage Trip', 'INTERNATIONAL', 'west-africa-packages', 'heritage', 520, 3, 'Lagos', 'Ouidah', 'Ganvie;Ouidah Museum;Door of No Return'],
        ['Pyramids of Giza Escape', 'INTERNATIONAL', 'egypt-trips', 'desert', 1150, 4, 'Cairo', 'Giza', 'Great Pyramids;Sphinx;Khan el Khalili'],
        ['Nile Cruise Experience', 'INTERNATIONAL', 'egypt-trips', 'lake', 1700, 7, 'Luxor', 'Aswan', 'Karnak Temple;Valley of the Kings;Philae Temple'],
        ['Red Sea Relaxation', 'INTERNATIONAL', 'egypt-trips', 'beach', 1250, 5, 'Hurghada', 'Hurghada', 'Snorkelling;Desert ride;Beach day'],
        ['Zanzibar Island Holiday', 'INTERNATIONAL', 'east-africa-packages', 'beach', 1350, 5, 'Stone Town', 'Nungwi', 'Stone Town;Spice farm;Nungwi Beach'],
        ['Uganda Gorilla Trek', 'INTERNATIONAL', 'east-africa-packages', 'mountain', 2600, 5, 'Kampala', 'Bwindi', 'Forest trek;Gorilla visit;Lake Bunyonyi'],
        ['Rwanda Hills and Lakes', 'INTERNATIONAL', 'east-africa-packages', 'lake', 1550, 5, 'Kigali', 'Lake Kivu', 'Kigali tour;Volcano views;Lake Kivu'],
        ['Tunis and Carthage Tour', 'INTERNATIONAL', 'north-africa-packages', 'heritage', 990, 4, 'Tunis', 'Carthage', 'Tunis Medina;Carthage ruins;Sidi Bou Said'],
        ['Tunisia Sahara Adventure', 'INTERNATIONAL', 'north-africa-packages', 'desert', 1180, 5, 'Tunis', 'Douz', 'El Jem;Matmata;Sahara camp'],
        ['Marrakech City Break', 'INTERNATIONAL', 'morocco-trips', 'city', 880, 4, 'Marrakech', 'Marrakech', 'Jemaa el Fnaa;Majorelle Garden;Medina walk'],
        ['Sahara Desert Camp', 'INTERNATIONAL', 'morocco-trips', 'desert', 1240, 5, 'Marrakech', 'Merzouga', 'Ait Benhaddou;Camel ride;Desert camp'],
        ['Fes and Chefchaouen Tour', 'INTERNATIONAL', 'morocco-trips', 'mountain', 1120, 5, 'Fes', 'Chefchaouen', 'Fes Medina;Tannery visit;Blue city walk'],
        ['Romantic Zanzibar for Two', 'CURATED', 'east-africa-packages', 'beach', 2100, 6, 'Stone Town', 'Kendwa', 'Sunset dhow;Private dinner;Spa day'],
        ['Family Cape Town Adventure', 'CURATED', 'south-africa-trips', 'mountain', 2300, 7, 'Cape Town', 'Cape Town', 'Aquarium;Table Mountain;Penguin beach'],
        ['Luxury Morocco Journey', 'CURATED', 'morocco-trips', 'desert', 2900, 8, 'Casablanca', 'Marrakech', 'Hassan II Mosque;Riad stay;Desert camp'],
        ['Lagos Executive Weekend', 'CURATED', 'lagos-trips-tours', 'city', 650, 2, 'Victoria Island', 'Ikoyi', 'Private gallery tour;Boat cruise;Fine dining'],
        ['Friends in Kenya Safari', 'CURATED', 'kenya-trips', 'safari', 1950, 6, 'Nairobi', 'Amboseli', 'Game drives;Campfire night;Mountain views'],
    ];

    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('These are sample trips that people could pay for. Not loading them on a live site.');
        }

        DB::transaction(function () {
            foreach (self::TRIPS as $i => [$title, $type, $subSlug, $picture, $price, $days, $start, $end, $stops]) {
                $slug = self::slug($title);
                if (Package::where('slug', $slug)->exists()) {
                    continue;
                }

                $sub = Category::where('slug', $subSlug)->whereNotNull('parent_id')->firstOrFail();
                $stops = explode(';', $stops);
                $startDate = today()->addDays(30 + $i * 7);
                $length = $days.' '.Str::plural('day', $days);

                $package = Package::create([
                    'name' => $title,
                    'slug' => $slug,
                    'description' => "<p>Spend {$length} travelling from {$start} to {$end}. Highlights include ".collect($stops)->join(', ', ' and ').'.</p>',
                    'price' => $price,
                    'category_id' => $sub->parent_id,
                    'sub_category_id' => $sub->id,
                    'category_type' => $type,
                    'start_date' => $startDate,
                    'end_date' => $startDate->copy()->addDays($days - 1),
                    'included' => '<ul><li>Tour guide</li><li>Transport during the tour</li><li>Entry fees for listed stops</li>'.($days > 1 ? '<li>Shared room for '.($days - 1).' '.Str::plural('night', $days - 1).'</li>' : '').'</ul>',
                    'excluded' => '<ul><li>Flights and visas</li><li>Travel insurance</li><li>Personal spending</li></ul>',
                    'in_between' => implode(', ', $stops),
                    'start' => $start,
                    'end' => $end,
                    'status' => Status::ACTIVE,
                ]);

                foreach ($stops as $n => $stop) {
                    $day = min($days, intdiv($n * $days, count($stops)) + 1);
                    $package->itineraries()->create(['title' => $stop, 'description' => "Day {$day} of the trip"]);
                }

                $file = "img/trips/{$picture}.svg";
                $package->images()->create(['name' => $title, 'path' => $file, 'url' => $file]);
            }
        });
    }

    public static function slug(string $title): string
    {
        return 'demo-'.Str::slug($title);
    }
}
