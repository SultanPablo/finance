<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        return Inertia::render('Staff/Produk', [
            'produks' => $query->latest()->get(),
            'kategoris' => Kategori::where('is_active', true)->get(),
            'filters' => $request->only(['search', 'kategori_id']),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'name' => 'required|string|max:255',
            'hpp' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        Produk::create($request->all());

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'name' => 'required|string|max:255',
            'hpp' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'deskripsi' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $produk->update($request->all());

        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        // Check if exists in transactions? For now just delete.
        if ($produk->detail_transaksis()->count() > 0) {
            return redirect()->back()->with('error', 'Produk tidak dapat dihapus karena sudah ada dalam transaksi.');
        }

        $produk->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }
}
