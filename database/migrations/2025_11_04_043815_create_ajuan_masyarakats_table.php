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
        Schema::create('ajuan_masyarakats', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('form_layanan_id');
            $table->string('code')->unique();
            $table->json('hasil_form_inputan');
            $table->timestamps();
            
            // Add foreign key constraint
            $table->foreign('form_layanan_id')->references('id')->on('form_layanans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajuan_masyarakats');
    }
};