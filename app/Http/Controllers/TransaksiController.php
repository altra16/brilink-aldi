<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\SaldoAwal;
use App\Models\JenisTransaksi;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use DataTables;

class TransaksiController extends Controller
{
    public function index()
    {
        // Ambil tanggal hari ini
        $tanggalHariIni = Carbon::today()->toDateString();

        // Periksa apakah saldo awal sudah diatur untuk hari ini
        $saldoAwal = SaldoAwal::where('tanggal', $tanggalHariIni)->first();
        if (!$saldoAwal) {
            // Jika saldo awal belum ada, arahkan pengguna ke halaman form saldo awal
            Alert::error('Saldo awal belum diinput untuk hari ini', 'Silakan input saldo awal terlebih dahulu');
            return redirect()->route('set-saldo-awal');
        }

        // Filter transaksi hanya untuk hari ini
        $transaksi = Transaksi::with('jenisTransaksi')
            ->whereDate('created_at', $tanggalHariIni) // Pastikan 'created_at' adalah kolom tanggal di tabel transaksi
            ->get();

        return view('transaksi.index', compact('transaksi'));
    }

    // Fungsi untuk mengatur dan menyimpan saldo awal harian
    public function setSaldoAwal(Request $request)
    {
        $request->validate([
            'saldoAwalCash' => 'required|string',
            'saldoAwalRekening' => 'required|string',
        ]);

        // Remove "Rp" and dots from input to save as numbers
        $saldoAwalCash = str_replace(['Rp', '.', ' '], '', $request->input('saldoAwalCash')) ?: 0;
        $saldoAwalRekening = str_replace(['Rp', '.', ' '], '', $request->input('saldoAwalRekening')) ?: 0;

        $tanggalHariIni = Carbon::today()->toDateString();

        // Menyimpan atau memperbarui saldo awal untuk hari ini di database
        SaldoAwal::updateOrCreate(
            ['tanggal' => $tanggalHariIni],
            [
                'saldo_cash' => $saldoAwalCash,
                'saldo_rekening' => $saldoAwalRekening,
            ]
        );

        Alert::success('Sukses', 'Saldo Awal Berhasil Ditambahkan');
        return redirect('/transaksi')->with('success', 'Saldo awal berhasil diset untuk hari ini.');
    }

    private function getSaldoAwal()
    {
        $tanggalHariIni = Carbon::today()->toDateString();
        return SaldoAwal::where('tanggal', $tanggalHariIni)->first();
    }

     // Menampilkan form untuk set saldo awal harian atau pesan jika sudah diinput
    public function showSetSaldoAwalForm()
    {
        $tanggalHariIni = Carbon::today()->toDateString();
        $saldoAwal = SaldoAwal::where('tanggal', $tanggalHariIni)->first();

        return view('transaksi.set-saldo-awal', ['saldoSudahDiinput' => !is_null($saldoAwal)]);
    }

    // Menampilkan form edit saldo awal
    public function editSaldoAwalForm()
    {
        $tanggalHariIni = Carbon::today()->toDateString();
        $saldoAwal = SaldoAwal::where('tanggal', $tanggalHariIni)->first();

        if (!$saldoAwal) {
            return redirect()->route('set-saldo-awal')->with('error', 'Saldo awal belum diinput untuk hari ini.');
        }

        return view('transaksi.edit-saldo-awal', compact('saldoAwal'));
    }

