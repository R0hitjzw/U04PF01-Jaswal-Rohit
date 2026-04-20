<?php

namespace App\Http\Controllers;

use App\Models\Llibre;
use App\Models\Categoria;
use Illuminate\Http\Request;

class LlibreController extends Controller
{
    public function index()
    {
        $llibres = Llibre::where('user_id', auth()->id())->with('categoria')->get();
        return view('llibres.index', compact('llibres'));
    }

    public function create()
    {
        $categories = Categoria::all();
        return view('llibres.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titol'           => 'required|max:255',
            'autor'           => 'required|max:255',
            'any_publicacio'  => 'nullable|integer|min:1000|max:2099',
            'categoria_id'    => 'required|exists:categories,id',
        ]);

        Llibre::create([
            'titol'          => $request->titol,
            'autor'          => $request->autor,
            'any_publicacio' => $request->any_publicacio,
            'categoria_id'   => $request->categoria_id,
            'user_id'        => auth()->id(),
        ]);

        return redirect()->route('llibres.index')->with('success', 'Llibre creat correctament!');
    }

    public function edit(Llibre $llibre)
    {
        if ($llibre->user_id !== auth()->id()) abort(403);
        $categories = Categoria::all();
        return view('llibres.edit', compact('llibre', 'categories'));
    }

    public function update(Request $request, Llibre $llibre)
    {
        if ($llibre->user_id !== auth()->id()) abort(403);

        $request->validate([
            'titol'          => 'required|max:255',
            'autor'          => 'required|max:255',
            'any_publicacio' => 'nullable|integer|min:1000|max:2099',
            'categoria_id'   => 'required|exists:categories,id',
        ]);

        $llibre->update($request->all());
        return redirect()->route('llibres.index')->with('success', 'Llibre actualitzat!');
    }

    public function destroy(Llibre $llibre)
    {
        if ($llibre->user_id !== auth()->id()) abort(403);
        $llibre->delete();
        return redirect()->route('llibres.index')->with('success', 'Llibre eliminat!');
    }
}