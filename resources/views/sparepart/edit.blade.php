@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Edit Sparepart</h4>

<div class="card">
<div class="card-body">

<form method="POST" action="/sparepart/update/{{ $data->id }}">
@csrf

<div class="row">

<div class="col-md-3">
<label>Jenis</label>
<input type="text" name="jenis" 
value="{{ $data->jenis }}" 
class="form-control">
</div>

<div class="col-md-3">
<label>Type</label>
<input type="text" name="type" 
value="{{ $data->type }}" 
class="form-control">
</div>

<div class="col-md-2">
<label>Stok</label>
<input type="number" name="stok" 
value="{{ $data->stok }}" 
class="form-control">
</div>

<div class="col-md-2">
<label>Modal</label>
<input type="number" name="harga_modal" 
value="{{ $data->harga_modal }}" 
class="form-control">
</div>

<div class="col-md-2">
<label>Jual</label>
<input type="number" name="harga_jual" 
value="{{ $data->harga_jual }}" 
class="form-control">
</div>

</div>

<div class="mt-3">

<button class="btn btn-success">
Update
</button>

<a href="/sparepart" class="btn btn-secondary">
Kembali
</a>

</div>

</form>

</div>
</div>

@endsection