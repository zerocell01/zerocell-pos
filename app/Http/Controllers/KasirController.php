<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;

class KasirController extends Controller
{
    public function index()
    {
        $kasir = Kasir::latest()->get();

        return view('kasir.index', compact('kasir'));
    }

    public function store(Request $request)
    {
        Kasir::create([
            'uang_2000' => $request->uang_2000 ?? 0,
            'uang_5000' => $request->uang_5000 ?? 0,
            'uang_10000' => $request->uang_10000 ?? 0,
            'uang_20000' => $request->uang_20000 ?? 0,
            'uang_50000' => $request->uang_50000 ?? 0,
            'uang_100000' => $request->uang_100000 ?? 0,
            'atm' => $request->atm ?? 0,
            'dihutang' => $request->dihutang ?? $request->hutang ?? 0,
            'uang_paket_data' => $request->uang_paket_data ?? 0,
            'uang_pulsa' => $request->uang_pulsa ?? 0,
            'uang_tabungan' => $request->uang_tabungan ?? 0,
        ]);

        return redirect()->back()->with('success','Data kasir ditambahkan');
    }

    public function edit($id)
    {
        $data = Kasir::find($id);

        return view('kasir.edit',compact('data'));
    }

 public function update(Request $request,$id)
{
    Kasir::find($id)->update([
        'uang_2000' => $request->uang_2000 ?? 0,
        'uang_5000' => $request->uang_5000 ?? 0,
        'uang_10000' => $request->uang_10000 ?? 0,
        'uang_20000' => $request->uang_20000 ?? 0,
        'uang_50000' => $request->uang_50000 ?? 0,
        'uang_100000' => $request->uang_100000 ?? 0,
        'atm' => $request->atm ?? 0,
        'dihutang' => $request->dihutang ?? $request->hutang ?? 0,
        'uang_paket_data' => $request->uang_paket_data ?? 0,
        'uang_pulsa' => $request->uang_pulsa ?? 0,
        'uang_tabungan' => $request->uang_tabungan ?? 0,
    ]);

    return redirect('/kasir')->with('success','Data berhasil diupdate');
}

    public function hapus($id)
    {
        Kasir::find($id)->delete();

        return redirect()->back();
    }
}