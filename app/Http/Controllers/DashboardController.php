<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ===== MONTH =====
        $month = (int) ($request->month ?? now()->month);
        $year  = (int) ($request->year ?? now()->year);

        if ($month <= 0) { $month = 12; $year--; }
        if ($month > 12) { $month = 1; $year++; }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        // ===== TOTAL =====
        $total_barang = Barang::count();
        $total_penjualan = Transaksi::sum('total') ?? 0;
        $total_pengeluaran = Pengeluaran::sum('jumlah') ?? 0;
        $total_pemasukan = Pemasukan::sum('jumlah') ?? 0;
        $keuntungan = TransaksiDetail::sum('keuntungan') ?? 0;

        $laba = ($keuntungan + $total_pemasukan) - $total_pengeluaran;

        // ===== TODAY =====
        $today = Carbon::today();

        $penjualan_hari_ini = Transaksi::whereDate('tanggal',$today)->sum('total') ?? 0;
        $pengeluaran_hari_ini = Pengeluaran::whereDate('tanggal',$today)->sum('jumlah') ?? 0;
        $pemasukan_hari_ini = Pemasukan::whereDate('tanggal',$today)->sum('jumlah') ?? 0;

        $laba_hari_ini = TransaksiDetail::whereDate('created_at',$today)->sum('keuntungan') + $pemasukan_hari_ini;
        $laba_bersih_hari_ini = $laba_hari_ini - $pengeluaran_hari_ini;

        // ===== TARGET =====
        $setting = Setting::first();

        $target_harian = $setting->target_harian ?? 500000;
        $target_bulanan = $setting->target_bulanan ?? 10000000;

        $progress_laba = $target_harian > 0 ? ($laba_bersih_hari_ini / $target_harian) * 100 : 0;
        $progress_laba = min($progress_laba, 100);

        // ===== BULAN =====
        $laba_bulan_ini = TransaksiDetail::whereBetween('created_at', [$startOfMonth,$endOfMonth])->sum('keuntungan') ?? 0;
        $pemasukan_bulan_ini = Pemasukan::whereBetween('tanggal', [$startOfMonth,$endOfMonth])->sum('jumlah') ?? 0;
        $pengeluaran_bulan_ini = Pengeluaran::whereBetween('tanggal', [$startOfMonth,$endOfMonth])->sum('jumlah') ?? 0;

        $laba_bersih_bulan_ini = ($laba_bulan_ini + $pemasukan_bulan_ini) - $pengeluaran_bulan_ini;

        // ===== GRAFIK =====
        $grafik = Transaksi::select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('SUM(total) as total'))
            ->groupBy('tanggal')->orderBy('tanggal','ASC')->limit(7)->get();

        $tanggal = $grafik->pluck('tanggal');
        $total = $grafik->pluck('total');

        $grafikPengeluaran = Pengeluaran::select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('SUM(jumlah) as total'))
            ->groupBy('tanggal')->orderBy('tanggal','ASC')->limit(7)->get();

        $tanggal_pengeluaran = $grafikPengeluaran->pluck('tanggal');
        $total_pengeluaran_grafik = $grafikPengeluaran->pluck('total');

        // ===== TRANSAKSI DETAIL =====
        $transaksiDetail = Transaksi::with(['detail.barang'])
            ->whereBetween('tanggal', [$startOfMonth,$endOfMonth])
            ->get()
            ->groupBy(function($item){
                return Carbon::parse($item->tanggal)->format('Y-m-d');
            });

        // ===== KALENDER =====
        $labaHarian = [];
        $weekly = [1=>0,2=>0,3=>0,4=>0,5=>0];

        $period = \Carbon\CarbonPeriod::create($startOfMonth, $endOfMonth);

        foreach ($period as $date) {

            $tgl = $date->format('Y-m-d');

            $laba_penjualan = TransaksiDetail::whereDate('created_at',$tgl)->sum('keuntungan') ?? 0;
            $pemasukan = Pemasukan::whereDate('tanggal',$tgl)->sum('jumlah') ?? 0;
            $pengeluaran = Pengeluaran::whereDate('tanggal',$tgl)->sum('jumlah') ?? 0;

            $laba_bersih = ($laba_penjualan + $pemasukan) - $pengeluaran;
            $trx = Transaksi::whereDate('tanggal',$tgl)->count();

            $week = ceil($date->day / 7);
            $weekly[$week] += $laba_bersih;

            $labaHarian[$tgl] = [
                'laba'=>$laba_bersih,
                'trx'=>$trx
            ];
        }

        return view('dashboard', compact(
            'total_barang',
            'total_penjualan',
            'total_pengeluaran',
            'total_pemasukan',
            'laba',
            'penjualan_hari_ini',
            'pengeluaran_hari_ini',
            'laba_hari_ini',
            'laba_bersih_hari_ini',
            'target_harian',
            'target_bulanan',
            'progress_laba',
            'laba_bersih_bulan_ini',
            'tanggal',
            'total',
            'tanggal_pengeluaran',
            'total_pengeluaran_grafik',
            'labaHarian',
            'weekly',
            'transaksiDetail',
            'startOfMonth',
            'month',
            'year'
        ));
    }

    // ===== UPDATE TARGET HARIAN =====
    public function updateTarget(Request $request)
    {
        $setting = Setting::first();
        $setting->target_harian = $request->target;
        $setting->save();

        return back();
    }

    // ===== UPDATE TARGET BULANAN =====
    public function updateTargetBulanan(Request $request)
    {
        $setting = Setting::first();
        $setting->target_bulanan = $request->target_bulanan;
        $setting->save();

        return back();
    }

    public function detailTanggal(Request $request)
    {
        $date = $request->date;

        $pemasukan = \App\Models\Pemasukan::whereDate('tanggal', $date)->get();
        $pengeluaran = \App\Models\Pengeluaran::whereDate('tanggal', $date)->get();

        $totalMasuk = $pemasukan->sum('jumlah');
        $totalKeluar = $pengeluaran->sum('jumlah');

        $laba_penjualan = \App\Models\TransaksiDetail::whereDate('created_at', $date)->sum('keuntungan') ?? 0;

        return response()->json([
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'laba' => $totalMasuk - $totalKeluar + $laba_penjualan
        ]);
    }

    public function weeklyDetail(Request $request)
    {
        $week = (int) $request->week;
        $month = (int) ($request->month ?? now()->month);
        $year  = (int) ($request->year ?? now()->year);

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $pemasukan = [];
        $pengeluaran = [];
        $totalMasuk = 0;
        $totalKeluar = 0;
        $labaPenjualan = 0;

        $period = \Carbon\CarbonPeriod::create($startOfMonth, $endOfMonth);

        foreach ($period as $date) {
            $currentWeek = ceil($date->day / 7);
            if ($currentWeek == $week) {
                $tgl = $date->format('Y-m-d');
                
                $pem = \App\Models\Pemasukan::whereDate('tanggal', $tgl)->get();
                foreach($pem as $p) {
                    $pemasukan[] = $p;
                    $totalMasuk += $p->jumlah;
                }
                
                $peng = \App\Models\Pengeluaran::whereDate('tanggal', $tgl)->get();
                foreach($peng as $p) {
                    $pengeluaran[] = $p;
                    $totalKeluar += $p->jumlah;
                }

                $laba_penj = \App\Models\TransaksiDetail::whereDate('created_at', $tgl)->sum('keuntungan') ?? 0;
                $labaPenjualan += $laba_penj;
            }
        }

        return response()->json([
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'laba' => $totalMasuk - $totalKeluar + $labaPenjualan
        ]);
    }
}