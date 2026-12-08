<?php

namespace App\Http\Controllers;

use App\Models\Planet;

class PlanetController extends Controller
{
    public function index()
    {
       
        $planets = Planet::with('solarSystem')->get();

        return view('planets', ['planets' => $planets]);
    }

    public function show($planet)
    {
        $planetData = Planet::with('solarSystem')
            ->where('name', $planet)
            ->firstOrFail();

        return view('planet-detail', ['planet' => $planetData]);
    }
}
 