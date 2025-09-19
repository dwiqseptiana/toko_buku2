<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Penerbit</h2>

<form method="POST" action="../public/index.php?controller=penerbit&action=edit&id=<?= $penerbit['id_penerbit'] ?>">
    <label>Nama Penerbit</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($penerbit['nama']) ?>" required><br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" value="<?= htmlspecialchars($penerbit['alamat']) ?>"><br><br>

    <button type="submit">Update</button>
    <a href="../public/index.php?controller=penerbit&action=index">Batal</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>