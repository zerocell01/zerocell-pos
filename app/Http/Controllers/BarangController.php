<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->tab ?? 'semua';
        
        $query = Barang::withSum('transaksi_details', 'jumlah');

        // Search
        if($request->search){
            $query->where('nama_barang','like','%'.$request->search.'%');
        }

        // Filter Kategori
        if($request->kategori){
            $query->where('kategori',$request->kategori);
        }

        // Filter Merk
        if($request->merk){
            $query->where('merk',$request->merk);
        }

        // Filter Type
        if($request->type){
            $query->where('type',$request->type);
        }

        // Tab Filters
        if ($tab == 'terjual') {
            $query->whereHas('transaksi_details');
        } elseif ($tab == 'terlaris') {
            $query->whereHas('transaksi_details')
                  ->orderByDesc('transaksi_details_sum_jumlah');
        } elseif ($tab == 'menipis') {
            $query->where('stok', '<=', 5);
        } 
        
        if ($tab != 'terlaris') {
            $query->latest();
        }

        $barang = $query->paginate(10);

        // Statistics
        $stat_semua = Barang::count();
        $stat_terjual = Barang::whereHas('transaksi_details')->count();
        $stat_menipis = Barang::where('stok', '<=', 5)->count();

        // Data Filter
        $kategori = Barang::select('kategori')->distinct()->get();
        $merk = Barang::select('merk')->distinct()->get();
        $type = Barang::select('type')->distinct()->get();

        return view('barang.index', compact(
            'barang',
            'kategori',
            'merk',
            'type',
            'tab',
            'stat_semua',
            'stat_terjual',
            'stat_menipis'
        ));
    }

    public function create()
    {
        $kategori = Barang::select('kategori')->distinct()->get();
        $merk = Barang::select('merk')->distinct()->get();
        $type = Barang::select('type')->distinct()->get();

        return view('barang.tambah', compact(
            'kategori',
            'merk',
            'type'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'merk' => 'required',
            'type' => 'required',
            'stok' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric'
        ]);

        // Upload Gambar
        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $nama_gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('gambar'), $nama_gambar);
        } else {
            $nama_gambar = null;
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'merk' => $request->merk,
            'type' => $request->type,
            'stok' => $request->stok,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'gambar' => $nama_gambar
        ]);

        return redirect('/barang')->with('success','Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Barang::find($id);

        $kategori = Barang::select('kategori')->distinct()->get();
        $merk = Barang::select('merk')->distinct()->get();
        $type = Barang::select('type')->distinct()->get();

        return view('barang.edit', compact(
            'data',
            'kategori',
            'merk',
            'type'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'merk' => 'required',
            'type' => 'required',
            'stok' => 'required|numeric',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric'
        ]);

        $barang = Barang::find($id);

        // Update Gambar
        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $nama_gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('gambar'), $nama_gambar);

            $barang->gambar = $nama_gambar;
        }

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'merk' => $request->merk,
            'type' => $request->type,
            'stok' => $request->stok,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual
        ]);

        return redirect('/barang')->with('success','Barang berhasil diupdate');
    }

    public function hapus($id)
    {
        Barang::find($id)->delete();
        return redirect('/barang')->with('success','Barang berhasil dihapus');
    }

    public function export()
    {
        $barang = Barang::all();

        $filename = "stok_barang.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate",
            "Expires" => "0"
        ];

        $callback = function() use ($barang) {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Nama Barang',
                'Kategori',
                'Merk',
                'Type',
                'Stok',
                'Harga Beli',
                'Harga Jual'
            ]);

            foreach ($barang as $b) {
                fputcsv($file, [
                    $b->nama_barang,
                    $b->kategori,
                    $b->merk,
                    $b->type,
                    $b->stok,
                    $b->harga_beli,
                    $b->harga_jual
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}