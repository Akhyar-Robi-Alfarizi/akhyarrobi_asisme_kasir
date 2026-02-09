@extends('layouts.app')

@section('content')
<h2>Detail Penjualan</h2>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Tanggal:</strong> {{ $penjualan->TanggalPenjualan->format('d/m/Y') }}</p>
        <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->NamaPelanggan }}</p>
        <p><strong>Alamat:</strong> {{ $penjualan->pelanggan->Alamat }}</p>
    </div>
</div>

<h4>Daftar Produk</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penjualan->detailPenjualans as $key => $detail)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $detail->produk->NamaProduk }}</td>
            <td>Rp {{ number_format($detail->produk->Harga, 0, ',', '.') }}</td>
            <td>{{ $detail->JumlahProduk }}</td>
            <td>Rp {{ number_format($detail->Subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="text-end">Total:</th>
            <th>Rp {{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection