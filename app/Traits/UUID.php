<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait UUID
{
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if ($model->uuid === null) {
                $model->uuid = Str::uuid()->toString();
            }
        });
    }
}
