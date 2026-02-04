@extends('layout.app')

@section('title', 'Edit Petugas')
@section('page-title', 'Edit Data Petugas')

@section('content')
<form action="/petugas/update/{{ $petugas->idpetugas }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idpetugas" value="{{ $petugas->idpetugas }}">

    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="nip"
               value="{{ $petugas->nip }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Petugas</label>
        <input type="text" name="namapetugas"
               value="{{ $petugas->namapetugas }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">HP Petugas</label>
        <input type="text" name="hppetugas"
               value="{{ $petugas->hppetugas }}"
               class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Update</button>
        <a href="/petugas" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection
