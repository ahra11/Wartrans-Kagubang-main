<?php

namespace App\Http\Responses\FarmerGroup;

use App\Transformers\FarmerGroupTransformer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Collection;

class IndexResponse implements Responsable
{
    protected $farmergroup = [];

    public function __construct(Collection $farmergroup)
    {
        $this->farmergroup = $farmergroup;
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
                    ? fractal($this->farmergroup, new FarmerGroupTransformer())->respond()
                    : view('farmer-group.index', ['farmerGroup' => $this->farmergroup]);
    }
}
