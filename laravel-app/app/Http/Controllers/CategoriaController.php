<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     * Mostrar TODAS as categorias
     */
    public function index()
    {
        // Busca TODAS as categorias do banco
        $categorias = Categoria::all();
        
        // Envia para a view 'categorias.index'
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     * Mostrar o FORMULÁRIO para criar nova categoria
     */
    public function create()
    {
        return view('categorias.create');
    }

    /**
     * Store a newly created resource in storage.
     * SALVAR a nova categoria no banco
     */
    public function store(Request $request)
    {
        // Validar os dados recebidos
        $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'nullable'
        ]);

        // Criar a categoria no banco
        Categoria::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao
        ]);

        // Redirecionar de volta para a lista com mensagem de sucesso
        return redirect()->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Display the specified resource.
     * Mostrar UMA categoria específica
     */
    public function show(Categoria $categoria)
    {
        return view('categorias.show', compact('categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     * Mostrar o FORMULÁRIO para editar categoria
     */
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     * ATUALIZAR a categoria no banco
     */
    public function update(Request $request, Categoria $categoria)
    {
        // Validar os dados recebidos
        $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'nullable'
        ]);

        // Atualizar a categoria
        $categoria->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao
        ]);

        // Redirecionar de volta para a lista com mensagem de sucesso
        return redirect()->route('categorias.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     * DELETAR a categoria
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria deletada com sucesso!');
    }
}