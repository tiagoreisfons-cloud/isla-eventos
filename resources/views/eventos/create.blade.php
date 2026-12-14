@extends('layouts.app')

@section('titulo', 'Novo evento')

@section('conteudo')
    <h1>Novo evento</h1>

    @if ($errors->any())
        <x-alerta tipo="erro">
            Há erros no formulário:
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </x-alerta>
    @endif

    <form method="POST" action="{{ route('eventos.store') }}" class="formulario" novalidate>
        @csrf

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}">
        @error('titulo') <p class="erro">{{ $message }}</p> @enderror

        <label for="tipo_id">Tipo</label>
        <select id="tipo_id" name="tipo_id">
            <option value="">Escolhe um tipo</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}" @selected(old('tipo_id') == $tipo->id)>{{ $tipo->nome }}</option>
            @endforeach
        </select>
        @error('tipo_id') <p class="erro">{{ $message }}</p> @enderror

        <label for="data">Data</label>
        <input type="date" id="data" name="data" value="{{ old('data') }}">
        @error('data') <p class="erro">{{ $message }}</p> @enderror

        <label for="local">Local</label>
        <input type="text" id="local" name="local" value="{{ old('local') }}">
        @error('local') <p class="erro">{{ $message }}</p> @enderror

        <label for="vagas">Vagas</label>
        <input type="number" id="vagas" name="vagas" value="{{ old('vagas') }}">
        @error('vagas') <p class="erro">{{ $message }}</p> @enderror

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="4">{{ old('descricao') }}</textarea>
        @error('descricao') <p class="erro">{{ $message }}</p> @enderror

        <p><button type="submit" class="botao">Criar evento</button></p>
    </form>
@endsection