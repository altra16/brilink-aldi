<table>
    <tr>
        <td colspan="9">LAPORAN TRANSAKSI AGEN BRILINK</td>
    </tr>
    <tr>
        <td colspan="9">
            Periode:
            {{ $start ? \Carbon\Carbon::parse($start)->format('d-m-Y') : '-' }}
            s/d
            {{ $end ? \Carbon\Carbon::parse($end)->format('d-m-Y') : '-' }}
        </td>
    </tr>
</table>

<br>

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
            <td>{{ $item->debit }}</td>
            <td>{{ $item->kredit }}</td>
            <td>{{ $item->laba }}</td>
            <td>{{ $item->saldo_cash }}</td>
            <td>{{ $item->saldo_rekening }}</td>
            <td>{{ $item->total_saldo }}</td>
        </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <td colspan="3"><b>TOTAL</b></td>
            <td>{{ $riwayat->sum('debit') }}</td>
            <td>{{ $riwayat->sum('kredit') }}</td>
            <td></td>
            <td></td>
            <td></td>
            <td>{{ $riwayat->sum('total_saldo') }}</td>
        </tr>

        <tr>
            <td colspan="8"><b>TOTAL LABA</b></td>
            <td>{{ $riwayat->sum('laba') }}</td>
        </tr>
    </tfoot>
</table>