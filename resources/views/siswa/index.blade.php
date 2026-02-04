<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}"> 
        <title>Tutorial Membuat CRUD Pada Laravel 11</title>
    </head>

    <body class="p-5">
        <h1 class="text-center">Data Siswa</h1>

        <a href="/siswa/tambah" class="btn btn-primary d-grid gap-2"> + Tambah Siswa Baru +</a>

        <br/>
        <br/>

        <table border="1" class="table table-success table-striped">
            <tr>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>HP</th>
                <th>Aksi</th>
            </tr>

            @foreach($datasiswa as $s)
            <tr>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->alamat }}</td>
                <td>{{ $s->hp }}</td>
                <td>
                    <a href="/siswa/edit/{{ $s->id }}" class="btn btn-outline-primary">Edit</a>
                    <a href="/siswa/hapus/{{ $s->id }}" class="btn btn-outline-danger">Hapus</a>
                </td>
            </tr>
            @endforeach
        </table>
    </body>
</html>