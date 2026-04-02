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


class FarmersGuestController extends Controller
{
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
        // dd($validated);

        $data_create = array_merge($validated, ['status' => 'false', 'password' => 'balanganitsmandiri04syarif']);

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
}