    // Mengupdate saldo awal yang sudah dimasukkan
    public function updateSaldoAwal(Request $request)
    {
        $request->validate([
            'saldoAwalCash' => 'required|string',
            'saldoAwalRekening' => 'required|string',
        ]);

        // Remove "Rp" and dots from input to save as numbers
        $saldoAwalCash = str_replace(['Rp', '.', ' '], '', $request->input('saldoAwalCash')) ?: 0;
        $saldoAwalRekening = str_replace(['Rp', '.', ' '], '', $request->input('saldoAwalRekening')) ?: 0;

        $tanggalHariIni = Carbon::today()->toDateString();
        $saldoAwal = SaldoAwal::where('tanggal', $tanggalHariIni)->first();

        if ($saldoAwal) {
            // Update saldo awal
            $saldoAwal->update([
                'saldo_cash' => $saldoAwalCash,
                'saldo_rekening' => $saldoAwalRekening
            ]);

            return redirect('/transaksi')->with('success', 'Saldo awal berhasil diperbarui.');
        } else {
            return redirect()->route('set-saldo-awal')->with('error', 'Saldo awal belum diinput untuk hari ini.');
        }
    }

    
    // Menampilkan form untuk membuat transaksi baru
    public function create()
    {
        $jenisTransaksi = JenisTransaksi::all();
        return view('transaksi.create', compact('jenisTransaksi'));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'no_trace' => 'nullable',
            'jenis_transaksi_id' => 'required|exists:jenis_transaksis,id',
            'debit' => 'nullable|string',
            'kredit' => 'nullable|string',
            'laba' => 'nullable|string',
        ]);

        // Remove "Rp" and dots from input to save as numbers
        $debit = str_replace(['Rp', '.', ' '], '', $request->input('debit')) ?: 0;
        $kredit = str_replace(['Rp', '.', ' '], '', $request->input('kredit')) ?: 0;
        $laba = str_replace(['Rp', '.', ' '], '', $request->input('laba')) ?: 0;

        $saldoAwal = $this->getSaldoAwal();
        if (!$saldoAwal) {
            return redirect('/form_saldo_awal')
                ->with('error', 'Please set initial balance for today first.');
        }

        // Mendapatkan transaksi terakhir jika ada
        $lastTransaction = Transaksi::latest()->first();

        // Gunakan saldo awal jika ini transaksi pertama untuk hari tersebut
        if ($lastTransaction && Carbon::parse($lastTransaction->created_at)->isToday()) {
            // Jika ada transaksi di hari yang sama, ambil saldo terakhir
            $saldoCash = $lastTransaction->saldo_cash;
            $saldoRekening = $lastTransaction->saldo_rekening;
        } else {
            // Jika tidak ada transaksi di hari yang sama, gunakan saldo awal
            $saldoCash = $saldoAwal->saldo_cash;
            $saldoRekening = $saldoAwal->saldo_rekening;
        }

        // Konversi nilai debit, kredit, dan laba menjadi integer agar tidak terjadi kesalahan tipe data
        $debit = (int) $debit;
        $kredit = (int) $kredit;
        $laba = (int) $laba;

        // Kalkulasi saldo
        if ($debit > 0) {
            $saldoCash += $debit + $laba;
            $saldoRekening -= $debit;
        }

        if ($kredit > 0) {
            $saldoCash -= $kredit;
            $saldoCash += $laba;
            $saldoRekening += $kredit;
        }

        $totalSaldo = $saldoCash + $saldoRekening;

        // Menyimpan transaksi ke dalam database
        $transaksi = Transaksi::create([
            'no_trace' => $request->input('no_trace'),
            'jenis_transaksi_id' => $request->input('jenis_transaksi_id'),
            'debit' => $debit,
            'kredit' => $kredit,
            'laba' => $laba,
            'saldo_cash' => $saldoCash,
            'saldo_rekening' => $saldoRekening,
            'total_saldo' => $totalSaldo,
        ]);

        Alert::success('Sukses', 'Data Berhasil Ditambahkan');
        return redirect('/transaksi')->with('success', 'Transaksi berhasil ditambahkan.');
    }


    // Menampilkan form untuk mengedit transaksi
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $jenisTransaksi = JenisTransaksi::all(); // Add this line
        return view('transaksi.edit', compact('transaksi', 'jenisTransaksi'));
    }

    // Mengupdate transaksi
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'no_trace' => 'nullable',
            'jenis_transaksi_id' => 'required|exists:jenis_transaksis,id',
            'debit' => 'nullable|string',
            'kredit' => 'nullable|string',
            'laba' => 'nullable|string',
        ]);

        // Remove formatting and convert to numeric
        $debit = str_replace(['Rp', '.', ' '], '', $request->input('debit')) ?: 0;
        $kredit = str_replace(['Rp', '.', ' '], '', $request->input('kredit')) ?: 0;
        $laba = str_replace(['Rp', '.', ' '], '', $request->input('laba')) ?: 0;

        // Find all subsequent transactions
        $subsequentTransactions = Transaksi::where('id', '>', $transaksi->id)
            ->orderBy('id', 'asc')
            ->get();

        // Find the previous transaction
        $previousTransaction = Transaksi::where('id', '<', $transaksi->id)
            ->orderBy('id', 'desc')
            ->first();

        // If no previous transaction, use initial balance
        $saldoCash = $previousTransaction ? $previousTransaction->saldo_cash : $this->getSaldoAwal()->saldo_cash;
        $saldoRekening = $previousTransaction ? $previousTransaction->saldo_rekening : $this->getSaldoAwal()->saldo_rekening;

        // Reverse the impact of the current transaction
        if ($transaksi->debit > 0) {
            $saldoCash -= $transaksi->debit + $transaksi->laba;
            $saldoRekening += $transaksi->debit;
        }

        if ($transaksi->kredit > 0) {
            $saldoCash += $transaksi->kredit;
            $saldoCash -= $transaksi->laba;
            $saldoRekening -= $transaksi->kredit;
        }

        // Apply new transaction's impact
        if ($debit > 0) {
            $saldoCash += $debit + $laba;
            $saldoRekening -= $debit;
        }

        if ($kredit > 0) {
            $saldoCash -= $kredit;
            $saldoCash += $laba;
            $saldoRekening += $kredit;
        }

        // Recalculate subsequent transactions
        foreach ($subsequentTransactions as $subsequentTransaction) {
            // Adjust subsequent transaction balances based on the changes
            if ($subsequentTransaction->debit > 0) {
                $saldoCash += $subsequentTransaction->debit + $subsequentTransaction->laba;
                $saldoRekening -= $subsequentTransaction->debit;
            }

            if ($subsequentTransaction->kredit > 0) {
                $saldoCash -= $subsequentTransaction->kredit;
                $saldoCash += $subsequentTransaction->laba;
                $saldoRekening += $subsequentTransaction->kredit;
            }

            $subsequentTransaction->saldo_cash = $saldoCash;
            $subsequentTransaction->saldo_rekening = $saldoRekening;
            $subsequentTransaction->total_saldo = $saldoCash + $saldoRekening;
            $subsequentTransaction->save();
        }

        // Update transaction details
        $transaksi->no_trace = $request->input('no_trace');
        $transaksi->jenis_transaksi_id = $request->input('jenis_transaksi_id');
        $transaksi->debit = $debit;
        $transaksi->kredit = $kredit;
        $transaksi->laba = $laba;

        // Update saldo
        $transaksi->saldo_cash = $saldoCash;
        $transaksi->saldo_rekening = $saldoRekening;
        $transaksi->total_saldo = $saldoCash + $saldoRekening;

        $transaksi->save();

        Alert::success('Sukses', 'Data Berhasil Diubah');
        return redirect('/transaksi')->with('success', 'Transaksi berhasil diubah.');
    }

    // Menghapus transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $transaksi->delete();

        Alert::success('Sukses', 'Data Berhasil Dihapus');
        return redirect('/transaksi');
    }
}
