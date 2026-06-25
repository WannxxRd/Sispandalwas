<?php

namespace App\Http\Controllers;

use App\Models\Area;

class HomeController extends Controller
{
    public function index()
    {
        $areas = Area::where('is_active', true)->orderBy('code')->get();

        return view('home', compact('areas'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function conservationMap()
    {
        return view('conservation-map');
    }
}
