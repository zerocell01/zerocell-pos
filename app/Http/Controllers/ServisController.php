<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servis;
use Carbon\Carbon;

class ServisController extends Controller
{

public function index()
{
    $servis = Servis::latest()->paginate(10);

    $servis_hari_ini = Servis::whereDate('tanggal_masuk',Carbon::today())->count();

    $total_servis = Servis::count();

    $pendapatan_total = Servis::sum('keuntungan');

    $pendapatan_harian = Servis::whereDate('tanggal_masuk',Carbon::today())
    ->sum('keuntungan');

    $pendapatan_mingguan = Servis::whereBetween('tanggal_masuk',[
        Carbon::now()->startOfWeek(),
        Carbon::now()->endOfWeek()
    ])->sum('keuntungan');

    $pendapatan_bulanan = Servis::whereMonth('tanggal_masuk',Carbon::now()->month)
    ->sum('keuntungan');

    $grafik = Servis::selectRaw('DATE(tanggal_masuk) as tanggal, SUM(keuntungan) as total')
    ->groupBy('tanggal')
    ->orderBy('tanggal','ASC')
    ->limit(7)
    ->get();

    $tanggal = $grafik->pluck('tanggal');
    $total = $grafik->pluck('total');

    return view('servis.index',compact(
        'servis',
        'servis_hari_ini',
        'total_servis',
        'pendapatan_total',
        'pendapatan_harian',
        'pendapatan_mingguan',
        'pendapatan_bulanan',
        'tanggal',
        'total'
    ));
}

public function store(Request $request)
{
    $modal = $request->modal ?? 0;
    $harga = $request->harga ?? 0;

    $keuntungan = $harga - $modal;

    Servis::create([
        'nama' => $request->nama,
        'tanggal_masuk' => $request->tanggal_masuk,
        'type_hp' => $request->type_hp,
        'kerusakan' => $request->kerusakan,
        'modal' => $modal,
        'harga' => $harga,
        'keuntungan' => $keuntungan,
        'status' => $request->status
    ]);

    if ($keuntungan > 0) {
        \App\Models\Pemasukan::create([
            'tanggal' => $request->tanggal_masuk,
            'keterangan' => 'Servis: ' . $request->nama . ' (' . $request->type_hp . ')',
            'jumlah' => $keuntungan
        ]);
    }

    return redirect('/servis');
}

public function edit($id)
{
    $data = Servis::find($id);
    return view('servis.edit',compact('data'));
}

public function update(Request $request,$id)
{
    $keuntungan = $request->harga - $request->modal;

    $servis = Servis::find($id);

    // Cari data pemasukan lama
    $oldKeterangan = 'Servis: ' . $servis->nama . ' (' . $servis->type_hp . ')';
    $pemasukan = \App\Models\Pemasukan::where('keterangan', $oldKeterangan)
        ->where('tanggal', $servis->tanggal_masuk)
        ->where('jumlah', $servis->keuntungan)
        ->first();

    $servis->update([
        'nama'=>$request->nama,
        'tanggal_masuk'=>$request->tanggal_masuk,
        'type_hp'=>$request->type_hp,
        'kerusakan'=>$request->kerusakan,
        'modal'=>$request->modal,
        'harga'=>$request->harga,
        'keuntungan'=>$keuntungan,
        'status'=>$request->status
    ]);

    // Sinkronisasi dengan Pemasukan
    if ($pemasukan) {
        if ($keuntungan > 0) {
            $pemasukan->update([
                'keterangan' => 'Servis: ' . $request->nama . ' (' . $request->type_hp . ')',
                'tanggal' => $request->tanggal_masuk,
                'jumlah' => $keuntungan
            ]);
        } else {
            $pemasukan->delete();
        }
    } else if ($keuntungan > 0) {
        \App\Models\Pemasukan::create([
            'tanggal' => $request->tanggal_masuk,
            'keterangan' => 'Servis: ' . $request->nama . ' (' . $request->type_hp . ')',
            'jumlah' => $keuntungan
        ]);
    }

    return redirect('/servis');
}

public function hapus($id)
{
    $servis = Servis::find($id);

    if ($servis) {
        // Hapus juga data dari pemasukan
        $keterangan = 'Servis: ' . $servis->nama . ' (' . $servis->type_hp . ')';
        $pemasukan = \App\Models\Pemasukan::where('keterangan', $keterangan)
            ->where('tanggal', $servis->tanggal_masuk)
            ->where('jumlah', $servis->keuntungan)
            ->first();

        if ($pemasukan) {
            $pemasukan->delete();
        }

        $servis->delete();
    }
    
    return redirect()->back();
}

}