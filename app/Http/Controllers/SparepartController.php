<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    public function index()
    {
        $sparepart = Sparepart::latest()->get();
        return view('sparepart.index',compact('sparepart'));
    }

    public function store(Request $request)
    {
        Sparepart::create([
            'jenis'=>$request->jenis,
            'type'=>$request->type,
            'stok'=>$request->stok,
            'harga_modal'=>$request->harga_modal,
            'harga_jual'=>$request->harga_jual
        ]);

        return redirect('/sparepart');
    }

    public function edit($id)
    {
        $data = Sparepart::find($id);
        return view('sparepart.edit',compact('data'));
    }

    public function update(Request $request,$id)
    {
        Sparepart::find($id)->update([
            'jenis'=>$request->jenis,
            'type'=>$request->type,
            'stok'=>$request->stok,
            'harga_modal'=>$request->harga_modal,
            'harga_jual'=>$request->harga_jual
        ]);

        return redirect('/sparepart');
    }

    public function hapus($id)
    {
        Sparepart::find($id)->delete();
        return redirect()->back();
    }
}