<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoRequest;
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

    public function store(EventoRequest $request): RedirectResponse
    {
        $evento = Evento::create($request->validated());

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento criado.');
    }

    public function edit(Evento $evento): View
    {
        return view('eventos.edit', [
            'evento' => $evento,
            'tipos' => Tipo::orderBy('nome')->get(),
        ]);
    }

    public function update(EventoRequest $request, Evento $evento): RedirectResponse
    {
        $evento->update($request->validated());

        return redirect()->route('eventos.show', $evento)
            ->with('sucesso', 'Evento actualizado.');
    }

    public function destroy(Evento $evento): RedirectResponse
    {
        $evento->delete();

        return redirect()->route('eventos.index')
            ->with('sucesso', 'Evento apagado.');
    }
}