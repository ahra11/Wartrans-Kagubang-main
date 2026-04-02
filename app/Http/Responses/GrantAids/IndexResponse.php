<?php

namespace App\Http\Responses\GrantAids;

use App\Transformers\GrantAidTransformer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Collection;

class IndexResponse implements Responsable
{
    protected $grantAids = [];

    public function __construct(Collection $grantAids)
    {
        $this->grantAids = $grantAids;
    }

    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        return $request->wantsJson()
                    ? fractal($this->grantAids, new GrantAidTransformer())->respond()
                    : view('grant-aid.index', ['grantAid' => $this->grantAids]);
    }
}
