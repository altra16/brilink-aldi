<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisTransaksi;
use RealRashid\SweetAlert\Facades\Alert;
use DataTables;

class JenistransaksiController extends Controller
{
    public function index()
    {
        $data = JenisTransaksi::all();
        return view('transaksi.jenis-transaksi', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_transaksis',
            'deskripsi' => 'nullable|string',
        ]);

        JenisTransaksi::create($request->all());

        Alert::success('Sukses', 'Data Berhasil Ditambahkan');
        return redirect('/jenis');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_transaksis,nama_jenis,' . $id,
            'deskripsi' => 'nullable|string',
        ]);

        $jenisTransaksi = JenisTransaksi::findOrFail($id);
        $jenisTransaksi->update($request->all());

        Alert::success('Sukses', 'Data Berhasil Diubah');
        return redirect('/jenis');
    }

    public function destroy($id)
    {
        $jenisTransaksi = JenisTransaksi::findOrFail($id);
        $jenisTransaksi->delete();

        Alert::success('Sukses', 'Data Berhasil Dihapus');
        return redirect('/jenis');
    }
}
