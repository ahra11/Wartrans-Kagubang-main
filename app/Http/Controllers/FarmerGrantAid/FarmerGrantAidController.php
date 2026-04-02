<?php

namespace App\Http\Controllers\FarmerGrantAid;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FarmersGrantAid;
use Spatie\QueryBuilder\QueryBuilder;
use App\Validation\FarmerGrantAidRules;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\array_merge;
use Illuminate\Support\Facades\DB;
use App\Date\ExplodeDateRange\ToExplodeDateRange;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FarmerGrantAid\RecapitolationsExport;

class FarmerGrantAidController extends Controller
{
    public function index()
    {
        $farmerGrantAid = FarmersGrantAid::all();

        return view('farmer-grant-aid.index', compact('farmerGrantAid'));
    }

    public function rekap(Request $request)
    {
        // $farmersgrantaid = FarmersGrantAid::all();

        $farmersgrantaid = $this->searchFarmer($request);

        return view('farmer-grant-aid.rekap', compact('farmersgrantaid'));
    }

    private function searchFarmer(Request $request)
    {
        if ($request->anyFilled(['filter.name', 'filter.has_farmer_grant_aid_date_between'])) {
            $name = $request->filter['name'];
            $resolve_query = FarmersGrantAid::whereHas('farmerid', function ($far) use ($request) {
                $far->where('name', 'like', '%' . $request->filter['name']. '%');
                
                if ($request->filter['has_farmer_grant_aid_date_between'] != null) {
                    $far->whereBetween('date', ToExplodeDateRange::explodeDate($request->filter['has_farmer_grant_aid_date_between'])->getDates());
                }
            })->get();

            return $resolve_query;
        } else {
            return FarmersGrantAid::all();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FarmersGrantAid $farmerGrantAid)
    {
        return view('farmer-grant-aid.edit', compact('farmerGrantAid'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FarmersGrantAid $farmerGrantAid)
    {
        $validated = $request->validate(FarmerGrantAidRules::toArray());

        $farmerGrantAid->update($validated);

        return redirect()->route('farmer-grant-aids.index')->with('status', 'Berhasil Memperbarui Data');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farmer-grant-aid.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(FarmerGrantAidRules::toArray());

        $farmerGrantAid = FarmersGrantAid::create($data);

        return redirect()->route('farmer-grant-aids.index')->with('status', 'Sukses tambah data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FarmersGrantAid $farmerGrantAid)
    {
        $farmerGrantAid->delete();

        return redirect()->back()->with('status', 'Berhasil Hapus Data.');
    }

    public function recapitulationsExcel(Request $request)
    {
        $data_id_array = [];
        foreach (json_decode($request->farmer_grant_aid) as $farmergrantaid) {
            array_push($data_id_array, $farmergrantaid->id);
        }
        $farmerGrantAid = FarmersGrantAid::whereIn('id', $data_id_array)->get();
        return Excel::download(new RecapitolationsExport($farmerGrantAid), 'rekapitulasi-penerimaan-bantuan.xlsx');
    }
}
