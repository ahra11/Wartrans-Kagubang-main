<?php

namespace App\Http\Controllers\GrantAid;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\GrantAid;
use Spatie\QueryBuilder\QueryBuilder;
use App\Validation\GrantAidRules;
use Spatie\QueryBuilder\AllowedFilter;
use App\Http\Responses\GrantAids\DestroyResponse;
use App\Http\Responses\GrantAids\IndexResponse;

class GrantAidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $grantAid = QueryBuilder::for(GrantAid::class)
        //                         ->allowedFilters(['id', 'name'])
        //                         ->orderBy('id', 'DESC')
        //                         ->get();

        $grantAid = QueryBuilder::for((new GrantAid)->hasLimitInQueryParam())
                    ->allowedFilters([
                        AllowedFilter::exact('id'),
                        'name',
                        'keterangan'
                    ])->orderBy('id', 'DESC')->get();

        return new IndexResponse($grantAid);

        // return view('grant-aid.index', compact('grantAid'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grant-aid.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $data = $request->validate(GrantAidRules::toArray());

        $grantAid = GrantAid::create($data);

        return redirect()
                ->route('grant-aids.index')
                ->with('status', 'Sukses tambah data');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GrantAid $grantAid)
    {
        return view('grant-aid.edit', compact('grantAid'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GrantAid $grantAid)
    {
        $grantAid->update($request->validate(GrantAidRules::toArray()));

        return redirect()->back()->with('status', 'Berhasil Meperbaharui Data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GrantAid $grantAid)
    {
        $grantAid->delete();

        return redirect()
                ->back()
                ->with('status', 'Berhasil Hapus Data.');
    }
}
