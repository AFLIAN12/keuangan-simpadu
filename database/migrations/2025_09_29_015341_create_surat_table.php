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
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerima_id')->nullable()->constrained('penerima')->onDelete('cascade');
            $table->foreignId('input_manual_id')->nullable()->constrained('input_manual')->onDelete('cascade');
            $table->foreignId('template_id')->constrained('template_surat')->onDelete('cascade');
            $table->string('nomor_surat', 100)->nullable();
            $table->string('judul')->nullable();
            $table->text('isi')->nullable();
            $table->string('file_generated')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};