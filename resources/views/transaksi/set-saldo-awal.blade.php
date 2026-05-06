@extends('layouts.app')

@section('scripts')
    @include('sweetalert::alert')
    <script>
        function formatCurrency(input) {
            // Hapus semua karakter non-digit
            let value = input.value.replace(/[^,\d]/g, '');

            // Pisahkan angka dan format
            let parts = value.split(',');
            let sisa = parts[0].length % 3;
            let rupiah = parts[0].substr(0, sisa);
            let ribuan = parts[0].substr(sisa).match(/\d{3}/gi);

            // Gabungkan hasil format
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            input.value = 'Rp ' + (parts[1] !== undefined ? rupiah + ',' + parts[1] : rupiah);
        }
    </script>
@endsection

@section('content')
@if($saldoSudahDiinput)
    <h1>Saldo Awal</h1>

    <p>Saldo awal sudah dimasukkan untuk hari ini.</p>
    <a href="/edit_saldo_awal">Edit Saldo Awal</a>
@else
    <h1>Saldo Awal</h1>
    <form action="{{ url('/transaksi/set-saldo-awal') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="saldoAwalCash">Saldo Awal Cash:</label>
            <input class="form-control" type="text" id="saldoAwalCash" name="saldoAwalCash" oninput="formatCurrency(this)" required
            >
        </div>
        <div class="mb-3">
            <label for="saldoAwalRekening">Saldo Awal Rekening:</label>
            <input class="form-control" type="text" id="saldoAwalRekening" name="saldoAwalRekening" oninput="formatCurrency(this)" required
            >
        </div>

        <button class="btn btn-primary" type="submit">Simpan</button>
    </form>
@endif
@endsection


