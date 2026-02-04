@extends('layout.app')

@section('title', 'Edit Penulis')
@section('page-title', 'Edit Data Penulis')

@section('content')
<form action="/penulis/update/{{ $penulis->idpenulis }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idpenulis" value="{{ $penulis->idpenulis }}">

    <div class="mb-3">
        <label class="form-label">Nama Penulis</label>
        <input type="text" name="namapenulis"
               value="{{ $penulis->namapenulis }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">HP Penulis</label>
        <input type="text" name="hppenulis"
               value="{{ $penulis->hppenulis }}"
               class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Update</button>
        <a href="/penulis" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection
