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
        Schema::create('juaras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lomba_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pendaftaran_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_juara');
            $table->unsignedTinyInteger('peringkat');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('juaras');
    }
};
