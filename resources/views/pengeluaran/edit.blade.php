@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Edit Pengeluaran</h4>

<style>

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.06);
}

</style>

<div class="card card-modern">

<div class="card-body">

<h5 class="fw-bold mb-3">Edit Data Pengeluaran</h5>

<form method="POST" action="/pengeluaran/update/{{ $data->id }}">
@csrf

<div class="row">

<div class="col-md-6">

<div class="mb-3">
<label>Keterangan</label>
<input 
type="text" 
name="keterangan" 
class="form-control" 
value="{{ $data->keterangan }}" 
required>
</div>

</div>

<div class="col-md-6">

<div class="mb-3">
<label>Jumlah</label>
<input 
type="number" 
name="jumlah"
id="jumlah"
class="form-control" 
value="{{ $data->jumlah }}" 
required>
</div>

<div class="mb-3">
<label>Preview Rupiah</label>
<input 
type="text" 
id="preview"
class="form-control"
readonly>
</div>

</div>

</div>

<div class="mt-3">

<button class="btn btn-primary">
<i class="bi bi-save"></i> Update
</button>

<a href="/pengeluaran" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</a>

</div>

</form>

</div>

</div>

<script>

document.getElementById('jumlah').addEventListener('keyup', formatRupiah);

function formatRupiah(){

var angka = document.getElementById('jumlah').value || 0;

document.getElementById('preview').value =
"Rp " + parseInt(angka).toLocaleString('id-ID');

}

// trigger awal
formatRupiah();

</script>

@endsection
