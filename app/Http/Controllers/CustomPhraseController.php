<?php

namespace App\Http\Controllers;

use App\Models\CustomPhrase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CustomPhraseController extends Controller
{
    /**
     * Mostra o formulário para criar uma nova frase.
     */
    public function create(): Response
    {
        // Junta os locais padrão com os locais criados pelo utilizador para o dropdown
        $defaultLocations = collect([
            ['slug' => 'escola', 'name' => 'Escola'], ['slug' => 'casa', 'name' => 'Casa'], ['slug' => 'hospital', 'name' => 'Hospital'],
            ['slug' => 'mercado', 'name' => 'Mercado'], ['slug' => 'transporte', 'name' => 'Transporte'], ['slug' => 'restaurante', 'name' => 'Restaurante'],
            ['slug' => 'lazer', 'name' => 'Lazer'],
        ]);
        
        $userLocations = Auth::user()->locations()->get()->map(fn ($loc) => ['slug' => $loc->slug, 'name' => $loc->name]);
        
        $locations = $defaultLocations->merge($userLocations);

        return Inertia::render('Custom/Create', ['locations' => $locations]);
    }

    /**
     * Guarda a nova frase na base de dados.
     */
    public function store(Request $request)
    {
        $defaultSlugs = ['escola', 'casa', 'hospital', 'mercado', 'transporte', 'restaurante', 'lazer'];
        $userSlugs = Auth::user()->locations()->pluck('slug')->toArray();
        $allSlugs = array_merge($defaultSlugs, $userSlugs);

        $validated = $request->validate([
            'text' => 'required|string|max:255',
            'image_path' => 'required|url',
            'location_slug' => ['required', 'string', Rule::in($allSlugs)],
        ]);

        $request->user()->customPhrases()->create($validated);

        return Redirect::route('locations.show', $validated['location_slug'])->with('success', 'Frase criada com sucesso!');
    }

    /**
     * Mostra o formulário para editar uma frase existente.
     */
    public function edit(CustomPhrase $phrase): Response
    {
        // Garante que o utilizador só pode editar as suas próprias frases
        if ($phrase->user_id !== Auth::id()) {
            abort(403);
        }

        $defaultLocations = collect([
            ['slug' => 'escola', 'name' => 'Escola'], ['slug' => 'casa', 'name' => 'Casa'], ['slug' => 'hospital', 'name' => 'Hospital'],
            ['slug' => 'mercado', 'name' => 'Mercado'], ['slug' => 'transporte', 'name' => 'Transporte'], ['slug' => 'restaurante', 'name' => 'Restaurante'],
            ['slug' => 'lazer', 'name' => 'Lazer'],
        ]);

        $userLocations = Auth::user()->locations()->get()->map(fn ($loc) => ['slug' => $loc->slug, 'name' => $loc->name]);
        
        $locations = $defaultLocations->merge($userLocations);

        return Inertia::render('Custom/Edit', [
            'phrase' => $phrase,
            'locations' => $locations,
        ]);
    }

    /**
     * Atualiza a frase na base de dados.
     */
    public function update(Request $request, CustomPhrase $phrase)
    {
        if ($phrase->user_id !== Auth::id()) {
            abort(403);
        }

        $defaultSlugs = ['escola', 'casa', 'hospital', 'mercado', 'transporte', 'restaurante', 'lazer'];
        $userSlugs = Auth::user()->locations()->pluck('slug')->toArray();
        $allSlugs = array_merge($defaultSlugs, $userSlugs);

        $validated = $request->validate([
            'text' => 'required|string|max:255',
            'image_path' => 'required|url',
            'location_slug' => ['required', 'string', Rule::in($allSlugs)],
        ]);

        $phrase->update($validated);

        return Redirect::route('locations.show', $validated['location_slug'])->with('success', 'Frase atualizada!');
    }

    /**
     * Apaga a frase da base de dados.
     */
    public function destroy(CustomPhrase $phrase)
    {
        if ($phrase->user_id !== Auth::id()) {
            abort(403);
        }
        
        $locationSlug = $phrase->location_slug;
        $phrase->delete();

        return Redirect::route('locations.show', $locationSlug)->with('success', 'Frase apagada!');
    }
}

