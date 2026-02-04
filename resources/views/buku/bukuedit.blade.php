@extends('layout.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Data Buku')

@section('content')
<form action="/buku/update/{{ $buku->idbuku }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idbuku" value="{{ $buku->idbuku }}">

    <div class="mb-3">
        <label class="form-label">Kode Buku</label>
        <input type="text" name="kodebuku"
               value="{{ $buku->kodebuku }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judulbuku"
               value="{{ $buku->judulbuku }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok"
               value="{{ $buku->stok }}"
               class="form-control">
    </div>

    {{-- PENERBIT --}}
    <div class="mb-3">
        <label class="form-label">Penerbit</label>
        <select name="idpenerbit" class="form-select">
            @foreach ($penerbit as $p)
                <option value="{{ $p->idpenerbit }}"
                    {{ $buku->idpenerbit == $p->idpenerbit ? 'selected' : '' }}>
                    {{ $p->namapenerbit }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- PENULIS --}}
    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <select name="idpenulis" class="form-select">
            @foreach ($penulis as $pn)
                <option value="{{ $pn->idpenulis }}"
                    {{ $buku->idpenulis == $pn->idpenulis ? 'selected' : '' }}>
                    {{ $pn->namapenulis }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Update</button>
        <a href="/buku" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection
