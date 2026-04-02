<?php

namespace App\Validation;

use Illuminate\Support\Collection;
use Illuminate\Validation\Rules\File;

class FarmerGrantAidRules extends AbstractRules
{
    public static function rules() : Collection
    {
        return collect([
                'farmer' => 'required|max:255',
                'grant_aid' => 'required|max:255',
                'status' => 'required',
                'date' => 'required',
            ]);
    }
}
