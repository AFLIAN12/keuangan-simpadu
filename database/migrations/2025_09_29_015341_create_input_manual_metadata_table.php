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
        Schema::create('input_manual_metadata', function (Blueprint $table) {
            $table->id();
            $table->foreignId('input_manual_id')->constrained('input_manual')->onDelete('cascade');
            $table->string('key_name');
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_manual_metadata');
    }
};