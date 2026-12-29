<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class LojaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('nome')->get();

        $produtos = Produto::with('categoria')
            ->where('ativo', true)
            ->orderBy('ordem')
            ->orderBy('nome')
            ->get();

        $destaque = $produtos->first(function ($p) {
            return filled($p->destaque);
        });

        return view('loja.index', [
            'categorias' => $categorias,
            'produtos' => $produtos,
            'destaque' => $destaque,
            'categoriaAtual' => null,
        ]);
    }

    public function categoria(Categoria $categoria)
    {
        $categorias = Categoria::orderBy('nome')->get();

        $produtos = Produto::with('categoria')
            ->where('ativo', true)
            ->where('categoria_id', $categoria->id)
            ->orderBy('ordem')
            ->orderBy('nome')
            ->get();

        return view('loja.index', [
            'categorias' => $categorias,
            'produtos' => $produtos,
            'destaque' => null,
            'categoriaAtual' => $categoria,
        ]);
    }

    public function show(Produto $produto)
    {
        abort_unless($produto->ativo, 404);

        $relacionados = Produto::with('categoria')
            ->where('ativo', true)
            ->where('id', '!=', $produto->id)
            ->where('categoria_id', $produto->categoria_id)
            ->orderBy('ordem')
            ->limit(3)
            ->get();

        return view('loja.produto', [
            'produto' => $produto,
            'relacionados' => $relacionados,
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }
}
