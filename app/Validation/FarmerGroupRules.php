<?php

namespace App\Validation;

use Illuminate\Support\Collection;
use Illuminate\Validation\Rules\File;

class FarmerGroupRules extends AbstractRules
{
    public static function rules() : Collection
    {
        return collect([
                'name' => 'required|max:255'
            ]);
    }
}
