<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 5.3.1 — Lista de categorias
    public function index()
    {
        $categories = Category::withCount('events')->orderBy('Name')->get();
        return view('categories.index', compact('categories'));
    }

    // 5.3.2 — Formulário de criação
    public function create()
    {
        abort_unless(auth()->user()?->isAdmin, 403);
        return view('categories.create');
    }

    // 5.3.2 — Gravar categoria
    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin, 403);

        $data = $request->validate([
            'Name' => ['required', 'string', 'min:3', 'max:255', 'unique:categories,Name'],
        ], [
            'Name.required' => 'Indica o nome da categoria.',
            'Name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'Name.unique' => 'Já existe uma categoria com esse nome.',
        ]);

        $category = new Category();
        $category->Name = $data['Name'];
        $category->save();

        return redirect()->route('categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    // 5.3.4 — Formulário de edição
    public function edit(Category $category)
    {
        abort_unless(auth()->user()?->isAdmin, 403);
        return view('categories.edit', compact('category'));
    }

    // 5.3.4 — Atualizar categoria
    public function update(Request $request, Category $category)
    {
        abort_unless($request->user()?->isAdmin, 403);

        $data = $request->validate([
            'Name' => [
                'required', 'string', 'min:3', 'max:255',
                \Illuminate\Validation\Rule::unique('categories', 'Name')->ignore($category->id),
            ],
        ], [
            'Name.required' => 'Indica o nome da categoria.',
            'Name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'Name.unique' => 'Já existe uma categoria com esse nome.',
        ]);

        $category->Name = $data['Name'];
        $category->save();

        return redirect()->route('categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    // 5.3.3 — Eliminar categoria somente se não tiver eventos
    public function destroy(Category $category)
    {
        abort_unless(auth()->user()?->isAdmin, 403);

        if ($category->events()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Não é possível eliminar uma categoria que tenha eventos associados.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Categoria eliminada com sucesso!');
    }

    // 5.3 — Filtrar eventos por categoria
    public function events(Category $category)
    {
        $events = $category->events()->with('category')->orderBy('Name')->get();
        return view('categories.events', compact('category', 'events'));
    }
}
