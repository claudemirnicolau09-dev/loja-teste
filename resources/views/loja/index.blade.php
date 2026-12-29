@extends('layouts.loja')

@section('titulo', $categoriaAtual ? $categoriaAtual->nome . ' · TEAcolhe' : 'TEAcolhe · Recursos que acolhem')

@section('conteudo')
  <section class="hero">
    <div class="wrap hero-grade">
      <div>
        <p class="eyebrow">Acolhimento no dia a dia · Aracaju</p>
        <h1>Recursos que acolhem.<br><em>No ritmo de cada criança.</em></h1>
        <p class="lead">Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.</p>
        <div class="hero-acoes">
          <a class="btn btn-principal" href="#produtos">Ver os produtos</a>
          <a class="btn btn-linha" href="#como-encomendar">Como encomendar</a>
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
          <p class="eyebrow" style="margin-bottom:0">{{ $destaque->destaque }}</p>
          <h2>{{ $destaque->nome }}</h2>
          <p>{{ $destaque->beneficio ?: $destaque->descricao }}</p>
          <p class="preco">{{ $destaque->precoFormatado() }}</p>
          <div class="destaque-acoes">
            <a class="btn btn-principal" href="{{ route('loja.produto', $destaque) }}">Ver o produto</a>
            @if ($destaque->link_checkout)
              <a class="btn btn-sol" href="{{ $destaque->link_checkout }}" target="_blank" rel="noopener">Comprar agora</a>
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
          <p class="eyebrow">Vitrine</p>
          <h2>{{ $categoriaAtual ? $categoriaAtual->nome : 'Todos os produtos' }}</h2>
          <p>{{ $categoriaAtual ? 'Itens da categoria ' . $categoriaAtual->nome . ', todos sob encomenda.' : 'Tudo sob encomenda: cada peça é feita depois do pedido.' }}</p>
        </div>
      </div>

      <nav class="chips" aria-label="Filtrar por categoria">
        <a href="{{ route('loja') }}" class="{{ $categoriaAtual ? '' : 'ativo' }}">Todos</a>
        @foreach ($categorias as $cat)
          <a href="{{ route('loja.categoria', $cat) }}" class="{{ $categoriaAtual && $categoriaAtual->id === $cat->id ? 'ativo' : '' }}">{{ $cat->nome }}</a>
        @endforeach
      </nav>

      @if ($produtos->isEmpty())
        <p class="vazio">Nenhum produto nesta categoria por enquanto.</p>
      @else
        <div class="grade">
          @foreach ($produtos as $produto)
            <a class="card" href="{{ route('loja.produto', $produto) }}">
              <div class="card-fig">
                @if ($produto->destaque)
                  <span class="card-selo">{{ $produto->destaque }}</span>
                @endif
                <img src="{{ $produto->imagemUrl() }}" alt="{{ $produto->nome }}" loading="lazy">
              </div>
              <div class="card-corpo">
                @if ($produto->categoria)
                  <span class="card-cat">{{ $produto->categoria->nome }}</span>
                @endif
                <h3 class="card-nome">{{ $produto->nome }}</h3>
                @if ($produto->beneficio)
                  <p class="card-benef">{{ $produto->beneficio }}</p>
                @endif
                <div class="card-pe">
                  <span class="preco">{{ $produto->precoFormatado() }}</span>
                  <span class="card-ver">Ver produto →</span>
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
          <p class="eyebrow">Como encomendar</p>
          <h2>Do pedido à entrega, em três passos.</h2>
        </div>
      </div>
      <div class="como">
        <div class="como-item">
          <span class="como-num">1</span>
          <b>Escolha o item</b>
          <span>Veja o produto, leia a descrição e confira o preço.</span>
        </div>
        <div class="como-item">
          <span class="como-num">2</span>
          <b>Pague pelo link</b>
          <span>O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.</span>
        </div>
        <div class="como-item">
          <span class="como-num">3</span>
          <b>Combine a entrega</b>
          <span>Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.</span>
        </div>
      </div>
    </div>
  </section>
@endsection
