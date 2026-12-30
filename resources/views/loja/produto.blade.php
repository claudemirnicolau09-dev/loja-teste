@extends('layouts.loja')

@section('titulo', $produto->nome . ' · TEAcolhe')
@section('descricao', $produto->beneficio ?: $produto->nome)

@section('conteudo')
<section class="produto">
  <div class="wrap">
    <a class="voltar" href="{{ $produto->categoria ? route('loja.categoria', $produto->categoria) : route('loja') }}" data-i18n="← Voltar para a vitrine">← Voltar para a vitrine</a>

    <div class="produto-grade">
      <figure class="produto-fig" style="margin:0">
        <img src="{{ $produto->imagemUrl() }}" alt="{{ $produto->nome }}">
      </figure>

      <div class="produto-info">
        @if ($produto->categoria)
          <p class="eyebrow" style="margin-bottom:0" data-i18n="{{ $produto->categoria->nome }}">{{ $produto->categoria->nome }}</p>
        @endif
        <h1 data-i18n="{{ $produto->nome }}">{{ $produto->nome }}</h1>
        <p class="preco">{{ $produto->precoFormatado() }}</p>

        @if ($produto->beneficio)
          <p class="produto-benef" data-i18n="{{ $produto->beneficio }}">{{ $produto->beneficio }}</p>
        @endif

        @if ($produto->descricao)
          <p class="produto-desc" data-i18n="{{ $produto->descricao }}">{{ $produto->descricao }}</p>
        @endif

        <div class="produto-compra">
          @if ($produto->link_checkout)
            <a class="btn btn-principal" href="{{ $produto->link_checkout }}" target="_blank" rel="noopener" data-i18n="Comprar pelo link">Comprar pelo link</a>
          @else
            <a class="btn btn-principal" href="https://instagram.com/teacolhe.ofc" target="_blank" rel="noopener" data-i18n="Encomendar no Direct">Encomendar no Direct</a>
          @endif
          <p class="produto-nota"><b data-i18n="Pagamento seguro pelo link do Jota">Pagamento seguro pelo link do Jota</b> <span data-i18n="(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.">(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.</span></p>
        </div>
      </div>
    </div>
  </div>
</section>

@if ($relacionados->isNotEmpty())
<section class="relacionados">
  <div class="wrap">
    <h2 data-i18n="Você também pode gostar">Você também pode gostar</h2>
    <div class="grade">
      @foreach ($relacionados as $item)
        <a class="card" href="{{ route('loja.produto', $item) }}">
          <div class="card-fig">
            <img src="{{ $item->imagemUrl() }}" alt="{{ $item->nome }}" loading="lazy">
          </div>
          <div class="card-corpo">
            @if ($item->categoria)
              <span class="card-cat" data-i18n="{{ $item->categoria->nome }}">{{ $item->categoria->nome }}</span>
            @endif
            <h3 class="card-nome" data-i18n="{{ $item->nome }}">{{ $item->nome }}</h3>
            @if ($item->beneficio)
              <p class="card-benef" data-i18n="{{ $item->beneficio }}">{{ $item->beneficio }}</p>
            @endif
            <div class="card-pe">
              <span class="preco">{{ $item->precoFormatado() }}</span>
              <span class="card-ver" data-i18n="Ver produto →">Ver produto →</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif
@endsection
