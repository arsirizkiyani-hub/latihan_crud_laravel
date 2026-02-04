@extends('layout.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('page-action')
    <a href="/pinjam/tambah" class="btn btn-primary btn-sm">
        + Tambah Peminjaman
    </a>
@endsection

@section('content')
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>ID Pinjam</th>
                <th>Petugas</th>
                <th>Siswa</th>
                <th>Waktu Pinjam</th>
                <th>Buku</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pinjam as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->idpinjam }}</td>
                <td>{{ $p->relasi_petugas->namapetugas }}</td>
                <td>{{ $p->relasi_siswa->namasiswa }}</td>
                <td>{{ $p->waktupinjam }}</td>

                {{-- Buku --}}
                <td>
                    @if ($p->relasi_pinjamdetail->count())
                        <ul class="mb-0 ps-3">
                            @foreach ($p->relasi_pinjamdetail as $d)
                                <li>{{ $d->relasi_buku->judulbuku }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted fst-italic">Tidak ada buku</span>
                    @endif
                </td>

                {{-- Aksi --}}
                <td class="text-center">
                    <a href="/pinjam/edit/{{ $p->idpinjam }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="/pinjam/hapus/{{ $p->idpinjam }}"
                    onclick="return confirm('Yakin hapus data peminjaman ini?')"
                    class="btn btn-danger btn-sm">
                        Hapus
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection