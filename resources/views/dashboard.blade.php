@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-3 gap-6">

    <div class="bg-white shadow rounded p-6">
        <h3 class="text-gray-500">Total Alat</h3>
        <p class="text-2xl font-bold mt-2">{{ $totalAlat }}</p>
    </div>

    <div class="bg-white shadow rounded p-6">
        <h3 class="text-gray-500">Total Peminjam</h3>
        <p class="text-2xl font-bold mt-2">{{ $totalPeminjam }}</p>
    </div>

    <div class="bg-white shadow rounded p-6">
        <h3 class="text-gray-500">Total Peminjaman</h3>
        <p class="text-2xl font-bold mt-2">{{ $totalPeminjaman }}</p>
    </div>

</div>

@endsection