<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSparepartTypesTable extends Migration
{
    public function up()
    {
        Schema::create('sparepart_types', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150)->unique();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('model_cocok', 50)->nullable();
            $table->boolean('berseri')->default(false);
            // kosong berarti jenis ini tidak usah ditandai menipis
            $table->unsignedInteger('batas_minimum')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sparepart_types');
    }
}
