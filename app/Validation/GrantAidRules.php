<?php

namespace App\Validation;

use Illuminate\Support\Collection;
use Illuminate\Validation\Rules\File;

class GrantAidRules extends AbstractRules
{
    public static function rules() : Collection
    {
        return collect([
                'name' => 'required|max:255',
                'keterangan' => 'max:255',
            ]);
    }
}
