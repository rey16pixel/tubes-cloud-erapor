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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            // Menyambungkan nilai ini milik murid yang mana
            $table->foreignId('murid_id')->constrained('murids')->onDelete('cascade'); 
            
            // Kolom nilai mapel (nullable artinya boleh kosong dulu kalau belum dinilai)
            $table->integer('agama')->nullable();
            $table->integer('pkn')->nullable();
            $table->integer('indo')->nullable();
            $table->integer('mtk')->nullable();
            $table->integer('ipa')->nullable();
            $table->integer('ips')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
