@extends('layout')
@section('content')
<h3>Form Supplier</h3>
<form method="POST" action="{{ $row->exists ? route('suppliers.update', $row->id) : route('suppliers.store') }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $row->name) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Telepon</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $row->phone) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
