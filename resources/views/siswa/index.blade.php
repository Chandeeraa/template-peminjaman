@extends('layouts.app')

@section('content')
<h2>Data Siswa</h2>

<a href="{{ route('siswa.create') }}">Tambah Siswa</a>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama }}</td>
        <td>{{ $item->kelas }}</td>
    </tr>
    @endforeach
</table>
@endsection