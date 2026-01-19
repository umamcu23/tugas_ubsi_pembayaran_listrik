<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->foreignId('id_penggunaan')
                  ->constrained('penggunaan', 'id_penggunaan')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('id_pelanggan')
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->tinyInteger('bulan');
            $table->year('tahun');
            $table->integer('jumlah_meter');
            $table->enum('status', ['BELUM BAYAR', 'SUDAH BAYAR'])
                  ->default('BELUM BAYAR');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
