<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_tagihan')
                  ->constrained('tagihan', 'id_tagihan')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->foreignId('id_pelanggan')
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->date('tanggal_pembayaran');
            $table->tinyInteger('bulan_bayar');
            $table->decimal('biaya_admin', 12, 2);
            $table->decimal('total_bayar', 14, 2);
            $table->foreignId('id_user')
                  ->constrained('user', 'id_user')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
