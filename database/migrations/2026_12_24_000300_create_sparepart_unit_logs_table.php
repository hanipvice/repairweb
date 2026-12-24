<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSparepartUnitLogsTable extends Migration
{
    public function up()
    {
        // Riwayat hanya ditambah, tidak pernah diubah, jadi tidak ada updated_at.
        Schema::create('sparepart_unit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sparepart_unit_id')->index();
            $table->string('dari_status', 20)->nullable();
            $table->string('ke_status', 20);
            $table->string('sebab', 20)->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sparepart_unit_logs');
    }
}
