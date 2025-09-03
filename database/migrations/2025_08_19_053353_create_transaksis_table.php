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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
        $table->foreignId('layanan_id')->constrained('layanans')->onDelete('cascade');
        $table->decimal('berat', 8, 2); // berat cucian dalam kg
        $table->decimal('total_biaya', 12, 2);
        $table->enum('status', ['Masuk', 'Proses', 'Selesai', 'Diambil'])->default('Masuk');
         $table->decimal('diskon', 8, 2)->default(0);
         $table->decimal('total_setelah_diskon', 10, 2)->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }

    
};
