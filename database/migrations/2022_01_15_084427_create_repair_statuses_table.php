<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dibangkitkan ulang dari skema yang berjalan. Versi sebelumnya menggambarkan
 * rancangan awal yang sudah lama ditinggalkan, sehingga php artisan migrate
 * dari nol menghasilkan tabel yang tidak cocok dengan aplikasi.
 *
 * Kolom deleted_at sengaja tidak disertakan di sini karena ditambahkan oleh
 * migration add_deleted_at_to_* yang berjalan setelahnya.
 */
class CreateRepairStatusesTable extends Migration
{
    public function up()
    {
        Schema::create('repair_statuses', function (Blueprint $table) {
            $table->id();
            $table->text('status');
            $table->text('background_color');
            $table->text('color');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
            $table->string('repair_statusescol', 45)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('repair_statuses');
    }
}
