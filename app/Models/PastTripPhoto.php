<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastTripPhoto extends Model
{
    protected $guarded = ['id'];

    public function pastTrip()
    {
        return $this->belongsTo(PastTrip::class);
    }

    public function url(): string
    {
        return asset('public/assets/'.$this->path);
    }

    public function thumbUrl(): string
    {
        return asset('public/assets/'.$this->thumb);
    }

    public function deleteFiles(): void
    {
        foreach ([$this->path, $this->thumb] as $file) {
            $full = public_path('assets/'.$file);
            if (str_starts_with($file, 'uploads/gallery/') && is_file($full)) {
                @unlink($full);
            }
        }
    }
}
