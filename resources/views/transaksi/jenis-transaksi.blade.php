@extends('layouts.app')


@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
@endsection

@section('scripts')
    <!-- Tambahkan jQuery dan DataTables -->
    @include('sweetalert::alert')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#jenisTable').DataTable();
        });
    </script>
@endsection

@section('content')
    <h1>Jenis Transaksi</h1>
    <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahJenis">
        Tambah Jenis Transaksi
    </button>
    <table id="jenisTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Jenis</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $jenis)
            <tr>
                <td>{{$jenis->nama_jenis}}</td>
                <td>{{$jenis->deskripsi}}</td>
                <td>
                <button type="button" class="btn btn-warning mb-3" data-toggle="modal" data-target="#editJenis{{$jenis->id}}">
                    Edit
                </button>
                    <!-- <a href="/edit/{{$jenis->id}}" class="btn btn-warning btn-sm">Edit</a> -->
                <button type="button" class="btn btn-danger mb-3" data-toggle="modal" data-target="#hapusJenis{{$jenis->id}}">
                    Hapus
                </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

<div class="modal fade" id="tambahJenis" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Tambah Jenis Transaksi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="/jenis" method="POST">
            <div class="modal-body">
                @csrf
                <input type="hidden" id="id" name="id">
                <div class="mb-3">
                    <label>Nama Jenis</label>
                    <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
  </div>
</div>

@foreach($data as $jenis)
<div class="modal fade" id="editJenis{{$jenis->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Tambah Jenis Transaksi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="/jenis/{{$jenis->id}}" method="POST">
            <div class="modal-body">
                @csrf
                @method('PUT')
                <input type="hidden" id="id" name="id">
                <div class="mb-3">
                    <label>Nama Jenis</label>
                    <input type="text" value="{{$jenis->nama_jenis}}" class="form-control" id="nama_jenis" name="nama_jenis" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi">{{$jenis->deskripsi}}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
  </div>
</div>
@endforeach

@foreach($data as $jenis)
<div class="modal fade" id="hapusJenis{{$jenis->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Hapus Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            Apakah Anda Yakin Ingin Menghapus Data Ini?
        </div>
            <form action="/jenis/{{$jenis->id}}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
  </div>
</div>
@endforeach
@endsection