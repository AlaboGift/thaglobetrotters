<?php

namespace App\Models\General;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    const PENDING = 'PENDING';   // waiting for an admin
    const APPROVED = 'ACTIVE';   // shows on the website
    const HIDDEN = 'INACTIVE';   // kept, but not shown

    const STATUSES = [self::PENDING => 'Waiting', self::APPROVED => 'Approved', self::HIDDEN => 'Hidden'];

    protected $table = 'reviews';

    protected $guarded = ['id'];

    protected $casts = ['rating' => 'integer', 'verified' => 'boolean'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::APPROVED);
    }

    public function statusText(): string
    {
        return self::STATUSES[$this->status] ?? strtolower($this->status);
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        return strtoupper(mb_substr($words[0] ?? '?', 0, 1).(count($words) > 1 ? mb_substr(end($words), 0, 1) : ''));
    }
}
