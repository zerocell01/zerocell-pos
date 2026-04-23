@extends('layout.app')

<style>

/* SweetAlert khusus Sparepart */

body.dark-mode .swal2-popup{
background:#ffffff !important;
color:#000 !important;
}

body.dark-mode .swal2-title{
color:#000 !important;
}

body.dark-mode .swal2-html-container{
color:#333 !important;
}

body.dark-mode .swal2-confirm{
background:#000 !important;
border:none !important;
}

</style>

@section('content')

<h4 class="mb-4 fw-bold">Stock Sparepart</h4>

<div class="card mb-4">
<div class="card-body">

<form method="POST" action="/sparepart/simpan">
@csrf

<div class="row">

<div class="col-md-3">
<label>Jenis</label>
<input type="text" name="jenis" class="form-control" required>
</div>

<div class="col-md-3">
<label>Type</label>
<input type="text" name="type" class="form-control" required>
</div>

<div class="col-md-2">
<label>Stok</label>
<input type="number" name="stok" class="form-control" required>
</div>

<div class="col-md-2">
<label>Harga Modal</label>
<input type="number" name="harga_modal" class="form-control">
</div>

<div class="col-md-2">
<label>Harga Jual</label>
<input type="number" name="harga_jual" class="form-control">
</div>

</div>

<button class="btn btn-success mt-3">
Tambah Sparepart
</button>

</form>

</div>
</div>


<div class="card">
<div class="card-body">

<table class="table table-hover table-rounded">

<thead>
<tr>
<th>No</th>
<th>Jenis</th>
<th>Type</th>
<th>Stok</th>
<th>Modal</th>
<th>Jual</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($sparepart as $key => $s)

<tr>

<td>{{ $key+1 }}</td>
<td>{{ $s->jenis }}</td>
<td>{{ $s->type }}</td>
<td>{{ $s->stok }}</td>
<td>@rupiah($s->harga_modal)</td>
<td>@rupiah($s->harga_jual)</td>

<td>

<a href="/sparepart/edit/{{ $s->id }}" 
class="btn btn-warning btn-sm">
Edit
</a>

<button 
class="btn btn-danger btn-sm"
onclick="hapusSparepart({{ $s->id }})">
Hapus
</button>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusSparepart(id){

Swal.fire({
title: 'Hapus Sparepart?',
text: "Data tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/sparepart/hapus/" + id;
}

});

}

</script>


@endsection