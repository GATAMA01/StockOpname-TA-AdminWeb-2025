<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('unit_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->dropColumn('kategori'); // hapus kolom lama kalau masih ada
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
            $table->string('kategori')->nullable(); // restore kolom lama
        });
    }
};
