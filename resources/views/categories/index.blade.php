@extends('layout')
@section('content')
<h3>Kategori</h3>
<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Tambah</a>
<table class="table table-bordered">
    <tr><th>Nama</th><th>Aksi</th></tr>
    @forelse ($rows as $row)
    <tr><td>{{ $row->name }}</td>
        <td>
            <a href="{{ route('categories.edit', $row->id) }}" class="btn btn-sm btn-warning">Ubah</a>
            <form action="{{ route('categories.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="2">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection
