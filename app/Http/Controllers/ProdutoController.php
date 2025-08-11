<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Mostra a lista de produtos
     */
    public function index()
    {
        $produtos = Produto::all();
        return view('produtos.index', compact('produtos'));
    }

    /**
     * Mostra o formulário de criação
     */
    public function create()
    {
        return view('produtos.create');
    }

    /**
     * Armazena um novo produto
     */
    public function store(Request $request)
    {
        // Validação
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'descricao' => 'nullable|string'
        ]);

        // Criação do produto (modo seguro)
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

    /**
     * Mostra o formulário de edição
     */
    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    /**
     * Atualiza o produto
     */
    public function update(Request $request, Produto $produto)
    {
        // Validação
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

    /**
     * Remove o produto
     */
    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')
                         ->with('success', 'Produto excluído!');
    }
}