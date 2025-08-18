<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('location_id')->nullable()->after('category_id');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
            $table->dropColumn('lokasi'); // hapus kolom lama jika masih ada
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['location_id']);
            $table->dropColumn('location_id');
            $table->string('lokasi')->nullable(); // restore kolom lama
        });
    }
};
