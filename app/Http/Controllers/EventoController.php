<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Tipo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventoController extends Controller
{
    public function index(Request $request): View
    {
        $tipo = $request->query('tipo');

        $eventos = Evento::with('tipo')
            ->when($tipo, fn ($c) => $c->whereRelation('tipo', 'slug', $tipo))
            ->orderBy('data')
            ->get();

        $tipos = Tipo::orderBy('nome')->get();

        return view('eventos.index', [
            'eventos' => $eventos,
            'tipo' => $tipo,
            'tipos' => $tipos,
        ]);
    }

    public function show(Evento $evento): View
    {
        $evento->loadMissing('tipo');

        return view('eventos.show', [
            'evento' => $evento,
        ]);
    }

    public function porTipo(string $tipo): View
    {
        $tiposValidos = Tipo::pluck('slug')->all();

        if (! in_array($tipo, $tiposValidos, true)) {
            abort(404);
        }

        $eventos = Evento::with('tipo')
            ->whereRelation('tipo', 'slug', $tipo)
            ->orderBy('data')
            ->get();

        $tipos = Tipo::orderBy('nome')->get();

        return view('eventos.index', [
            'eventos' => $eventos,
            'tipo' => $tipo,
            'tipos' => $tipos,
        ]);
    }

    public function create(): View
    {
        return view('eventos.create', [
            'evento' => new Evento(),
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'titulo'    => ['required', 'string', 'max:150'],
            'tipo_id'   => ['required', 'exists:tipos,id'],
            'data'      => ['required', 'date', 'after_or_equal:today'],
            'local'     => ['required', 'string', 'max:100'],
            'vagas'     => ['required', 'integer', 'min:1', 'max:500'],
            'descricao' => ['nullable', 'string', 'max:2000'],
        ]);

        $evento = Evento::create($dados);

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento criado.');
    }
}