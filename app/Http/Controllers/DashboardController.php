<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\SaldoAwal;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $tanggalHariIni = Carbon::today()->toDateString();

        // Ambil saldo awal hari ini
        $saldoAwal = SaldoAwal::where('tanggal', $tanggalHariIni)->first();

        // Transaksi terakhir hari ini
        $transaksiTerakhir = Transaksi::whereDate('created_at', $tanggalHariIni)
            ->latest()
            ->first();

        // Jika tidak ada transaksi, gunakan saldo awal
        $saldoCash = $transaksiTerakhir->saldo_cash ?? $saldoAwal->saldo_cash ?? 0;
        $saldoRekening = $transaksiTerakhir->saldo_rekening ?? $saldoAwal->saldo_rekening ?? 0;

        // Hitung total saldo
        $totalSaldo = $saldoCash + $saldoRekening;

        // Total laba hari ini
        $totalLaba = Transaksi::whereDate('created_at', $tanggalHariIni)->sum('laba');

        return view('dashboard', compact('saldoCash', 'saldoRekening', 'totalSaldo', 'totalLaba'));
    }

    public function getMonthlyTransactions($year)
    {
        $data = Transaksi::selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', $year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Siapkan array dengan 12 elemen, diisi 0 terlebih dahulu
        $result = array_fill(0, 12, 0);

        // Isi data yang sebenarnya
        foreach ($data as $item) {
            // Kurangi 1 karena array dimulai dari index 0
            $result[$item->bulan - 1] = $item->jumlah;
        }

        return response()->json($result);
    }
}
