@extends('layout.app')

@section('title', 'Tambah Penerbit')
@section('page-title', 'Tambah Data Penerbit')

@section('content')
<form action="/penerbit/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Penerbit</label>
        <input type="text" name="namapenerbit" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Kota</label>
        <input type="text" name="kota" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Simpan</button>
        <a href="/penerbit" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection