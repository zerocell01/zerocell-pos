<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;

class PemasukanController extends Controller
{
    public function index()
    {
        $pemasukan = Pemasukan::latest()->paginate(10);
        return view('pemasukan.index', compact('pemasukan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        Pemasukan::create([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'tanggal' => now()
        ]);

        return redirect('/pemasukan')
        ->with('success','Pemasukan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Pemasukan::find($id);
        return view('pemasukan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required',
            'jumlah' => 'required|numeric|min:1'
        ]);

        Pemasukan::find($id)->update([
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah
        ]);

        return redirect('/pemasukan')
        ->with('success','Pemasukan berhasil diupdate');
    }

    public function hapus($id)
    {
        Pemasukan::find($id)->delete();

        return redirect('/pemasukan')
        ->with('success','Pemasukan berhasil dihapus');
    }
}