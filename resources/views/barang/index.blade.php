@extends('layout.app')

<style>

/* SweetAlert Hapus Barang - Dark Mode */

body.dark-mode .swal2-title{
color:#000 !important;
}

body.dark-mode .swal2-html-container{
color:#000 !important;
}

</style>
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
<h4>Stok Barang</h4>

<div>
<a href="/barang/tambah" class="btn btn-primary">
<i class="bi bi-plus"></i> Tambah Barang
</a>
<a href="/barang/export" class="btn btn-success">
<i class="bi bi-file-earmark-excel"></i> Export Excel
</a>
</div>
</div>

<div class="card shadow-sm">
<div class="card-body">

<!-- Search & Filter -->
<form method="GET" action="/barang">

<div class="row mb-3">

<div class="col-md-3">
<input 
type="text" 
name="search"
class="form-control"
placeholder="Cari barang..."
value="{{ request('search') }}">
</div>

<div class="col-md-2">
<select name="kategori" class="form-control">
<option value="">Kategori</option>
@foreach($kategori as $k)
<option 
value="{{ $k->kategori }}"
{{ request('kategori') == $k->kategori ? 'selected' : '' }}>
{{ $k->kategori }}
</option>
@endforeach
</select>
</div>

<div class="col-md-2">
<select name="merk" class="form-control">
<option value="">Merk</option>
@foreach($merk as $m)
<option 
value="{{ $m->merk }}"
{{ request('merk') == $m->merk ? 'selected' : '' }}>
{{ $m->merk }}
</option>
@endforeach
</select>
</div>

<div class="col-md-2">
<select name="type" class="form-control">
<option value="">Type</option>
@foreach($type as $t)
<option 
value="{{ $t->type }}"
{{ request('type') == $t->type ? 'selected' : '' }}>
{{ $t->type }}
</option>
@endforeach
</select>
</div>

<div class="col-md-3">

<button class="btn btn-primary">
<i class="bi bi-search"></i> Cari
</button>

<a href="/barang" class="btn btn-secondary">
Reset
</a>

</div>

</div>

</form>

<div class="table-responsive">

<table class="table table-hover align-middle table-rounded">

<thead class="table-light">
<tr>
<th>No</th>
<th>Barang</th>
<th>Kategori</th>
<th>Merk</th>
<th>Type</th>
<th>Stok</th>
<th>Harga Jual</th>
<th width="150">Aksi</th>
</tr>
</thead>

<tbody>

@foreach($barang as $key => $b)

<tr>

<td>{{ ($barang->currentPage()-1) * $barang->perPage() + $key + 1 }}</td>

<td>
<div class="d-flex align-items-center gap-2">

@if($b->gambar)
<img 
src="{{ asset('gambar/'.$b->gambar) }}" 
width="40" 
height="40"
style="object-fit:cover;border-radius:8px;">
@else
<img 
src="https://via.placeholder.com/40" 
width="40"
style="border-radius:8px;">
@endif

<strong>{{ $b->nama_barang }}</strong>

</div>
</td>

<td>{{ $b->kategori }}</td>

<td>{{ $b->merk }}</td>

<td>{{ $b->type }}</td>

<td>
@if($b->stok <= 5)
<span class="badge bg-danger">
{{ $b->stok }}
</span>
@else
<span class="badge bg-success">
{{ $b->stok }}
</span>
@endif
</td>

<td>@rupiah($b->harga_jual)</td>

<td>

<div class="d-flex gap-1">

<a href="/barang/edit/{{ $b->id }}" 
class="btn btn-sm btn-warning">
<i class="bi bi-pencil"></i>
</a>

<button 
class="btn btn-sm btn-danger"
onclick="hapusBarang({{ $b->id }}, '{{ $b->nama_barang }}')">
<i class="bi bi-trash"></i>
</button>

</div>

</td>

</tr>




@endforeach

</tbody>

</table>

</div>

<!-- Pagination -->
<div class="mt-3">
{{ $barang->withQueryString()->links() }}
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

function hapusBarang(id, nama){

Swal.fire({
title: 'Hapus Barang?',
html: "Yakin ingin menghapus <b>"+nama+"</b> ?",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus!',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/barang/hapus/" + id;
}

});

}

</script>
@endsection