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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('headers_id')->constrained('headers')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('obats_id')->constrained('obats')->onDelete('restrict')->onUpdate('cascade');
            $table->integer('jumlah')->unsigned();
            $table->integer('harga')->unsigned();
            $table->integer('total')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
