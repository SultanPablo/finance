<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['transaksi_id', 'detail_transaksi_id', 'level', 'target', 'tipe_diskon', 'nilai_diskon', 'jumlah_diskon'])]
class DiskonTransaksi extends Model
{
    /** @use HasFactory<\Database\Factories\DiskonTransaksiFactory> */
    use HasFactory;

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function detail(): BelongsTo
    {
        return $this->belongsTo(DetailTransaksi::class);
    }
}
