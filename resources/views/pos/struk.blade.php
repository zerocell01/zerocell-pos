<!DOCTYPE html>
<html>
<head>
<title>Preview Struk</title>

<style>

body{
font-family: monospace;
background:#f5f5f5;
}

.container{
width:300px;
margin:20px auto;
background:white;
padding:15px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.center{
text-align:center;
}

table{
width:100%;
font-size:12px;
}

hr{
border:1px dashed black;
}

.button{
margin-top:15px;
display:flex;
gap:10px;
}

button, .btn{
flex:1;
padding:10px;
border:none;
cursor:pointer;
border-radius:5px;
}

.print{
background:#198754;
color:white;
}

.back{
background:#6c757d;
color:white;
text-decoration:none;
text-align:center;
line-height:35px;
}

</style>

</head>

<body>

<div class="container" id="printArea">

<div class="center">
<h3>ZeroCell</h3>
Toko Aksesoris HP
<br>
------------------------
</div>

<table>

@foreach($detail as $d)

<tr>
<td>{{ $d->barang->nama_barang }}</td>
</tr>

<tr>
<td>{{ $d->jumlah }} x {{ number_format($d->harga) }}</td>
<td align="right">
{{ number_format($d->jumlah * $d->harga) }}
</td>
</tr>

@endforeach

</table>

<hr>

<table>

<tr>
<td>Total</td>
<td align="right">
{{ number_format($transaksi->total) }}
</td>
</tr>

<tr>
<td>Bayar</td>
<td align="right">
{{ number_format($transaksi->bayar) }}
</td>
</tr>

<tr>
<td>Kembali</td>
<td align="right">
{{ number_format($transaksi->kembali) }}
</td>
</tr>

</table>

<hr>

<div class="center">
Terima Kasih 🙏
</div>

</div>

<div class="container">

<div class="button">

<button onclick="printStruk()" class="print">
Print
</button>

<a href="/kasir-pos" class="btn back">
Kembali
</a>

</div>

</div>

<script>

function printStruk(){

var printContents = document.getElementById('printArea').innerHTML;
var originalContents = document.body.innerHTML;

document.body.innerHTML = printContents;

window.print();

document.body.innerHTML = originalContents;

location.reload();

}

</script>

</body>
</html>