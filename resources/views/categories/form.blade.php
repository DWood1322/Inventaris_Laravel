@extends('layout')
@section('content')
<h3>Form Kategori</h3>
<form method="POST" action="{{ $row->exists ? route('categories.update', $row->id) : route('categories.store') }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $row->name) }}">
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
