<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanBooksTable extends Migration
{
    public function up()
    {
        // Tabel ini memang tidak punya deleted_at; SoftDeletes pada model
        // LoanBook juga dinonaktifkan.
        Schema::create('loan_books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loanbook_id')->default(0);
            $table->integer('allproduct_id')->nullable();
            $table->unsignedBigInteger('type_id')->nullable()->default(0);
            $table->text('kelengkapan');
            $table->text('peminjam')->nullable();
            $table->text('peminjam_date')->nullable();
            $table->text('pengirim')->nullable();
            $table->text('kembali_date')->nullable();
            $table->text('penerima')->nullable();
            $table->unsignedBigInteger('loan_status_id')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loan_books');
    }
}
