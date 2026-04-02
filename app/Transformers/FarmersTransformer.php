<?php

namespace App\Transformers;

use App\Models\Farmers;
use League\Fractal\TransformerAbstract;

class FarmersTransformer extends TransformerAbstract
{
    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected array $defaultIncludes = [
        //
    ];
    
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        //
    ];
    
    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(Farmers $farmers)
    {
        return [
            'id' => $farmers->id,
            'name' => $farmers->name,
            'email' => $farmers->email,
            'nik' => $farmers->nik,
            'phone_number' => $farmers->phone_number
        ];
    }
}
