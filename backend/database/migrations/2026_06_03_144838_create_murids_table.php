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
        Schema::create('murids', function (Blueprint $table) {
        $table->id();
        $table->string('nis')->unique()->nullable(); // Jaga-jaga buat fitur NIS
        $table->string('nama');
        $table->integer('nilai')->default(0)->nullable();
        $table->string('kelas')->nullable(); // Jaga-jaga buat tab kelas
        $table->integer('agama')->default(0);
        $table->integer('pend')->default(0);
        $table->integer('bahasa_indonesia')->default(0);
        $table->integer('matematika')->default(0);
        $table->integer('ipa')->default(0);
        $table->integer('ips')->default(0);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('murids');
    }
};
