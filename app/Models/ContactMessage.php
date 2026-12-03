<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    const SUBJECTS = ['General Inquiry', 'Booking Question', 'Group / Private Tour', 'Customization Request', 'Payment Issue', 'Other'];

    protected $guarded = ['id'];

    protected $casts = ['read_at' => 'datetime'];
}
