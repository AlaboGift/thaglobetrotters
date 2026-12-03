<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

final class CustomRequestStatus extends Enum
{
    const NEW = 'NEW';
    const CONTACTED = 'CONTACTED';
    const QUOTED = 'QUOTED';
    const BOOKED = 'BOOKED';
    const CLOSED = 'CLOSED';
}
