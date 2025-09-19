<?php include __DIR__ . '/../header.php'; ?>

<h2>Tambah Penerbit</h2>

<form method="POST" action="../public/index.php?controller=penerbit&action=create">
    <label>Nama Penerbit</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat"><br><br>

    <button type="submit">Simpan</button>
    <a href="../public/index.php?controller=penerbit&action=index">Batal</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>