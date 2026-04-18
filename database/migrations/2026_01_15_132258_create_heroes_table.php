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
    Schema::create('heroes', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable(); // Judul Slide
        $table->text('desc')->nullable();    // Deskripsi singkat
        $table->string('image');             // Path gambar
        $table->string('link')->nullable();  // Link tombol
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
