@extends('layout.app')

@section('title', 'Edit Siswa')
@section('page-title', 'Edit Data Siswa')

@section('content')
<form action="/siswa/update/{{ $siswa->idsiswa }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idsiswa" value="{{ $siswa->idsiswa }}">

    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <input type="text" name="namasiswa"
               value="{{ $siswa->namasiswa }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis"
               value="{{ $siswa->nis }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas"
               value="{{ $siswa->kelas }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat"
               value="{{ $siswa->alamat }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">HP Siswa</label>
        <input type="text" name="hpsiswa"
               value="{{ $siswa->hpsiswa }}"
               class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Update</button>
        <a href="/siswa" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection