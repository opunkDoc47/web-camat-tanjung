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
        Schema::create('form_layanans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('kategori_layanan_id');
            $table->string('nama_layanan');
            $table->timestamps();
            
            $table->foreign('kategori_layanan_id')->references('id')->on('kategori_layanans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_layanans');
    }
};