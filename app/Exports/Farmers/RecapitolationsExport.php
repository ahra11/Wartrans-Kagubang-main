<?php

namespace App\Exports\Farmers;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RecapitolationsExport implements FromView
{
    private $farmers;

    public function __construct($farmers)
    {
        $this->farmers = $farmers;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Farmers::all();
    }

    public function view(): View
    {
        return view('farmers.excel', ['farmers' => $this->farmers]);
    }
}
