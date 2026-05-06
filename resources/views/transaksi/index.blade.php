@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
@endsection

@section('scripts')
    <!-- Tambahkan jQuery dan DataTables -->
    @include('sweetalert::alert')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Inisialisasi DataTables dengan Filter -->
    <script>
        $(document).ready(function () {
            $('#transaksi-table').DataTable();
        });
    </script>
@endsection

@section('content')
    <h1>Daftar Transaksi</h1>
    <a href="/create" class="btn btn-primary mb-3">Tambah Transaksi Baru</a>

    <table class="table table-bordered" id="transaksi-table">
    <thead>
        <tr>
            <th>No Trace</th>
            <th>Jenis Transaksi</th>
            <th>Debit</th>
            <th>Kredit</th>
            <th>Laba</th>
            <th>Saldo Cash</th>
            <th>Saldo Rekening</th>
            <th>Total Saldo</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transaksi as $transaksi)
            <tr>
                <td>{{ $transaksi->no_trace }}</td>
                <td>{{ $transaksi->jenisTransaksi->nama_jenis ?? 'Tidak Diketahui' }}</td>
                <td>Rp {{ number_format($transaksi->debit, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->kredit, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->laba, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->saldo_cash, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->saldo_rekening, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->total_saldo, 0, ',', '.') }}</td>
                <td>
                    <a href="/edit/{{$transaksi->id}}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/transaksi_hapus/{{$transaksi->id}}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
