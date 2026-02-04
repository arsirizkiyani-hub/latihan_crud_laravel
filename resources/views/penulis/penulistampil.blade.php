@extends('layout.app')
@section('title', 'Data Penulis')
@section('page-action')
    <a href="/penulis/penulistambah" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">
        + Tambah Penulis
    </a>
@endsection
@section('content')
    <h1 class="text-center">Data Penulis</h1>
    <table class="table table-striped">
        <thead class="table-column">
            <tr>
                <th></th>
                <th>ID Penulis</th>
                <th>Nama Penulis</th>
                <th>No HP Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        @foreach ($penulis as $p)
        <tr>
            <td></td>
            <td>{{ $p->idpenulis }}</td>
            <td>{{ $p->namapenulis }}</td>
            <td>{{ $p->hppenulis }}</td>
            <td>
                <a href="/penulis/penulisedit/{{ $p->idpenulis }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Edit</a>
                <a href="/penulis/hapus/{{ $p->idpenulis }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Hapus</a>
            </td>
        </tr>
        
        @endforeach
    </table>
@endsection