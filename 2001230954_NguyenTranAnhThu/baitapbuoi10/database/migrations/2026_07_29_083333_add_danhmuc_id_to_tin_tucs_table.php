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
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->foreignId('danhmuc_id')->nullable()->after('id')
                ->constrained('danh_mucs')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->dropForeign(['danhmuc_id']);
            $table->dropColumn('danhmuc_id');
        });
    }
};
