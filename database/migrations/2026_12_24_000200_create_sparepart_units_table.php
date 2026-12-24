<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSparepartUnitsTable extends Migration
{
    public function up()
    {
        // Satu baris per unit fisik; stok adalah jumlah baris berstatus di_lemari.
        Schema::create('sparepart_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sparepart_type_id')->index();
            $table->string('serial', 100)->nullable();
            $table->string('status', 20)->index();
            $table->string('sebab_keluar', 20)->nullable();
            // tanpa foreign key: Check Book yang hilang tidak boleh menjatuhkan baris stok
            $table->unsignedBigInteger('check_book_id')->nullable()->index();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('diambil_oleh')->nullable();
            $table->timestamp('diambil_pada')->nullable();
            $table->date('masuk_pada')->nullable();
            $table->timestamps();

            // dipakai tiap perhitungan stok
            $table->index(['sparepart_type_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('sparepart_units');
    }
}
