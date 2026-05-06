<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Exports\RiwayatExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('jenisTransaksi');

        // Filter tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $riwayat = $query->get();

        return view('riwayat.riwayat', [
            'riwayat' => $riwayat,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);
    }

    public function export(Request $request)
    {
        $query = Transaksi::with('jenisTransaksi');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $riwayat = $query->get();
        $filename = 'laporan-transaksi-' . now()->format('YmdHis') . '.xlsx';

        return Excel::download(
            new RiwayatExport($riwayat, $request->start_date, $request->end_date),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with('jenisTransaksi');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $riwayat = $query->get();

        // Hitung total
        $totalDebit  = $riwayat->sum('debit');
        $totalKredit = $riwayat->sum('kredit');
        $totalSaldo  = $riwayat->sum('total_saldo');
        $totalLaba   = $riwayat->sum('laba');

        // Load PDF + FIX landscape biar gak kepotong
        $pdf = Pdf::loadView('pdf.riwayat', [
                'riwayat'     => $riwayat,
                'start_date'  => $request->start_date,
                'end_date'    => $request->end_date,
                'totalDebit'  => $totalDebit,
                'totalKredit' => $totalKredit,
                'totalSaldo'  => $totalSaldo,
                'totalLaba'   => $totalLaba,
            ])
            ->setPaper('a4', 'landscape'); // 🔥 ini yang penting

        $filename = 'laporan-transaksi-' . now()->format('YmdHis') . '.pdf';

        return $pdf->download($filename);
    }
}
