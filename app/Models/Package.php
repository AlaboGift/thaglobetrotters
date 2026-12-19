<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\General\Category;
use App\Services\PaystackCheckout;
use App\Traits\Filter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\General\Image;
use App\Models\General\Review;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Package extends Model
{
    use HasFactory, Filter;

    protected $guarded = ['id'];

    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }


    public function getImage()
    {
        return $this->images->sortByDesc('id')->sortByDesc('is_default')->first();
    }

    public function getImageUrl()
    {
        return $this->getImage() ? $this->getImage()->getURL() : url('public/admin/assets/img/elements/default.png');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function hasStarted(): bool
    {
        return $this->start_date < today()->toDateString();
    }

    public function bookable(): bool
    {
        return $this->status === Status::ACTIVE && $this->price > 0
            && ! $this->hasStarted() && PaystackCheckout::ready();
    }

    public function scopePublished($query)
    {
        return $query->where('status', Status::ACTIVE);
    }

    public function url()
    {
        return url("/package/{$this->slug}");
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('status', Review::APPROVED);
    }

    // Adds the number of approved reviews and their average, without loading them.
    public function scopeWithRating($query)
    {
        return $query->withCount('approvedReviews')->withAvg('approvedReviews', 'rating');
    }

    public function ratingCount(): int
    {
        return (int) ($this->approved_reviews_count ?? $this->approvedReviews->count());
    }

    public function ratingAverage(): float
    {
        $average = array_key_exists('approved_reviews_avg_rating', $this->attributes)
            ? $this->approved_reviews_avg_rating
            : $this->approvedReviews->avg('rating');

        return round((float) $average, 1);
    }
}
