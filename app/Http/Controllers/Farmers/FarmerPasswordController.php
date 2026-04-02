<?php

namespace App\Http\Controllers\Farmers;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\Farmers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class FarmerPasswordController extends Controller
{
    use PasswordValidationRules;

    
    public function update(Request $request, Farmers $farmer)
    {
        if (!Auth::guard('farmer')->hasRole('employee')) {
            abort('403');
        };

        Validator::make($request->all(), [
                'password' => $this->passwordRules(),
            ])->validateWithBag('updatePassword');

        $farmer->forceFill([
                'password' => Hash::make($request->password),
            ])->save();

        return redirect()->back()->with('status', 'Data Berhasil Diperbarui.');
    }
}
