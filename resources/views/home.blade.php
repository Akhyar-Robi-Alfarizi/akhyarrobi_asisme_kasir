@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1>Selamat Datang di Kasir Simple</h1>
    <p class="lead">Halo, {{ auth()->user()->name }}! Anda login sebagai <strong>{{ auth()->user()->role }}</strong></p>
    
    <div class="row mt-5 justify-content-center">
        @if(auth()->user()->role == 'kasir')
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Pelanggan</h5>
                    <p class="card-text">Kelola data pelanggan</p>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-primary">Lihat Pelanggan</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Penjualan</h5>
                    <p class="card-text">Kelola transaksi penjualan</p>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-primary">Lihat Penjualan</a>
                </div>
            </div>
        </div>
        @endif
        
        @if(auth()->user()->role == 'admin')
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Produk</h5>
                    <p class="card-text">Kelola data produk</p>
                    <a href="{{ route('produk.index') }}" class="btn btn-primary">Lihat Produk</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection