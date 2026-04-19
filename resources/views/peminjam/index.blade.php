@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Data Peminjam</h2>
    <a href="{{ route('peminjam.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
       + Tambah Peminjam
    </a>
</div>

<div class="bg-white shadow-lg rounded-xl overflow-hidden">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-6 py-3">No</th>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">No HP</th>
                <th class="px-6 py-3">Alamat</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($peminjam as $index => $p)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">{{ $index + 1 }}</td>
                <td class="px-6 py-4 font-medium">{{ $p->nama }}</td>
                <td class="px-6 py-4">{{ $p->no_hp }}</td>
                <td class="px-6 py-4">{{ $p->alamat }}</td>
                <td class="px-6 py-4 text-center space-x-2">
                    <a href="{{ route('peminjam.edit', $p->id) }}" 
                       class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                        Edit
                    </a>

                    <form action="{{ route('peminjam.destroy', $p->id) }}" 
                          method="POST" 
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection