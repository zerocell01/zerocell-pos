@extends('layout.app')

<style>

/* SweetAlert Hapus Barang - Dark Mode */
body.dark-mode .swal2-title { color:#000 !important; }
body.dark-mode .swal2-html-container { color:#000 !important; }

/* Filter Cards */
.filter-card {
    background: #1f2937;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 16px 20px;
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: 0.3s;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.filter-card:hover {
    transform: translateY(-3px);
    color: white;
}

/* Specific Card Colors for ALL states (Inactive, Hover, Active) */

/* Semua Barang (Blue) */
.filter-semua { background: rgba(59, 130, 246, 0.15); border-color: rgba(59, 130, 246, 0.4); }
.filter-semua:hover { background: rgba(59, 130, 246, 0.25); border-color: rgba(59, 130, 246, 0.6); }
.filter-semua.active { background: linear-gradient(135deg, #3b82f6, #2563eb); border-color: #60a5fa; box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4); }

/* Total Terjual (Green) */
.filter-terjual { background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.4); }
.filter-terjual:hover { background: rgba(16, 185, 129, 0.25); border-color: rgba(16, 185, 129, 0.6); }
.filter-terjual.active { background: linear-gradient(135deg, #10b981, #059669); border-color: #34d399; box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4); }

/* Produk Terlaris (Orange) */
.filter-terlaris { background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.4); }
.filter-terlaris:hover { background: rgba(245, 158, 11, 0.25); border-color: rgba(245, 158, 11, 0.6); }
.filter-terlaris.active { background: linear-gradient(135deg, #f59e0b, #d97706); border-color: #fbbf24; box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4); }

/* Stok Menipis (Red) */
.filter-menipis { background: rgba(239, 68, 68, 0.15); border-color: rgba(239, 68, 68, 0.4); }
.filter-menipis:hover { background: rgba(239, 68, 68, 0.25); border-color: rgba(239, 68, 68, 0.6); }
.filter-menipis.active { background: linear-gradient(135deg, #ef4444, #dc2626); border-color: #fca5a5; box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4); }
.filter-icon {
    font-size: 28px;
    opacity: 0.9;
}
.filter-info h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
}
.filter-info span {
    font-size: 12px;
    opacity: 0.8;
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

<div class="row mb-4">
    <div class="col-md-3">
        <a href="?tab=semua" class="filter-card filter-semua {{ $tab == 'semua' ? 'active' : '' }}">
            <div class="filter-icon"><i class="bi bi-box-seam"></i></div>
            <div class="filter-info">
                <span>Semua Barang</span>
                <h5>{{ $stat_semua }} Item</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="?tab=terjual" class="filter-card filter-terjual {{ $tab == 'terjual' ? 'active' : '' }}">
            <div class="filter-icon"><i class="bi bi-cart-check"></i></div>
            <div class="filter-info">
                <span>Total Barang Terjual</span>
                <h5>{{ $stat_terjual }} Item laku</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="?tab=terlaris" class="filter-card filter-terlaris {{ $tab == 'terlaris' ? 'active' : '' }}">
            <div class="filter-icon"><i class="bi bi-star"></i></div>
            <div class="filter-info">
                <span>Produk Terlaris</span>
                <h5>Top Produk</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="?tab=menipis" class="filter-card filter-menipis {{ $tab == 'menipis' ? 'active' : '' }}">
            <div class="filter-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="filter-info">
                <span>Stok Menipis</span>
                <h5>{{ $stat_menipis }} Item</h5>
            </div>
        </a>
    </div>
</div>

<div class="card shadow-sm">
<div class="card-body">

<!-- Search & Filter -->
<form method="GET" action="/barang">
<input type="hidden" name="tab" value="{{ $tab }}">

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
<th>Terjual</th>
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

<td>
    <span class="badge bg-primary">
        {{ $b->transaksi_details_sum_jumlah ?? 0 }}
    </span>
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