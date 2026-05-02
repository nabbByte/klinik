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
        Schema::create('headers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasiens_id')->constrained('pasiens')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('users_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->datetime('tanggal');
            $table->integer('subtotal')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('headers');
    }
};
