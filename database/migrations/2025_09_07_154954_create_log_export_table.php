<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('log_export', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penerima_id');
            $table->unsignedBigInteger('template_id');
            $table->string('file_path', 255); // hasil export
            $table->timestamps();

            $table->foreign('penerima_id')->references('id')->on('penerima')->onDelete('cascade');
            $table->foreign('template_id')->references('id')->on('template_surat')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_export');
    }
};
