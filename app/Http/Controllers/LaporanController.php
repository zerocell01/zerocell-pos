<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use App\Models\TransaksiDetail;
use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {

        $penjualan = Penjualan::latest()->paginate(10);

        $total_penjualan = Transaksi::sum('total');

        $total_pengeluaran = Pengeluaran::sum('jumlah');

        $total_pemasukan = Pemasukan::sum('jumlah');


        // KEUNTUNGAN SAMA DENGAN DASHBOARD
        $total_keuntungan = TransaksiDetail::sum('keuntungan');

        $laba_bersih = ($total_keuntungan + $total_pemasukan) - $total_pengeluaran;


        // HARIAN
        $harian = TransaksiDetail::whereDate('created_at',Carbon::today())
        ->sum('keuntungan');

        // MINGGUAN
        $mingguan = TransaksiDetail::whereBetween('created_at',[
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->sum('keuntungan');

        // BULANAN
        $bulanan = TransaksiDetail::whereMonth('created_at',Carbon::now()->month)
        ->sum('keuntungan');

        // PENJUALAN
        $penjualan_harian = Transaksi::whereDate('tanggal', Carbon::today())->sum('total');
        $penjualan_mingguan = Transaksi::whereBetween('tanggal', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('total');
        $penjualan_bulanan = Transaksi::whereMonth('tanggal', Carbon::now()->month)->sum('total');

        // PENGELUARAN
        $pengeluaran_harian = Pengeluaran::whereDate('tanggal', Carbon::today())->sum('jumlah');
        $pengeluaran_mingguan = Pengeluaran::whereBetween('tanggal', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('jumlah');
        $pengeluaran_bulanan = Pengeluaran::whereMonth('tanggal', Carbon::now()->month)->sum('jumlah');

        // PEMASUKAN
        $pemasukan_harian = Pemasukan::whereDate('tanggal', Carbon::today())->sum('jumlah');
        $pemasukan_mingguan = Pemasukan::whereBetween('tanggal', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('jumlah');
        $pemasukan_bulanan = Pemasukan::whereMonth('tanggal', Carbon::now()->month)->sum('jumlah');

        return view('laporan.index', compact(
            'penjualan',
            'total_penjualan',
            'total_pengeluaran',
            'total_pemasukan',
            'total_keuntungan',
            'laba_bersih',
            'harian',
            'mingguan',
            'bulanan',
            'penjualan_harian',
            'penjualan_mingguan',
            'penjualan_bulanan',
            'pengeluaran_harian',
            'pengeluaran_mingguan',
            'pengeluaran_bulanan',
            'pemasukan_harian',
            'pemasukan_mingguan',
            'pemasukan_bulanan'
        ));
    }
}