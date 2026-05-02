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
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_obat_id')->constrained('kategori_obats')->onDelete('restrict')->onUpdate('cascade');
            $table->string('nama',255);
            $table->integer('harga')->unsigned();
            $table->integer('stok')->unsigned();
            $table->enum('satuan', ['tablet', 'kapsul', 'sirup']);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
