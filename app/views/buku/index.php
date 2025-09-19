<?php include __DIR__ . '/../header.php'; ?>

<h2>Data Buku</h2>

<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <a href="../public/index.php?controller=buku&action=create">Tambah Buku</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Harga</th>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <th>Aksi</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $buku->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_buku'] ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= htmlspecialchars($row['penulis']) ?></td>
                <td><?= htmlspecialchars($row['penerbit']) ?></td>
                <td><?= $row['harga'] ?></td>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <td>
                        <a href="../public/index.php?controller=buku&action=edit&id=<?= $row['id_buku'] ?>">Edit</a> |
                        <a href="../public/index.php?controller=buku&action=delete&id=<?= $row['id_buku'] ?>"
                            onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>