@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Data Alat</h2>

<a href="{{ route('alat.create') }}" 
class="bg-blue-500 text-white px-4 py-2 rounded">
Tambah Data
</a>

@if(session('success'))
<div class="bg-green-200 p-2 mt-3 rounded">
{{ session('success') }}
</div>
@endif

<table class="mt-4 w-full bg-white shadow rounded">
<tr class="bg-gray-200">
<th class="p-2">Kode</th>
<th class="p-2">Nama</th>
<th class="p-2">Stok</th>
<th class="p-2">Kondisi</th>
<th class="p-2">Aksi</th>
</tr>

@foreach($data as $alat)
<tr class="border-t">
<td class="p-2">{{ $alat->kode_alat }}</td>
<td class="p-2">{{ $alat->nama_alat }}</td>
<td class="p-2">{{ $alat->stok }}</td>
<td class="p-2">{{ $alat->kondisi }}</td>
<td class="p-2">
<a href="{{ route('alat.edit',$alat->id) }}" class="text-blue-600">Edit</a>
</td>
</tr>
@endforeach

</table>
@endsection