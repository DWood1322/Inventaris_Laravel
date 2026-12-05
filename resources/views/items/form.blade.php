@extends('layout')
@section('content')
<h3>Form Barang</h3>
<form method="POST" action="{{ $row->exists ? route('items.update', $row->id) : route('items.store') }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $row->name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select">
            @foreach ($categories as $option)
            <option value="{{ $option->id }}" @selected(old('category_id', $row->category_id) == $option->id)>{{ $option->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Supplier</label>
        <select name="supplier_id" class="form-select">
            @foreach ($suppliers as $option)
            <option value="{{ $option->id }}" @selected(old('supplier_id', $row->supplier_id) == $option->id)>{{ $option->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $row->stock) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $row->price) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
