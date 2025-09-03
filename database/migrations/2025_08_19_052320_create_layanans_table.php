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
    Schema::create('layanans', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->decimal('harga_kg', 10, 2); // harga per kg
        $table->string('waktu_selesai'); // contoh: "2 Hari", "1 Hari"
        $table->timestamps();
    });
}

};
