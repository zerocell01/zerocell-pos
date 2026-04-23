@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Edit Data Servis</h4>

<style>

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.06);
}

</style>

<div class="card card-modern">

<div class="card-body">

<form method="POST" action="/servis/update/{{ $data->id }}">
@csrf

<div class="row">

<div class="col-md-4 mb-3">
<label>Nama Customer</label>
<input 
type="text" 
name="nama" 
class="form-control"
value="{{ $data->nama }}"
required>
</div>

<div class="col-md-4 mb-3">
<label>Tanggal Masuk</label>
<input 
type="date" 
name="tanggal_masuk" 
class="form-control"
value="{{ $data->tanggal_masuk }}"
required>
</div>

<div class="col-md-4 mb-3">
<label>Type HP</label>
<input 
type="text" 
name="type_hp" 
class="form-control"
value="{{ $data->type_hp }}"
required>
</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">
<label>Kelengkapan</label>
<input 
type="text" 
name="kelengkapan" 
class="form-control"
value="{{ $data->kelengkapan }}">
</div>

<div class="col-md-6 mb-3">
<label>Garansi</label>
<input 
type="text" 
name="garansi" 
class="form-control"
value="{{ $data->garansi }}">
</div>

</div>

<div class="mb-3">
<label>Kerusakan</label>
<textarea 
name="kerusakan" 
class="form-control">{{ $data->kerusakan }}</textarea>
</div>

<div class="row">

<div class="col-md-4 mb-3">
<label>Modal Sparepart</label>
<input 
type="number" 
name="modal" 
id="modal"
class="form-control"
value="{{ $data->modal }}">
</div>

<div class="col-md-4 mb-3">
<label>Harga Servis</label>
<input 
type="number" 
name="harga" 
id="harga"
class="form-control"
value="{{ $data->harga }}">
</div>

<div class="col-md-4 mb-3">
<label>Keuntungan</label>
<input 
type="text" 
id="keuntungan"
class="form-control"
value="@rupiah($data->keuntungan)"
readonly>
</div>

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option 
value="Proses"
{{ $data->status == 'Proses' ? 'selected' : '' }}>
Proses
</option>

<option 
value="Selesai"
{{ $data->status == 'Selesai' ? 'selected' : '' }}>
Selesai
</option>

<option 
value="Diambil"
{{ $data->status == 'Diambil' ? 'selected' : '' }}>
Diambil
</option>

</select>

</div>

<button class="btn btn-success">
<i class="bi bi-save"></i> Update
</button>

<a href="/servis" class="btn btn-secondary">
Kembali
</a>

</form>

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

@endsection
