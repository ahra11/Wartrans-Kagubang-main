<?php

namespace App\Http\Controllers\FarmerGroup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FarmerGroup;
use Spatie\QueryBuilder\QueryBuilder;
use App\Validation\FarmerGroupRules;
use Spatie\QueryBuilder\AllowedFilter;
use App\Http\Responses\FarmerGroup\IndexResponse;


class FarmerGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $farmerGroup = QueryBuilder::for((new FarmerGroup())->hasLimitInQueryParam())
            ->allowedFilters([AllowedFilter::exact('id'), 'name'])
            ->orderBy('name', 'ASC')
            ->get();

        // return view('farmer-group.index', compact('farmerGroup'));
        return new IndexResponse($farmerGroup);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farmer-group.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(FarmerGroupRules::toArray());

        $farmerGroup = FarmerGroup::create($data);

        return redirect()->route('farmer-groups.index')->with('status', 'Sukses tambah data');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FarmerGroup $farmerGroup)
    {
        return view('farmer-group.edit', compact('farmerGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FarmerGroup $farmerGroup)
    {
        $farmerGroup->update($request->validate(FarmerGroupRules::toArray()));

        return redirect()->back()->with('status', 'Berhasil Memperbarui Data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FarmerGroup $farmerGroup)
    {
        $farmerGroup->delete();

        return redirect()->back()->with('status', 'Berhasil Hapus Data.');
    }
}
