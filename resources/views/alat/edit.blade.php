<h2>Edit Data Alat</h2>

<form action="{{ route('alat.update', $alat->id) }}" method="POST">
    @csrf
    @method('PUT')

    Kode: 
    <input type="text" name="kode_alat" value="{{ $alat->kode_alat }}"><br>

    Nama: 
    <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}"><br>

    Stok: 
    <input type="number" name="stok" value="{{ $alat->stok }}"><br>

    Kondisi: 
    <input type="text" name="kondisi" value="{{ $alat->kondisi }}"><br>

    <button type="submit">Update</button>
</form>