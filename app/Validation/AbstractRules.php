<?php

namespace App\Validation;

use Illuminate\Support\Collection;

abstract class AbstractRules
{
    abstract public static function rules() : Collection;

    public static function toArray()
    {
        return static::rules()->toArray();
    }
}
