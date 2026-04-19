@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center p-6">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Tambah Data Peminjaman
        </h2>

        <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Pilih Tipe --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tipe Peminjam
                </label>
                <select name="tipe" id="tipe"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Tipe --</option>
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                </select>
            </div>

            {{-- Dropdown Siswa --}}
            <div id="siswaSelect" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Siswa
                </label>
                <select name="siswa_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}">{{ $siswa->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Dropdown Guru --}}
            <div id="guruSelect" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Guru
                </label>
                <select name="guru_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol --}}
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition duration-200">
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.getElementById('tipe').addEventListener('change', function() {
    let siswa = document.getElementById('siswaSelect');
    let guru = document.getElementById('guruSelect');

    siswa.classList.add('hidden');
    guru.classList.add('hidden');

    if(this.value === 'siswa') {
        siswa.classList.remove('hidden');
    }

    if(this.value === 'guru') {
        guru.classList.remove('hidden');
    }
});
</script>
@endsection