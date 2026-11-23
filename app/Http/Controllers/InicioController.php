<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Tipo;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        $proximos = Evento::with('tipo')
            ->where('data', '>=', now()->toDateString())
            ->orderBy('data')
            ->limit(3)
            ->get();

        $tiposContagem = Tipo::withCount('eventos')
            ->orderBy('nome')
            ->get();

        return view('inicio', [
            'proximos' => $proximos,
            'tiposContagem' => $tiposContagem,
        ]);
    }
}