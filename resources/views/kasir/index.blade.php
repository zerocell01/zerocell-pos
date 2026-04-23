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

.gradient-success{
background: linear-gradient(135deg,#10b981,#059669);
color:white;
}

.card-2000{
background: linear-gradient(135deg,#6b7280,#4b5563);
color:white;
}

.card-5000{
background: linear-gradient(135deg,#3b82f6,#2563eb);
color:white;
}

.card-10000{
background: linear-gradient(135deg,#10b981,#059669);
color:white;
}

.card-20000{
background: linear-gradient(135deg,#f59e0b,#d97706);
color:white;
}

.card-50000{
background: linear-gradient(135deg,#8b5cf6,#6d28d9);
color:white;
}

.card-100000{
background: linear-gradient(135deg,#ef4444,#dc2626);
color:white;
}

.card-atm{
background: linear-gradient(135deg,#06b6d4,#0891b2);
color:white;
}

.card-hutang{
background: linear-gradient(135deg,#b91c1c,#7f1d1d);
color:white;
}

</style>

<!-- Total Kas -->

<div class="row mb-4">

<div class="col-md-4">
<div class="card card-modern gradient-success">
<div class="card-body">

<h6>Total Uang</h6>

<h3>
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

<div class="col-md-6">
<div class="card card-modern card-atm">
<div class="card-body text-center">
<h6>Uang ATM</h6>
<h4>@rupiah($k->atm)</h4>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-hutang">
<div class="card-body text-center">
<h6>diHutang</h6>
<h4>@rupiah($k->dihutang)</h4>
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
$k->atm - $k->dihutang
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

<div class="col-md-6">
<label>Uang ATM</label>
<input type="number" name="atm" class="form-control" value="0">
</div>

<div class="col-md-6">
<label>diHutang</label>
<input type="number" name="hutang" class="form-control" value="0">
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