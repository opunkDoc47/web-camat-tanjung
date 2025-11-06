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
        Schema::table('ajuan_masyarakats', function (Blueprint $table) {
            $table->string('status')->default('baru');
            $table->text('alasan')->nullable();
            $table->string('file_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ajuan_masyarakats', function (Blueprint $table) {
            $table->dropColumn(['status', 'alasan', 'file_path']);
        });
    }
};