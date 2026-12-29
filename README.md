# TEAcolhe — loja

Loja da TEAcolhe em Laravel, com vitrine pública, página de produto e painel administrativo.

## O que tem

- Vitrine pública em `/` com destaque, chips de categoria e grade de produtos.
- Categoria em `/categoria/{categoria}` (mesma view da vitrine, filtrada).
- Produto em `/produto/{produto}` com ficha, preço, benefício, descrição, botão de checkout do Jota e até 3 relacionados.
- Login em `/login` e painel em `/produtos` e `/categorias` atrás de `auth`.
- Produto com `ativo = false` não aparece na vitrine e dá 404 na página do produto.

## Rodar local

```bash
composer install
cp .env.example .env
php artisan key:generate
# configure o banco no .env (MySQL/MariaDB ou SQLite)
php artisan migrate --seed
php artisan serve
```

O `LojaSeeder` cria as 4 categorias (Proteção, Identificação, Vestuário, Kits), os 5 produtos com os links de checkout do Jota e o usuário admin a partir de `ADMIN_EMAIL` e `ADMIN_PASSWORD` no `.env`.

## Imagens

As imagens ficam em `public/img/`: `logo.png` e os SVGs dos produtos (`abafador.svg`, `cracha.svg`, `pulseira.svg`, `camisa.svg`, `kit.svg`). O campo `imagem` do produto guarda o caminho relativo (`img/abafador.svg`); quando falta, a loja usa `img/sem-imagem.svg`.

## Publicar

1. Aponte o host para o repositório (Uppcoder, stack Laravel + MariaDB).
2. Defina `APP_URL`, banco, `ADMIN_EMAIL` e `ADMIN_PASSWORD` nas variáveis de ambiente.
3. Rode `php artisan migrate --seed`.
4. Aponte o domínio para a pasta `public/`.

## Estrutura

- `app/Http/Controllers/LojaController.php` — vitrine, categoria e produto.
- `app/Http/Controllers/ProdutoController.php`, `CategoriaController.php` — CRUD do admin.
- `app/Models/Produto.php`, `Categoria.php`.
- `database/migrations/2026_12_29_000001_add_campos_loja_to_produtos_table.php`.
- `database/seeders/LojaSeeder.php`.
- `resources/views/layouts/loja.blade.php`, `resources/views/loja/index.blade.php`, `resources/views/loja/produto.blade.php`.

## Contato

Direct: @teacolhe.ofc (Instagram). Aracaju, SE.
