@extends('layouts.app')

@section('titulo', 'Editar evento')

@section('conteudo')
    <h1>Editar evento</h1>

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

    <form method="POST" action="{{ route('eventos.update', $evento) }}" class="formulario" novalidate>
        @csrf
        @method('PUT')

        @include('eventos.partials.campos')

        <p><button type="submit" class="botao">Guardar alterações</button></p>
    </form>
@endsection