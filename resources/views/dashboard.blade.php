@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Dashboard ZeroCell</h4>

<style>
.card-modern{border:none;border-radius:16px;box-shadow:0 6px 20px rgba(0,0,0,0.06);transition:0.25s;}
.card-modern:hover{transform:translateY(-3px);box-shadow:0 12px 25px rgba(0,0,0,0.15);}

.card-gradient-blue{background:#2563eb;color:white;}
.card-gradient-green{background:#16a34a;color:white;}
.card-gradient-orange{background:#f59e0b;color:white;}
.card-gradient-red{background:#ef4444;color:white;}
.card-gradient-purple{background:#7c3aed;color:white;}
.card-dark{background:#374151;color:white;border-radius:16px;}

.stat-row{display:flex;gap:16px;flex-wrap:nowrap;}
.stat-row > div{flex:1;}

.stat-card{padding:22px;min-height:120px;display:flex;flex-direction:column;justify-content:center;font-size:18px;}
.stat-card b{font-size:28px;margin-top:8px;font-weight:700;}

.daily-card{padding:20px !important;min-height:110px;display:flex;flex-direction:column;justify-content:center;font-size:17px;}
.daily-card b{font-size:26px;margin-top:6px;font-weight:700;}

.calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:14px;}
.calendar-box {
    height: 105px;
    border-radius: 12px;
    padding: 12px;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
    transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255,255,255,0.12);
    background: #1f2937;
}
.calendar-box:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    border-color: rgba(255,255,255,0.3);
    z-index: 2;
}

.bg-target {
    background: linear-gradient(135deg, #166534, #15803d) !important;
    border-color: #22c55e !important;
    box-shadow: inset 0 2px 10px rgba(255,255,255,0.05), 0 4px 15px rgba(21, 128, 61, 0.2);
}
.bg-loss {
    background: linear-gradient(135deg, #991b1b, #b91c1c) !important;
    border-color: #ef4444 !important;
    box-shadow: inset 0 2px 10px rgba(255,255,255,0.05), 0 4px 15px rgba(185, 28, 28, 0.2);
}
.bg-normal {
    background: #2a3241 !important;
    box-shadow: inset 0 2px 4px rgba(255,255,255,0.02);
}
.bg-future {
    background: transparent !important;
    border: 1px dashed rgba(255,255,255,0.15) !important;
    opacity: 0.5;
}

.today {
    border: 2px solid #60a5fa !important;
    box-shadow: inset 0 0 15px rgba(59, 130, 246, 0.2), 0 0 15px rgba(59, 130, 246, 0.4) !important;
}

.date-number { font-size: 14px; font-weight: 700; opacity: 0.9; }
.laba-text { font-size: 13px; font-weight: 800; margin-bottom: 3px; letter-spacing: 0.3px; }
.trx-text { font-size: 11px; opacity: 0.8; }

.week-card {
    background: #2a3241;
    border: 1px solid rgba(255,255,255,0.08);
    color: white;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 14px;
    cursor: pointer;
    border-left: 4px solid #3b82f6;
    transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.week-card:hover {
    background: #374151;
    transform: translateX(6px);
    border-color: rgba(255,255,255,0.2);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
.week-title { font-size: 13px; color: #9ca3af; margin-bottom: 4px; font-weight: 600;}
.week-value { font-size: 17px; font-weight: 800; }

.modal-content{background:#1f2937;color:white;border:none;border-radius:12px;}
.modal-header{border-bottom:1px solid rgba(255,255,255,0.1);}
</style>

<!-- STAT -->
<div class="mb-4 stat-row">
<div><div class="card card-modern card-gradient-blue stat-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Total Barang<br><b>{{ $total_barang }}</b></div>
        <i class="bi bi-box-seam" style="font-size:35px; opacity:0.5;"></i>
    </div>
</div></div>
<div><div class="card card-modern card-gradient-green stat-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Total Pemasukan<br><b>@rupiah($total_pemasukan)</b></div>
        <i class="bi bi-cash-stack" style="font-size:35px; opacity:0.5;"></i>
    </div>
</div></div>
<div><div class="card card-modern card-gradient-orange stat-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Total Penjualan<br><b>@rupiah($total_penjualan)</b></div>
        <i class="bi bi-cart-check" style="font-size:35px; opacity:0.5;"></i>
    </div>
</div></div>
<div><div class="card card-modern card-gradient-red stat-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Total Pengeluaran<br><b>@rupiah($total_pengeluaran)</b></div>
        <i class="bi bi-credit-card" style="font-size:35px; opacity:0.5;"></i>
    </div>
</div></div>
<div><div class="card card-modern card-gradient-purple stat-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Laba Bersih<br><b>@rupiah($laba)</b></div>
        <i class="bi bi-graph-up-arrow" style="font-size:35px; opacity:0.5;"></i>
    </div>
</div></div>
</div>

<!-- HARI INI -->
<div class="row mb-4 g-3">
<div class="col-md-3"><div class="card card-dark daily-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Penjualan Hari Ini<br><b>@rupiah($penjualan_hari_ini)</b></div>
        <i class="bi bi-cart-plus text-primary" style="font-size:30px; opacity:0.8;"></i>
    </div>
</div></div>
<div class="col-md-3"><div class="card card-dark daily-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Pengeluaran Hari Ini<br><b>@rupiah($pengeluaran_hari_ini)</b></div>
        <i class="bi bi-wallet2 text-danger" style="font-size:30px; opacity:0.8;"></i>
    </div>
</div></div>
<div class="col-md-3"><div class="card card-dark daily-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Laba Hari Ini<br><b>@rupiah($laba_hari_ini)</b></div>
        <i class="bi bi-bar-chart-line text-success" style="font-size:30px; opacity:0.8;"></i>
    </div>
</div></div>
<div class="col-md-3"><div class="card card-dark daily-card">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div>Laba Bersih Hari Ini<br><b>@rupiah($laba_bersih_hari_ini)</b></div>
        <i class="bi bi-currency-dollar text-warning" style="font-size:30px; opacity:0.8;"></i>
    </div>
</div></div>
</div>

<!-- TARGET -->
@php
$progress_bulanan = $target_bulanan > 0 ? ($laba_bersih_bulan_ini / $target_bulanan) * 100 : 0;
$progress_bulanan = min($progress_bulanan,100);
@endphp

<div class="card card-dark p-3 mb-4">
<h6 class="mb-3">🎯 Target Laba</h6>

<div class="row">

<!-- HARIAN -->
<div class="col-md-6">
<div class="mb-2 d-flex justify-content-between">
<span>Target Harian</span>
<span>{{ number_format($progress_laba,0) }}%</span>
</div>

<div class="progress mb-2">
<div class="progress-bar bg-success" style="width: {{ $progress_laba }}%"></div>
</div>

<small>
Target: Rp {{ number_format($target_harian) }} <br>
Laba: Rp {{ number_format($laba_bersih_hari_ini) }}
</small>

<form action="/dashboard/update-target" method="POST" class="mt-2 d-flex gap-2">
@csrf
<input type="number" name="target" class="form-control" value="{{ $target_harian }}">
<button class="btn btn-primary btn-sm">Update</button>
</form>

</div>

<!-- BULANAN -->
<div class="col-md-6">
<div class="mb-2 d-flex justify-content-between">
<span>Target Bulanan</span>
<span>{{ number_format($progress_bulanan,0) }}%</span>
</div>

<div class="progress mb-2">
<div class="progress-bar bg-info" style="width: {{ $progress_bulanan }}%"></div>
</div>

<small>
Target: Rp {{ number_format($target_bulanan) }} <br>
Laba: Rp {{ number_format($laba_bersih_bulan_ini) }}
</small>

<form action="/dashboard/update-target-bulanan" method="POST" class="mt-2 d-flex gap-2">
@csrf
<input type="number" name="target_bulanan" class="form-control" value="{{ $target_bulanan }}">
<button class="btn btn-warning btn-sm">Update</button>
</form>

</div>

</div>
</div>

<!-- KALENDER -->
<div class="row">

<div class="col-md-9">
<div class="card card-dark p-4 h-100">

<div class="d-flex justify-content-between align-items-center mb-4">
<div>
<h5 class="mb-0 fw-bold">📅 Kalender Laba</h5>
</div>

<div class="d-flex align-items-center gap-4">
<div class="px-3 py-2 fw-bold d-flex align-items-center" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border-radius: 10px; border: 1px solid rgba(16, 185, 129, 0.3); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.15); font-size: 15px;">
<i class="bi bi-graph-up-arrow me-2"></i> Total Laba: Rp {{ number_format($laba_bersih_bulan_ini) }}
</div>
<div>
<a href="?month={{ $month-1 }}&year={{ $year }}" class="btn btn-sm btn-outline-light"><i class="bi bi-chevron-left"></i></a>
<span class="mx-2 fw-bold" style="font-size: 16px;">{{ $month }}/{{ $year }}</span>
<a href="?month={{ $month+1 }}&year={{ $year }}" class="btn btn-sm btn-outline-light"><i class="bi bi-chevron-right"></i></a>
</div>
</div>
</div>

<div class="calendar-grid">

@php $today = \Carbon\Carbon::today(); @endphp

@for($i=1;$i<=$startOfMonth->daysInMonth;$i++)
@php
$current = $startOfMonth->copy()->day($i);
$date = $current->format('Y-m-d');
$data = $labaHarian[$date] ?? ['laba'=>0,'trx'=>0];

$isFuture = $current->gt($today);
$isLoss = $data['laba'] < 0;
$isTarget = $data['laba'] >= $target_harian && !$isFuture && $data['laba'] > 0;
@endphp

<div class="calendar-box
@if($isFuture) bg-future
@elseif($isLoss) bg-loss
@elseif($isTarget) bg-target
@else bg-normal
@endif
@if($date == $today->format('Y-m-d')) today @endif"
onclick="showDetail('{{ $date }}')">

<div class="date-number">{{ $i }}</div>

@if(!$isFuture)
<div class="mt-auto">
<div class="laba-text">🪙 Rp {{ number_format($data['laba']) }}</div>
<div class="trx-text"><i class="bi bi-receipt"></i> {{ $data['trx'] }} transaksi</div>
</div>
@endif

</div>
@endfor

</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-dark p-4 h-100">
<h5 class="mb-4 fw-bold">📊 Laba Mingguan</h5>

@foreach($weekly as $i=>$val)
<div class="week-card" onclick="showWeeklyDetail({{ $i }})">
<div class="week-title">Minggu Ke-{{ $i }}</div>
<div class="week-value">Rp {{ number_format($val) }}</div>
</div>
@endforeach

</div>
</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="modalBox">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5>📊 Detail Transaksi</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<div id="summaryBox"></div>

<canvas id="chartMini" height="80"></canvas>

<hr>

<div id="listTransaksi"></div>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
async function showDetail(date){

let modal = new bootstrap.Modal(document.getElementById('modalBox'));
modal.show();

document.getElementById('summaryBox').innerHTML = 'Loading...';

let res = await fetch(`/dashboard/detail?date=${date}`);
let data = await res.json();

// summary
document.getElementById('summaryBox').innerHTML = `
<div style="display:flex;gap:20px;">
<div style="color:#22c55e;">💰 Masuk<br><b>Rp ${data.total_masuk.toLocaleString()}</b></div>
<div style="color:#ef4444;">💸 Keluar<br><b>Rp ${data.total_keluar.toLocaleString()}</b></div>
<div style="color:${data.laba>=0?'#22c55e':'#ef4444'};">🧾 Laba<br><b>Rp ${data.laba.toLocaleString()}</b></div>
</div>
`;

// list
let html = '';

data.pemasukan.forEach(i=>{
html += `<div>🟢 ${i.keterangan ?? 'Pemasukan'} - Rp ${Number(i.jumlah).toLocaleString()}</div>`;
});

data.pengeluaran.forEach(i=>{
html += `<div>🔴 ${i.keterangan ?? 'Pengeluaran'} - Rp ${Number(i.jumlah).toLocaleString()}</div>`;
});

document.getElementById('listTransaksi').innerHTML = html;

// chart
if(window.chartMini) window.chartMini.destroy();

window.chartMini = new Chart(document.getElementById('chartMini'),{
type:'bar',
data:{
labels:['Masuk','Keluar'],
datasets:[{data:[data.total_masuk,data.total_keluar]}]
},
options:{plugins:{legend:{display:false}}}
});
}

async function showWeeklyDetail(week){
    let month = '{{ $month }}';
    let year = '{{ $year }}';
    
    let modal = new bootstrap.Modal(document.getElementById('modalBox'));
    modal.show();

    document.getElementById('summaryBox').innerHTML = 'Loading...';

    let res = await fetch(`/dashboard/weekly?week=${week}&month=${month}&year=${year}`);
    let data = await res.json();

    // summary
    document.getElementById('summaryBox').innerHTML = `
    <div style="display:flex;gap:20px;">
    <div style="color:#22c55e;">💰 Masuk<br><b>Rp ${data.total_masuk.toLocaleString('id-ID')}</b></div>
    <div style="color:#ef4444;">💸 Keluar<br><b>Rp ${data.total_keluar.toLocaleString('id-ID')}</b></div>
    <div style="color:${data.laba>=0?'#22c55e':'#ef4444'};">🧾 Laba<br><b>Rp ${data.laba.toLocaleString('id-ID')}</b></div>
    </div>
    `;

    // list
    let html = '';

    data.pemasukan.forEach(i=>{
    html += `<div>🟢 ${i.keterangan ?? 'Pemasukan'} - Rp ${Number(i.jumlah).toLocaleString('id-ID')} <small class="text-muted">(${i.tanggal})</small></div>`;
    });

    data.pengeluaran.forEach(i=>{
    html += `<div>🔴 ${i.keterangan ?? 'Pengeluaran'} - Rp ${Number(i.jumlah).toLocaleString('id-ID')} <small class="text-muted">(${i.tanggal})</small></div>`;
    });
    
    if(data.pemasukan.length === 0 && data.pengeluaran.length === 0) {
        html = '<div class="text-muted">Tidak ada transaksi pemasukan/pengeluaran manual minggu ini. (Hanya laba penjualan jika ada)</div>';
    }

    document.getElementById('listTransaksi').innerHTML = html;

    // chart
    if(window.chartMini) window.chartMini.destroy();

    window.chartMini = new Chart(document.getElementById('chartMini'),{
    type:'bar',
    data:{
    labels:['Masuk','Keluar'],
    datasets:[{data:[data.total_masuk,data.total_keluar]}]
    },
    options:{plugins:{legend:{display:false}}}
    });
}
</script>

@endsection