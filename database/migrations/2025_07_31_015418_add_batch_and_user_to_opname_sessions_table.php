<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        // Schema::table('opname_sessions', function (Blueprint $table) {
        //     $table->string('batch_id')->after('id')->unique();
        //     $table->foreignId('user_id')->after('batch_id')->constrained()->onDelete('cascade');
        // });
    }

    public function down()
    {
        // Schema::table('opname_sessions', function (Blueprint $table) {
        //     $table->dropColumn('batch_id');
        //     $table->dropForeign(['user_id']);
        //     $table->dropColumn('user_id');
        // });
    }
};
