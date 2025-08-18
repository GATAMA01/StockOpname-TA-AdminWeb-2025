<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // User yang melakukan opname

            $table->string('name');              // Nama barang langsung
            $table->integer('stock_fisik');      // Stok nyata
            $table->integer('stock_sistem');     // Stok sistem
            $table->integer('selisih');          // Selisih
            $table->string('unit');              // Satuan (pcs, box, dll)
            $table->string('kategori')->nullable(); // Kategori
            $table->string('lokasi')->nullable();   // Lokasi fisik
            $table->text('keterangan')->nullable(); // Catatan

            $table->timestamps(); // created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
