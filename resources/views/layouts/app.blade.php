<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Loja')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 30px; }
        .caixa { max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; }
        h1 { margin-top: 0; }
        label { display: block; margin-top: 12px; }
        input, select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #1e88e5; color: #fff; border: 0; padding: 8px 14px; border-radius: 4px; cursor: pointer; }
        .vermelho { background: #e53935; }
        .sair { float: right; }
        .campo { width: 100%; }
        .erro { background: #fdecea; color: #b71c1c; padding: 10px; border-radius: 4px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 6px; }
        .estreita { max-width: 400px; margin: 60px auto; }
    </style>
</head>
<body>
<div class="caixa @yield('classe')">
    @yield('conteudo')
</div>
</body>
</html>
