@extends('layouts.loja')

@section('titulo', $categoriaAtual ? $categoriaAtual->nome . ' · TEAcolhe' : 'TEAcolhe · Recursos que acolhem')
@section('descricao', 'Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Tudo sob encomenda, com pagamento pelo link do item.')

@section('conteudo')
<section class="hero">
  <div class="wrap hero-grade">
    <div>
      <p class="eyebrow" data-i18n="Acolhimento no dia a dia · Aracaju">Acolhimento no dia a dia · Aracaju</p>
      <h1><span data-i18n="Recursos que acolhem.">Recursos que acolhem.</span><br><em data-i18n="No ritmo de cada criança.">No ritmo de cada criança.</em></h1>
      <p class="lead" data-i18n="Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.">Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.</p>
      <div class="hero-acoes">
        <a class="btn btn-principal" href="#produtos" data-i18n="Ver os produtos">Ver os produtos</a>
        <a class="btn btn-linha" href="#como-encomendar" data-i18n="Como encomendar">Como encomendar</a>
      </div>
    </div>
    <figure class="hero-marca" style="margin:0">
      <img src="{{ asset('img/logo.png') }}" alt="Marca da TEAcolhe: um laço azul e amarelo que forma um coração infinito, com o nome TEAcolhe embaixo." width="1024" height="1024">
    </figure>
  </div>
</section>

@if ($destaque)
<section class="wrap" aria-label="Destaque">
  <div class="destaque">
    <figure class="destaque-fig" style="margin:0">
      <img src="{{ $destaque->imagemUrl() }}" alt="{{ $destaque->nome }}" loading="lazy">
    </figure>
    <div>
      <p class="eyebrow" style="margin-bottom:0" data-i18n="{{ $destaque->destaque }}">{{ $destaque->destaque }}</p>
      <h2 data-i18n="{{ $destaque->nome }}">{{ $destaque->nome }}</h2>
      <p data-i18n="{{ $destaque->beneficio ?: $destaque->descricao }}">{{ $destaque->beneficio ?: $destaque->descricao }}</p>
      <p class="preco">{{ $destaque->precoFormatado() }}</p>
      <div class="destaque-acoes">
        <a class="btn btn-principal" href="{{ route('loja.produto', $destaque) }}" data-i18n="Ver o produto">Ver o produto</a>
        @if ($destaque->link_checkout)
          <a class="btn btn-sol" href="{{ $destaque->link_checkout }}" target="_blank" rel="noopener" data-i18n="Comprar agora">Comprar agora</a>
        @endif
      </div>
    </div>
  </div>
</section>
@endif

<section class="secao" id="produtos">
  <div class="wrap">
    <div class="secao-cab">
      <div>
        <p class="eyebrow" data-i18n="Vitrine">Vitrine</p>
        <h2 data-i18n="{{ $categoriaAtual ? $categoriaAtual->nome : 'Todos os produtos' }}">{{ $categoriaAtual ? $categoriaAtual->nome : 'Todos os produtos' }}</h2>
        <p data-i18n="{{ $categoriaAtual ? 'Itens da categoria ' . $categoriaAtual->nome . ', todos sob encomenda.' : 'Tudo sob encomenda: cada peça é feita depois do pedido.' }}">{{ $categoriaAtual ? 'Itens da categoria ' . $categoriaAtual->nome . ', todos sob encomenda.' : 'Tudo sob encomenda: cada peça é feita depois do pedido.' }}</p>
      </div>
    </div>

    <nav class="chips" aria-label="Filtrar por categoria">
      <a href="{{ route('loja') }}" class="{{ $categoriaAtual ? '' : 'ativo' }}" data-i18n="Todos">Todos</a>
      @foreach ($categorias as $cat)
        <a href="{{ route('loja.categoria', $cat) }}" class="{{ $categoriaAtual && $categoriaAtual->id === $cat->id ? 'ativo' : '' }}" data-i18n="{{ $cat->nome }}">{{ $cat->nome }}</a>
      @endforeach
    </nav>

    @if ($produtos->isEmpty())
      <p class="vazio" data-i18n="Nenhum produto nesta categoria por enquanto.">Nenhum produto nesta categoria por enquanto.</p>
    @else
      <div class="grade">
        @foreach ($produtos as $produto)
          <a class="card" href="{{ route('loja.produto', $produto) }}">
            <div class="card-fig">
              @if ($produto->destaque)
                <span class="card-selo" data-i18n="{{ $produto->destaque }}">{{ $produto->destaque }}</span>
              @endif
              <img src="{{ $produto->imagemUrl() }}" alt="{{ $produto->nome }}" loading="lazy">
            </div>
            <div class="card-corpo">
              @if ($produto->categoria)
                <span class="card-cat" data-i18n="{{ $produto->categoria->nome }}">{{ $produto->categoria->nome }}</span>
              @endif
              <h3 class="card-nome" data-i18n="{{ $produto->nome }}">{{ $produto->nome }}</h3>
              @if ($produto->beneficio)
                <p class="card-benef" data-i18n="{{ $produto->beneficio }}">{{ $produto->beneficio }}</p>
              @endif
              <div class="card-pe">
                <span class="preco">{{ $produto->precoFormatado() }}</span>
                <span class="card-ver" data-i18n="Ver produto →">Ver produto →</span>
              </div>
            </div>
          </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

<section class="secao secao-creme" id="como-encomendar">
  <div class="wrap">
    <div class="secao-cab">
      <div>
        <p class="eyebrow" data-i18n="Como encomendar">Como encomendar</p>
        <h2 data-i18n="Do pedido à entrega, em três passos.">Do pedido à entrega, em três passos.</h2>
      </div>
    </div>
    <div class="como">
      <div class="como-item">
        <span class="como-num">1</span>
        <b data-i18n="Escolha o item">Escolha o item</b>
        <span data-i18n="Veja o produto, leia a descrição e confira o preço.">Veja o produto, leia a descrição e confira o preço.</span>
      </div>
      <div class="como-item">
        <span class="como-num">2</span>
        <b data-i18n="Pague pelo link">Pague pelo link</b>
        <span data-i18n="O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.">O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.</span>
      </div>
      <div class="como-item">
        <span class="como-num">3</span>
        <b data-i18n="Combine a entrega">Combine a entrega</b>
        <span data-i18n="Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.">Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.</span>
      </div>
    </div>
  </div>
</section>
@endsection
