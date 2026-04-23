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
        $total = $request->total ?? 0;
        $bayar = $request->bayar ?? 0;

        $kembali = $bayar - $total;

        $dihutang = 0;

        if($bayar < $total){
            $dihutang = $total - $bayar;
        }

        Kasir::create([
            'total' => $total,
            'bayar' => $bayar,
            'kembali' => $kembali,
            'dihutang' => $dihutang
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
        'uang_2000' => $request->uang_2000,
        'uang_5000' => $request->uang_5000,
        'uang_10000' => $request->uang_10000,
        'uang_20000' => $request->uang_20000,
        'uang_50000' => $request->uang_50000,
        'uang_100000' => $request->uang_100000,
        'atm' => $request->atm,
        'dihutang' => $request->dihutang,
    ]);

    return redirect('/kasir')->with('success','Data berhasil diupdate');
}

    public function hapus($id)
    {
        Kasir::find($id)->delete();

        return redirect()->back();
    }
}