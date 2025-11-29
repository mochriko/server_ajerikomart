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
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('qty');
            $table->timestamps();
        });

        Schema::create('barang_in', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id')->index();
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            $table->timestamp('tgl_masuk')->useCurrent();
            $table->integer('qty');
            $table->timestamps();
        });

        Schema::create('barang_out', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id')->index();
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            $table->timestamp('tgl_keluar')->useCurrent();
            $table->integer('qty');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
        Schema::dropIfExists('barang_in');
        Schema::dropIfExists('barang_out');
    }
};
