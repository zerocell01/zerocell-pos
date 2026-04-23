@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Pengeluaran</h4>

<style>

/* SweetAlert Pengeluaran - Dark Mode */

body.dark-mode .swal2-title{
color:#000 !important;
}

body.dark-mode .swal2-html-container{
color:#000 !important;
}

.gradient-danger{
background: linear-gradient(135deg,#ef4444,#dc2626);
}

.dark-mode .gradient-danger{
color:white;
}

/* Pastikan text putih tetap */

.gradient-danger{
background: linear-gradient(135deg,#ef4444,#dc2626);
color:white !important;
}

.gradient-danger h3,
.gradient-danger h6{
color:white !important;
}
</style>

<!-- Statistik -->

<div class="row mb-4">

<div class="col-md-4">
<div class="card card-modern gradient-danger">
<div class="card-body">

<h6>Total Pengeluaran</h6>

<h3>
@rupiah($pengeluaran->sum('jumlah'))
</h3>

</div>
</div>
</div>

</div>

<!-- Form Pengeluaran -->

<div class="card card-modern mb-4">

<div class="card-body">

<h5 class="fw-bold mb-3">Tambah Pengeluaran</h5>

<form method="POST" action="/pengeluaran/simpan">
@csrf

<div class="row">

<div class="col-md-6">
<div class="mb-3">
<label class="form-label">Keterangan</label>
<input 
type="text" 
name="keterangan" 
class="form-control"
placeholder="Contoh : Beli Stock"
required>
</div>
</div>

<div class="col-md-4">
<div class="mb-3">
<label class="form-label">Jumlah</label>
<input 
type="number" 
name="jumlah" 
class="form-control"
required>
</div>
</div>

<div class="col-md-2 d-flex align-items-end">
<button class="btn btn-danger w-100">
<i class="bi bi-save"></i> Simpan
</button>
</div>

</div>

</form>

</div>
</div>

<!-- Table Pengeluaran -->

<div class="card card-modern">

<div class="card-body">

<div class="d-flex justify-content-between mb-3">

<h5 class="fw-bold">Data Pengeluaran</h5>

<h6>
Total :
<b class="text-danger">
@rupiah($pengeluaran->sum('jumlah'))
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

@forelse($pengeluaran as $key => $p)

<tr>

<td>{{ $pengeluaran->firstItem() + $key }}</td>

<td class="fw-semibold">
{{ $p->keterangan }}
</td>

<td class="text-danger fw-bold">
@rupiah($p->jumlah)
</td>

<td>
{{ date('d-m-Y', strtotime($p->tanggal)) }}
</td>

<td>

<div class="d-flex gap-1">

<a href="/pengeluaran/edit/{{ $p->id }}" 
class="btn btn-sm btn-warning"> 
<i class="bi bi-pencil"></i> 
</a>

<button 
class="btn btn-sm btn-danger"
onclick="hapusPengeluaran({{ $p->id }})"> 
<i class="bi bi-trash"></i> 
</button>

</div>

</td>

</tr>


@empty

<tr>
<td colspan="5" class="text-center text-muted">
Belum ada data pengeluaran
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

<!-- Pagination -->

<div class="mt-3">
{{ $pengeluaran->links() }}
</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusPengeluaran(id){

Swal.fire({
title: 'Hapus Pengeluaran?',
text: "Data tidak bisa dikembalikan!",
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#dc3545',
cancelButtonColor: '#6c757d',
confirmButtonText: 'Ya, Hapus',
cancelButtonText: 'Batal'
}).then((result) => {

if (result.isConfirmed) {
window.location.href = "/pengeluaran/hapus/" + id;
}

});

}

</script>
@endsection