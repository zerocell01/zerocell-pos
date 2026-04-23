@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Laporan ZeroCell</h4>

<style>

.card-modern{
border:none;
border-radius:15px;
box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.gradient-success{
background: linear-gradient(45deg,#1cc88a,#17a673);
}

.gradient-primary{
background: linear-gradient(45deg,#4e73df,#224abe);
}

.gradient-warning{
background: linear-gradient(45deg,#f6c23e,#dda20a);
}

.gradient-danger{
background: linear-gradient(45deg,#e74a3b,#be2617);
}

.card-icon{
font-size:25px;
opacity:0.7;
}

.card-sub-dark {
    background: #2a3447; /* Lighter than body background to be visible */
    color: white;
    border: none;
    border-radius: 12px;
    padding: 18px 20px;
    transition: 0.3s;
    border-left: 4px solid transparent;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.card-sub-dark:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.card-penjualan { border-left-color: #3b82f6; }
.card-pengeluaran { border-left-color: #ef4444; }
.card-pemasukan { border-left-color: #10b981; }
.card-laba { border-left-color: #8b5cf6; }

.sub-title {
    font-size: 13px;
    color: #9ca3af;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.sub-value { font-size: 22px; font-weight: 700; margin: 0; }
.val-blue { color: #60a5fa; }
.val-red { color: #f87171; }
.val-green { color: #4ade80; }
.val-purple { color: #c084fc; }

</style>

<!-- Statistik -->

<div class="row mb-4">

<div class="col-md-3">
<div class="card card-modern card-gradient-blue">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Total Penjualan</h6>
<h3>@rupiah($total_penjualan)</h3>
</div>
<div class="card-icon">
<i class="bi bi-cart"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-modern card-gradient-green">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Total Pemasukan</h6>
<h3>@rupiah($total_pemasukan)</h3>
</div>
<div class="card-icon">
<i class="bi bi-cash"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-modern card-gradient-red">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Total Pengeluaran</h6>
<h3>@rupiah($total_pengeluaran)</h3>
</div>
<div class="card-icon">
<i class="bi bi-credit-card"></i>
</div>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card card-modern card-gradient-purple">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Laba Bersih</h6>
<h3>@rupiah($laba_bersih)</h3>
</div>
<div class="card-icon">
<i class="bi bi-graph-up"></i>
</div>
</div>
</div>
</div>

</div>


<!-- Laporan Ringkasan -->

<!-- Ringkasan Penjualan -->
<div class="row mb-4 g-3">
<div class="col-md-4">
<div class="card-sub-dark card-penjualan">
<div class="sub-title">Total Penjualan Harian</div>
<div class="sub-value val-blue">@rupiah($penjualan_harian)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-penjualan">
<div class="sub-title">Total Penjualan Mingguan</div>
<div class="sub-value val-blue">@rupiah($penjualan_mingguan)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-penjualan">
<div class="sub-title">Total Penjualan Bulanan</div>
<div class="sub-value val-blue">@rupiah($penjualan_bulanan)</div>
</div>
</div>
</div>

<!-- Ringkasan Pengeluaran -->
<div class="row mb-4 g-3">
<div class="col-md-4">
<div class="card-sub-dark card-pengeluaran">
<div class="sub-title">Total Pengeluaran Harian</div>
<div class="sub-value val-red">@rupiah($pengeluaran_harian)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-pengeluaran">
<div class="sub-title">Total Pengeluaran Mingguan</div>
<div class="sub-value val-red">@rupiah($pengeluaran_mingguan)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-pengeluaran">
<div class="sub-title">Total Pengeluaran Bulanan</div>
<div class="sub-value val-red">@rupiah($pengeluaran_bulanan)</div>
</div>
</div>
</div>

<!-- Ringkasan Pemasukan -->
<div class="row mb-4 g-3">
<div class="col-md-4">
<div class="card-sub-dark card-pemasukan">
<div class="sub-title">Total Pemasukan Harian</div>
<div class="sub-value val-green">@rupiah($pemasukan_harian)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-pemasukan">
<div class="sub-title">Total Pemasukan Mingguan</div>
<div class="sub-value val-green">@rupiah($pemasukan_mingguan)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-pemasukan">
<div class="sub-title">Total Pemasukan Bulanan</div>
<div class="sub-value val-green">@rupiah($pemasukan_bulanan)</div>
</div>
</div>
</div>

<!-- Ringkasan Laba Penjualan -->
<div class="row mb-4 g-3">
<div class="col-md-4">
<div class="card-sub-dark card-laba">
<div class="sub-title">Laba Penjualan Harian</div>
<div class="sub-value val-purple">@rupiah($harian)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-laba">
<div class="sub-title">Laba Penjualan Mingguan</div>
<div class="sub-value val-purple">@rupiah($mingguan)</div>
</div>
</div>
<div class="col-md-4">
<div class="card-sub-dark card-laba">
<div class="sub-title">Laba Penjualan Bulanan</div>
<div class="sub-value val-purple">@rupiah($bulanan)</div>
</div>
</div>
</div>


<!-- Detail Penjualan -->

<div class="card card-modern">

<div class="card-body">

<div class="d-flex justify-content-between mb-3">
<h5 class="fw-bold">Detail Penjualan</h5>
</div>

<div class="table-responsive">

<table class="table table-hover align-middle table-rounded">

<thead class="table-light">
<tr>
<th width="60">No</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Total</th>
<th>Keuntungan</th>
<th>Tanggal</th>
</tr>
</thead>

<tbody>

@forelse($penjualan as $key => $p)

<tr>

<td>
{{ ($penjualan->currentPage() - 1) * $penjualan->perPage() + $loop->iteration }}
</td>

<td class="fw-semibold">
{{ $p->nama_barang }}
</td>

<td>
<span class="badge bg-primary">
{{ $p->jumlah }}
</span>
</td>

<td class="text-success">
@rupiah($p->total)
</td>

<td class="text-primary fw-bold">
@rupiah($p->keuntungan)
</td>

<td>
{{ date('d-m-Y', strtotime($p->tanggal)) }}
</td>

</tr>

@empty

<tr>
<td colspan="6" class="text-center text-muted">
Belum ada data penjualan
</td>
</tr>

@endforelse

</tbody>

</table>

</div>


<!-- PAGINATION -->

<div class="mt-3">
{{ $penjualan->links() }}
</div>


</div>

</div>

@endsection