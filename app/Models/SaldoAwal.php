<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoAwal extends Model
{
    use HasFactory;

    protected $table = 'saldo_awal';
    
    protected $fillable = [
        'tanggal',
        'saldo_cash',
        'saldo_rekening'
    ];
}
