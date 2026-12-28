<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    private function normalizar(Request $request)
    {
        $request->merge([
            'preco' => str_replace(',', '.', (string) $request->preco),
            'estoque' => $request->estoque === '' || $request->estoque === null ? 0 : $request->estoque,
            'categoria_id' => $request->categoria_id === '' ? null : $request->categoria_id,
        ]);
    }

    private function validar(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'estoque' => 'nullable|integer',
            'categoria_id' => 'nullable|exists:categorias,id',
        ], [
            'nome.required' => 'Informe o nome do produto.',
            'preco.required' => 'Informe o preco.',
            'preco.numeric' => 'O preco precisa ser um numero.',
            'estoque.integer' => 'O estoque precisa ser um numero inteiro.',
            'categoria_id.exists' => 'Categoria invalida.',
        ]);
    }

    public function index(Request $request)
    {
        $filtro = $request->categoria;

        $produtos = Produto::with('categoria')
            ->when($filtro, function ($q) use ($filtro) {
                $q->where('categoria_id', $filtro);
            })
            ->get();

        return view('produtos', [
            'produtos' => $produtos,
            'categorias' => Categoria::orderBy('nome')->get(),
            'filtro' => $filtro,
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizar($request);
        $this->validar($request);

        Produto::create($request->only('nome', 'preco', 'estoque', 'categoria_id'));

        return redirect('/produtos');
    }

    public function update(Request $request, $id)
    {
        $this->normalizar($request);
        $this->validar($request);

        Produto::findOrFail($id)->update($request->only('nome', 'preco', 'estoque', 'categoria_id'));

        return redirect('/produtos');
    }

    public function destroy($id)
    {
        Produto::findOrFail($id)->delete();

        return redirect('/produtos');
    }
}
