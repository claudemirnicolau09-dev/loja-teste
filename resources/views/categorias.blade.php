@extends('layouts.app')

@section('titulo', 'Categorias')

@section('conteudo')
<h1>Categorias</h1>
<form method="POST" action="/logout" class="sair">@csrf<button type="submit">Sair</button></form>

@if ($errors->any())
    <div class="erro">{{ $errors->first() }}</div>
@endif

<table>
    <tr><th>Nome</th><th>Acoes</th></tr>
    @foreach ($categorias as $categoria)
    <tr>
        <td><input form="c{{ $categoria->id }}" name="nome" value="{{ $categoria->nome }}"></td>
        <td>
            <form id="c{{ $categoria->id }}" method="POST" action="/categorias/{{ $categoria->id }}">
                @csrf @method('PUT')
                <button type="submit">Salvar</button>
            </form>
            <form method="POST" action="/categorias/{{ $categoria->id }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="vermelho">Excluir</button>
            </form>
        </td>
    </tr>
    @endforeach
    <tr>
        <td colspan="2">
            <form method="POST" action="/categorias">
                @csrf
                <input name="nome" placeholder="Nome">
                <button type="submit">Adicionar</button>
            </form>
        </td>
    </tr>
</table>
@endsection
