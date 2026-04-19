@extends('layouts.app')

@section('content')
<h2>Edit Data Peminjam</h2>

<form action="{{ route('peminjam.update', $peminjam->id) }}" method="POST">
    @csrf
    @method('PUT')

    Identitas:
    <input type="text" name="identitas" value="{{ $peminjam->identitas }}"><br>

    Nama:
    <input type="text" name="nama" value="{{ $peminjam->nama }}"><br>

    Kelas:
    <input type="text" name="kelas" value="{{ $peminjam->kelas }}"><br>

    <button type="submit">Update</button>
</form>
@endsection