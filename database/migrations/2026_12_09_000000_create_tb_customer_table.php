<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel tb_customer jika belum tersedia.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tb_customer')) {
            Schema::create('tb_customer', function (Blueprint $table): void {
                $table->integer('id_customer', true);
                $table->string('nama_customer', 200);
                $table->string('no_hp', 30);
                $table->string('KTP', 255)->nullable();
            });
        }
    }

    /**
     * Batalkan migrasi dengan menghapus tabel tb_customer.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_customer');
    }
};
