<?php

namespace App\Http\Controllers\Farmers;

use App\Http\Controllers\Controller;
use App\Models\Farmers;

class DonwloadFarmerKKFileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Farmers $farmer)
    {
        $media = $farmer->getMedia(); // ambil data media berdasarkan data farmer
        /**
         * lalu ambil part dan file_name nya.
         */
        return response()->download($media[1]->getPath(), $media[1]->file_name);
    }
}
