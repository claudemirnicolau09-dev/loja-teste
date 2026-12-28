<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('categorias', ['categorias' => $categorias]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|unique:categorias,nome',
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique' => 'Ja existe uma categoria com esse nome.',
        ]);

        $categoria = new Categoria();
        $categoria->nome = $request->nome;
        $categoria->save();

        return redirect('/categorias');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|unique:categorias,nome,' . $id,
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique' => 'Ja existe uma categoria com esse nome.',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->nome = $request->nome;
        $categoria->save();

        return redirect('/categorias');
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        Produto::where('categoria_id', $categoria->id)->update(['categoria_id' => null]);
        $categoria->delete();

        return redirect('/categorias');
    }
}
