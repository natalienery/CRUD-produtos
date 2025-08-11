<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{

    public function index()
    {
        $produtos = Produto::all();
        return view('produtos.index', compact('produtos'));
    }


    public function create()
    {
        return view('produtos.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string'
        ]);

        Produto::create([
            'nome' => $validated['nome'],
            'preco' => $validated['preco'],
            'descricao' => $validated['descricao'] ?? null
        ]);

        return redirect('/produtos')->with('success', 'Produto cadastrado!');
    }
    public function show(Produto $produto)
    {
        return view('produtos.show', compact('produto'));
    }


    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }


    public function update(Request $request, Produto $produto)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string'
        ]);

        $produto->update([
            'nome' => $request->nome,
            'preco' => $request->preco,
            'descricao' => $request->descricao
        ]);

        return redirect()->route('produtos.index')
                         ->with('success', 'Produto atualizado!');
    }


    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto excluído!');
    }
}