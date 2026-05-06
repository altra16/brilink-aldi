@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#transaksi-table').DataTable({
                columnDefs: [{
                    targets: '_all',
                    visible: true
                }]
            });

            // Inisialisasi date range picker
            $('#start-date, #end-date').on('change', function() {
                var startDate = $('#start-date').val();
                var endDate = $('#end-date').val();
                
                if (startDate && endDate) {
                    window.location.href = "{{ route('riwayat.filter') }}?start_date=" + startDate + "&end_date=" + endDate;
                }
            });
        });
    </script>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Transaksi</h1>
        <div>
            <a href="{{ route('riwayat.export', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="btn btn-success me-2">
                Export Excel
            </a>
            <a href="{{ route('riwayat.export-pdf', ['start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="btn btn-danger">
                Export PDF
            </a>
        </div>
    </div>

    <div class="filter-section mb-4">
        <label>Dari Tanggal:</label>
        <input type="date" id="start-date" class="form-control" value="{{ request('start_date') }}">
        <label>Sampai Tanggal:</label>
        <input type="date" id="end-date" class="form-control" value="{{ request('end_date') }}">
    </div>

    <table class="table table-bordered" id="transaksi-table">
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
                    <td>{{ $item->jenisTransaksi->nama_jenis ?? 'Tidak Diketahui' }}</td>
                    <td>Rp {{ number_format($item->debit, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->kredit, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->laba, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->saldo_cash, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->saldo_rekening, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_saldo, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection