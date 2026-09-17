<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNamaItemTables extends Migration
{
    public function up()
    {
        // Dirujuk kolom nama_item_id pada tabel sendun dan tumtec.
        foreach (['sendun_nama_item', 'tumtec_nama_item'] as $nama) {
            Schema::create($nama, function (Blueprint $table) {
                $table->id();
                $table->text('nama_item');
                $table->timestamp('created_at')->nullable()->useCurrent();
                $table->timestamp('updated_at')->nullable()->useCurrent();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('tumtec_nama_item');
        Schema::dropIfExists('sendun_nama_item');
    }
}
