<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo', 'TEAcolhe · Recursos que acolhem')</title>
  <meta name="description" content="@yield('descricao', 'Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Tudo sob encomenda, com pagamento pelo link do item.')">
  <style>
    :root {
      --tinta: #0F2A44;
      --tinta-2: #5A6E82;
      --azul: #2F6FB0;
      --azul-forte: #1B4A78;
      --azul-suave: #EAF2FB;
      --sol: #D9A93A;
      --fundo: #FBFCFE;
      --creme: #F3F7FC;
      --fio: rgba(15, 42, 68, .12);
      --raio: 20px;
      --raio-grande: 30px;
      --largura: 1180px;
      --gutter: clamp(20px, 5vw, 44px);
      --nav-h: 76px;
      --serif: 'Iowan Old Style', 'Palatino Linotype', Palatino, Georgia, 'Times New Roman', serif;
    }
    *, *::before, *::after { box-sizing: border-box; }
    html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; }
    body {
      margin: 0;
      background: var(--fundo);
      color: var(--tinta);
      font-family: 'Figtree', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      font-size: 17px;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }
    img { max-width: 100%; display: block; }
    a { color: inherit; }
    h1, h2, h3 { font-family: var(--serif); font-weight: 600; line-height: 1.1; letter-spacing: -.01em; margin: 0; }
    p { margin: 0; }
    .wrap { width: 100%; max-width: var(--largura); margin: 0 auto; padding: 0 var(--gutter); }

    .aviso {
      background: var(--tinta);
      color: #E8F0F8;
      text-align: center;
      font-size: 12.5px;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: 10px 16px;
    }

    .nav {
      position: sticky;
      top: 0;
      z-index: 30;
      background: rgba(251, 252, 254, .9);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--fio);
    }
    .nav-in {
      min-height: var(--nav-h);
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
      padding-top: 10px;
      padding-bottom: 10px;
    }
    .marca {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      font-family: var(--serif);
      font-weight: 600;
      font-size: 22px;
      letter-spacing: -.01em;
      color: var(--tinta);
    }
    .marca img { width: 38px; height: 38px; border-radius: 10px; object-fit: contain; }
    .nav-cats { display: flex; gap: 4px; flex-wrap: wrap; margin-left: auto; }
    .nav-cats a {
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      color: var(--tinta-2);
      padding: 8px 14px;
      border-radius: 999px;
      transition: background .2s, color .2s;
    }
    .nav-cats a:hover { background: var(--azul-suave); color: var(--azul-forte); }
    .nav-cats a.ativo { background: var(--tinta); color: #fff; }

    .idiomas { display: flex; gap: 4px; align-items: center; }
    .idioma {
      border: 1px solid var(--fio);
      background: #fff;
      border-radius: 999px;
      width: 34px;
      height: 34px;
      font-size: 16px;
      line-height: 1;
      cursor: pointer;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: border-color .2s, background .2s, transform .15s;
    }
    .idioma:hover { border-color: var(--azul); transform: translateY(-1px); }
    .idioma.ativo { border-color: var(--tinta); background: var(--azul-suave); }

    .eyebrow {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .16em;
      text-transform: uppercase;
      color: var(--azul-forte);
      margin-bottom: 16px;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 15.5px;
      padding: 15px 28px;
      border-radius: 999px;
      border: 1.5px solid transparent;
      transition: transform .15s, background .2s, box-shadow .2s, border-color .2s;
      cursor: pointer;
    }
    .btn:active { transform: scale(.98); }
    .btn-principal { background: var(--tinta); color: #fff; box-shadow: 0 14px 30px -16px rgba(15, 42, 68, .8); }
    .btn-principal:hover { background: var(--azul-forte); }
    .btn-linha { border-color: var(--fio); color: var(--tinta); background: #fff; }
    .btn-linha:hover { border-color: var(--azul); color: var(--azul-forte); }
    .btn-sol { background: var(--sol); color: #1A1200; }
    .btn-sol:hover { background: #c99a2e; }

    .hero { padding: clamp(48px, 8vw, 104px) 0 clamp(40px, 6vw, 72px); }
    .hero-grade { display: grid; grid-template-columns: 1.1fr .9fr; gap: clamp(28px, 5vw, 72px); align-items: center; }
    .hero h1 { font-size: clamp(38px, 5.6vw, 68px); }
    .hero h1 em { font-style: italic; color: var(--azul); }
    .hero .lead { font-size: clamp(17px, 1.5vw, 19.5px); color: var(--tinta-2); margin-top: 22px; max-width: 48ch; }
    .hero-acoes { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 32px; }
    .hero-marca {
      background: linear-gradient(160deg, var(--azul-suave), #fff);
      border: 1px solid var(--fio);
      border-radius: var(--raio-grande);
      padding: clamp(20px, 4vw, 44px);
      display: flex;
      align-items: center;
      justify-content: center;
      aspect-ratio: 1 / 1;
    }
    .hero-marca img { width: 100%; height: 100%; object-fit: contain; }

    .secao { padding: clamp(44px, 6vw, 88px) 0; }
    .secao-creme { background: var(--creme); }
    .secao-cab { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 32px; }
    .secao-cab h2 { font-size: clamp(28px, 3.4vw, 42px); }
    .secao-cab p { color: var(--tinta-2); margin-top: 10px; max-width: 56ch; }

    .chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 30px; }
    .chips a {
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      padding: 9px 18px;
      border-radius: 999px;
      border: 1px solid var(--fio);
      background: #fff;
      color: var(--tinta-2);
      transition: border-color .2s, color .2s, background .2s;
    }
    .chips a:hover { border-color: var(--azul); color: var(--azul-forte); }
    .chips a.ativo { background: var(--azul-suave); border-color: var(--azul); color: var(--azul-forte); }

    .grade { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 24px; }
    .card {
      display: flex;
      flex-direction: column;
      background: #fff;
      border: 1px solid var(--fio);
      border-radius: var(--raio);
      overflow: hidden;
      text-decoration: none;
      transition: transform .25s, box-shadow .25s, border-color .25s;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 26px 50px -30px rgba(15, 42, 68, .5); border-color: rgba(47, 111, 176, .45); }
    .card-fig { position: relative; aspect-ratio: 1 / 1; background: var(--creme); padding: 20px; display: flex; align-items: center; justify-content: center; }
    .card-fig img { width: 100%; height: 100%; object-fit: contain; }
    .card-selo { position: absolute; top: 14px; left: 14px; background: var(--sol); color: #1A1200; font-size: 11.5px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; padding: 6px 12px; border-radius: 999px; }
    .card-corpo { display: flex; flex-direction: column; gap: 8px; padding: 20px 20px 22px; flex: 1; }
    .card-cat { font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--azul-forte); }
    .card-nome { font-size: 20px; }
    .card-benef { font-size: 14.5px; color: var(--tinta-2); flex: 1; }
    .card-pe { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 12px; padding-top: 14px; border-top: 1px solid var(--fio); }
    .preco { font-size: 22px; font-weight: 700; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
    .card-ver { font-size: 13.5px; font-weight: 700; color: var(--azul-forte); }

    .destaque {
      display: grid;
      grid-template-columns: .9fr 1.1fr;
      gap: clamp(20px, 4vw, 56px);
      align-items: center;
      background: linear-gradient(150deg, var(--azul-suave), #fff 70%);
      border: 1px solid var(--fio);
      border-radius: var(--raio-grande);
      padding: clamp(22px, 4vw, 52px);
      margin-bottom: 40px;
    }
    .destaque-fig { aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center; }
    .destaque-fig img { width: 100%; height: 100%; object-fit: contain; }
    .destaque h2 { font-size: clamp(30px, 3.6vw, 46px); margin: 10px 0 14px; }
    .destaque p { color: var(--tinta-2); max-width: 46ch; }
    .destaque .preco { font-size: 30px; margin: 20px 0 22px; color: var(--tinta); }
    .destaque-acoes { display: flex; gap: 12px; flex-wrap: wrap; }

    .produto { padding: clamp(32px, 5vw, 64px) 0; }
    .voltar { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: 14px; font-weight: 600; color: var(--tinta-2); margin-bottom: 26px; }
    .voltar:hover { color: var(--azul-forte); }
    .produto-grade { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(24px, 5vw, 72px); align-items: start; }
    .produto-fig { background: var(--creme); border: 1px solid var(--fio); border-radius: var(--raio-grande); padding: clamp(20px, 4vw, 48px); aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center; }
    .produto-fig img { width: 100%; height: 100%; object-fit: contain; }
    .produto-info h1 { font-size: clamp(32px, 4vw, 48px); margin: 8px 0 16px; }
    .produto-info .preco { font-size: 34px; }
    .produto-benef { margin-top: 20px; padding: 16px 20px; background: var(--azul-suave); border-left: 3px solid var(--azul); border-radius: 0 14px 14px 0; font-weight: 600; }
    .produto-desc { margin-top: 20px; color: var(--tinta-2); white-space: pre-line; }
    .produto-compra { margin-top: 30px; display: flex; flex-direction: column; gap: 14px; align-items: flex-start; }
    .produto-compra .btn { width: 100%; max-width: 360px; padding: 18px 30px; font-size: 16.5px; }
    .produto-nota { font-size: 13.5px; color: var(--tinta-2); }
    .produto-nota b { color: var(--tinta); }

    .relacionados { padding: clamp(40px, 5vw, 72px) 0; }
    .relacionados h2 { font-size: clamp(26px, 3vw, 36px); margin-bottom: 26px; }

    .como { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .como-item { background: #fff; border: 1px solid var(--fio); border-radius: var(--raio); padding: 28px; }
    .como-num { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; background: var(--sol); color: #1A1200; font-weight: 800; margin-bottom: 14px; }
    .como-item b { display: block; font-family: var(--serif); font-size: 19px; font-weight: 600; margin-bottom: 8px; }
    .como-item span { color: var(--tinta-2); font-size: 15px; }

    .vazio { text-align: center; padding: 56px 20px; color: var(--tinta-2); }

    footer { background: var(--tinta); color: #D6E3F0; padding: 52px 0 40px; margin-top: 24px; }
    .footer-grade { display: flex; justify-content: space-between; gap: 28px; flex-wrap: wrap; align-items: flex-start; }
    .footer-marca { display: flex; align-items: center; gap: 10px; font-family: var(--serif); font-weight: 600; font-size: 21px; color: #fff; }
    .footer-marca img { width: 36px; height: 36px; border-radius: 9px; object-fit: contain; background: #fff; }
    footer p { font-size: 14.5px; max-width: 44ch; margin-top: 12px; color: #A9C0D6; }
    footer a { color: #fff; font-weight: 600; text-decoration: none; }
    footer a:hover { text-decoration: underline; }
    .footer-links { display: flex; flex-direction: column; gap: 8px; font-size: 14.5px; }

    @media (max-width: 860px) {
      .hero-grade, .destaque, .produto-grade { grid-template-columns: 1fr; }
      .hero-marca { max-width: 320px; margin: 0 auto; }
      .como { grid-template-columns: 1fr; }
      .nav-cats { margin-left: 0; width: 100%; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px; }
      .nav-cats a { white-space: nowrap; }
      .idiomas { margin-left: auto; }
    }
  </style>
</head>
<body>
  @php
    $navCategorias = \App\Models\Categoria::orderBy('nome')->get();
  @endphp

  <p class="aviso" data-i18n="Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE">Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE</p>

  <header class="nav">
    <div class="wrap nav-in">
      <a class="marca" href="{{ route('loja') }}" aria-label="TEAcolhe, início">
        <img src="{{ asset('img/logo.png') }}" alt="" width="40" height="40">
        <span>TEAcolhe</span>
      </a>
      <nav class="nav-cats" aria-label="Categorias dos produtos">
        <a href="{{ route('loja') }}" class="{{ request()->routeIs('loja') ? 'ativo' : '' }}" data-i18n="Todos">Todos</a>
        @foreach ($navCategorias as $cat)
          <a href="{{ route('loja.categoria', $cat) }}" class="{{ isset($categoriaAtual) && $categoriaAtual && $categoriaAtual->id === $cat->id ? 'ativo' : '' }}" data-i18n="{{ $cat->nome }}">{{ $cat->nome }}</a>
        @endforeach
      </nav>
      <div class="idiomas" role="group" aria-label="Idioma">
        <button type="button" class="idioma ativo" data-lang="pt-BR" title="Português (Brasil)" aria-label="Português (Brasil)">🇧🇷</button>
        <button type="button" class="idioma" data-lang="en" title="English (USA)" aria-label="English (USA)">🇺🇸</button>
        <button type="button" class="idioma" data-lang="fr" title="Français" aria-label="Français">🇫🇷</button>
        <button type="button" class="idioma" data-lang="es" title="Español (América Central)" aria-label="Español (América Central)">🇪🇸</button>
        <button type="button" class="idioma" data-lang="pt-PT" title="Português (Portugal)" aria-label="Português (Portugal)">🇵🇹</button>
        <button type="button" class="idioma" data-lang="eu" title="Europa" aria-label="Europa">🇪🇺</button>
      </div>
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
        <p data-i18n="Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.">Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.</p>
      </div>
      <div class="footer-links">
        <a href="https://instagram.com/teacolhe.ofc" target="_blank" rel="noopener" data-i18n="Direct: @teacolhe.ofc">Direct: @teacolhe.ofc</a>
        <span data-i18n="Aracaju, SE">Aracaju, SE</span>
        <span data-i18n="Pagamento pelo link do Jota">Pagamento pelo link do Jota</span>
      </div>
    </div>
  </footer>

  <script>
  (function () {
    var DIC = {
      en: {
        "Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE": "Everything made to order · pay via the item's link · lead time and delivery via Direct · Aracaju, SE",
        "Todos": "All",
        "Proteção": "Protection",
        "Identificação": "Identification",
        "Vestuário": "Apparel",
        "Kits": "Kits",
        "Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.": "Comfort resources for autistic children and for those who care for them. Each piece is made after the order.",
        "Direct: @teacolhe.ofc": "Direct: @teacolhe.ofc",
        "Aracaju, SE": "Aracaju, SE",
        "Pagamento pelo link do Jota": "Payment via the Jota link",
        "Acolhimento no dia a dia · Aracaju": "Everyday comfort · Aracaju",
        "Recursos que acolhem.": "Resources that embrace.",
        "No ritmo de cada criança.": "At each child's pace.",
        "Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.": "Noise-reducing earmuffs, ID badge and wristband, T-shirt and comfort kit. Choose the item, pay via the link and arrange lead time and delivery via Direct.",
        "Ver os produtos": "See the products",
        "Como encomendar": "How to order",
        "Ver o produto": "See the product",
        "Comprar agora": "Buy now",
        "Vitrine": "Shop",
        "Todos os produtos": "All products",
        "Tudo sob encomenda: cada peça é feita depois do pedido.": "Everything made to order: each piece is made after the order.",
        "Nenhum produto nesta categoria por enquanto.": "No products in this category yet.",
        "Ver produto →": "See product →",
        "Do pedido à entrega, em três passos.": "From order to delivery, in three steps.",
        "Escolha o item": "Choose the item",
        "Veja o produto, leia a descrição e confira o preço.": "See the product, read the description and check the price.",
        "Pague pelo link": "Pay via the link",
        "O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.": "The buy button opens the Jota payment link, with Pix or card.",
        "Combine a entrega": "Arrange delivery",
        "Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.": "Lead time and delivery (or pickup) are arranged via Direct at @teacolhe.ofc.",
        "← Voltar para a vitrine": "← Back to the shop",
        "Comprar pelo link": "Buy via the link",
        "Encomendar no Direct": "Order via Direct",
        "Pagamento seguro pelo link do Jota": "Secure payment via the Jota link",
        "(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.": "(Pix or card). Lead time and delivery arranged via Direct at @teacolhe.ofc.",
        "Você também pode gostar": "You may also like",
        "O mais pedido": "Most ordered",
        "Abafador de ruído infantil": "Kids' noise-reducing earmuffs",
        "Para o barulho que incomoda: festa, mercado, escola, rua.": "For noise that bothers: parties, shops, school, street.",
        "Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.": "Lowers the volume without isolating: the child stays in place, in class and at the party.",
        "Crachá com QR": "QR ID badge",
        "Identificação para levar no peito. O QR é configurado no pedido.": "Identification to wear on the chest. The QR is set up with the order.",
        "Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.": "Whoever finds the child knows the name and who to call, without having to ask.",
        "Pulseira com QR": "QR wristband",
        "A mesma identificação, no pulso. O QR é configurado no pedido.": "The same identification, on the wrist. The QR is set up with the order.",
        "A ficha da criança à mão de quem está perto, num escaneamento.": "The child's details at hand for whoever is nearby, in one scan.",
        "Camisa TEAcolhe": "TEAcolhe T-shirt",
        "Camisa da marca, para quem também quer falar do assunto.": "Brand T-shirt, for those who also want to talk about it.",
        "O assunto vira conversa antes de virar julgamento.": "The subject becomes a conversation before it becomes a judgement.",
        "Kit Acolhimento": "Comfort Kit",
        "O conjunto completo, com desconto sobre os itens separados.": "The complete set, discounted against the separate items.",
        "Os três itens que mais resolvem o dia a dia, por menos que o separado.": "The three items that help most day to day, for less than buying separately."
      },
      fr: {
        "Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE": "Tout sur commande · payez via le lien de l'article · délai et livraison via Direct · Aracaju, SE",
        "Todos": "Tous",
        "Proteção": "Protection",
        "Identificação": "Identification",
        "Vestuário": "Vêtements",
        "Kits": "Kits",
        "Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.": "Des ressources d'accueil pour les enfants autistes et pour ceux qui s'en occupent. Chaque pièce est fabriquée après la commande.",
        "Direct: @teacolhe.ofc": "Direct : @teacolhe.ofc",
        "Aracaju, SE": "Aracaju, SE",
        "Pagamento pelo link do Jota": "Paiement via le lien Jota",
        "Acolhimento no dia a dia · Aracaju": "Accueil au quotidien · Aracaju",
        "Recursos que acolhem.": "Des ressources qui accueillent.",
        "No ritmo de cada criança.": "Au rythme de chaque enfant.",
        "Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.": "Casque anti-bruit, badge et bracelet d'identification, t-shirt et kit d'accueil. Choisissez l'article, payez via le lien et convenez du délai et de la livraison via Direct.",
        "Ver os produtos": "Voir les produits",
        "Como encomendar": "Comment commander",
        "Ver o produto": "Voir le produit",
        "Comprar agora": "Acheter maintenant",
        "Vitrine": "Boutique",
        "Todos os produtos": "Tous les produits",
        "Tudo sob encomenda: cada peça é feita depois do pedido.": "Tout sur commande : chaque pièce est fabriquée après la commande.",
        "Nenhum produto nesta categoria por enquanto.": "Aucun produit dans cette catégorie pour le moment.",
        "Ver produto →": "Voir le produit →",
        "Do pedido à entrega, em três passos.": "De la commande à la livraison, en trois étapes.",
        "Escolha o item": "Choisissez l'article",
        "Veja o produto, leia a descrição e confira o preço.": "Voyez le produit, lisez la description et vérifiez le prix.",
        "Pague pelo link": "Payez via le lien",
        "O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.": "Le bouton d'achat ouvre le lien de paiement Jota, par Pix ou carte.",
        "Combine a entrega": "Convenez de la livraison",
        "Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.": "Le délai et la livraison (ou le retrait) se conviennent via Direct à @teacolhe.ofc.",
        "← Voltar para a vitrine": "← Retour à la boutique",
        "Comprar pelo link": "Acheter via le lien",
        "Encomendar no Direct": "Commander via Direct",
        "Pagamento seguro pelo link do Jota": "Paiement sécurisé via le lien Jota",
        "(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.": "(Pix ou carte). Délai et livraison convenus via Direct à @teacolhe.ofc.",
        "Você também pode gostar": "Vous aimerez aussi",
        "O mais pedido": "Le plus commandé",
        "Abafador de ruído infantil": "Casque anti-bruit enfant",
        "Para o barulho que incomoda: festa, mercado, escola, rua.": "Pour le bruit qui gêne : fête, magasin, école, rue.",
        "Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.": "Baisse le volume sans isoler : l'enfant reste sur place, en classe et à la fête.",
        "Crachá com QR": "Badge avec QR",
        "Identificação para levar no peito. O QR é configurado no pedido.": "Identification à porter sur la poitrine. Le QR est configuré avec la commande.",
        "Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.": "Qui trouve l'enfant connaît son nom et qui appeler, sans avoir à demander.",
        "Pulseira com QR": "Bracelet avec QR",
        "A mesma identificação, no pulso. O QR é configurado no pedido.": "La même identification, au poignet. Le QR est configuré avec la commande.",
        "A ficha da criança à mão de quem está perto, num escaneamento.": "La fiche de l'enfant à portée de qui est proche, en un scan.",
        "Camisa TEAcolhe": "T-shirt TEAcolhe",
        "Camisa da marca, para quem também quer falar do assunto.": "T-shirt de la marque, pour ceux qui veulent aussi en parler.",
        "O assunto vira conversa antes de virar julgamento.": "Le sujet devient conversation avant de devenir jugement.",
        "Kit Acolhimento": "Kit d'accueil",
        "O conjunto completo, com desconto sobre os itens separados.": "L'ensemble complet, avec remise par rapport aux articles séparés.",
        "Os três itens que mais resolvem o dia a dia, por menos que o separado.": "Les trois articles les plus utiles au quotidien, pour moins que séparément."
      },
      es: {
        "Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE": "Todo bajo pedido · pague por el enlace del artículo · plazo y entrega por Direct · Aracaju, SE",
        "Todos": "Todos",
        "Proteção": "Protección",
        "Identificação": "Identificación",
        "Vestuário": "Ropa",
        "Kits": "Kits",
        "Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.": "Recursos de acogida para niños autistas y para quienes los cuidan. Cada pieza se hace después del pedido.",
        "Direct: @teacolhe.ofc": "Direct: @teacolhe.ofc",
        "Aracaju, SE": "Aracaju, SE",
        "Pagamento pelo link do Jota": "Pago por el enlace de Jota",
        "Acolhimento no dia a dia · Aracaju": "Acogida en el día a día · Aracaju",
        "Recursos que acolhem.": "Recursos que acogen.",
        "No ritmo de cada criança.": "Al ritmo de cada niño.",
        "Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.": "Protector auditivo, gafete y pulsera de identificación, camiseta y kit de acogida. Elija el artículo, pague por el enlace y acuerde plazo y entrega por Direct.",
        "Ver os produtos": "Ver los productos",
        "Como encomendar": "Cómo pedir",
        "Ver o produto": "Ver el producto",
        "Comprar agora": "Comprar ahora",
        "Vitrine": "Vitrina",
        "Todos os produtos": "Todos los productos",
        "Tudo sob encomenda: cada peça é feita depois do pedido.": "Todo bajo pedido: cada pieza se hace después del pedido.",
        "Nenhum produto nesta categoria por enquanto.": "Ningún producto en esta categoría por ahora.",
        "Ver produto →": "Ver producto →",
        "Do pedido à entrega, em três passos.": "Del pedido a la entrega, en tres pasos.",
        "Escolha o item": "Elija el artículo",
        "Veja o produto, leia a descrição e confira o preço.": "Vea el producto, lea la descripción y revise el precio.",
        "Pague pelo link": "Pague por el enlace",
        "O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.": "El botón de compra abre el enlace de pago de Jota, con Pix o tarjeta.",
        "Combine a entrega": "Acuerde la entrega",
        "Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.": "El plazo y la entrega (o retiro) se acuerdan por Direct en @teacolhe.ofc.",
        "← Voltar para a vitrine": "← Volver a la vitrina",
        "Comprar pelo link": "Comprar por el enlace",
        "Encomendar no Direct": "Pedir por Direct",
        "Pagamento seguro pelo link do Jota": "Pago seguro por el enlace de Jota",
        "(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.": "(Pix o tarjeta). Plazo y entrega acordados por Direct en @teacolhe.ofc.",
        "Você também pode gostar": "También te puede gustar",
        "O mais pedido": "El más pedido",
        "Abafador de ruído infantil": "Protector auditivo infantil",
        "Para o barulho que incomoda: festa, mercado, escola, rua.": "Para el ruido que molesta: fiesta, mercado, escuela, calle.",
        "Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.": "Baja el volumen sin aislar: el niño se queda en el lugar, en clase y en la fiesta.",
        "Crachá com QR": "Gafete con QR",
        "Identificação para levar no peito. O QR é configurado no pedido.": "Identificación para llevar en el pecho. El QR se configura con el pedido.",
        "Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.": "Quien encuentra al niño sabe el nombre y a quién llamar, sin preguntar.",
        "Pulseira com QR": "Pulsera con QR",
        "A mesma identificação, no pulso. O QR é configurado no pedido.": "La misma identificación, en la muñeca. El QR se configura con el pedido.",
        "A ficha da criança à mão de quem está perto, num escaneamento.": "La ficha del niño a mano de quien está cerca, en un escaneo.",
        "Camisa TEAcolhe": "Camiseta TEAcolhe",
        "Camisa da marca, para quem também quer falar do assunto.": "Camiseta de la marca, para quien también quiere hablar del tema.",
        "O assunto vira conversa antes de virar julgamento.": "El tema se vuelve conversación antes de volverse juicio.",
        "Kit Acolhimento": "Kit de Acogida",
        "O conjunto completo, com desconto sobre os itens separados.": "El conjunto completo, con descuento sobre los artículos separados.",
        "Os três itens que mais resolvem o dia a dia, por menos que o separado.": "Los tres artículos que más ayudan en el día a día, por menos que por separado."
      },
      "pt-PT": {
        "Tudo sob encomenda · pague pelo link do item · prazo e entrega no Direct · Aracaju, SE": "Tudo por encomenda · pague pelo link do artigo · prazo e entrega no Direct · Aracaju, SE",
        "Todos": "Todos",
        "Proteção": "Proteção",
        "Identificação": "Identificação",
        "Vestuário": "Vestuário",
        "Kits": "Kits",
        "Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.": "Recursos de acolhimento para crianças autistas e para quem cuida delas. Cada peça é encomendada depois do pedido.",
        "Direct: @teacolhe.ofc": "Direct: @teacolhe.ofc",
        "Aracaju, SE": "Aracaju, SE",
        "Pagamento pelo link do Jota": "Pagamento pelo link do Jota",
        "Acolhimento no dia a dia · Aracaju": "Acolhimento no dia a dia · Aracaju",
        "Recursos que acolhem.": "Recursos que acolhem.",
        "No ritmo de cada criança.": "Ao ritmo de cada criança.",
        "Abafador de ruído, crachá e pulseira de identificação, camisa e kit de acolhimento. Escolha o item, pague pelo link e combine prazo e entrega no Direct.": "Abafador de ruído, cartão e pulseira de identificação, t-shirt e kit de acolhimento. Escolha o artigo, pague pelo link e combine prazo e entrega no Direct.",
        "Ver os produtos": "Ver os produtos",
        "Como encomendar": "Como encomendar",
        "Ver o produto": "Ver o produto",
        "Comprar agora": "Comprar agora",
        "Vitrine": "Montra",
        "Todos os produtos": "Todos os produtos",
        "Tudo sob encomenda: cada peça é feita depois do pedido.": "Tudo por encomenda: cada peça é feita depois do pedido.",
        "Nenhum produto nesta categoria por enquanto.": "Nenhum produto nesta categoria por enquanto.",
        "Ver produto →": "Ver produto →",
        "Do pedido à entrega, em três passos.": "Do pedido à entrega, em três passos.",
        "Escolha o item": "Escolha o artigo",
        "Veja o produto, leia a descrição e confira o preço.": "Veja o produto, leia a descrição e confirme o preço.",
        "Pague pelo link": "Pague pelo link",
        "O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.": "O botão de compra abre o link de pagamento do Jota, com Pix ou cartão.",
        "Combine a entrega": "Combine a entrega",
        "Prazo e entrega (ou retirada) são combinados no Direct do @teacolhe.ofc.": "Prazo e entrega (ou recolha) são combinados no Direct do @teacolhe.ofc.",
        "← Voltar para a vitrine": "← Voltar à montra",
        "Comprar pelo link": "Comprar pelo link",
        "Encomendar no Direct": "Encomendar no Direct",
        "Pagamento seguro pelo link do Jota": "Pagamento seguro pelo link do Jota",
        "(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.": "(Pix ou cartão). Prazo e entrega combinados no Direct do @teacolhe.ofc.",
        "Você também pode gostar": "Também pode gostar",
        "O mais pedido": "O mais pedido",
        "Abafador de ruído infantil": "Abafador de ruído infantil",
        "Para o barulho que incomoda: festa, mercado, escola, rua.": "Para o barulho que incomoda: festa, mercado, escola, rua.",
        "Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.": "Baixa o volume sem isolar: a criança fica no lugar, na aula e na festa.",
        "Crachá com QR": "Cartão com QR",
        "Identificação para levar no peito. O QR é configurado no pedido.": "Identificação para levar ao peito. O QR é configurado no pedido.",
        "Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.": "Quem encontra a criança sabe o nome e quem chamar, sem precisar perguntar.",
        "Pulseira com QR": "Pulseira com QR",
        "A mesma identificação, no pulso. O QR é configurado no pedido.": "A mesma identificação, no pulso. O QR é configurado no pedido.",
        "A ficha da criança à mão de quem está perto, num escaneamento.": "A ficha da criança à mão de quem está perto, num escaneamento.",
        "Camisa TEAcolhe": "T-shirt TEAcolhe",
        "Camisa da marca, para quem também quer falar do assunto.": "T-shirt da marca, para quem também quer falar do assunto.",
        "O assunto vira conversa antes de virar julgamento.": "O assunto vira conversa antes de virar julgamento.",
        "Kit Acolhimento": "Kit Acolhimento",
        "O conjunto completo, com desconto sobre os itens separados.": "O conjunto completo, com desconto sobre os artigos separados.",
        "Os três itens que mais resolvem o dia a dia, por menos que o separado.": "Os três artigos que mais resolvem o dia a dia, por menos que em separado."
      }
    };
    var MAPA = { "pt-BR": null, "en": "en", "fr": "fr", "es": "es", "pt-PT": "pt-PT", "eu": "en" };
    var CHAVE = "teacolhe_idioma";
    var atual = "pt-BR";
    try { atual = localStorage.getItem(CHAVE) || "pt-BR"; } catch (e) {}
    if (!(atual in MAPA)) atual = "pt-BR";

    function aplicar(lang) {
      var dic = DIC[MAPA[lang]] || null;
      document.documentElement.lang = lang;
      var els = document.querySelectorAll("[data-i18n]");
      for (var i = 0; i < els.length; i++) {
        var el = els[i];
        if (!el.hasAttribute("data-pt")) el.setAttribute("data-pt", el.textContent);
        var k = el.getAttribute("data-i18n");
        el.textContent = (dic && dic[k]) ? dic[k] : el.getAttribute("data-pt");
      }
      var bs = document.querySelectorAll(".idioma");
      for (var j = 0; j < bs.length; j++) {
        bs[j].classList.toggle("ativo", bs[j].getAttribute("data-lang") === lang);
      }
    }

    document.addEventListener("click", function (e) {
      var b = e.target && e.target.closest ? e.target.closest(".idioma") : null;
      if (!b) return;
      atual = b.getAttribute("data-lang");
      try { localStorage.setItem(CHAVE, atual); } catch (err) {}
      aplicar(atual);
    });

    aplicar(atual);
  })();
  </script>
</body>
</html>
