<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\DiskonTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class PosService
{
    public function processCheckout(array $items, array $summary, int $userId): Transaksi
    {
        return DB::transaction(function () use ($items, $summary, $userId) {
            $transaksi = Transaksi::create([
                'user_id'               => $userId,
                'tanggal'               => now(),
                'total_sebelum_diskon'  => $summary['total_sebelum_diskon'],
                'total_diskon_kategori' => $summary['total_diskon_kategori'],
                'total_diskon_item'     => $summary['total_diskon_item'],
                'total_diskon'          => $summary['total_diskon'],
                'grand_total'           => $summary['grand_total'],
                'status'                => 'selesai',
            ]);

            foreach ($items as $item) {
                $detail = DetailTransaksi::create([
                    'transaksi_id'              => $transaksi->id,
                    'produk_id'                 => $item['id'],
                    'nama'                      => $item['name'],
                    'kategori'                  => $item['kategori']['name'] ?? '',
                    'hpp'                       => $item['hpp'],
                    'harga_jual'                => $item['harga_jual'],
                    'jumlah'                    => $item['quantity'],
                    'line_total_sebelum_diskon' => $item['line_total_sebelum_diskon'],
                    'tipe_diskon_item'          => $item['discount_type'] ?? null,
                    'nilai_diskon_item'         => $item['discount_value'] ?? 0,
                    'jumlah_diskon_item'        => $item['total_discount_item'] ?? 0,
                    'tipe_diskon_kategori'      => $item['category_discount_type'] ?? null,
                    'nilai_diskon_kategori'     => $item['category_discount_value'] ?? 0,
                    'jumlah_diskon_kategori'    => $item['total_discount_category'] ?? 0,
                    'total_diskon'              => $item['total_discount'] ?? 0,
                    'line_total_setelah_diskon' => $item['line_total_setelah_diskon'],
                ]);

                if (!empty($item['discount_value']) && $item['discount_value'] > 0) {
                    DiskonTransaksi::create([
                        'transaksi_id'        => $transaksi->id,
                        'detail_transaksi_id' => $detail->id,
                        'level'               => 'item',
                        'target'              => $item['name'],
                        'tipe_diskon'         => $item['discount_type'] ?? 'fixed',
                        'nilai_diskon'        => $item['discount_value'],
                        'jumlah_diskon'       => $item['total_discount_item'] ?? 0,
                    ]);
                }

                if (!empty($item['category_discount_value']) && $item['category_discount_value'] > 0) {
                    DiskonTransaksi::create([
                        'transaksi_id'        => $transaksi->id,
                        'detail_transaksi_id' => $detail->id,
                        'level'               => 'kategori',
                        'target'              => $item['kategori']['name'] ?? '',
                        'tipe_diskon'         => $item['category_discount_type'] ?? 'fixed',
                        'nilai_diskon'        => $item['category_discount_value'],
                        'jumlah_diskon'       => $item['total_discount_category'] ?? 0,
                    ]);
                }

                $produk = Produk::find($item['id']);
                if ($produk && optional($produk->kategori)->type === 'barang') {
                    $produk->decrement('stock', $item['quantity']);
                }
            }

            return $transaksi;
        });
    }

    public function calculateItemDiscount(float $hargaJual, int $qty, ?string $type, float $value): float
    {
        if ($value <= 0) {
            return 0;
        }

        $subtotal = $hargaJual * $qty;

        if ($type === 'percent') {
            return round($subtotal * ($value / 100), 2);
        }

        return round($value * $qty, 2);
    }
}
