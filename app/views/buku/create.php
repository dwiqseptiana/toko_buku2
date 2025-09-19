<?php include __DIR__ . '/../header.php'; ?>

<h2>Tambah Buku</h2>

<form method="POST" action="../public/index.php?controller=buku&action=create">
    <label>Judul</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Penulis</label><br>
    <select name="id_penulis" required>
        <option value="">-- Pilih Penulis --</option>
        <?php while ($p = $penulis->fetch_assoc()): ?>
            <option value="<?= $p['id_penulis'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Penerbit</label><br>
    <select name="id_penerbit" required>
        <option value="">-- Pilih Penerbit --</option>
        <?php while ($q = $penerbit->fetch_assoc()): ?>
            <option value="<?= $q['id_penerbit'] ?>"><?= htmlspecialchars($q['nama']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Harga</label><br>
    <input type="number" step="0.01" name="harga" required><br><br>

    <button type="submit">Simpan</button>
    <a href="../public/index.php?controller=buku&action=index">Batal</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>