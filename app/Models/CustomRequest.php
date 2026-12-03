<?php

namespace App\Models;

use App\Traits\Filter;
use Illuminate\Database\Eloquent\Model;

class CustomRequest extends Model
{
    use Filter;

    protected $guarded = ['id'];

    protected $attributes = ['status' => 'NEW'];

    public function whatsappUrl(): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', $this->whatsapp);
    }
}
