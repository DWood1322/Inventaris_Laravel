@extends('layout')
@section('content')
<h3>Supplier</h3>
<a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">Tambah</a>
<table class="table table-bordered">
    <tr><th>Nama</th><th>Telepon</th><th>Aksi</th></tr>
    @forelse ($rows as $row)
    <tr><td>{{ $row->name }}</td><td>{{ $row->phone }}</td>
        <td>
            <a href="{{ route('suppliers.edit', $row->id) }}" class="btn btn-sm btn-warning">Ubah</a>
            <form action="{{ route('suppliers.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="3">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection
