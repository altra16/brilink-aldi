<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_trace',
        'jenis_transaksi_id', // tambahkan relasi ini
        'debit',
        'kredit',
        'laba',
        'saldo_cash',
        'saldo_rekening',
        'total_saldo',
    ];

    public function jenisTransaksi()
    {
        return $this->belongsTo(JenisTransaksi::class, 'jenis_transaksi_id');
    }
}
