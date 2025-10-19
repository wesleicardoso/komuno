<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomPhraseController;
use App\Http\Controllers\LocationController;
use App\Models\CustomPhrase;
use App\Models\Location;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Collection;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rota de Boas-vindas (Pública)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Rota Principal do Dashboard (Requer Autenticação)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de Rotas que Exigem Autenticação
Route::middleware('auth')->group(function () {
    
    // --- Rotas de Perfil do Utilizador ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Rotas para Gestão de Locais ---
    Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');

    // --- Rotas para Gestão de Frases Personalizadas ---
    Route::get('/custom/create', [CustomPhraseController::class, 'create'])->name('custom.create');
    Route::post('/custom', [CustomPhraseController::class, 'store'])->name('custom.store');
    // NOVAS ROTAS DE EDIÇÃO E EXCLUSÃO
    Route::get('/custom/{phrase}/edit', [CustomPhraseController::class, 'edit'])->name('custom.edit');
    Route::patch('/custom/{phrase}', [CustomPhraseController::class, 'update'])->name('custom.update');
    Route::delete('/custom/{phrase}', [CustomPhraseController::class, 'destroy'])->name('custom.destroy');

    // --- Rota de Exibição de Locais (Lógica Unificada) ---
    Route::get('/locations/{slug}', function (string $slug) {
        
        $defaultLocationData = [
            'escola' => [
                ['text' => 'Olá, professora', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Professora'],
                ['text' => 'Quero lanche', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Lanche'],
                ['text' => 'Preciso de ajuda', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Ajuda'],
                ['text' => 'Casa de banho', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Casa+de+Banho'],
                ['text' => 'Vamos brincar', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Brincar'],
                ['text' => 'Estou cansado', 'image' => 'https://placehold.co/400x400/E0F2F7/006064?text=Cansado'],
            ],
            'casa' => [
                ['text' => 'Olá, família', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Família'],
                ['text' => 'Quero comer', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Comer'],
                ['text' => 'Quero água', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Água'],
                ['text' => 'Ver televisão', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Televisão'],
                ['text' => 'Meu brinquedo', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Brinquedo'],
                ['text' => 'Quero dormir', 'image' => 'https://placehold.co/400x400/FCE4EC/880E4F?text=Dormir'],
            ],
            'hospital' => [
                ['text' => 'Olá, doutor', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Doutor'],
                ['text' => 'Estou dodói', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Dodói'],
                ['text' => 'Dói aqui', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Apontar'],
                ['text' => 'Quero remédio', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Remédio'],
                ['text' => 'Estou com medo', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Medo'],
                ['text' => 'Quero ir para casa', 'image' => 'https://placehold.co/400x400/FFEBEE/B71C1C?text=Casa'],
            ],
            'mercado' => [
                ['text' => 'Quero isto', 'image' => 'https://placehold.co/400x400/E0F7FA/006064?text=Apontar'],
                ['text' => 'Comprar bolachas', 'image' => 'https://placehold.co/400x400/E0F7FA/006064?text=Bolachas'],
                ['text' => 'Quero um doce', 'image' => 'https://placehold.co/400x400/E0F7FA/006064?text=Doce'],
                ['text' => 'Vamos embora', 'image' => 'https://placehold.co/400x400/E0F7FA/006064?text=Sair'],
                ['text' => 'No carrinho', 'image' => 'https://placehold.co/400x400/E0F7FA/006064?text=Carrinho'],
            ],
            'transporte' => [
                ['text' => 'Vamos de carro', 'image' => 'https://placehold.co/400x400/ECEFF1/263238?text=Carro'],
                ['text' => 'Vamos de autocarro', 'image' => 'https://placehold.co/400x400/ECEFF1/263238?text=Autocarro'],
                ['text' => 'Onde vamos?', 'image' => 'https://placehold.co/400x400/ECEFF1/263238?text=Interrogação'],
                ['text' => 'Já chegámos?', 'image' => 'https://placehold.co/400x400/ECEFF1/263238?text=Chegada'],
                ['text' => 'Quero descer', 'image' => 'https://placehold.co/400x400/ECEFF1/263238?text=Porta'],
            ],
            'restaurante' => [
                ['text' => 'Estou com fome', 'image' => 'https://placehold.co/400x400/FFF8E1/F57F17?text=Fome'],
                ['text' => 'Quero batatas', 'image' => 'https://placehold.co/400x400/FFF8E1/F57F17?text=Batatas+Fritas'],
                ['text' => 'Quero um sumo', 'image' => 'https://placehold.co/400x400/FFF8E1/F57F17?text=Sumo'],
                ['text' => 'Não quero mais', 'image' => 'https://placehold.co/400x400/FFF8E1/F57F17?text=Não'],
                ['text' => 'A conta', 'image' => 'https://placehold.co/400x400/FFF8E1/F57F17?text=Dinheiro'],
            ],
            'lazer' => [
                ['text' => 'Vamos ao parque', 'image' => 'https://placehold.co/400x400/F3E5F5/4A148C?text=Parque'],
                ['text' => 'Quero escorrega', 'image' => 'https://placehold.co/400x400/F3E5F5/4A148C?text=Escorrega'],
                ['text' => 'Vamos à praia', 'image' => 'https://placehold.co/400x400/F3E5F5/4A148C?text=Praia'],
                ['text' => 'Quero ver filme', 'image' => 'https://placehold.co/400x400/F3E5F5/4A148C?text=Filme'],
                ['text' => 'Estou feliz', 'image' => 'https://placehold.co/400x400/F3E5F5/4A148C?text=Feliz'],
            ],
        ];

        if ($slug === 'personalizado') {
            $items = CustomPhrase::where('user_id', Auth::id())->get()->map(fn ($phrase) => [
                'id' => $phrase->id,
                'is_custom' => true,
                'text' => $phrase->text,
                'image' => $phrase->image_path
            ]);
            return Inertia::render('Locations/Show', ['pageTitle' => 'Personalizadas', 'items' => $items]);
        }

        $userLocation = Auth::user()->locations()->where('slug', $slug)->first();
        if ($userLocation) {
            $items = CustomPhrase::where('user_id', Auth::id())->where('location_slug', $userLocation->slug)->get()->map(fn ($phrase) => [
                'id' => $phrase->id,
                'is_custom' => true,
                'text' => $phrase->text,
                'image' => $phrase->image_path
            ]);
            return Inertia::render('Locations/Show', ['pageTitle' => $userLocation->name, 'items' => $items]);
        }
        
        if (array_key_exists($slug, $defaultLocationData)) {
            $predefinedItems = collect($defaultLocationData[$slug])->map(fn($item) => array_merge($item, ['is_custom' => false]));
            $customItems = CustomPhrase::where('user_id', Auth::id())->where('location_slug', $slug)->get()->map(fn ($phrase) => [
                'id' => $phrase->id,
                'is_custom' => true,
                'text' => $phrase->text,
                'image' => $phrase->image_path
            ]);
            $items = $predefinedItems->merge($customItems);
            return Inertia::render('Locations/Show', ['pageTitle' => ucfirst($slug), 'items' => $items]);
        }

        abort(404);

    })->name('locations.show');
});

require __DIR__.'/auth.php';

