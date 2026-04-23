@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Data Servis</h4>

<style>

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.06);
background:white;
}

/* dark mode hanya card biasa */

body.dark-mode .card-modern:not(
.card-blue,
.card-green,
.card-orange,
.card-purple,
.card-red,
.card-cyan
){
background:#334155 !important;
color:#f1f5f9 !important;
}

body.dark-mode .card-modern:not(
.card-blue,
.card-green,
.card-orange,
.card-purple,
.card-red,
.card-cyan
) .card-body{
background:#334155 !important;
}

/* Card Hover */

.card-stat{
cursor:pointer;
transition:0.2s;
color:white;
}

.card-stat:hover{
transform:translateY(-3px);
}

/* Gradient Card */

.card-blue{
background:linear-gradient(135deg,#3b82f6,#2563eb);
color:white;
}

.card-green{
background:linear-gradient(135deg,#10b981,#059669);
color:white;
}

.card-orange{
background:linear-gradient(135deg,#f59e0b,#d97706);
color:white;
}

.card-purple{
background:linear-gradient(135deg,#8b5cf6,#6d28d9);
color:white;
}

.card-red{
background:linear-gradient(135deg,#ef4444,#dc2626);
color:white;
}

.card-cyan{
background:linear-gradient(135deg,#06b6d4,#0891b2);
color:white;
}

/* Status */

.status-proses{
background:#f59e0b;
color:white;
padding:4px 10px;
border-radius:8px;
}

.status-selesai{
background:#10b981;
color:white;
padding:4px 10px;
border-radius:8px;
}

.status-diambil{
background:#3b82f6;
color:white;
padding:4px 10px;
border-radius:8px;
}

</style>


<div class="row">

<!-- FORM TAMBAH -->
<div class="col-md-6">

<div class="card card-modern mb-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Tambah Servis</h5>

<form method="POST" action="/servis/simpan">
@csrf

<div class="mb-2">
<label>Nama Customer</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-2">
<label>Tanggal</label>
<input type="date" name="tanggal_masuk" class="form-control" required>
</div>

<div class="mb-2">
<label>Type HP</label>
<input type="text" name="type_hp" class="form-control" required>
</div>

<div class="mb-2">
<label>Kerusakan</label>
<textarea name="kerusakan" class="form-control"></textarea>
</div>

<div class="row">

<div class="col-md-4">
<label>Modal</label>
<input type="number" name="modal" id="modal" class="form-control" value="0">
</div>

<div class="col-md-4">
<label>Harga</label>
<input type="number" name="harga" id="harga" class="form-control" value="0">
</div>

<div class="col-md-4">
<label>Untung</label>
<input type="text" id="keuntungan" class="form-control" readonly>
</div>

</div>

<div class="mt-2">
<label>Status</label>

<select name="status" class="form-control">
<option value="Proses">Proses</option>
<option value="Selesai">Selesai</option>
<option value="Diambil">Diambil</option>
</select>

</div>

<button class="btn btn-success mt-3 w-100">
Simpan
</button>

</form>

</div>

</div>

<!-- Sparepart -->

<div class="card card-modern card-stat card-blue text-center p-3"
onclick="window.location='/sparepart'">

<h5>Stock Sparepart</h5>

</div>

</div>


<!-- CARD KANAN -->
<div class="col-md-6">

<div class="row g-3">

<div class="col-md-6">
<div class="card card-modern card-stat card-blue text-center p-3">
<h6>Servis Hari Ini</h6>
<h3>{{ $servis_hari_ini }}</h3>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-stat card-green text-center p-3">
<h6>Total Servis</h6>
<h3>{{ $total_servis }}</h3>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-stat card-orange text-center p-3">
<h6>Pendapatan Hari Ini</h6>
<h6>@rupiah($pendapatan_harian)</h6>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-stat card-purple text-center p-3">
<h6>Total Pendapatan</h6>
<h6>@rupiah($pendapatan_total)</h6>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-stat card-red text-center p-3">
<h6>Pendapatan Mingguan</h6>
<h6>@rupiah($pendapatan_mingguan)</h6>
</div>
</div>

<div class="col-md-6">
<div class="card card-modern card-stat card-cyan text-center p-3">
<h6>Pendapatan Bulanan</h6>
<h6>@rupiah($pendapatan_bulanan)</h6>
</div>
</div>

</div>


<!-- Chart -->

<div class="card card-modern mt-3">

<div class="card-body">

<h6 class="fw-bold">Grafik Pendapatan Servis</h6>

<canvas id="grafikServis" height="120"></canvas>

</div>

</div>

</div>

</div>


<!-- DATA SERVIS -->

<div class="card card-modern mt-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Data Servis</h5>

<div class="table-responsive">

<table class="table table-hover table-rounded">

<thead>

<tr>
<th>No</th>
<th>Customer</th>
<th>HP</th>
<th>Kerusakan</th>
<th>Modal</th>
<th>Harga</th>
<th>Untung</th>
<th>Status</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

@foreach($servis as $key => $s)

<tr>

<td>{{ $servis->firstItem() + $key }}</td>

<td>
{{ $s->nama }}
<br>
<small>{{ $s->tanggal_masuk }}</small>
</td>

<td>{{ $s->type_hp }}</td>

<td>{{ $s->kerusakan }}</td>

<td>@rupiah($s->modal)</td>

<td>@rupiah($s->harga)</td>

<td class="text-success fw-bold">
@rupiah($s->keuntungan)
</td>

<td>

@if($s->status == 'Proses')
<span class="status-proses">Proses</span>
@endif

@if($s->status == 'Selesai')
<span class="status-selesai">Selesai</span>
@endif

@if($s->status == 'Diambil')
<span class="status-diambil">Diambil</span>
@endif

</td>

<td>

<a href="/servis/edit/{{ $s->id }}" 
class="btn btn-warning btn-sm">
Edit
</a>

<button 
class="btn btn-danger btn-sm"
onclick="hapusServis({{ $s->id }})">
Hapus
</button>

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="mt-3">
{{ $servis->links() }}
</div>

</div>

</div>

</div>


<script>

document.getElementById('modal').addEventListener('keyup', hitung);
document.getElementById('harga').addEventListener('keyup', hitung);

function hitung(){

var modal = document.getElementById('modal').value || 0;
var harga = document.getElementById('harga').value || 0;

var hasil = harga - modal;

document.getElementById('keuntungan').value =
"Rp " + parseInt(hasil).toLocaleString('id-ID');

}

</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

var ctx = document.getElementById('grafikServis');

new Chart(ctx, {
type: 'line',
data: {
labels: {!! json_encode($tanggal) !!},
datasets: [{
label: 'Pendapatan',
data: {!! json_encode($total) !!},
borderColor:'#3b82f6',
backgroundColor:'rgba(59,130,246,0.2)',
borderWidth:2,
tension:0.4,
fill:true
}]
}
});

</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusServis(id){

Swal.fire({
title: 'Hapus Data Servis?',
text: "Data tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/servis/hapus/" + id;
}

});

}

</script>
@endsection