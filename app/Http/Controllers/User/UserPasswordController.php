<?php

namespace App\Http\Controllers\User;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserPasswordController extends Controller
{
    use PasswordValidationRules;

    /**
     * Update the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     */
    public function update(Request $request, User $user)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort('403');
        };

        Validator::make($request->all(), [
                'password' => $this->passwordRules(),
            ])->validateWithBag('updatePassword');

        $user->forceFill([
                'password' => Hash::make($request->password),
            ])->save();

        return redirect()->back()->with('status', 'Data Berhasil Diperbarui.');
    }
}
