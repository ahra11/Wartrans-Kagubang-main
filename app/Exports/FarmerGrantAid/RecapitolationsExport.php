<?php

namespace App\Exports\FarmerGrantAid;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RecapitolationsExport implements FromView
{
    private $farmerGrantAids;

    public function __construct($farmerGrantAids)
    {
        $this->farmerGrantAids = $farmerGrantAids;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return FarmerGrantAid::all();
    }

    public function view(): View
    {
        return view('farmer-grant-aid.excel', ['farmerGrantAids' => $this->farmerGrantAids]);
    }
}
