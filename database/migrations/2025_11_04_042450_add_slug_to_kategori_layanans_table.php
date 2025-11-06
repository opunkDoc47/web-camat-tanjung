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
        Schema::table('kategori_layanans', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });
        
        // Update existing records with slugs
        DB::table('kategori_layanans')->whereNull('slug')->orderBy('id')->chunkById(100, function ($kategoriLayanans) {
            foreach ($kategoriLayanans as $kategoriLayanan) {
                $slug = Str::slug($kategoriLayanan->nama_kategori);
                // Check if slug already exists, if so, append ID
                $existingSlug = DB::table('kategori_layanans')->where('slug', $slug)->where('id', '!=', $kategoriLayanan->id)->exists();
                if ($existingSlug) {
                    $slug .= '-' . $kategoriLayanan->id;
                }
                DB::table('kategori_layanans')
                    ->where('id', $kategoriLayanan->id)
                    ->update(['slug' => $slug]);
            }
        });
        
        // Make slug column not nullable
        Schema::table('kategori_layanans', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
        
        // Add unique constraint
        Schema::table('kategori_layanans', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori_layanans', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};