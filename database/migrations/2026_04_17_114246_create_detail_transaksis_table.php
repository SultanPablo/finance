<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis');
            $table->foreignId('produk_id')->constrained('produks');
            $table->string('nama');
            $table->string('kategori');
            $table->decimal('hpp', 15, 2);
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('jumlah', 15, 2);
            $table->decimal('line_total_sebelum_diskon', 15, 2);
            $table->enum('tipe_diskon_item', ['persen', 'nominal'])->nullable();
            $table->decimal('nilai_diskon_item', 15, 2)->default(0);
            $table->decimal('jumlah_diskon_item', 15, 2)->default(0);
            $table->enum('tipe_diskon_kategori', ['persen', 'nominal'])->nullable();
            $table->decimal('nilai_diskon_kategori', 15, 2)->default(0);
            $table->decimal('jumlah_diskon_kategori', 15, 2)->default(0);
            $table->decimal('total_diskon', 15, 2)->default(0);
            $table->decimal('line_total_setelah_diskon', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
