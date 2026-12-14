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

        @include('eventos.partials.campos')

        <p><button type="submit" class="botao">Criar evento</button></p>
    </form>
@endsection