<?php

namespace App\Http\Responses\Farmers;

use App\Transformers\FarmersTransformer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Collection;

class IndexResponse implements Responsable
{
    protected $farmers = [];

    public function __construct(Collection $farmers)
    {
        $this->farmers = $farmers;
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
                    ? fractal($this->farmers, new FarmersTransformer())->respond()
                    : view('farmers.index', ['farmers' => $this->farmers]);
    }
}
