<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Responses\Users\DestroyResponse;
use App\Http\Responses\Users\IndexResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;
use Laravel\Fortify\Contracts\ProfileInformationUpdatedResponse;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = QueryBuilder::for((new User)->hasLimitInQueryParam())
                    ->allowedFilters([
                        AllowedFilter::exact('id'),
                        'name',
                        'email'
                    ])->get();

        return new IndexResponse($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => ['required', 'confirmed'],
            'phone_number' => ['regex:/(08)[0-9]{9}/']
        ]);

        $user = User::create($validated);

        if ($user->exists) {
            Session::put('status', 'Tambah data berhasil');
        } else {
            Session::put('status', 'Tambah data gagal');
        }
        
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user, UpdatesUserProfileInformation $updater)
    {
        dd($request->all());
        $updater->update($user, $request->all());

        return app(ProfileInformationUpdatedResponse::class);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return new DestroyResponse();
    }
}
