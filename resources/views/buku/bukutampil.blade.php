@extends('layout.app')
@section('title', 'Data Buku')
@section('page-action')
    <a href="/buku/bukutambah" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">
        + Tambah Buku
    </a>
@endsection
@section('content')
    <h1 class="text-center">Data Buku</h1>
    <table class="table table-striped">
        <thead class="table-column">
            <tr>
                <th></th>
                <th>ID Buku</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Stok</th>
                <th>Penerbit</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        @foreach ($buku as $p)
        <tr>
            <td></td>
            <td>{{ $p->idbuku }}</td>
            <td>{{ $p->kodebuku }}</td>
            <td>{{ $p->judulbuku }}</td>
            <td>{{ $p->stok }}</td>
            <td>{{ $p->relasi_penerbit->namapenerbit ?? '-' }}</td>
            <td>{{ $p->relasi_penulis->namapenulis ?? '-' }}</td>
            <td>
                <a href="/buku/bukuedit/{{ $p->idbuku }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Edit</a>
                <a href="/buku/hapus/{{ $p->idbuku }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Hapus</a>
            </td>
        </tr>
        
        @endforeach
    </table>
@endsection