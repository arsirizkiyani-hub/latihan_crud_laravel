@extends('layout.app')
@section('title', 'Data Penerbit')
@section('page-action')
    <a href="/penerbit/penerbittambah" class="btn btn-primary btn-sm gap-5">
        + Tambah Penerbit
    </a>
@endsection
@section('content')
    <h1 class="text-center">Data Penerbit</h1>
    <table class="table table-striped">
        <thead class="table-column">
            <tr>
                <th></th>
                <th>ID Penerbit</th>
                <th>Nama Penerbit</th>
                <th>Kota</th>
                <th>ISBN</th>
                <th>Aksi</th>
            </tr>
        @foreach ($penerbit as $p)
        <tr>
            <td></td>
            <td>{{ $p->idpenerbit }}</td>
            <td>{{ $p->namapenerbit }}</td>
            <td>{{ $p->kota }}</td>
            <td>{{ $p->isbn }}</td>
            <td>
                <a href="/penerbit/penerbitedit/{{ $p->idpenerbit }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Edit</a>
                <a href="/penerbit/hapus/{{ $p->idpenerbit }}" class="btn btn-sm gap-5 "style="background-color: #04151f; color: white;">Hapus</a>
            </td>
        </tr>
        
        @endforeach
    </table>
@endsection