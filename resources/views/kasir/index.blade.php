@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Cash Management</h4>

<style>

/* SweetAlert Kasir - Dark Mode */

body.dark-mode .swal2-title{
color:#000 !important;
}

body.dark-mode .swal2-html-container{
color:#000 !important;
}

.card-modern{
    border:none;
    border-radius:16px;
    box-shadow:0 6px 20px rgba(0,0,0,0.06);
}

body.dark-mode .card-modern{
    background: rgba(31, 41, 55, 0.7);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
}

.gradient-success{
    background: linear-gradient(135deg,#10b981,#059669);
    color:white;
}

/* Warna Uang Pecahan (Mengikuti Uang Asli Indonesia) */
.card-2000{ background: linear-gradient(135deg,#9ca3af,#6b7280); color:white; } /* Abu-abu */
.card-5000{ background: linear-gradient(135deg,#f59e0b,#b45309); color:white; } /* Coklat Kekuningan */
.card-10000{ background: linear-gradient(135deg,#a855f7,#7e22ce); color:white; } /* Ungu */
.card-20000{ background: linear-gradient(135deg,#22c55e,#15803d); color:white; } /* Hijau */
.card-50000{ background: linear-gradient(135deg,#3b82f6,#1d4ed8); color:white; } /* Biru */
.card-100000{ background: linear-gradient(135deg,#ef4444,#b91c1c); color:white; } /* Merah */

.card-atm{ background: linear-gradient(135deg,#06b6d4,#0891b2); color:white; }
.card-hutang{ background: linear-gradient(135deg,#b91c1c,#7f1d1d); color:white; }

/* Custom Gradients for Summary Cards */
.bg-gradient-emerald { background: linear-gradient(135deg, #10b981, #047857) !important; color: white !important; }
.bg-gradient-indigo { background: linear-gradient(135deg, #6366f1, #4338ca) !important; color: white !important; }
.bg-gradient-rose { background: linear-gradient(135deg, #ec4899, #be185d) !important; color: white !important; }
.bg-gradient-amber { background: linear-gradient(135deg, #f59e0b, #b45309) !important; color: white !important; }

</style>

<!-- Total Kas -->

<div class="row mb-4">

<div class="col-md-3 mb-3">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #10b981, #047857) !important; color: white !important; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center h-100">
<div>
<h6 class="mb-2 fw-bold">Total Uang Laci</h6>
<h3 class="fw-bold mb-0">
@rupiah(
$kasir->sum(function($k){
return 
($k->uang_2000*2000)+
($k->uang_5000*5000)+
($k->uang_10000*10000)+
($k->uang_20000*20000)+
($k->uang_50000*50000)+
($k->uang_100000*100000)+
$k->atm - $k->dihutang;
})
)
</h3>
</div>
<i class="bi bi-wallet2 opacity-50" style="font-size: 45px;"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #6366f1, #4338ca) !important; color: white !important; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center h-100">
<div>
<h6 class="mb-2 fw-bold">Total Uang Paket Data</h6>
<h3 class="fw-bold mb-0">@rupiah($kasir->sum('uang_paket_data'))</h3>
</div>
<i class="bi bi-wifi opacity-50" style="font-size: 45px;"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #ec4899, #be185d) !important; color: white !important; box-shadow: 0 10px 20px rgba(236, 72, 153, 0.3);">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center h-100">
<div>
<h6 class="mb-2 fw-bold">Total Uang Pulsa</h6>
<h3 class="fw-bold mb-0">@rupiah($kasir->sum('uang_pulsa'))</h3>
</div>
<i class="bi bi-phone opacity-50" style="font-size: 45px;"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #f59e0b, #b45309) !important; color: white !important; box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);">
<div class="card-body">
<div class="d-flex justify-content-between align-items-center h-100">
<div>
<h6 class="mb-2 fw-bold">Total Uang Tabungan</h6>
<h3 class="fw-bold mb-0">@rupiah($kasir->sum('uang_tabungan'))</h3>
</div>
<i class="bi bi-piggy-bank opacity-50" style="font-size: 45px;"></i>
</div>
</div>
</div>
</div>

</div>


<!-- Data Kasir -->

@foreach($kasir as $k)

<div class="card card-modern mb-4">

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<h5 class="fw-bold">Data Uang Cash</h5>

<div>

<a href="/kasir/edit/{{ $k->id }}" 
class="btn btn-warning btn-sm"> 
<i class="bi bi-pencil"></i> 
</a>

<button 
class="btn btn-danger btn-sm"
onclick="hapusKasir({{ $k->id }})">
<i class="bi bi-trash"></i>
</button>
</div>

</div>

<div class="row">

<div class="col-md-2 mb-3">
<div class="card card-modern card-2000 text-center">
<div class="card-body">
<h6>2000</h6>
<h4>{{ $k->uang_2000 }}</h4>
<small>@rupiah($k->uang_2000 * 2000)</small>
</div>
</div>
</div>

<div class="col-md-2 mb-3">
<div class="card card-modern card-5000 text-center">
<div class="card-body">
<h6>5000</h6>
<h4>{{ $k->uang_5000 }}</h4>
<small>@rupiah($k->uang_5000 * 5000)</small>
</div>
</div>
</div>

<div class="col-md-2 mb-3">
<div class="card card-modern card-10000 text-center">
<div class="card-body">
<h6>10000</h6>
<h4>{{ $k->uang_10000 }}</h4>
<small>@rupiah($k->uang_10000 * 10000)</small>
</div>
</div>
</div>

<div class="col-md-2 mb-3">
<div class="card card-modern card-20000 text-center">
<div class="card-body">
<h6>20000</h6>
<h4>{{ $k->uang_20000 }}</h4>
<small>@rupiah($k->uang_20000 * 20000)</small>
</div>
</div>
</div>

<div class="col-md-2 mb-3">
<div class="card card-modern card-50000 text-center">
<div class="card-body">
<h6>50000</h6>
<h4>{{ $k->uang_50000 }}</h4>
<small>@rupiah($k->uang_50000 * 50000)</small>
</div>
</div>
</div>

<div class="col-md-2 mb-3">
<div class="card card-modern card-100000 text-center">
<div class="card-body">
<h6>100000</h6>
<h4>{{ $k->uang_100000 }}</h4>
<small>@rupiah($k->uang_100000 * 100000)</small>
</div>
</div>
</div>

</div>

<div class="row mt-3">

<div class="col-md-3 mb-2">
<div class="card card-modern card-atm h-100">
<div class="card-body text-center">
<h6>Uang ATM</h6>
<h4>@rupiah($k->atm)</h4>
</div>
</div>
</div>

<div class="col-md-3 mb-2">
<div class="card card-modern card-hutang h-100">
<div class="card-body text-center">
<h6>diHutang</h6>
<h4>@rupiah($k->dihutang)</h4>
</div>
</div>
</div>

<div class="col-md-3 mb-2">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #6366f1, #4338ca) !important; color:white !important;">
<div class="card-body text-center">
<h6>Paket Data</h6>
<h4>@rupiah($k->uang_paket_data)</h4>
</div>
</div>
</div>

<div class="col-md-3 mb-2">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #ec4899, #be185d) !important; color:white !important;">
<div class="card-body text-center">
<h6>Uang Pulsa</h6>
<h4>@rupiah($k->uang_pulsa)</h4>
</div>
</div>
</div>
</div>

<div class="row mt-4 justify-content-center">
<div class="col-md-3 mb-2">
<div class="card card-modern h-100" style="background: linear-gradient(135deg, #f59e0b, #b45309) !important; color:white !important;">
<div class="card-body text-center">
<h6>Uang Tabungan</h6>
<h4>@rupiah($k->uang_tabungan)</h4>
</div>
</div>
</div>
</div>

<div class="card card-modern mt-3">

<div class="card-body text-center">

<h6>Total Kas</h6>

<h3 class="text-success">

@rupiah(
($k->uang_2000*2000)+
($k->uang_5000*5000)+
($k->uang_10000*10000)+
($k->uang_20000*20000)+
($k->uang_50000*50000)+
($k->uang_100000*100000)+
$k->atm + $k->uang_paket_data + $k->uang_pulsa + $k->uang_tabungan - $k->dihutang
)

</h3>

</div>

</div>

</div>

</div>

@endforeach


<!-- Form Kasir -->

<div class="card card-modern mb-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Input Kasir</h5>

<form method="POST" action="/kasir/simpan">
@csrf

<div class="row">

<div class="col-md-2">
<label>2000</label>
<input type="number" name="uang_2000" class="form-control" value="0">
</div>

<div class="col-md-2">
<label>5000</label>
<input type="number" name="uang_5000" class="form-control" value="0">
</div>

<div class="col-md-2">
<label>10000</label>
<input type="number" name="uang_10000" class="form-control" value="0">
</div>

<div class="col-md-2">
<label>20000</label>
<input type="number" name="uang_20000" class="form-control" value="0">
</div>

<div class="col-md-2">
<label>50000</label>
<input type="number" name="uang_50000" class="form-control" value="0">
</div>

<div class="col-md-2">
<label>100000</label>
<input type="number" name="uang_100000" class="form-control" value="0">
</div>

</div>

<div class="row mt-3">

<div class="col-md-3">
<label>Uang ATM</label>
<input type="number" name="atm" class="form-control" value="0">
</div>

<div class="col-md-3">
<label>diHutang</label>
<input type="number" name="hutang" class="form-control" value="0">
</div>

<div class="col-md-3">
<label>Uang Paket Data</label>
<input type="number" name="uang_paket_data" class="form-control" value="0">
</div>

<div class="col-md-3">
<label>Uang Pulsa</label>
<input type="number" name="uang_pulsa" class="form-control" value="0">
</div>

<div class="col-md-3 mt-3">
<label>Uang Tabungan</label>
<input type="number" name="uang_tabungan" class="form-control" value="0">
</div>

</div>

<button class="btn btn-success mt-3">
<i class="bi bi-save"></i> Simpan
</button>

</form>

</div>

</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusKasir(id){

Swal.fire({
title: 'Hapus Data Kasir?',
text: "Data tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/kasir/hapus/" + id;
}

});

}

</script>

@endsection