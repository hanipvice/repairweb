<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllproductTable extends Migration
{
    public function up()
    {
        Schema::create('allproduct', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idbrand')->nullable();
            $table->text('Brand');
            $table->unsignedBigInteger('idproduct')->nullable();
            $table->text('MERK');
            $table->text('NAMA ITEM');
            $table->text('Serial Number');
            $table->text('Warranty Date')->nullable();
            $table->text('MITRA')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('allproduct');
    }
}
