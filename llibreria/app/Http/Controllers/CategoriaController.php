<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:255',
        ]);

        Categoria::create($request->all());
        return redirect()->route('categories.index')->with('success', 'Categoria creada!');
    }

    public function edit(Categoria $category)
{
    $categoria = $category;
    return view('categories.edit', compact('categoria'));
}

public function update(Request $request, Categoria $category)
{
    $request->validate([
        'nom' => 'required|max:255',
    ]);

    $category->update($request->all());
    return redirect()->route('categories.index')->with('success', 'Categoria actualitzada!');
}

public function destroy(Categoria $category)
{
    $category->delete();
    return redirect()->route('categories.index')->with('success', 'Categoria eliminada!');
}
}