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
        Schema::create('mahasiswa', function (Blueprint $table) {
            // id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->id();

            // nim VARCHAR(255) NOT NULL
            $table->string('nim');

            // nama VARCHAR(255) NOT NULL
            $table->string('nama');

            // id_prodi VARCHAR(255) NULL
            $table->string('id_prodi')->nullable();

            // status_aktif ENUM('0', '1') DEFAULT '1'
            $table->enum('status_aktif', ['0', '1'])->default('1');
            
            // created_at TIMESTAMP NULL DEFAULT NULL & updated_at ...
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
