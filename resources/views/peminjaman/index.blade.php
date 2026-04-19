@extends('layouts.app')

@section('content')

<h2>Data Peminjaman</h2>

<a href="{{ route('peminjaman.create') }}">Tambah Peminjaman</a>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

<table border="1">
<tr>
<th>Alat</th>
<th>Peminjam</th>
<th>Tanggal</th>
<th>Status</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $d->alat->nama_alat }}</td>
<td>{{ $d->peminjam->nama }}</td>
<td>{{ $d->tanggal_pinjam }}</td>
<td>{{ $d->status }}</td>
</tr>
@endforeach
</table>

@endsection