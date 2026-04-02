<?php

namespace App\Http\Controllers\Farmers;

use App\Http\Controllers\Controller;
use App\Models\Farmers;

class DonwloadFarmerKTPFileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Farmers $farmer)
    {
        $media = $farmer->getFirstMedia();
        return response()->download($media->getPath(), $media->file_name);
    }
}
