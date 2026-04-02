<?php

namespace App\Http\Responses\GrantAids;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;

class DestroyResponse implements Responsable
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        return $request->wantsJson()
                    ? new JsonResponse(null, 200)
                    : redirect()->back()->with('status', 'Berhasil Menghapus Data.');
    }
}
