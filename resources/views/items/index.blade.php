@extends('layout')
@section('content')
<h3>Barang</h3>
<a href="{{ route('items.create') }}" class="btn btn-primary mb-3">Tambah</a>
<table class="table table-bordered">
    <tr><th>Nama</th><th>Kategori</th><th>Supplier</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr>
    @forelse ($rows as $row)
    <tr><td>{{ $row->name }}</td><td>{{ $row->category->name }}</td><td>{{ $row->supplier->name }}</td><td>{{ $row->stock }}</td><td>Rp {{ number_format($row->price, 0, ',', '.') }}</td>
        <td>
            <a href="{{ route('items.edit', $row->id) }}" class="btn btn-sm btn-warning">Ubah</a>
            <form action="{{ route('items.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="6">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection
