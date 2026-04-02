<?php

namespace App\Date\ExplodeDateRange;

use Carbon\Carbon;

class ToExplodeDateRange extends AbstractExplodeDateRange
{
    public static function explodeDate($date)
    {
        $instance = new ToExplodeDateRange();

        $dates = explode(' to ', $date);

        return $instance->setStartDate(Carbon::parse($dates[0])->format('Y-m-d'))
                    ->setEndDAte(Carbon::parse($dates[1])->format('Y-m-d'));
    }
}
