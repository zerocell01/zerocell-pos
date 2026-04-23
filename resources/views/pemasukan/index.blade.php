@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Pemasukan</h4>

<style>

/* SweetAlert Pemasukan - Dark Mode */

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
}

</style>

<!-- Statistik -->

<div class="row mb-4">

<div class="col-md-4">
<div class="card card-modern text-white gradient-success">
<div class="card-body">

<h6>Total Pemasukan</h6>

<h3>
@rupiah($pemasukan->sum('jumlah'))
</h3>

</div>
</div>
</div>

</div>

<!-- Form -->

<div class="card card-modern mb-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Tambah Pemasukan</h5>

<form method="POST" action="/pemasukan/simpan">
@csrf

<div class="row">

<div class="col-md-6">
<div class="mb-3">
<label>Keterangan</label>
<input 
type="text" 
name="keterangan" 
class="form-control" 
placeholder="Contoh : Modal Tambahan"
required>
</div>
</div>

<div class="col-md-4">
<div class="mb-3">
<label>Jumlah</label>
<input 
type="number" 
name="jumlah" 
class="form-control" 
placeholder="Masukkan jumlah"
required>
</div>
</div>

<div class="col-md-2 d-flex align-items-end">
<button class="btn btn-primary w-100">
<i class="bi bi-save"></i> Simpan
</button>
</div>

</div>

</form>

</div>

</div>

<!-- Table -->

<div class="card card-modern">

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<h5 class="fw-bold">Data Pemasukan</h5>

<h6>
Total :
<b class="text-success">
@rupiah($pemasukan->sum('jumlah'))
</b>
</h6>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle table-rounded">

<thead class="table-light">
<tr>
<th width="60">No</th>
<th>Keterangan</th>
<th>Jumlah</th>
<th>Tanggal</th>
<th width="120">Aksi</th>
</tr>
</thead>

<tbody>

@forelse($pemasukan as $key => $p)

<tr>

<td>{{ $pemasukan->firstItem() + $key }}</td>

<td class="fw-semibold">
{{ $p->keterangan }}
</td>

<td class="text-success fw-bold">
@rupiah($p->jumlah)
</td>

<td>
{{ date('d-m-Y',strtotime($p->tanggal)) }}
</td>

<td>

<div class="d-flex gap-1">

<a href="/pemasukan/edit/{{ $p->id }}" 
class="btn btn-sm btn-warning"> 
<i class="bi bi-pencil"></i> 
</a>

<button 
class="btn btn-sm btn-danger"
onclick="hapusPemasukan({{ $p->id }})"> 
<i class="bi bi-trash"></i> 
</button>

</div>

</td>

</tr>


@empty

<tr>
<td colspan="5" class="text-center text-muted">
Belum ada data pemasukan
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

<!-- Pagination -->

<div class="mt-3">
{{ $pemasukan->links() }}
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusPemasukan(id){

Swal.fire({
title: 'Hapus Pemasukan?',
text: "Data tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/pemasukan/hapus/" + id;
}

});

}

</script>

@endsection