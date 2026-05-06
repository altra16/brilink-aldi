@extends('layouts.app')

@section('content')
    <h1>Edit Transaksi</h1>

    <form action="/update/{{ $transaksi->id }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>No Trace</label>
            <input type="text" name="no_trace" value="{{ $transaksi->no_trace }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Jenis Transaksi</label>
            <select class="form-control" name="jenis_transaksi_id" required>
                <option value="{{ $transaksi->jenis_transaksi_id }}" hidden>
                    {{ $transaksi->jenisTransaksi->nama_jenis }}
                </option>
                @foreach ($jenisTransaksi as $jenis)
                    <option value="{{ $jenis->id }}" 
                        {{ $transaksi->jenis_transaksi_id == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Debit</label>
            <input type="text" id="debit" name="debit" 
                   value="{{ 'Rp ' . number_format($transaksi->debit, 0, ',', '.') }}" 
                   class="form-control rupiah-input">
        </div>
        <div class="mb-3">
            <label>Kredit</label>
            <input type="text" id="kredit" name="kredit" 
                   value="{{ 'Rp ' . number_format($transaksi->kredit, 0, ',', '.') }}" 
                   class="form-control rupiah-input">
        </div>
        <div class="mb-3">
            <label>Laba</label>
            <input type="text" id="laba" name="laba" 
                   value="{{ 'Rp ' . number_format($transaksi->laba, 0, ',', '.') }}" 
                   class="form-control rupiah-input">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rupiah = document.querySelectorAll('.rupiah-input');
            rupiah.forEach(function(input) {
                input.addEventListener('keyup', function() {
                    this.value = formatRupiah(this.value);
                });
            });

            function formatRupiah(angka) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return 'Rp ' + rupiah;
            }
        });
    </script>
    @endpush
@endsection