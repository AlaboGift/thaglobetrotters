<?php

namespace App\Models;

use App\Traits\Filter;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use Filter;

    const PENDING = 'PENDING'; // payment started, not finished
    const PAID = 'PAID';
    const FAILED = 'FAILED';
    const REVIEW = 'REVIEW';   // money received, but not the amount we asked for

    const STATUSES = [self::PAID, self::PENDING, self::FAILED, self::REVIEW];

    protected $guarded = ['id'];

    protected $casts = ['paid_at' => 'datetime', 'start_date' => 'date', 'end_date' => 'date'];

    // Paystack counts in the smallest unit (kobo or cents).
    public function amountInSubunits(): int
    {
        return (int) round($this->amount * 100);
    }
}
