<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa - SIMPLE</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    <form method="POST" action="/mahasiswa">
        @csrf
        <div>
            <label>NIM:</label>
            <input type="text" name="nim" required>
        </div>
        <div>
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>