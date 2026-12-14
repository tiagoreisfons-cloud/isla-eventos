@extends('layouts.app')

@section('titulo', 'Novo evento')

@section('conteudo')
    <h1>Novo evento</h1>

    <form method="POST" action="{{ route('eventos.store') }}" class="formulario" novalidate>
        @csrf

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo">

        <label for="tipo_id">Tipo</label>
        <select id="tipo_id" name="tipo_id">
            <option value="">Escolhe um tipo</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
            @endforeach
        </select>

        <label for="data">Data</label>
        <input type="date" id="data" name="data">

        <label for="local">Local</label>
        <input type="text" id="local" name="local">

        <label for="vagas">Vagas</label>
        <input type="number" id="vagas" name="vagas">

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="4"></textarea>

        <p><button type="submit" class="botao">Criar evento</button></p>
    </form>
@endsection