@extends('layouts.app')

@section('content')
    <h1>Tambah Transaksi Baru</h1>

    <form action="/transaksi" method="POST">
        @csrf
        <div class="mb-3">
            <label>No Trace</label>
            <input type="text" name="no_trace" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Transaksi</label>
            <select class="form-control" name="jenis_transaksi_id" required>
                <option value="" hidden>Pilih Jenis Transaksi</option>
                @foreach ($jenisTransaksi as $jenis)
                    <option value="{{ $jenis->id }}" {{ isset($transaksi) && $transaksi->jenis_transaksi_id == $jenis->id ? 'selected' : '' }}>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Debit</label>
            <input type="text" id="debit" name="debit" class="form-control">
        </div>
        <div class="mb-3">
            <label>Kredit</label>
            <input type="text" id="kredit" name="kredit" class="form-control">
        </div>
        <div class="mb-3">
            <label>Laba</label>
            <input type="text" id="laba" name="laba" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
