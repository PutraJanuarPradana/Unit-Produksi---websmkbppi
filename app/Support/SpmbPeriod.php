<?php

namespace App\Support;

use Carbon\Carbon;

class SpmbPeriod
{
    public static function isActive(): bool
    {
        $now = Carbon::now();

        $start = Carbon::create($now->year, 1, 1, 0, 0, 0);
        $end = Carbon::create($now->year, 8, 7, 23, 59, 59);

        return $now->between($start, $end);
    }
}
