<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index()
    {
        return view('items.index', ['rows' => Item::with(['category', 'supplier'])->latest()->get()]);
    }

    public function create()
    {
        return view('items.form', ['row' => new Item(), 'categories' => Category::all(), 'suppliers' => Supplier::all()]);
    }

    public function store(Request $request)
    {
        Item::create($this->validated($request));

        return redirect()->route('items.index')->with('success', 'Data disimpan.');
    }

    public function edit(string $id)
    {
        return view('items.form', ['row' => Item::findOrFail($id), 'categories' => Category::all(), 'suppliers' => Supplier::all()]);
    }

    public function update(Request $request, string $id)
    {
        Item::findOrFail($id)->update($this->validated($request, $id));

        return redirect()->route('items.index')->with('success', 'Data diubah.');
    }

    public function destroy(string $id)
    {
        $row = Item::findOrFail($id);

        $row->delete();

        return back()->with('success', 'Data dihapus.');
    }

    private function validated(Request $request, ?string $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
        ]);
    }
}
