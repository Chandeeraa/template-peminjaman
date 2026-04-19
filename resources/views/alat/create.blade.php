<h2>Tambah Alat</h2>

<form action="{{ route('alat.store') }}" method="POST">
    @csrf

    Kode: <input type="text" name="kode_alat"><br>
    Nama: <input type="text" name="nama_alat"><br>
    Stok: <input type="number" name="stok"><br>
    Kondisi: <input type="text" name="kondisi"><br>

    <button type="submit">Simpan</button>
</form>