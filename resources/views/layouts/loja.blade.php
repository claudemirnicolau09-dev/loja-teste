<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo', 'TEAcolhe · Recursos que acolhem')</title>
  <meta name="description" content="@yield('descricao', 'Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Tudo sob encomenda, com pagamento pelo link do item.')">
  <style>
    :root {
      --azul: #4A8FD4;
      --azul-forte: #1F4E79;
      --azul-suave: #E4EFFA;
      --sol: #F5C242;
      --tinta: #16324F;
      --tinta-2: #4E6478;
      --fundo: #FDFEFF;
      --creme: #EEF5FC;
      --fio: rgba(22, 50, 79, .14);
      --raio: 18px;
      --raio-grande: 28px;
      --largura: 1200px;
      --gutter: clamp(20px, 5vw, 40px);
      --nav-h: 68px;
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; }
    body {
      margin: 0;
      background: var(--fundo);
      color: var(--tinta);
      font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      font-size: 17px;
      line-height: 1.55;
    }
    img { max-width: 100%; display: block; }
    a { color: inherit; }
    h1, h2, h3 { line-height: 1.12; letter-spacing: -.02em; margin: 0; }
    p { margin: 0; }
    .wrap { width: 100%; max-width: var(--largura); margin: 0 auto; padding: 0 var(--gutter); }

    .aviso {
      background: var(--azul-forte);
      color: #fff;
      text-align: center;
      font-size: 13.5px;
      padding: 9px 16px;
      letter-spacing: .01em;
    }
    .aviso b { color: var(--sol); }

    .nav {
      position: sticky;
      top: 0;
      z-index: 20;
      background: rgba(253, 254, 255, .92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--fio);
    }
    .nav-in {
      min-height: var(--nav-h);
      display: flex;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
      padding-top: 8px;
      padding-bottom: 8px;
    }
    .marca {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      font-weight: 800;
      font-size: 21px;
      letter-spacing: -.02em;
      color: var(--tinta);
    }
    .marca img { width: 40px; height: 40px; border-radius: 10px; object-fit: contain; }
    .nav-cats {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      margin-left: auto;
    }
    .nav-cats a {
      text-decoration: none;
      font-size: 14.5px;
      font-weight: 600;
      color: var(--tinta-2);
      padding: 8px 14px;
      border-radius: 999px;
      transition: background .2s, color .2s;
    }
    .nav-cats a:hover { background: var(--azul-suave); color: var(--azul-forte); }
    .nav-cats a.ativo { background: var(--tinta); color: #fff; }

    .eyebrow {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--azul-forte);
      margin-bottom: 14px;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      font-weight: 700;
      font-size: 16px;
      padding: 14px 24px;
      border-radius: 999px;
      border: 1.5px solid transparent;
      transition: transform .15s, background .2s, box-shadow .2s;
      cursor: pointer;
    }
    .btn:active { transform: scale(.98); }
    .btn-principal { background: var(--tinta); color: #fff; box-shadow: 0 10px 24px -12px rgba(22, 50, 79, .7); }
    .btn-principal:hover { background: var(--azul-forte); }
    .btn-linha { border-color: var(--fio); color: var(--tinta); background: #fff; }
    .btn-linha:hover { border-color: var(--azul); color: var(--azul-forte); }
    .btn-sol { background: var(--sol); color: var(--tinta); }
    .btn-sol:hover { background: #f0b52a; }

    .hero { padding: clamp(40px, 7vw, 88px) 0 clamp(36px, 5vw, 64px); }
    .hero-grade {
      display: grid;
      grid-template-columns: 1.15fr .85fr;
      gap: clamp(28px, 5vw, 64px);
      align-items: center;
    }
    .hero h1 { font-size: clamp(36px, 5.4vw, 64px); font-weight: 800; }
    .hero h1 em { font-style: normal; color: var(--azul); }
    .hero .lead { font-size: clamp(17px, 1.6vw, 20px); color: var(--tinta-2); margin-top: 20px; max-width: 46ch; }
    .hero-acoes { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 28px; }
    .hero-marca {
      background: var(--azul-suave);
      border-radius: var(--raio-grande);
      padding: clamp(20px, 4vw, 44px);
      display: flex;
      align-items: center;
      justify-content: center;
      aspect-ratio: 1 / 1;
    }
    .hero-marca img { width: 100%; height: 100%; object-fit: contain; }

    .secao { padding: clamp(40px, 6vw, 80px) 0; }
    .secao-creme { background: var(--creme); }
    .secao-cab { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 28px; }
    .secao-cab h2 { font-size: clamp(26px, 3.4vw, 40px); font-weight: 800; }
    .secao-cab p { color: var(--tinta-2); margin-top: 8px; max-width: 56ch; }

    .chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
    .chips a {
      text-decoration: none;
      font-size: 14.5px;
      font-weight: 600;
      padding: 9px 16px;
      border-radius: 999px;
      border: 1px solid var(--fio);
      background: #fff;
      color: var(--tinta-2);
    }
    .chips a:hover { border-color: var(--azul); color: var(--azul-forte); }
    .chips a.ativo { background: var(--azul-suave); border-color: var(--azul); color: var(--azul-forte); }

    .grade {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 22px;
    }
    .card {
      display: flex;
      flex-direction: column;
      background: #fff;
      border: 1px solid var(--fio);
      border-radius: var(--raio);
      overflow: hidden;
      text-decoration: none;
      transition: transform .2s, box-shadow .2s, border-color .2s;
    }
    .card:hover { transform: translateY(-4px); box-shadow: 0 22px 40px -26px rgba(22, 50, 79, .45); border-color: rgba(74, 143, 212, .5); }
    .card-fig {
      position: relative;
      aspect-ratio: 1 / 1;
      background: var(--creme);
      padding: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-fig img { width: 100%; height: 100%; object-fit: contain; }
    .card-selo {
      position: absolute;
      top: 12px;
      left: 12px;
      background: var(--sol);
      color: var(--tinta);
      font-size: 12px;
      font-weight: 800;
      padding: 5px 10px;
      border-radius: 999px;
    }
    .card-corpo { display: flex; flex-direction: column; gap: 6px; padding: 18px 18px 20px; flex: 1; }
    .card-cat { font-size: 12px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--azul-forte); }
    .card-nome { font-size: 19px; font-weight: 800; }
    .card-benef { font-size: 14.5px; color: var(--tinta-2); flex: 1; }
    .card-pe { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 10px; }
    .preco { font-size: 22px; font-weight: 800; letter-spacing: -.02em; }
    .card-ver { font-size: 14px; font-weight: 700; color: var(--azul-forte); }

    .destaque {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: clamp(20px, 4vw, 48px);
      align-items: center;
      background: var(--azul-suave);
      border-radius: var(--raio-grande);
      padding: clamp(20px, 4vw, 44px);
      margin-bottom: 36px;
    }
    .destaque-fig { aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center; }
    .destaque-fig img { width: 100%; height: 100%; object-fit: contain; }
    .destaque h2 { font-size: clamp(28px, 3.6vw, 44px); font-weight: 800; margin: 10px 0 12px; }
    .destaque p { color: var(--tinta-2); max-width: 46ch; }
    .destaque .preco { font-size: 30px; margin: 18px 0 20px; }
    .destaque-acoes { display: flex; gap: 12px; flex-wrap: wrap; }

    .produto { padding: clamp(28px, 5vw, 56px) 0; }
    .voltar { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: 14.5px; font-weight: 600; color: var(--tinta-2); margin-bottom: 22px; }
    .voltar:hover { color: var(--azul-forte); }
    .produto-grade { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(24px, 5vw, 64px); align-items: start; }
    .produto-fig {
      background: var(--creme);
      border-radius: var(--raio-grande);
      padding: clamp(20px, 4vw, 48px);
      aspect-ratio: 1 / 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .produto-fig img { width: 100%; height: 100%; object-fit: contain; }
    .produto-info h1 { font-size: clamp(30px, 4vw, 46px); font-weight: 800; margin: 8px 0 14px; }
    .produto-info .preco { font-size: 34px; }
    .produto-benef {
      margin-top: 18px;
      padding: 14px 18px;
      background: var(--azul-suave);
      border-left: 4px solid var(--azul);
      border-radius: 0 12px 12px 0;
      font-weight: 600;
    }
    .produto-desc { margin-top: 18px; color: var(--tinta-2); white-space: pre-line; }
    .produto-compra { margin-top: 28px; display: flex; flex-direction: column; gap: 12px; align-items: flex-start; }
    .produto-compra .btn { width: 100%; max-width: 360px; padding: 17px 28px; font-size: 17px; }
    .produto-nota { font-size: 14px; color: var(--tinta-2); }
    .produto-nota b { color: var(--tinta); }

    .relacionados { padding: clamp(36px, 5vw, 64px) 0; }
    .relacionados h2 { font-size: clamp(24px, 3vw, 34px); font-weight: 800; margin-bottom: 22px; }

    .como { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .como-item { background: #fff; border: 1px solid var(--fio); border-radius: var(--raio); padding: 24px; }
    .como-num { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: var(--sol); color: var(--tinta); font-weight: 800; margin-bottom: 12px; }
    .como-item b { display: block; font-size: 18px; margin-bottom: 6px; }
    .como-item span { color: var(--tinta-2); font-size: 15px; }

    .vazio { text-align: center; padding: 48px 20px; color: var(--tinta-2); }

    footer { background: var(--tinta); color: #dbe7f3; padding: 44px 0 36px; margin-top: 20px; }
    .footer-grade { display: flex; justify-content: space-between; gap: 24px; flex-wrap: wrap; align-items: flex-start; }
    .footer-marca { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 20px; color: #fff; }
    .footer-marca img { width: 36px; height: 36px; border-radius: 9px; object-fit: contain; background: #fff; }
    footer p { font-size: 14.5px; max-width: 44ch; margin-top: 10px; color: #b9cde0; }
    footer a { color: #fff; font-weight: 600; text-decoration: none; }
    footer a:hover { text-decoration: underline; }
    .footer-links { display: flex; flex-direction: column; gap: 8px; font-size: 14.5px; }

    @media (max-width: 860px) {
      .hero-grade, .destaque, .produto-grade { grid-template-columns: 1fr; }
      .hero-marca { max-width: 320px; margin: 0 auto; }
      .como { grid-template-columns: 1fr; }
      .nav-cats { margin-left: 0; width: 100%; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px; }
      .nav-cats a { white-space: nowrap; }
    }
  </style>
</head>
<body>
  @php
    $navCategorias = \App\Models\Categoria::orderBy('nome')->get();
  @endphp

  <p class="aviso">Tudo <b>sob encomenda</b> · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE</p>

  <header class="nav">
    <div class="wrap nav-in">
      <a class="marca" href="{{ route('loja') }}" aria-label="TEAcolhe, início">
        <img src="{{ asset('img/logo.png') }}" alt="" width="40" height="40">
        <span>TEAcolhe</span>
      </a>
      <nav class="nav-cats" aria-label="Categorias dos produtos">
        <a href="{{ route('loja') }}" class="{{ request()->routeIs('loja') ? 'ativo' : '' }}">Todos</a>
        @foreach ($navCategorias as $cat)
          <a href="{{ route('loja.categoria', $cat) }}" class="{{ isset($categoriaAtual) && $categoriaAtual && $categoriaAtual->id === $cat->id ? 'ativo' : '' }}">{{ $cat->nome }}</a>
        @endforeach
      </nav>
    </div>
  </header>

  <main>
    @yield('conteudo')
  </main>

  <footer>
    <div class="wrap footer-grade">
      <div>
        <div class="footer-marca">
          <img src="{{ asset('img/logo.png') }}" alt="" width="36" height="36">
          <span>TEAcolhe</span>
        </div>
        <p>Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.</p>
      </div>
      <div class="footer-links">
        <a href="https://instagram.com/teacolhe.ofc" target="_blank" rel="noopener">Direct: @teacolhe.ofc</a>
        <span>Aracaju, SE</span>
        <span>Pagamento pelo link do Jota</span>
      </div>
    </div>
  </footer>
</body>
</html>
