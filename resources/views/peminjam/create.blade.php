@extends('layouts.app')

@section('content')
<h2>Tambah Peminjam</h2>

<form action="{{ route('peminjam.store') }}" method="POST">
    @csrf

    Identitas: <input type="text" name="identitas"><br>
    Nama: <input type="text" name="nama"><br>
    Kelas: <input type="text" name="kelas"><br>

    <button type="submit">Simpan</button>
</form>
@endsection