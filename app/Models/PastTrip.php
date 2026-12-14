<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastTrip extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['trip_date' => 'date', 'is_published' => 'boolean'];

    public function photos()
    {
        return $this->hasMany(PastTripPhoto::class)->orderBy('id');
    }

    public function cover()
    {
        return $this->belongsTo(PastTripPhoto::class, 'cover_photo_id');
    }

    public function scopePublished($query)
    {
        // Albums without photos stay off the website.
        return $query->where('is_published', true)->has('photos');
    }

    /** The chosen cover, or the first photo. */
    public function coverPhoto(): ?PastTripPhoto
    {
        return $this->cover ?? $this->photos->first();
    }

    public function dateText(): string
    {
        return $this->trip_date ? $this->trip_date->format('F Y') : '';
    }
}
