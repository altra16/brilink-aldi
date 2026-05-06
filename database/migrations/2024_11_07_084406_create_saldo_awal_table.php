<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaldoAwalTable extends Migration
{
    public function up()
    {
        Schema::create('saldo_awal', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique(); // Tanggal untuk saldo awal
            $table->decimal('saldo_cash', 15, 2); // Saldo awal cash
            $table->decimal('saldo_rekening', 15, 2); // Saldo awal rekening
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('saldo_awal');
    }
}
