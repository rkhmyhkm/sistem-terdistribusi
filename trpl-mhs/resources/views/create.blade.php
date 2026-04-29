<h2>Tambah Student</h2>

<form action="/student/store" method="POST">
    @csrf

    NIM: <input type="text" name="nim"><br>
    Nama: <input type="text" name="nama"><br>
    Prodi: <input type="text" name="prodi"><br>
    Tanggal Lahir: <input type="date" name="tanggal_lahir"><br>
    Email: <input type="text" name="email"><br>
    Alamat: <textarea name="alamat"></textarea><br>

    <button type="submit">Simpan</button>
</form>