<?php

namespace App\Transformers;

use App\Models\GrantAid;
use League\Fractal\TransformerAbstract;

class GrantAidTransformer extends TransformerAbstract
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
    public function transform(GrantAid $grantAid)
    {
        return [
            'id' => $grantAid->id,
            'name' => $grantAid->name,
            'keterangan' => $grantAid->keterangan
        ];
    }
}
