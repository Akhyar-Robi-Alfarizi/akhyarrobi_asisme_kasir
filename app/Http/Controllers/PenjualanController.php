<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPenjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan', 'detailPenjualans.produk')->get();
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produks = Produk::where('Stok', '>', 0)->get();
        return view('penjualan.create', compact('pelanggans', 'produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'PelangganID' => 'required',
            'produk' => 'required|array',
            'produk.*.ProdukID' => 'required',
            'produk.*.JumlahProduk' => 'required|integer|min:1',
        ]);

        foreach ($request->produk as $item) {
            $produk = Produk::find($item['ProdukID']);
            
            if ($item['JumlahProduk'] > $produk->Stok) {
                return back()->withErrors([
                    'produk' => "Stok {$produk->NamaProduk} tidak cukup! Tersedia: {$produk->Stok}"
                ]);
            }
        }

        $totalHarga = 0;
        foreach ($request->produk as $item) {
            $produk = Produk::find($item['ProdukID']);
            $totalHarga += $produk->Harga * $item['JumlahProduk'];
        }

        $penjualan = Penjualan::create([
            'TanggalPenjualan' => now(),
            'TotalHarga' => $totalHarga,
            'PelangganID' => $request->PelangganID,
        ]);

        foreach ($request->produk as $item) {
            $produk = Produk::find($item['ProdukID']);
            $subtotal = $produk->Harga * $item['JumlahProduk'];

            DetailPenjualan::create([
                'PenjualanID' => $penjualan->PenjualanID,
                'ProdukID' => $item['ProdukID'],
                'JumlahProduk' => $item['JumlahProduk'],
                'Subtotal' => $subtotal,
            ]);

            // Kurangi stok
            $produk->Stok -= $item['JumlahProduk'];
            $produk->save();
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil!');
    }

    public function show($id)
    {
        $penjualan = Penjualan::with('pelanggan', 'detailPenjualans.produk')->findOrFail($id);
        return view('penjualan.show', compact('penjualan'));
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();
        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }
}