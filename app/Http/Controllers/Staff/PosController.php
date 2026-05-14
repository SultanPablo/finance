<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DiskonTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PosController extends Controller
{
    public function index()
    {
        return Inertia::render('Staff/Pos', [
            'produks' => Produk::with('kategori')->where('is_active', true)->get(),
            'kategoris' => Kategori::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'summary' => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            $summary = $request->summary;
            
            // 1. Create Transaksi
            $transaksi = Transaksi::create([
                'user_id' => auth()->id(),
                'tanggal' => now(),
                'total_sebelum_diskon' => $summary['total_sebelum_diskon'],
                'total_diskon_kategori' => $summary['total_diskon_kategori'],
                'total_diskon_item' => $summary['total_diskon_item'],
                'total_diskon' => $summary['total_diskon'],
                'grand_total' => $summary['grand_total'],
                'status' => 'selesai',
            ]);

            foreach ($request->items as $item) {
                // 2. Create DetailTransaksi
                $detail = DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['id'],
                    'nama' => $item['name'],
                    'kategori' => $item['kategori']['name'],
                    'hpp' => $item['hpp'],
                    'harga_jual' => $item['harga_jual'],
                    'jumlah' => $item['quantity'],
                    'line_total_sebelum_diskon' => $item['line_total_sebelum_diskon'],
                    'tipe_diskon_item' => $item['discount_type'] ?: null,
                    'nilai_diskon_item' => $item['discount_value'] ?: 0,
                    'jumlah_diskon_item' => $item['total_discount_item'] ?: 0,
                    'tipe_diskon_kategori' => $item['category_discount_type'] ?: null,
                    'nilai_diskon_kategori' => $item['category_discount_value'] ?: 0,
                    'jumlah_diskon_kategori' => $item['total_discount_category'] ?: 0,
                    'total_diskon' => $item['total_discount'] ?: 0,
                    'line_total_setelah_diskon' => $item['line_total_setelah_diskon'],
                ]);

                // 3. Create DiskonTransaksi (Item Level)
                if ($item['discount_value'] > 0) {
                    DiskonTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'detail_transaksi_id' => $detail->id,
                        'level' => 'item',
                        'target' => $item['name'],
                        'tipe_diskon' => $item['discount_type'],
                        'nilai_diskon' => $item['discount_value'],
                        'jumlah_diskon' => $item['total_discount_item'],
                    ]);
                }

                // 4. Create DiskonTransaksi (Category Level)
                if ($item['category_discount_value'] > 0) {
                    DiskonTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'detail_transaksi_id' => $detail->id,
                        'level' => 'kategori',
                        'target' => $item['kategori']['name'],
                        'tipe_diskon' => $item['category_discount_type'],
                        'nilai_diskon' => $item['category_discount_value'],
                        'jumlah_diskon' => $item['total_discount_category'],
                    ]);
                }

                // 5. Update Stock (if not Jasa)
                $produk = Produk::find($item['id']);
                if ($produk && $produk->kategori->type === 'barang') {
                    $produk->decrement('stock', $item['quantity']);
                }
            }
        });

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan.');
    }
}
