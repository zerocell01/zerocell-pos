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

.calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:12px;}
.calendar-box{height:110px;border-radius:12px;padding:10px;color:white;display:flex;flex-direction:column;justify-content:space-between;cursor:pointer;transition:0.2s;}
.calendar-box:hover{transform:scale(1.05);}

.bg-target{background:#16a34a;}
.bg-loss{background:#dc2626;}
.bg-normal{background:#6b7280;}
.bg-future{background:#111827;}
.today{border:2px solid #3b82f6;}

.week-card{background:#111827;color:white;border-radius:10px;padding:10px;margin-bottom:10px;cursor:pointer;}
.week-card:hover{background:#1f2937;}

.modal-content{background:#1f2937;color:white;border:none;border-radius:12px;}
.modal-header{border-bottom:1px solid rgba(255,255,255,0.1);}
</style>

<!-- STAT -->
<div class="mb-4 stat-row">
<div><div class="card card-modern card-gradient-blue stat-card">Total Barang<b>{{ $total_barang }}</b></div></div>
<div><div class="card card-modern card-gradient-green stat-card">Total Pemasukan<b>@rupiah($total_pemasukan)</b></div></div>
<div><div class="card card-modern card-gradient-orange stat-card">Total Penjualan<b>@rupiah($total_penjualan)</b></div></div>
<div><div class="card card-modern card-gradient-red stat-card">Total Pengeluaran<b>@rupiah($total_pengeluaran)</b></div></div>
<div><div class="card card-modern card-gradient-purple stat-card">Laba Bersih<b>@rupiah($laba)</b></div></div>
</div>

<!-- HARI INI -->
<div class="row mb-4 g-3">
<div class="col-md-3"><div class="card card-dark daily-card">Penjualan Hari Ini<br><b>@rupiah($penjualan_hari_ini)</b></div></div>
<div class="col-md-3"><div class="card card-dark daily-card">Pengeluaran Hari Ini<br><b>@rupiah($pengeluaran_hari_ini)</b></div></div>
<div class="col-md-3"><div class="card card-dark daily-card">Laba Hari Ini<br><b>@rupiah($laba_hari_ini)</b></div></div>
<div class="col-md-3"><div class="card card-dark daily-card">Laba Bersih Hari Ini<br><b>@rupiah($laba_bersih_hari_ini)</b></div></div>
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
<div class="card card-modern p-3">

<div class="d-flex justify-content-between mb-3">
<div>
<h6>📅 Kalender Laba</h6>
<small>▲ Rp {{ number_format($laba_bersih_bulan_ini) }}</small>
</div>

<div>
<a href="?month={{ $month-1 }}&year={{ $year }}" class="btn btn-sm btn-light">←</a>
{{ $month }}/{{ $year }}
<a href="?month={{ $month+1 }}&year={{ $year }}" class="btn btn-sm btn-light">→</a>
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
@endif"
onclick="showDetail('{{ $date }}')">

<div>{{ $i }}</div>

@if(!$isFuture)
<div>🪙 Rp {{ number_format($data['laba']) }}</div>
<small>📄 {{ $data['trx'] }} trx</small>
@endif

</div>
@endfor

</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-modern p-3">
<h6>📊 Weekly</h6>

@foreach($weekly as $i=>$val)
<div class="week-card" onclick="showWeeklyDetail({{ $i }})">
Week {{ $i }}<br>Rp {{ number_format($val) }}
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