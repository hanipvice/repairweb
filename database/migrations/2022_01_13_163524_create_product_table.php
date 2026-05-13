<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->text('unit_sn',20)->unique();
            $table->text('battery_sn',20)->unique()->nullable();
            $table->text('adaptors',20)->unique()->nullable();
            $table->text('model',10);
            $table->date('warranty_exp_date');
            $table->text('others',50);
            $table->date('check_in_date');
            $table->foreignId('officer_id')->constrained('officers');
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('type_id')->constrained('types');
            $table->text('status',10);
            $table->text('warranty_status',50);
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
        Schema::dropIfExists('product');
    }
}
