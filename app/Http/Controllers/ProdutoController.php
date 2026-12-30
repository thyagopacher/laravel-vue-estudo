<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Produto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProdutoController extends Controller
{
    // Sessão 1: listagem estilo DataTables (busca + paginação no servidor)
    public function index(Request $request)
    {
        $busca = $request->string('busca')->toString();

        $produtos = Produto::query()
            ->when($busca, fn ($q) => $q->where('nome', 'like', "%{$busca}%"))
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Produtos/Index', [
            'produtos' => $produtos,
            'busca' => $busca,
        ]);
    }

    public function create()
    {
        return Inertia::render('Produtos/Form');
    }

    // Sessão 2: validação vem do FormRequest, erros voltam pro componente
    public function store(ProdutoRequest $request)
    {
        Produto::create($request->validated());

        return redirect()->route('produtos.index');
    }

    public function edit(Produto $produto)
    {
        return Inertia::render('Produtos/Form', ['produto' => $produto]);
    }

    public function update(ProdutoRequest $request, Produto $produto)
    {
        $produto->update($request->validated());

        return redirect()->route('produtos.index');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return back();
    }
}
