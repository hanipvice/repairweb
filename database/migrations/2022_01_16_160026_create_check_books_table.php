<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCheckBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('check_books', function (Blueprint $table) {
            $table->id();
            $table->text('customer_name');
            $table->text('pic_name');
            $table->string('pic_no',20);
            $table->string('problem_desc',100);
            $table->string('action_plan',80);
            $table->date('target_date_completion');
            $table->date('date_departure');
            $table->date('date_arrival');
            $table->string('proggress_remark',100);
            $table->date('actual_date_completion');
            $table->date('check_out_date');
            $table->foreignId('officer_id')->constrained('officers');
            $table->foreignId('product_id')->constrained('product');
            $table->foreignId('repair_category_id')->constrained('repair_categories');
            $table->foreignId('repair_status_id')->constrained('repair_statuses');
            $table->text('payment_status');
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
        Schema::dropIfExists('check_books');
    }
}
