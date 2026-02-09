@extends('layouts.app')

@section('content')
<h2>Edit Produk</h2>

<form action="{{ route('produk.update', $produk->ProdukID) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="NamaProduk" class="form-control" value="{{ $produk->NamaProduk }}" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="Harga" class="form-control" value="{{ $produk->Harga }}" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="Stok" class="form-control" value="{{ $produk->Stok }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection