<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penggunaan', function (Blueprint $table) {
            $table->id('id_penggunaan');
            $table->foreignId('id_pelanggan')
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->tinyInteger('bulan');
            $table->year('tahun');
            $table->integer('meter_awal');
            $table->integer('meter_akhir');
            $table->timestamps();

            $table->unique(['id_pelanggan', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan');
    }
};
