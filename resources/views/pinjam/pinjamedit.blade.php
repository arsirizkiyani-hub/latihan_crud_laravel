@extends('layout.app')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Data Peminjaman')

@section('content')
<form action="/pinjam/update/{{ $pinjam->idpinjam }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="idpinjam" value="{{ $pinjam->idpinjam }}">

    {{-- PETUGAS --}}
    <div class="mb-3">
        <label class="form-label">Petugas</label>
        <select name="idpetugas" class="form-select">
            @foreach ($petugas as $p)
                <option value="{{ $p->idpetugas }}"
                    {{ $pinjam->idpetugas == $p->idpetugas ? 'selected' : '' }}>
                    {{ $p->namapetugas }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- SISWA --}}
    <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="idsiswa" class="form-select">
            @foreach ($siswa as $s)
                <option value="{{ $s->idsiswa }}"
                    {{ $pinjam->idsiswa == $s->idsiswa ? 'selected' : '' }}>
                    {{ $s->namasiswa }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- WAKTU --}}
    <div class="mb-3">
        <label class="form-label">Waktu Pinjam</label>
        <input type="datetime-local"
               name="waktupinjam"
               value="{{ date('Y-m-d\TH:i', strtotime($pinjam->waktupinjam)) }}"
               class="form-control">
    </div>

    {{-- BUKU (MULTI SELECT) --}}
    <div class="mb-3">
        <label class="form-label">Buku</label>
        <select name="idbuku[]" class="form-select" multiple>
            @foreach ($buku as $b)
                <option value="{{ $b->idbuku }}"
                    {{ in_array($b->idbuku, $pinjam->relasi_pinjamdetail->pluck('idbuku')->toArray()) ? 'selected' : '' }}>
                    {{ $b->judulbuku }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Tekan CTRL untuk pilih lebih dari satu</small>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Update</button>
        <a href="/pinjam" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection