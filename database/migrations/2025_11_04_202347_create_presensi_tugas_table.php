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
Schema::create('presensi_tugas', function (Blueprint $table) {
            $table->id();

            // Ubah bagian ini 👇
            $table->foreignUlid('presensi_id')
                  ->references('id_presensi')
                  ->on('presensi')
                  ->onDelete('cascade');

            $table->foreignId('tugas_id')
                  ->constrained('tugas')
                  ->onDelete('cascade');

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_tugas');
    }
};
