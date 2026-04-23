@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Kasir POS ZeroCell</h4>

<style>

.badge-stok{
position:absolute;
top:8px;
right:8px;
font-size:11px;
padding:4px 6px;
border-radius:6px;
font-weight:600;
}

.stok-merah{
background:#ef4444;
color:white;
}

.stok-kuning{
background:#f59e0b;
color:white;
}

.badge-terlaris {
    position: absolute;
    top: -8px;
    left: -8px;
    background: linear-gradient(135deg, #ff9800, #ff5722);
    color: white;
    font-size: 11px;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 700;
    z-index: 5;
    box-shadow: 0 4px 10px rgba(255, 87, 34, 0.4);
    transform: rotate(-5deg);
    border: 2px solid #1f2937;
}

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.06);
}

.cursor-pointer{
cursor:pointer;
transition:0.2s;
}

.cursor-pointer:hover{
transform:scale(1.03);
}

.card-barang {
    height: 240px;
    background: #1f2937;
    border: 1px solid rgba(255,255,255,0.05);
    color: white;
    border-radius: 16px;
    transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.card-barang:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    border-color: rgba(59, 130, 246, 0.5);
}

.img-container {
    width: 100%;
    height: 90px;
    background: #ffffff;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    padding: 8px;
}

.img-barang {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}

.nama-barang {
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    height: 36px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    color: #f3f4f6;
    margin-bottom: 8px;
}

.stok-text {
    font-size: 11px;
    color: #9ca3af;
    background: rgba(255,255,255,0.1);
    padding: 3px 10px;
    border-radius: 12px;
    display: inline-block;
    margin-bottom: 8px;
}

.harga-barang {
    font-size: 16px;
    font-weight: 700;
    color: #4ade80;
    margin-bottom: 0;
}

</style>

<div class="row">

<!-- Barang -->
<div class="col-md-6">

<div class="card card-modern mb-3">
<div class="card-body">

<h5 class="fw-bold mb-3">Cari Barang</h5>

<input 
type="text" 
id="searchBarang" 
class="form-control"
placeholder="Cari barang...">

</div>
</div>

<div class="row" id="daftarBarang">

@foreach($barang as $b)

<div class="col-md-4 mb-3 barang-item">

<div 
class="card card-modern cursor-pointer card-barang position-relative"
onclick="tambahBarang(
{{ $b->id }},
'{{ $b->kategori }} {{ $b->merk }} {{ $b->type }}',
{{ $b->harga_jual }},
{{ $b->harga_beli }}
)">

@if($b->stok <= 1)
<span class="badge-stok stok-merah">
Hampir Habis
</span>

@elseif($b->stok <= 2)
<span class="badge-stok stok-kuning">
Stok Sedikit
</span>
@endif

@if($b->is_terlaris)
<div class="badge-terlaris">
    🔥 Terlaris
</div>
@endif

<div class="card-body text-center p-3">

<div class="img-container">
<img src="{{ $b->gambar ? asset('gambar/'.$b->gambar) : asset('gambar/noimage.png') }}" class="img-barang">
</div>

<h6 class="nama-barang">
{{ $b->kategori }} {{ $b->merk }} {{ $b->type }}
</h6>

<div class="stok-text">
Stok : {{ $b->stok }}
</div>

<h6 class="harga-barang">
@rupiah($b->harga_jual)
</h6>

</div>

</div>

</div>

@endforeach

</div>

</div>

<!-- Keranjang -->
<div class="col-md-6">

<div class="card card-modern">
<div class="card-body">

<h5 class="fw-bold mb-3">Keranjang</h5>

<form method="POST" action="/kasir-pos/simpan">
@csrf

<table class="table table-rounded">

<thead>
<tr>
<th>Barang</th>
<th>Qty</th>
<th>Total</th>
<th></th>
</tr>
</thead>

<tbody id="keranjang"></tbody>

</table>

<hr>

<div class="row">

<div class="col-md-4">
<label>Total</label>
<input type="text" id="total" name="total" class="form-control" readonly>
</div>

<div class="col-md-4">
<label>Bayar</label>
<input 
type="number" 
id="bayar" 
name="bayar" 
class="form-control" 
onkeyup="hitungKembali()">
</div>

<div class="col-md-4">
<label>Kembali</label>
<input 
type="text" 
id="kembali" 
name="kembali" 
class="form-control" 
readonly>
</div>

</div>

<button type="submit" onclick="autoBayar()" class="btn btn-success mt-3 w-100">
Bayar
</button>

</form>

</div>
</div>

<!-- Data Penjualan -->

<div class="card card-modern mt-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Data Penjualan</h5>

<div class="table-responsive">

<table class="table table-hover table-rounded">

<thead class="table-light">

<tr>
<th>No</th>
<th>Total</th>
<th>Bayar</th>
<th>Kembali</th>
<th>Tanggal</th>
<th width="170">Aksi</th>
</tr>

</thead>

<tbody>

