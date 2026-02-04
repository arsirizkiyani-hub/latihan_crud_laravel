@extends('layout.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Data Buku')

@section('content')
<form action="/buku/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kode Buku</label>
        <input type="text" name="kodebuku" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Judul Buku</label>
        <input type="text" name="judulbuku" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>

    {{-- PENERBIT --}}
    <div class="mb-3">
        <label class="form-label">Penerbit</label>
        <select name="idpenerbit" class="form-select" required>
            <option value="">-- Pilih Penerbit --</option>
            @foreach ($penerbit as $p)
                <option value="{{ $p->idpenerbit }}">
                    {{ $p->namapenerbit }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- PENULIS --}}
    <div class="mb-3">
        <label class="form-label">Penulis</label>
        <select name="idpenulis" class="form-select" required>
            <option value="">-- Pilih Penulis --</option>
            @foreach ($penulis as $p)
                <option value="{{ $p->idpenulis }}">
                    {{ $p->namapenulis }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Simpan</button>
        <a href="/buku" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Batal</a>
    </div>
</form>
@endsection
