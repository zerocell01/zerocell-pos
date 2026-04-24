@extends('layout.app')

@section('content')

<h4 class="mb-4 fw-bold">Edit Kasir</h4>

<style>

.card-modern{
border:none;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.06);
}

</style>

<div class="card card-modern">

<div class="card-body">

<form method="POST" action="/kasir/update/{{ $data->id }}">
@csrf

<div class="row">

<div class="col-md-2">
<label>2000</label>
<input type="number" name="uang_2000" class="form-control" value="{{ $data->uang_2000 }}">
</div>

<div class="col-md-2">
<label>5000</label>
<input type="number" name="uang_5000" class="form-control" value="{{ $data->uang_5000 }}">
</div>

<div class="col-md-2">
<label>10000</label>
<input type="number" name="uang_10000" class="form-control" value="{{ $data->uang_10000 }}">
</div>

<div class="col-md-2">
<label>20000</label>
<input type="number" name="uang_20000" class="form-control" value="{{ $data->uang_20000 }}">
</div>

<div class="col-md-2">
<label>50000</label>
<input type="number" name="uang_50000" class="form-control" value="{{ $data->uang_50000 }}">
</div>

<div class="col-md-2">
<label>100000</label>
<input type="number" name="uang_100000" class="form-control" value="{{ $data->uang_100000 }}">
</div>

</div>

<div class="row mt-3">

<div class="col-md-3">
<label>Uang ATM</label>
<input type="number" name="atm" class="form-control" value="{{ $data->atm }}">
</div>

<div class="col-md-3">
<label>diHutang</label>
<input type="number" name="dihutang" class="form-control" value="{{ $data->dihutang }}">
</div>

<div class="col-md-3">
<label>Uang Paket Data</label>
<input type="number" name="uang_paket_data" class="form-control" value="{{ $data->uang_paket_data }}">
</div>

<div class="col-md-3">
<label>Uang Pulsa</label>
<input type="number" name="uang_pulsa" class="form-control" value="{{ $data->uang_pulsa }}">
</div>

<div class="col-md-3 mt-3">
<label>Uang Tabungan</label>
<input type="number" name="uang_tabungan" class="form-control" value="{{ $data->uang_tabungan }}">
</div>

</div>

<div class="mt-3">

<button class="btn btn-success">
<i class="bi bi-save"></i> Update
</button>

<a href="/kasir" class="btn btn-secondary">
Kembali
</a>

</div>

</form>

</div>

</div>

@endsection
