@extends('layout.app')

<style>

/* Select2 Dark Mode */

body.dark-mode .select2-container--default .select2-selection--single{
background:#1e293b !important;
border:1px solid #475569 !important;
color:#fff !important;
}

body.dark-mode .select2-container--default .select2-selection__rendered{
color:#fff !important;
}

body.dark-mode .select2-dropdown{
background:#1e293b !important;
color:#fff !important;
border:1px solid #475569 !important;
}

body.dark-mode .select2-results__option{
background:#1e293b !important;
color:#fff !important;
}

body.dark-mode .select2-results__option--highlighted{
background:#3b82f6 !important;
color:#fff !important;
}

body.dark-mode .select2-search__field{
background:#1e293b !important;
color:#fff !important;
border:1px solid #475569 !important;
}

</style>

@section('content')

<h4 class="mb-4 fw-bold">Tambah Barang</h4>

<div class="card shadow-sm">
<div class="card-header">
Form Tambah Barang
</div>

<div class="card-body">

<form method="POST" action="/barang/simpan" enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6">

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control" required>
</div>

<div class="mb-3">
<label>Kategori</label>

<select name="kategori" class="form-control select2" required>
<option value="">Pilih / Tambah Kategori</option>

@foreach($kategori as $k)

<option value="{{ $k->kategori }}">
{{ $k->kategori }}
</option>
@endforeach

</select>

</div>

<div class="mb-3">
<label>Merk</label>

<select name="merk" class="form-control select2" required>
<option value="">Pilih / Tambah Merk</option>

@foreach($merk as $m)

<option value="{{ $m->merk }}">
{{ $m->merk }}
</option>
@endforeach

</select>

</div>

<div class="mb-3">
<label>Type</label>

<select name="type" class="form-control select2" required>
<option value="">Pilih / Tambah Type</option>

@foreach($type as $t)

<option value="{{ $t->type }}">
{{ $t->type }}
</option>
@endforeach

</select>

</div>

</div>

<div class="col-md-6">

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>

<div class="mb-3">
<label>Harga Beli</label>
<input type="number" name="harga_beli" id="harga_beli" class="form-control" required>
</div>

<div class="mb-3">
<label>Harga Jual</label>
<input type="number" name="harga_jual" id="harga_jual" class="form-control" required>
</div>

<div class="mb-3">
<label>Keuntungan</label>
<input type="text" id="keuntungan" class="form-control" readonly>
</div>

<div class="mb-3">
<label>Gambar Barang</label>
<input type="file" name="gambar" class="form-control" onchange="previewGambar(event)">
</div>

<div class="mb-3">
<img id="preview" width="120" style="display:none;border-radius:10px;">
</div>

</div>

</div>

<button class="btn btn-primary">
<i class="bi bi-save"></i> Simpan
</button>

<a href="/barang" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

<!-- jQuery -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 -->

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

$(document).ready(function() {
$('.select2').select2({
tags: true,
width: '100%',
placeholder: "Pilih atau ketik baru"
});
});


function previewGambar(event){

var reader = new FileReader();

reader.onload = function(){
var output = document.getElementById('preview');
output.src = reader.result;
output.style.display = 'block';
}

reader.readAsDataURL(event.target.files[0]);

}


// Hitung keuntungan otomatis

document.getElementById('harga_beli').addEventListener('keyup', hitung);
document.getElementById('harga_jual').addEventListener('keyup', hitung);

function hitung(){

var beli = document.getElementById('harga_beli').value || 0;
var jual = document.getElementById('harga_jual').value || 0;

var hasil = jual - beli;

document.getElementById('keuntungan').value = 
"Rp " + parseInt(hasil).toLocaleString('id-ID');

}

</script>

@endsection
