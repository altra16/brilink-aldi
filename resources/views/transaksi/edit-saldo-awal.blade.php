@extends('layouts.app')
@section('content')
<h3>Edit Saldo Awal</h3>

<form action="{{ route('update-saldo-awal') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="saldoAwalCash">Saldo Awal Cash:</label>
        <input type="text" name="saldoAwalCash" value="{{ 'Rp ' . number_format($saldoAwal->saldo_cash, 0, ',', '.') }}" class="form-control" id="saldoAwalCash" oninput="formatCurrency(this)" required>
    </div>

    <div class="mb-3">
        <label for="saldoAwalRekening">Saldo Awal Rekening:</label>
        <input type="text" name="saldoAwalRekening" value="{{ 'Rp ' . number_format($saldoAwal->saldo_rekening, 0, ',', '.') }}" class="form-control" id="saldoAwalRekening" oninput="formatCurrency(this)" required>
    </div>

    <button class="btn btn-primary" type="submit">Update Saldo Awal</button>
</form>

@endsection

@section('scripts')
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
