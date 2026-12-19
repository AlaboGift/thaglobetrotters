<?php

namespace Database\Seeders;

use App\Models\General\Review;
use App\Models\Package;
use Illuminate\Database\Seeder;

// Adds 5 approved, good reviews. Safe to run more than once: it never makes duplicates.
// Run: php artisan db:seed --class=ReviewsSeeder
class ReviewsSeeder extends Seeder
{
    const REVIEWS = [
        ['Adaeze Okafor', 'Lagos', 5, "Everything was so well planned. The hotels were lovely, the guide knew every corner, and we never had to worry about a thing.\nI'm already saving for the next trip!"],
        ['Tunde Adeyemi', 'Abuja', 5, 'I travelled solo and felt safe and looked after the whole time. I made great friends in the group too. Worth every naira.'],
        ['Chioma Eze', 'London', 4, 'Beautiful places and great food. One day felt a little rushed, but the team sorted every small problem quickly. Would book again.'],
        ['Ibrahim Musa', 'Kano', 5, 'Booking was easy and the team answered all my questions on WhatsApp. The trip was even better than the photos.'],
        ['Folake Bello', 'Ibadan', 5, 'We went as a family of four and the kids loved it. Thank you for taking care of every detail, from the airport pick-up to the last dinner.'],
    ];

    public function run(): void
    {
        // Spread the reviews over the newest live trips. With no live trips they become general reviews.
        $packages = Package::where('status', 'ACTIVE')->latest('id')->limit(count(self::REVIEWS))->pluck('id');

        foreach (self::REVIEWS as $i => [$name, $location, $rating, $text]) {
            $packageId = $packages->isEmpty() ? null : $packages[$i % $packages->count()];

            Review::firstOrCreate(
                ['email' => 'review'.($i + 1).'@example.com', 'package_id' => $packageId],
                [
                    'name' => $name,
                    'location' => $location,
                    'rating' => $rating,
                    'review' => $text,
                    'status' => Review::APPROVED,
                    'created_at' => now()->subDays(($i + 1) * 9),
                ],
            );
        }
    }
}
