@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
<h1>Produtos</h1>
<form method="POST" action="/logout" class="sair">@csrf<button type="submit">Sair</button></form>

@if ($errors->any())
    <div class="erro">{{ $errors->first() }}</div>
@endif

<form method="GET" action="/produtos">
    <select name="categoria">
        <option value="">Todas as categorias</option>
        @foreach (\App\Models\Categoria::all() as $categoria)
            <option value="{{ $categoria->id }}" @if (request('categoria') == $categoria->id) selected @endif>{{ $categoria->nome }}</option>
        @endforeach
    </select>
    <button type="submit">Filtrar</button>
</form>

<table>
    <tr><th>Nome</th><th>Preco</th><th>Estoque</th><th>Categoria</th><th>Acoes</th></tr>
    @foreach ($produtos as $produto)
    <tr>
        <td><input form="f{{ $produto->id }}" name="nome" value="{{ $produto->nome }}"></td>
        <td><input form="f{{ $produto->id }}" name="preco" value="{{ $produto->preco }}"></td>
        <td><input form="f{{ $produto->id }}" name="estoque" value="{{ $produto->estoque }}"></td>
        <td>
            <select form="f{{ $produto->id }}" name="categoria_id">
                <option value="">Sem categoria</option>
                @foreach (\App\Models\Categoria::all() as $categoria)
                    <option value="{{ $categoria->id }}" @if ($produto->categoria_id == $categoria->id) selected @endif>{{ $categoria->nome }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <form id="f{{ $produto->id }}" method="POST" action="/produtos/{{ $produto->id }}">
                @csrf @method('PUT')
                <button type="submit">Salvar</button>
            </form>
            <form method="POST" action="/produtos/{{ $produto->id }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="vermelho">Excluir</button>
            </form>
        </td>
    </tr>
    @endforeach
    <tr>
        <td colspan="5">
            <form method="POST" action="/produtos">
                @csrf
                <input name="nome" placeholder="Nome">
                <input name="preco" placeholder="Preco">
                <input name="estoque" placeholder="Estoque">
                <select name="categoria_id">
                    <option value="">Sem categoria</option>
                    @foreach (\App\Models\Categoria::all() as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
                    @endforeach
                </select>
                <button type="submit">Adicionar</button>
            </form>
        </td>
    </tr>
</table>
@endsection
