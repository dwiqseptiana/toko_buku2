<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Buku</h2>

<form method="POST" action="../public/index.php?controller=buku&action=edit&id=<?= $buku['id_buku'] ?>">
    <label>Judul</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required><br><br>

    <label>Penulis</label><br>
    <select name="id_penulis" required>
        <option value="">-- Pilih Penulis --</option>
        <?php while ($p = $penulis->fetch_assoc()): ?>
            <option value="<?= $p['id_penulis'] ?>" <?= ($p['id_penulis'] == $buku['id_penulis']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['nama']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Penerbit</label><br>
    <select name="id_penerbit" required>
        <option value="">-- Pilih Penerbit --</option>
        <?php while ($q = $penerbit->fetch_assoc()): ?>
            <option value="<?= $q['id_penerbit'] ?>" <?= ($q['id_penerbit'] == $buku['id_penerbit']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($q['nama']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Harga</label><br>
    <input type="number" step="0.01" name="harga" value="<?= $buku['harga'] ?>" required><br><br>

    <button type="submit">Update</button>
    <a href="../public/index.php?controller=buku&action=index">Batal</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>