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
    Schema::table('stock_opnames', function (Blueprint $table) {
        $table->string('batch_id')->nullable()->after('user_id'); // tambahkan kolom batch_id
    });
}

public function down(): void
{
    Schema::table('stock_opnames', function (Blueprint $table) {
        $table->dropColumn('batch_id'); // hapus kolom batch_id kalau rollback
    });
}

};
