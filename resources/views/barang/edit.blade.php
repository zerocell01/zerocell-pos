@extends('layout.app')

@section('content')

<h4>Edit Barang</h4>

<div class="card shadow-sm">
<div class="card-body">

<form method="POST" action="/barang/update/{{ $data->id }}" enctype="multipart/form-data">
@csrf

<div class="row">

<div class="col-md-6">

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" 
name="nama_barang"
value="{{ $data->nama_barang }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text"
name="kategori"
value="{{ $data->kategori }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Merk</label>
<input type="text"
name="merk"
value="{{ $data->merk }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Type</label>
<input type="text"
name="type"
value="{{ $data->type }}"
class="form-control" required>
</div>

</div>


<div class="col-md-6">

<div class="mb-3">
<label>Stok</label>
<input type="number"
name="stok"
value="{{ $data->stok }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Harga Beli</label>
<input type="number"
name="harga_beli"
value="{{ $data->harga_beli }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Harga Jual</label>
<input type="number"
name="harga_jual"
value="{{ $data->harga_jual }}"
class="form-control" required>
</div>

<div class="mb-3">
<label>Gambar Barang</label>
<input type="file" 
name="gambar" 
class="form-control"
onchange="previewGambar(event)">
</div>

<div class="mb-3">

@if($data->gambar)
<img 
src="{{ asset('gambar/'.$data->gambar) }}"
id="preview"
width="120"
style="border-radius:10px;">
@else
<img 
id="preview"
width="120"
style="display:none;">
@endif

</div>

</div>

</div>

<button class="btn btn-primary">
<i class="bi bi-save"></i> Update
</button>

<a href="/barang" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

<script>

function previewGambar(event){

var reader = new FileReader();

reader.onload = function(){
var output = document.getElementById('preview');
output.src = reader.result;
output.style.display = 'block';
}

reader.readAsDataURL(event.target.files[0]);

}

</script>

@endsection