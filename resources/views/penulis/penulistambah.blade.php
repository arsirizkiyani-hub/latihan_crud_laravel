@extends('layout.app')

@section('title', 'Tambah Penulis')
@section('page-title', 'Tambah Data Penulis')

@section('content')
<form action="/penulis/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Penulis</label>
        <input type="text" name="namapenulis" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hppenulis" class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Simpan</button>
        <a href="/penulis" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection