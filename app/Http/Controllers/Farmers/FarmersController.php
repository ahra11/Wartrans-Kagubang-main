<?php

namespace App\Http\Controllers\Farmers;

use App\Http\Controllers\Controller;
use App\Http\Responses\Farmers\DestroyResponse;
use App\Http\Responses\Farmers\IndexResponse;
use App\Models\Farmers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Laravel\Fortify\Contracts\ProfileInformationUpdatedResponse;
use Illuminate\Validation\Rules\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Farmers\RecapitolationsExport;


class FarmersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $farmers = QueryBuilder::for((new Farmers)->hasLimitInQueryParam())
                    ->allowedFilters([
                        AllowedFilter::exact('id'),
                        'name',
                        'email',
                        'farmer_group'
                    ])
                    ->where(function ($query) use ($request) {
                        if ($request->farmer_group != null) {
                            $query->where('farmer_group', $request->farmer_group);
                        }
                    })
                    ->where('status','true')
                    ->get();

        return new IndexResponse($farmers);
    }

    public function select()
    {
        $farmers = QueryBuilder::for((new Farmers)->hasLimitInQueryParam())
                    ->allowedFilters([
                        AllowedFilter::exact('id'),
                        'name',
                        'email'
                    ])->where('status','true')->get();

        return new IndexResponse($farmers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farmers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'string',
                'email',
                'max:255',
                Rule::unique(Farmers::class),
                'nullable'
            ],
            'phone_number' => ['regex:/(08)[0-9]{9}/', 'nullable'],
            'nik' => ['required', 'string', 'max:255'],
            // 'ktp' => ['required', 'string', 'max:255'],
            'kk' => ['required', 'string', 'max:255'],
            'file_ktp' => [
                    File::types(['jpeg', 'jpg', 'jpe', 'png', 'pdf'])->max('5mb'),
            ],
            'file_kk' => [
                File::types(['jpeg', 'jpg', 'jpe', 'png', 'pdf'])->max('5mb'),
            ],
            'address' => ['required', 'string', 'max:255'],
            'age_level' => ['string', 'nullable'],
            'education_level' => ['string', 'nullable'],
            'livelihood' => ['string', 'nullable'],
            'total_population' => ['string', 'nullable'],
            'gender' => ['string', 'nullable'],
            'ethnic' => ['string', 'nullable'],
            'farmer_group' => ['string', 'max:255', 'nullable'],
            // 'password' => ['required', 'confirmed']
        ]);

        $data_create = array_merge($validated, ['status' => 'true', 'password' => 'balanganitsmandiri04syarif']);

        $farmers = Farmers::create($data_create);

        if ($request->has('file_ktp')) {
            $farmers->addMediaFromRequest('file_ktp')->toMediaCollection();
        }

        if ($request->has('file_kk')) {
            $farmers->addMediaFromRequest('file_kk')->toMediaCollection();
        }

        if ($farmers->exists) {
            Session::put('status', 'Tambah data berhasil');
        } else {
            Session::put('status', 'Tambah data gagal');
        }
        
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Farmers $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Farmers $farmer)
    {
        
        // $updater->update($farmers, $request->all());

        // return app(ProfileInformationUpdatedResponse::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'string',
                'email',
                'max:255',
                'nullable'
            ],
            'phone_number' => ['regex:/(08)[0-9]{9}/', 'nullable'],
            'nik' => ['required', 'string', 'max:255'],
            // 'ktp' => ['required', 'string', 'max:255'],
            'kk' => ['required', 'string', 'max:255'],
            'file_ktp' => [
                    File::types(['jpeg', 'jpg', 'jpe', 'png', 'pdf'])->max('5mb'),
            ],
            'file_kk' => [
                File::types(['jpeg', 'jpg', 'jpe', 'png', 'pdf'])->max('5mb'),
            ],
            'address' => ['required', 'string', 'max:255'],
            'age_level' => ['string', 'nullable'],
            'education_level' => ['string', 'nullable'],
            'livelihood' => ['string', 'nullable'],
            'total_population' => ['string', 'nullable'],
            'gender' => ['string', 'nullable'],
            'ethnic' => ['string', 'nullable'],
            'farmer_group' => ['string', 'max:255', 'nullable']
        ]);

        $data_create = array_merge($validated, ['status' => 'true']);


        $farmer->update($data_create);
        // $updater->update($farmer, $validated);

        if ($request->hasFile('file_ktp') || $request->hasFile('file_kk')) {
            $farmer->clearMediaCollection();
        }

        if ($request->hasFile('file_ktp')) {
            $farmer->addMediaFromRequest('file_ktp')->toMediaCollection();
        }

        if ($request->has('file_kk')) {
            $farmer->addMediaFromRequest('file_kk')->toMediaCollection();
        }

        return redirect()->route('farmers.index')->with('status', 'Pembaharuan berhasil');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $farmers = Farmers::findOrFail($id);

        $farmers->delete();

        return new DestroyResponse();
    }

    public function show(Farmers $farmer)
    {
        return view('farmers.show', compact('farmer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function aprove(Request $request, Farmers $farmer)
    {
        Farmers::where('uuid', $request->farmer->uuid)->update(['status' => 'true']);
       
        return redirect()->route('dashboard.index');
    }

    public function recapitulationsExcel(Request $request)
    {

        $data_id_array = array();
        foreach (json_decode($request->farmers) as $farmer) {
            array_push($data_id_array, $farmer->id);
        }
        
        $farmers = Farmers::whereIn('id', $data_id_array)->get();
        
        return Excel::download(new RecapitolationsExport($farmers), 'rekapitulasi-penduduk.xlsx');
    }
}
