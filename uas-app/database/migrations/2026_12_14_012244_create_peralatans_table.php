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
        Schema::create('peralatans', function (Blueprint $table) {
            $table->id("id")->primary();
            $table->char("kode_alat", 4)->unique();
            $table->string("nama_alat", 30);
            $table->string("kategori", 20);
            $table->integer("stok");
            $table->enum("kondisi", ["baik", "rusak_ringan"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peralatans');
    }
};
