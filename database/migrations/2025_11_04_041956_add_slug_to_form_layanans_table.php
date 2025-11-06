<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });
        
        // Update existing records with slugs
        DB::table('form_layanans')->whereNull('slug')->orderBy('id')->chunkById(100, function ($formLayanans) {
            foreach ($formLayanans as $formLayanan) {
                $slug = Str::slug($formLayanan->nama_layanan);
                // Check if slug already exists, if so, append ID
                $existingSlug = DB::table('form_layanans')->where('slug', $slug)->where('id', '!=', $formLayanan->id)->exists();
                if ($existingSlug) {
                    $slug .= '-' . $formLayanan->id;
                }
                DB::table('form_layanans')
                    ->where('id', $formLayanan->id)
                    ->update(['slug' => $slug]);
            }
        });
        
        // Make slug column not nullable
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
        
        // Add unique constraint
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_layanans', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};