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

        Schema::create('penerimaan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id')->index();
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            $table->string('supplier');
            $table->unsignedBigInteger('penerima_id')->index();
            $table->foreign('penerima_id')->references('id')->on('staff')->onDelete('cascade');
            $table->timestamp('tgl_masuk')->useCurrent();
            $table->integer('qty');
            $table->timestamps();
        });

        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id')->index();
            $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
            $table->timestamp('tgl_keluar')->useCurrent();
            $table->string('tujuan');
            $table->unsignedBigInteger('pengirim_id')->index();
            $table->foreign('pengirim_id')->references('id')->on('staff')->onDelete('cascade');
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
