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
    Schema::table('transaksis', function (Blueprint $table) {
        $table->decimal('diskon', 10, 2)->default(0)->after('total_biaya');
        $table->decimal('total_setelah_diskon', 10, 2)->default(0)->after('diskon');
    });
}

public function down(): void
{
    Schema::table('transaksis', function (Blueprint $table) {
        $table->dropColumn(['diskon', 'total_setelah_diskon']);
    });
}

};
