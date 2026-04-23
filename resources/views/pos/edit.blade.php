@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Edit Transaksi POS</h4>

<div class="card">

<div class="card-body">

<form method="POST" action="/kasir-pos/update/{{ $transaksi->id }}">
@csrf

<table class="table">

<thead>
<tr>
<th>Barang</th>
<th>Qty</th>
<th>Harga</th>
<th>Total</th>
</tr>
</thead>

<tbody>

@foreach($detail as $d)

<tr>

<td>

{{ $d->barang->nama_barang }}

<input type="hidden" 
name="barang_id[]" 
value="{{ $d->barang_id }}">

<input type="hidden" 
name="keuntungan[]" 
value="{{ $d->keuntungan / $d->jumlah }}">

</td>

<td>

<input 
type="number" 
name="jumlah[]" 
class="form-control qty"
value="{{ $d->jumlah }}"
onkeyup="hitungTotal()">

</td>

<td>

@rupiah($d->harga)

<input type="hidden" 
name="harga[]" 
value="{{ $d->harga }}"
class="harga">

</td>

<td class="subtotal">
@rupiah($d->harga * $d->jumlah)
</td>

</tr>

@endforeach

</tbody>

</table>

<hr>

<div class="row">

<div class="col-md-4">

<label>Total</label>

<input 
type="text" 
name="total" 
id="total"
class="form-control"
value="{{ $transaksi->total }}"
readonly>
</div>

<div class="col-md-4">

<label>Bayar</label>

<input 
type="number" 
name="bayar" 
class="form-control"
value="{{ $transaksi->bayar }}"
onkeyup="hitungKembali()">

</div>

<div class="col-md-4">

<label>Kembali</label>

<input 
type="text" 
name="kembali" 
class="form-control"
value="{{ $transaksi->kembali }}">

</div>

</div>

<button class="btn btn-success mt-3">
Update Transaksi
</button>

<a href="/kasir-pos" class="btn btn-secondary mt-3">
Kembali
</a>

</form>

</div>

</div>


<script>

function hitungTotal(){

let total = 0;

document.querySelectorAll('tbody tr').forEach(function(row){

let qty = row.querySelector('.qty').value;
let harga = row.querySelector('.harga').value;

let subtotal = qty * harga;

row.querySelector('.subtotal').innerHTML =
'Rp ' + parseInt(subtotal).toLocaleString();

total += parseInt(subtotal);

});

document.getElementById('total').value = total;

hitungKembali();

}

function hitungKembali(){

let total = document.getElementById('total').value;
let bayar = document.querySelector('input[name="bayar"]').value;

total = parseInt(total) || 0;
bayar = parseInt(bayar) || 0;

let kembali = bayar - total;

if(kembali < 0){
    kembali = 0;
}

document.querySelector('input[name="kembali"]').value = kembali;

}

</script>

@endsection