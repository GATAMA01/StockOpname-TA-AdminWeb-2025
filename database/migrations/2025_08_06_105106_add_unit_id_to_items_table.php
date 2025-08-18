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
    Schema::table('items', function (Blueprint $table) {
        $table->unsignedBigInteger('unit_id')->nullable()->after('stock_sistem');
        $table->foreign('unit_id')->references('id')->on('units')->onDelete('set null');
        $table->dropColumn('unit'); // hapus kolom lama jika ada
    });
}

public function down(): void
{
    Schema::table('items', function (Blueprint $table) {
        $table->dropForeign(['unit_id']);
        $table->dropColumn('unit_id');
        $table->string('unit')->nullable(); // restore kolom lama kalau dibutuhkan
    });
}

};
