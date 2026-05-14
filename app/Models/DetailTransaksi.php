<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'transaksi_id', 
    'produk_id', 
    'nama', 
    'kategori', 
    'hpp', 
    'harga_jual', 
    'jumlah', 
    'line_total_sebelum_diskon', 
    'tipe_diskon_item', 
    'nilai_diskon_item', 
    'jumlah_diskon_item', 
    'tipe_diskon_kategori', 
    'nilai_diskon_kategori', 
    'jumlah_diskon_kategori', 
    'total_diskon', 
    'line_total_setelah_diskon'
])]
class DetailTransaksi extends Model
{
    /** @use HasFactory<\Database\Factories\DetailTransaksiFactory> */
    use HasFactory;

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
