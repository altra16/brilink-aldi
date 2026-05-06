<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_trace');
            $table->decimal('debit', 15, 2)->nullable(); // Uang masuk ke cash
            $table->decimal('kredit', 15, 2)->nullable(); // Uang masuk ke rekening
            $table->decimal('laba', 15, 2)->default(0);   // Laba dari transaksi
            $table->decimal('saldo_cash', 15, 2);         // Saldo cash
            $table->decimal('saldo_rekening', 15, 2);     // Saldo rekening
            $table->decimal('total_saldo', 15, 2);        // Total saldo (cash + rekening)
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
        Schema::dropIfExists('transaksis');
    }
}
