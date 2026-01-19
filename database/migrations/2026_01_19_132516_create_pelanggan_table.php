<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('nomor_kwh', 30)->unique();
            $table->string('nama_pelanggan', 100);
            $table->text('alamat');
            $table->foreignId('id_tarif')
                  ->constrained('tarif', 'id_tarif')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
