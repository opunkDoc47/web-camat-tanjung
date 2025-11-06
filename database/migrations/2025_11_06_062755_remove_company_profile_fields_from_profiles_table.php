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
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'nama_company',
                'deskripsi',
                'kabupaten_provinsi',
                'alamat',
                'no_telpon',
                'no_wa',
                'email',
                'logo'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('nama_company')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('kabupaten_provinsi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telpon')->nullable();
            $table->string('no_wa')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable();
        });
    }
};