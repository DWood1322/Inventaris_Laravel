@extends('layout')
@section('content')
<form method="POST" action="{{ route('login') }}" class="mx-auto text-center py-3" style="max-width: 360px">
    @csrf
    <h3>Inventaris</h3>
    <p class="text-muted">Silakan login untuk mengelola barang</p>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
    <button class="btn btn-primary w-100">Masuk</button>
</form>
@endsection
