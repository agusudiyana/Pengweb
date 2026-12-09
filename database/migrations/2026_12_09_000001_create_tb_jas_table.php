<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tb_jas')) {
            Schema::create('tb_jas', function (Blueprint $table): void {
                $table->integer('id_jas', true);
                $table->string('Nama_jas', 100);
                $table->string('foto', 255);
                $table->string('kategori', 50)->default('Formal');
                $table->string('Ukuran_jas', 50);
                $table->string('Warna_jas', 50);
                $table->float('Harga_sewa');
                $table->integer('Stok');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_jas');
    }
};
