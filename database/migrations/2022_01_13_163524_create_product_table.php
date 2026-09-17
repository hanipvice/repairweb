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
class CreateProductTable extends Migration
{
    public function up()
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('allproduct_id')->nullable()->default(0);
            $table->text('unit_sn');
            $table->text('warranty_exp_date')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('warranty_status_id');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product');
    }
}
