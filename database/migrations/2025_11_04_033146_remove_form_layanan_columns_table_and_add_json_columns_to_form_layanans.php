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
        // Drop the form_layanan_columns table
        Schema::dropIfExists('form_layanan_columns');
        
        // Add listinputan column to form_layanans table
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->json('listinputan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the listinputan column from form_layanans table
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->dropColumn('listinputan');
        });
        
        // Recreate the form_layanan_columns table
        Schema::create('form_layanan_columns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('form_layanan_id');
            $table->string('nama_input');
            $table->string('type_input');
            $table->timestamps();
            
            $table->foreign('form_layanan_id')->references('id')->on('form_layanans')->onDelete('cascade');
        });
    }
};