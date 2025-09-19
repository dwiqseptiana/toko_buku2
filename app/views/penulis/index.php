<?php include __DIR__ . '/../header.php'; ?>

<h2>Data Penulis</h2>

<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <a href="../public/index.php?controller=penulis&action=create">Tambah Penulis</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?><th>Aksi</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_penulis'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <td>
                        <a href="../public/index.php?controller=penulis&action=edit&id=<?= $row['id_penulis'] ?>">Edit</a> |
                        <a href="../public/index.php?controller=penulis&action=delete&id=<?= $row['id_penulis'] ?>"
                            onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>