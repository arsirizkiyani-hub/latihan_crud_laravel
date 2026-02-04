@extends('layout.app')

@section('title', 'Tambah Petugas')
@section('page-title', 'Tambah Data Petugas')

@section('content')
<form action="/petugas/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Petugas</label>
        <input type="text" name="namapetugas" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="nip" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hppetugas" class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Simpan</button>
        <a href="/petugas" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection