<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('items', 'unit')) {
                $table->dropColumn('unit');
            }

            if (Schema::hasColumn('items', 'kategori')) {
                $table->dropColumn('kategori');
            }

            if (Schema::hasColumn('items', 'lokasi')) {
                $table->dropColumn('lokasi');
            }

            // Tambah kolom relasi baru jika belum ada
            if (!Schema::hasColumn('items', 'unit_id')) {
                $table->unsignedBigInteger('unit_id')->nullable()->after('stock_sistem');
                $table->foreign('unit_id')->references('id')->on('units')->onDelete('set null');
            }

            if (!Schema::hasColumn('items', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('unit_id');
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            }

            if (!Schema::hasColumn('items', 'location_id')) {
                $table->unsignedBigInteger('location_id')->nullable()->after('category_id');
                $table->foreign('location_id')->references('id')->on('locations')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'unit_id')) {
                $table->dropForeign(['unit_id']);
                $table->dropColumn('unit_id');
            }

            if (Schema::hasColumn('items', 'category_id')) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            }

            if (Schema::hasColumn('items', 'location_id')) {
                $table->dropForeign(['location_id']);
                $table->dropColumn('location_id');
            }

            // Balikin kolom string (opsional)
            $table->string('unit')->nullable();
            $table->string('kategori')->nullable();
            $table->string('lokasi')->nullable();
        });
    }
};

