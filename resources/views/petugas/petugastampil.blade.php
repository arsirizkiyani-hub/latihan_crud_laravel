@extends('layout.app')
@section('title', 'Data Petugas')
@section('page-action')
    <a href="/petugas/petugastambah" class="btn btn-primary btn-sm gap-5">
        + Tambah Petugas
    </a>
@endsection
@section('content')
    <h1 class="text-center">Data Petugas</h1>
    <table class="table table-striped">
        <thead class="table-column">
            <tr>
                <th></th>
                <th>ID Petugas</th>
                <th>NIP</th>
                <th>Nama Petugas</th>
                <th>No HP Petugas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        @foreach ($petugas as $p)
        <tr>
            <td></td>
            <td>{{ $p->idpetugas }}</td>
            <td>{{ $p->nip }}</td>
            <td>{{ $p->namapetugas }}</td>
            <td>{{ $p->hppetugas }}</td>
            <td>
                <a href="/petugas/petugasedit/{{ $p->idpetugas }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Edit</a>
                <a href="/petugas/hapus/{{ $p->idpetugas }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Hapus</a>
            </td>
        </tr>
        
        @endforeach
    </table>
@endsection