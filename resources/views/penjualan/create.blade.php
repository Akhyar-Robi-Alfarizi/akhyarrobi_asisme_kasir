@extends('layouts.app')

@section('content')
<h2>Buat Penjualan Baru</h2>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p class="mb-0">{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('penjualan.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Pilih Pelanggan</label>
        <select name="PelangganID" class="form-control" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach($pelanggans as $pelanggan)
                <option value="{{ $pelanggan->PelangganID }}">{{ $pelanggan->NamaPelanggan }}</option>
            @endforeach
        </select>
    </div>

    <h4>Produk</h4>
    <div id="produk-container">
        <div class="row mb-2 produk-item">
            <div class="col-md-5">
                <label>Produk</label>
                <select name="produk[0][ProdukID]" class="form-control produk-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produks as $produk)
                        <option value="{{ $produk->ProdukID }}" data-stok="{{ $produk->Stok }}">
                            {{ $produk->NamaProduk }} (Stok: {{ $produk->Stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Jumlah</label>
                <input type="number" name="produk[0][JumlahProduk]" class="form-control jumlah-input" 
                       placeholder="Jumlah" min="1" required>
                <small class="text-muted stok-info">Pilih produk dulu</small>
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger d-block remove-produk">Hapus</button>
            </div>
        </div>
    </div>

    <button type="button" id="add-produk" class="btn btn-secondary mb-3">+ Tambah Produk</button>
    <br>
    <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
</form>

@push('scripts')
<script>
    let index = 1;

    function updateStok(selectElement) {
        const row = selectElement.closest('.produk-item');
        const jumlahInput = row.querySelector('.jumlah-input');
        const stokInfo = row.querySelector('.stok-info');
        
        const selectedOption = selectElement.selectedOptions[0];
        
        if (selectedOption && selectedOption.value) {
            const stok = selectedOption.getAttribute('data-stok');
            jumlahInput.max = stok;
            stokInfo.textContent = `Max: ${stok}`;
            stokInfo.className = 'text-success stok-info';
        } else {
            jumlahInput.max = 0;
            stokInfo.textContent = 'Pilih produk dulu';
            stokInfo.className = 'text-muted stok-info';
        }
    }

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('produk-select')) {
            updateStok(e.target);
        }
    });

    document.getElementById('add-produk').addEventListener('click', function() {
        const container = document.getElementById('produk-container');
        const html = `
            <div class="row mb-2 produk-item">
                <div class="col-md-5">
                    <label>Produk</label>
                    <select name="produk[${index}][ProdukID]" class="form-control produk-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($produks as $produk)
                            <option value="{{ $produk->ProdukID }}" data-stok="{{ $produk->Stok }}">
                                {{ $produk->NamaProduk }} (Stok: {{ $produk->Stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Jumlah</label>
                    <input type="number" name="produk[${index}][JumlahProduk]" class="form-control jumlah-input" 
                           placeholder="Jumlah" min="1" required>
                    <small class="text-muted stok-info">Pilih produk dulu</small>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger d-block remove-produk">Hapus</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        index++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-produk')) {
            e.target.closest('.produk-item').remove();
        }
    });
</script>
@endpush
@endsection