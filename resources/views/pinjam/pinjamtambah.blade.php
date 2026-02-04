@extends('layout.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Data Peminjaman')

@section('content')
<form action="/pinjam/simpan" method="POST">
    @csrf

    {{-- Petugas --}}
    <div class="mb-3">
        <label class="form-label">Petugas</label>
        <select name="idpetugas" class="form-select" required>
            <option value="">-- Pilih Petugas --</option>
            @foreach ($petugas as $p)
                <option value="{{ $p->idpetugas }}">
                    {{ $p->namapetugas }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Siswa --}}
    <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="idsiswa" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach ($siswa as $s)
                <option value="{{ $s->idsiswa }}">
                    {{ $s->namasiswa }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Buku (MULTIPLE) --}}
    <div class="mb-3">
        <label class="form-label">Buku</label>
        <select name="idbuku[]" class="form-select" multiple required>
            @foreach ($buku as $b)
                <option value="{{ $b->idbuku }}">
                    {{ $b->judulbuku }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Waktu Pinjam</label>
        <input type="datetime-local" name="waktupinjam"
            class="form-control"
            required>
    </div>


    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="/pinjam" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection