<?php

namespace App\Http\Responses\Users;

use App\Transformers\UserTransformer;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Database\Eloquent\Collection;

class IndexResponse implements Responsable
{
    protected $users = [];

    public function __construct(Collection $users)
    {
        $this->users = $users;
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
                    ? fractal($this->users, new UserTransformer())->respond()
                    : view('user.index', ['users' => $this->users]);
    }
}
