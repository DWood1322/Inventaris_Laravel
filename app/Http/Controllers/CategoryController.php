<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['rows' => Category::latest()->get()]);
    }

    public function create()
    {
        return view('categories.form', ['row' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('categories.index')->with('success', 'Data disimpan.');
    }

    public function edit(string $id)
    {
        return view('categories.form', ['row' => Category::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        Category::findOrFail($id)->update($this->validated($request, $id));

        return redirect()->route('categories.index')->with('success', 'Data diubah.');
    }

    public function destroy(string $id)
    {
        $row = Category::findOrFail($id);

        if ($row->items()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh barang.');
        }

        $row->delete();

        return back()->with('success', 'Data dihapus.');
    }

    private function validated(Request $request, ?string $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'max:100', Rule::unique('categories')->ignore($id)],
        ]);
    }
}
