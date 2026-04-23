<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Penjualan;
use Carbon\Carbon;

class PosController extends Controller
{

 public function index()
{
    $barang = Barang::withSum('transaksi_details', 'jumlah')
        ->orderByDesc('transaksi_details_sum_jumlah')
        ->orderByDesc('created_at')
        ->limit(12)
        ->get();

    foreach($barang as $key => $b){
        $b->is_terlaris = ($key < 3 && $b->transaksi_details_sum_jumlah > 0);
    }

    $transaksi = Transaksi::latest()->paginate(10);

    return view('pos.index',compact('barang','transaksi'));
}

public function cari(Request $request)
{
    $search = $request->search;

    $top_ids = Barang::withSum('transaksi_details', 'jumlah')
        ->having('transaksi_details_sum_jumlah', '>', 0)
        ->orderByDesc('transaksi_details_sum_jumlah')
        ->limit(3)
        ->pluck('id')
        ->toArray();

    if($search){
        $barang = Barang::withSum('transaksi_details', 'jumlah')
        ->where('nama_barang','like','%'.$search.'%')
        ->orWhere('kategori','like','%'.$search.'%')
        ->orWhere('merk','like','%'.$search.'%')
        ->orWhere('type','like','%'.$search.'%')
        ->orderByDesc('transaksi_details_sum_jumlah')
        ->orderByDesc('created_at')
        ->get();
    }else{
        $barang = Barang::withSum('transaksi_details', 'jumlah')
        ->orderByDesc('transaksi_details_sum_jumlah')
        ->orderByDesc('created_at')
        ->limit(12)
        ->get();
    }

    foreach($barang as $b){
        $b->is_terlaris = in_array($b->id, $top_ids);
    }

    return response()->json($barang);
}


    public function simpan(Request $request)
    {

        $total = 0;

        $transaksi = Transaksi::create([
            'total' => 0,
            'bayar' => $request->bayar ?? 0,
            'kembali' => 0,
            'tanggal' => Carbon::today()
        ]);


        foreach($request->barang_id as $key => $barang){

            $qty = $request->jumlah[$key];
            $harga = $request->harga[$key];

            $subtotal = $qty * $harga;

            $total += $subtotal;

            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'barang_id' => $barang,
                'jumlah' => $qty,
                'harga' => $harga,
                'keuntungan' => $request->keuntungan[$key],
            ]);


            Penjualan::create([
                'transaksi_id'=>$transaksi->id,
                'nama_barang' => $request->nama_barang[$key],
                'jumlah' => $qty,
                'total' => $subtotal,
                'keuntungan' => $request->keuntungan[$key],
                'tanggal' => $transaksi->tanggal
            ]);


            $data = Barang::find($barang);

            if($data){
                $data->stok -= $qty;
                $data->save();
            }

        }


        $transaksi->update([
            'total'=>$total,
            'kembali'=>$request->bayar - $total
        ]);



        return redirect('/kasir-pos')->with('success','Transaksi berhasil');

    }



    public function hapus($id)
    {
        $transaksi = Transaksi::find($id);

        if($transaksi){

            $detail = TransaksiDetail::where('transaksi_id',$id)->get();

            foreach($detail as $d){

                $barang = Barang::find($d->barang_id);

                if($barang){
                    $barang->stok += $d->jumlah;
                    $barang->save();
                }

            }

            Penjualan::where('transaksi_id',$id)->delete();

            TransaksiDetail::where('transaksi_id',$id)->delete();

            $transaksi->delete();
        }

        return redirect('/kasir-pos')->with('success','Transaksi berhasil dihapus');
    }

    



    public function edit($id)
    {
        $transaksi = Transaksi::find($id);
        $detail = TransaksiDetail::where('transaksi_id',$id)->get();

        return view('pos.edit',compact('transaksi','detail'));
    }



    public function detail($id)
    {
        $transaksi = Transaksi::find($id);

        $detail = TransaksiDetail::where('transaksi_id',$id)
        ->with('barang')
        ->get();

        return view('pos.detail',compact('transaksi','detail'));
    }



    public function update(Request $request,$id)
{

    $transaksi = Transaksi::find($id);

    $detailLama = TransaksiDetail::where('transaksi_id',$id)->get();


    // kembalikan stok lama
    foreach($detailLama as $lama){

        $barang = Barang::find($lama->barang_id);

        if($barang){
            $barang->stok += $lama->jumlah;
            $barang->save();
        }

    }


    // hapus lama
    TransaksiDetail::where('transaksi_id',$id)->delete();
    Penjualan::where('transaksi_id',$id)->delete();


    $total = 0;

    foreach($request->barang_id as $key=>$barang){

        $qty = $request->jumlah[$key];
        $harga = $request->harga[$key];
        $keuntungan = $request->keuntungan[$key] * $qty;

        $subtotal = $qty * $harga;

        $total += $subtotal;

        TransaksiDetail::create([
            'transaksi_id'=>$id,
            'barang_id'=>$barang,
            'jumlah'=>$qty,
            'harga'=>$harga,
            'keuntungan'=>$keuntungan
        ]);


        $data = Barang::find($barang);

        if($data){
            $data->stok -= $qty;
            $data->save();
        }


        Penjualan::create([
            'transaksi_id'=>$id,
            'nama_barang' => Barang::find($barang)->nama_barang,
            'jumlah' => $qty,
            'total' => $subtotal,
            'keuntungan' => $keuntungan,
            'tanggal' => $transaksi->tanggal
        ]);

    }


   $bayar = $request->bayar;

// jika kosong atau kurang dari total maka dianggap pas
if(!$bayar || $bayar < $total){
    $bayar = $total;
}

$transaksi->update([
    'total'=>$total,
    'bayar'=>$bayar,
    'kembali'=> max(0,$bayar - $total)
]);


    return redirect('/kasir-pos')->with('success','Transaksi berhasil diupdate');

}



public function struk($id)
{
    $transaksi = Transaksi::find($id);

    $detail = TransaksiDetail::where('transaksi_id',$id)
    ->with('barang')
    ->get();

    return view('pos.struk', compact('transaksi','detail'));
}

}