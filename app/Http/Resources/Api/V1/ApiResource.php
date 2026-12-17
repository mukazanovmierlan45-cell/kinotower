<?php

namespace App\Http\Resources\Api\V1;

use DateTimeInterface;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

abstract class ApiResource extends JsonResource
{
    public static $wrap = null;

    /** ISO-8601 с миллисекундами в UTC: 2032-01-31T21:59:35.000Z */
    protected static function iso(?DateTimeInterface $date): ?string
    {
        return $date ? Carbon::instance($date)->utc()->format('Y-m-d\TH:i:s.v\Z') : null;
    }
}
