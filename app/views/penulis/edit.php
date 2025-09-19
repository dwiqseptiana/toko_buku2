<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Penulis</h2>

<form method="POST" action="../public/index.php?controller=penulis&action=edit&id=<?= $penulis['id_penulis'] ?>">
    <label>Nama Penulis</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($penulis['nama']) ?>" required><br><br>
    <button type="submit">Update</button>
    <a href="../public/index.php?controller=penulis&action=index">Batal</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>