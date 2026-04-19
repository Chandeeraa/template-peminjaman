@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Guru</h2>
        <a href="{{ route('guru.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
           + Tambah Guru
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden">

        @if($gurus->count() > 0)

        @if(session('success'))
<div class="bg-green-100 text-green-700 p-4 rounded mb-4">
    {{ session('success') }}
</div>
@endif
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Email</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guru as $index => $g)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-4">{{ $index + 1 }}</td>
                    <td class="p-4 font-medium">{{ $g->nama }}</td>
                    <td class="p-4 text-gray-600">{{ $g->email }}</td>
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('guru.edit', $g->id) }}"
                           class="bg-yellow-400 px-3 py-1 rounded text-white hover:bg-yellow-500">
                           Edit
                        </a>
                        <form action="{{ route('guru.destroy', $g->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 px-3 py-1 rounded text-white hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="p-10 text-center text-gray-500">
            Belum ada data guru.
        </div>
        @endif

    </div>

</div>

@endsection