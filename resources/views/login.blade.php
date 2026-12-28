@extends('layouts.app')

@section('titulo', 'Entrar')

@section('classe', 'estreita')

@section('conteudo')
<h1>Entrar</h1>

@if ($errors->any())
    <div class="erro">{{ $errors->first() }}</div>
@endif

<form method="POST" action="/login">
    @csrf
    <label>Email</label>
    <input class="campo" type="email" name="email" value="{{ old('email') }}">
    <label>Senha</label>
    <input class="campo" type="password" name="password">
    <button type="submit" class="campo" style="margin-top:18px">Entrar</button>
</form>
@endsection
