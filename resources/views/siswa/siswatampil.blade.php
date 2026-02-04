@extends('layout.app')
@section('title', 'Data Siswa')
@section('page-action')
    <a href="/siswa/tambah" class="btn btn-primary btn-sm gap-5">
        + Tambah Siswa
    </a>
@endsection
@section('content')
    <h1 class="text-center">Data Siswa</h1>
    <table class="table table-striped">
        <thead class="table-column">
            <tr>
                <th></th>
                <th>ID Siswa</th>
                <th>Kelas</th>
                <th>Nama Siswa</th>
                <th>No HP Siswa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        @foreach ($siswa as $p)
        <tr>
            <td></td>
            <td>{{ $p->idsiswa }}</td>
            <td>{{ $p->kelas }}</td>
            <td>{{ $p->namasiswa }}</td>
            <td>{{ $p->hpsiswa }}</td>
            <td>
                <a href="/siswa/edit/{{ $p->idsiswa }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Edit</a>
                <a href="/siswa/hapus/{{ $p->idsiswa }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Hapus</a>
            </td>
        </tr>
        
        @endforeach
    </table>
@endsection