<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluaran = Pengeluaran::latest()->paginate(10);
        return view('pengeluaran.index', compact('pengeluaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        Pengeluaran::create([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'tanggal' => now()
        ]);

        return redirect('/pengeluaran')->with('success','Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Pengeluaran::find($id);
        return view('pengeluaran.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        Pengeluaran::find($id)->update([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah
        ]);

        return redirect('/pengeluaran')->with('success','Berhasil diupdate');
    }

    public function hapus($id)
    {
        Pengeluaran::find($id)->delete();
        return redirect('/pengeluaran')->with('success','Berhasil dihapus');
    }
}