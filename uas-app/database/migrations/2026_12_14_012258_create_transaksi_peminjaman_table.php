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
        Schema::create('transaksi_peminjaman', function (Blueprint $table) {
            $table->id("id")->primary();
            $table->foreignId("user_id");
            $table->foreignId("peralatan_id");
            $table->integer("jumlah");
            $table->dateTime("tanggal_pinjam");
            $table->dateTime("tanggal_kembali")->nullable();
            $table->enum("status", ["dipinjam", "dikembalikan"]);
            $table->timestamps();

            // Foreign Key ke User
            $table->foreign("user_id")
                -> references("id")
                -> on("users")
                -> restrictOnDelete()
                -> cascadeOnUpdate();

            // Foreign Key ke Peralatan
            $table->foreign("peralatan_id")
                -> references("id")
                -> on("peralatans")
                -> restrictOnDelete()
                -> cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_peminjaman');
    }
};
