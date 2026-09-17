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
class CreateWorkOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('checkbook_id')->nullable();
            $table->text('wo_no')->nullable();
            $table->text('wo_date')->nullable();
            $table->unsignedBigInteger('prepared_by_id')->default(0);
            $table->text('company_address')->nullable();
            $table->text('shipment_address_if_different')->nullable();
            $table->text('approve_pic_name')->nullable();
            $table->text('approve_pic_email')->nullable();
            $table->text('approve_pic_mobile')->nullable();
            $table->text('service_price')->nullable();
            $table->text('domestic_shipment_price')->nullable();
            $table->text('domestic_shipment_description')->nullable();
            $table->text('foreign_shipment_price')->nullable();
            $table->text('foreign_shipment_description')->nullable();
            $table->text('total_service')->nullable();
            $table->text('part_1_name')->nullable();
            $table->text('part_1_price')->nullable();
            $table->text('part_2_name')->nullable();
            $table->text('part_2_price')->nullable();
            $table->text('part_3_name')->nullable();
            $table->text('part_3_price')->nullable();
            $table->text('part_4_name')->nullable();
            $table->text('part_4_price')->nullable();
            $table->text('total_parts')->nullable();
            $table->text('grand_total')->nullable();
            $table->text('email_to')->nullable();
            $table->text('invoice_status')->nullable();
            $table->text('invoice_number')->nullable();
            $table->unsignedBigInteger('payment_status_id_old')->default(0);
            $table->integer('sendemail')->nullable()->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_orders');
    }
}
