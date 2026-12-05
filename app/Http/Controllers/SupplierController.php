<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        return view('suppliers.index', ['rows' => Supplier::latest()->get()]);
    }

    public function create()
    {
        return view('suppliers.form', ['row' => new Supplier()]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Data disimpan.');
    }

    public function edit(string $id)
    {
        return view('suppliers.form', ['row' => Supplier::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        Supplier::findOrFail($id)->update($this->validated($request, $id));

        return redirect()->route('suppliers.index')->with('success', 'Data diubah.');
    }

    public function destroy(string $id)
    {
        $row = Supplier::findOrFail($id);

        if ($row->items()->exists()) {
            return back()->with('error', 'Supplier masih dipakai oleh barang.');
        }

        $row->delete();

        return back()->with('success', 'Data dihapus.');
    }

    private function validated(Request $request, ?string $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'max:100'],
            'phone' => ['required', 'max:20'],
        ]);
    }
}
