@extends('layout.app')

@section('title', 'Edit Penerbit')
@section('page-title', 'Edit Data Penerbit')

@section('content')
<form action="/penerbit/update/{{ $penerbit->idpenerbit }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idpenerbit" value="{{ $penerbit->idpenerbit }}">

    <div class="mb-3">
        <label class="form-label">Nama Penerbit</label>
        <input type="text" name="namapenerbit"
               value="{{ $penerbit->namapenerbit }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Kota</label>
        <input type="text" name="kota"
               value="{{ $penerbit->kota }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn"
               value="{{ $penerbit->isbn }}"
               class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Update</button>
        <a href="/penerbit" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection
