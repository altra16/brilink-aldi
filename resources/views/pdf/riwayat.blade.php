<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
        }

        th, td {
            border: 1px solid #000;
            padding: 3px;
        }

        th {
            background-color: #f0f0f0;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Anti kepotong */
        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        /* Biar kolom panjang tidak rusak */
        td:nth-child(3) {
            width: 120px;
            word-break: break-word;
        }

        .summary-row {
            font-weight: bold;
            background-color: #e0e0e0;
        }

        .summary-total-laba {
            font-weight: bold;
            background-color: #ffe699;
        }
    </style>
</head>
<body>

    <div class="title">LAPORAN TRANSAKSI AGEN BRILINK</div>

    <div class="periode">
        Periode: {{ $start_date ? \Carbon\Carbon::parse($start_date)->format('d-m-Y') : '-' }}
        s/d
        {{ $end_date ? \Carbon\Carbon::parse($end_date)->format('d-m-Y') : '-' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No Trace</th>
                <th>Tanggal</th>
                <th>Jenis Transaksi</th>
                <th>Debit</th>
                <th>Kredit</th>
                <th>Laba</th>
                <th>Saldo Cash</th>
                <th>Saldo Rekening</th>
                <th>Total Saldo</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($riwayat as $item)
            <tr>
                <td>{{ $item->no_trace }}</td>
                <td>{{ $item->created_at->format('d-m-Y') }}</td>
                <td>{{ $item->jenisTransaksi->nama_jenis ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->debit, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->kredit, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->laba, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->saldo_cash, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->saldo_rekening, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->total_saldo, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="summary-row">
                <td colspan="3" align="center">TOTAL</td>
                <td class="text-right">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-right">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</td>
            </tr>

            <tr class="summary-total-laba">
                <td colspan="8" align="center">TOTAL LABA</td>
                <td class="text-right">Rp {{ number_format($totalLaba, 0, ',', '.') }}</td>
            </tr>
        </tfoot>

    </table>

</body>
</html>