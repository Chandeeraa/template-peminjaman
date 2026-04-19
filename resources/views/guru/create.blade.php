@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="bg-white shadow rounded-xl p-8">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">
            Tambah Data Guru
        </h2>

        @if($errors->any())
        <div class="bg-red-100 text-red-600 p-4 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('guru.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Nama Guru
                </label>
                <input type="text" name="nama"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                    value="{{ old('nama') }}"
                    required>
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Email
                </label>
                <input type="email" name="email"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-200"
                    value="{{ old('email') }}"
                    required>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('guru.index') }}"
                   class="text-gray-600 hover:text-gray-800">
                   ← Kembali
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</div>

@endsection