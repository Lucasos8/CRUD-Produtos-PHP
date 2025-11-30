<?php

namespace App\Http\Controllers\Produtos;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produto;

class ProdutosController extends Controller
{
    // LISTAR TODOS
    public function index()
    {
        $produtos = Produto::all();
        return response()->json($produtos);
    }

    // MOSTRAR UM
    public function show($id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json(['erro' => 'Produto não encontrado'], 404);
        }

        return response()->json($produto);
    }

    // CRIAR NOVO
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'descricao' => 'nullable',
            'preco' => 'required|numeric',
            'estoque' => 'required|integer',
        ]);

        $produto = Produto::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'preco' => $request->preco,
            'estoque' => $request->estoque,
        ]);

        return response()->json(['message' => 'Produto criado com sucesso!', 'produto' => $produto], 201);
    }

    // ATUALIZAR EXISTENTE
    public function update(Request $request, $id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json(['erro' => 'Produto não encontrado'], 404);
        }

        $produto->update($request->only(['nome', 'descricao', 'preco', 'estoque']));

        return response()->json(['message' => 'Produto atualizado!', 'produto' => $produto]);
    }

    // DELETAR
    public function destroy(Request $request)
    {
        $id = $request->id;
        Produto::destroy($id);

        return response()->json(['message' => 'Produto deletado com sucesso!']);
    }
}


//