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
        Schema::create('nilai_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nilai');
            $table->string('nim')->nullable();
            $table->foreign('nim')->references('nim')->on('mahasiswa')->onDelete('set null');
            $table->string('id_spv')->nullable();
            $table->foreign('id_spv')->references('id_spv')->on('supervisi')->onDelete('set null');
            $table->string('id_komponen')->nullable();
            $table->foreign('id_komponen')->references('id_komponen')->on('komponen_penilaian')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_mahasiswa');
    }
};
