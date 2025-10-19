<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Inertia\Inertia;

class LocationController extends Controller
{
    public function create()
    {
        return Inertia::render('Locations/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon_svg' => 'required|string',
            'color_classes' => 'required|string',
        ]);

        $request->user()->locations()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'icon_svg' => $validated['icon_svg'],
            'color_classes' => $validated['color_classes'],
        ]);

        return Redirect::route('dashboard')->with('success', 'Local criado com sucesso!');
    }
}
