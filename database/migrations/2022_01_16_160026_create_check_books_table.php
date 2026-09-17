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
class CreateCheckBooksTable extends Migration
{
    public function up()
    {
        Schema::create('check_books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('checkbook_id')->default(0);
            $table->text('check_in_date')->nullable();
            $table->text('pic_name')->nullable();
            $table->text('pic_no')->nullable();
            $table->text('battery_sn')->nullable();
            $table->text('adaptors')->nullable();
            $table->text('others')->nullable();
            $table->text('problem_desc')->nullable();
            $table->text('action_plan')->nullable();
            $table->text('arccountsplicer')->nullable();
            $table->text('target_date_completion')->nullable();
            $table->text('date_departure')->nullable();
            $table->text('date_arrival')->nullable();
            $table->text('proggress_remark')->nullable();
            $table->text('actual_date_completion')->nullable();
            $table->text('check_out_date')->nullable();
            $table->text('work_order_approved_date')->nullable();
            $table->unsignedBigInteger('received_by_id')->default(0);
            $table->unsignedBigInteger('officer_id')->default(0);
            $table->bigInteger('product_id')->nullable();
            $table->unsignedBigInteger('allproduct_id')->default(0);
            $table->unsignedBigInteger('type_id')->nullable();
            $table->bigInteger('warranty_status_id')->nullable();
            $table->unsignedBigInteger('repair_category_id')->default(0);
            $table->unsignedBigInteger('repair_status_id')->default(0);
            $table->unsignedBigInteger('payment_status_id')->default(0);
            $table->unsignedBigInteger('work_order_status_id')->default(0);
            $table->text('invoice_no')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
            $table->index('officer_id', 'check_books_officer_id_foreign');
            $table->index('product_id', 'check_books_product_id_foreign');
            $table->index('repair_category_id', 'check_books_repair_category_id_foreign');
            $table->index('repair_status_id', 'check_books_repair_status_id_foreign');
        });
    }

    public function down()
    {
        Schema::dropIfExists('check_books');
    }
}
