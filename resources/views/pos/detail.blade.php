@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Detail Penjualan</h4>

<div class="card">

<div class="card-body">

<table class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Barang</th>
<th>Qty</th>
<th>Harga</th>
<th>Total</th>
</tr>
</thead>

<tbody>

@foreach($detail as $key => $d)

<tr>

<td>{{ $key+1 }}</td>

<td>{{ $d->barang->nama_barang }}</td>

<td>{{ $d->jumlah }}</td>

<td>@rupiah($d->harga)</td>

<td>@rupiah($d->harga * $d->jumlah)</td>

</tr>

@endforeach

</tbody>

</table>

<hr>

<div class="row">

<div class="col-md-4">
<label>Total</label>
<input type="text" 
class="form-control"
value="@rupiah($transaksi->total)"
readonly>
</div>

<div class="col-md-4">
<label>Bayar</label>
<input type="text" 
class="form-control"
value="@rupiah($transaksi->bayar)"
readonly>
</div>

<div class="col-md-4">
<label>Kembali</label>
<input type="text" 
class="form-control"
value="@rupiah($transaksi->kembali)"
readonly>
</div>

</div>

<a href="/kasir-pos" class="btn btn-secondary mt-3">
Kembali
</a>

</div>

</div>

@endsection