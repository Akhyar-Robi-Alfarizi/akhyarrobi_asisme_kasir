@extends('layouts.app')

@section('content')
<h2>Data Produk</h2>
<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produks as $key => $produk)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $produk->NamaProduk }}</td>
            <td>Rp {{ number_format($produk->Harga, 0, ',', '.') }}</td>
            <td>{{ $produk->Stok }}</td>
            <td>
                <a href="{{ route('produk.edit', $produk->ProdukID) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('produk.destroy', $produk->ProdukID) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection