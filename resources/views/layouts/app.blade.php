<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Peminjaman Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-6">
        <h1 class="text-2xl font-bold mb-8">📦 Peminjaman</h1>

        <nav class="space-y-3 text-sm">

            <a href="/" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700 transition">
                Dashboard
            </a>

            <a href="/alat" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700 transition">
                Data Alat
            </a>

            <a href="/guru" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700 transition">
                Data Guru
            </a>

            <a href="/siswa" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700 transition">
                Data Siswa
            </a>

            <a href="/peminjaman" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700 transition">
                Data Peminjaman
            </a>

        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Topbar -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-700">
                @yield('title')
            </h2>

            <div class="flex items-center gap-4">

                <span class="text-sm text-gray-600">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        <!-- Content -->
        <main class="p-8">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>