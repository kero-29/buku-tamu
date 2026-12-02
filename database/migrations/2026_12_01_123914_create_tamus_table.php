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
        Schema::create('tamus', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('asal')->nullable();
    $table->string('hp')->nullable();
    $table->string('tujuan')->nullable();
    $table->string('temu')->nullable();
    $table->timestamp('masuk')->useCurrent();
    $table->timestamp('keluar')->nullable();
    $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamus');
    }
};