@forelse($transaksi ?? [] as $key => $t)

<tr>

<td>
{{ ($transaksi->currentPage()-1)*$transaksi->perPage()+$loop->iteration }}
</td>

<td class="fw-bold text-success">
@rupiah($t->total)
</td>

<td>
@rupiah($t->bayar)
</td>

<td>
@rupiah($t->kembali)
</td>

<td>
{{ date('d-m-Y',strtotime($t->tanggal)) }}
</td>

<td>

<div class="d-flex gap-1">

<a href="/kasir-pos/detail/{{ $t->id }}" 
class="btn btn-sm btn-secondary">
<i class="bi bi-eye"></i>
</a>

<a href="/struk/{{ $t->id }}" 
class="btn btn-sm btn-info">
<i class="bi bi-printer"></i>
</a>

<a href="/kasir-pos/edit/{{ $t->id }}" 
class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>

<button 
class="btn btn-sm btn-danger"
onclick="hapusTransaksi({{ $t->id }})">
<i class="bi bi-trash"></i>
</button>

</div>

</td>

</tr>

@empty

<tr>
<td colspan="6" class="text-center text-muted">
Belum ada transaksi
</td>
</tr>

@endforelse

</tbody>

</table>
<div class="mt-3 d-flex justify-content-end">
{{ $transaksi->links() }}
</div>
</div>

</div>

</div>

</div>

</div>

<script>

var total = 0;

function tambahBarang(id,nama,harga,beli){

var jumlah = 1;

var subtotal = harga * jumlah;

var untung = (harga - beli) * jumlah;

total += parseInt(subtotal);

document.getElementById('total').value = total;

hitungKembali();

var row = `
<tr>

<td>
${nama}

<input type="hidden" name="barang_id[]" value="${id}">
<input type="hidden" name="nama_barang[]" value="${nama}">
<input type="hidden" name="harga[]" value="${harga}">
<input type="hidden" name="keuntungan[]" value="${untung}">
<input type="hidden" name="jumlah[]" value="${jumlah}">

</td>

<td>${jumlah}</td>

<td>Rp ${parseInt(subtotal).toLocaleString()}</td>

<td>
<button 
type="button" 
onclick="hapus(this,${subtotal})" 
class="btn btn-danger btn-sm">
x
</button>
</td>

</tr>
`;

document.getElementById('keranjang').insertAdjacentHTML('beforeend',row);

}

function hapus(btn,subtotal){

btn.closest('tr').remove();

total -= subtotal;

document.getElementById('total').value = total;

hitungKembali();

}

function hitungKembali(){

var bayar = document.getElementById('bayar').value;

if(bayar == '' || isNaN(bayar)){
document.getElementById('kembali').value = 0;
return;
}

bayar = parseInt(bayar);
total = parseInt(total);

var kembali = bayar - total;

if(kembali < 0){
kembali = 0;
}

document.getElementById('kembali').value = kembali;

}

function autoBayar(){

var bayar = document.getElementById('bayar');

if(bayar.value == ''){
bayar.value = total;
}

}

document.getElementById('searchBarang')
.addEventListener('keyup', function(){

let search = this.value;

fetch('/kasir-pos/cari?search=' + search)
.then(response => response.json())
.then(data => {

let html = '';

data.forEach(b => {

let badge = '';

if(b.stok <= 1){
badge = `<span class="badge-stok stok-merah">Hampir Habis</span>`;
}
else if(b.stok <= 2){
badge = `<span class="badge-stok stok-kuning">Stok Sedikit</span>`;
}

let badgeTerlaris = '';
if(b.is_terlaris){
    badgeTerlaris = `<div class="badge-terlaris">🔥 Terlaris</div>`;
}

html += `
<div class="col-md-4 mb-3 barang-item">

<div 
class="card card-modern cursor-pointer card-barang position-relative"
onclick="tambahBarang(
${b.id},
'${b.kategori} ${b.merk} ${b.type}',
${b.harga_jual},
${b.harga_beli}
)">

${badge}
${badgeTerlaris}

<div class="card-body text-center p-3">

<div class="img-container">
<img src="/gambar/${b.gambar ?? 'noimage.png'}" class="img-barang">
</div>

<h6 class="nama-barang">
${b.kategori} ${b.merk} ${b.type}
</h6>

<div class="stok-text">
Stok : ${b.stok}
</div>

<h6 class="harga-barang">
Rp ${parseInt(b.harga_jual).toLocaleString('id-ID')}
</h6>

</div>

</div>

</div>
`;

});

document.getElementById('daftarBarang').innerHTML = html;

});

});

</script>
<style>

.dark-mode .swal2-title{
color:#000 !important;
}

.dark-mode .swal2-html-container{
color:#333 !important;
}

</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

function hapusTransaksi(id){

Swal.fire({
title : 'Hapus Transaksi?',
text: "Data yang dihapus tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#d33',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus!',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {

window.location.href = "/kasir-pos/hapus/" + id;

}

});

}

</script>
@endsection