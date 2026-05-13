<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_no',20)->unique();
            $table->date('wo_date');
            $table->string('company_address',200);
            $table->integer('service_price');
            $table->integer('total_parts_price');
            $table->string('shipment_address',200)->nullable();
            $table->integer('shipment_price')->nullable();
            $table->integer('insurance_price')->nullable();
            $table->integer('packing_price')->nullable();
            $table->integer('grand_total');
            $table->foreignId('officer_id')->constrained('officers');
            $table->text('shipment_type');
            $table->foreignId('work_order_status_id')->constrained('work_order_statuses');
            $table->text('approve_pic_name')->nullable();
            $table->string('approve_pic_email',50)->nullable();
            $table->text('approve_pic_mobile')->nullable();
            $table->text('invoice_status')->nullable();
            $table->string('invoice_number',20)->nullable();
            $table->foreignId('checkbook_id')->constrained('check_books');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('work_orders');
    }
}
