<?php

namespace App\Http\Controllers;

use App\Models\Farmers;
use App\Models\FarmerGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $farmerCountActive = Farmers::where('status','true')->count();
        $farmerCountNonActive = Farmers::where('status','false')->count();
        $farmerGroupCount = FarmerGroup::count();

        $farmers = Farmers::all()->where('status','false');

        return view('dashboard.index', compact('farmerCountActive', 'farmerCountNonActive', 'farmerGroupCount', 'farmers'));
    }
}
