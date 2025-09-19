<?php include __DIR__ . '/../header.php'; ?>

<h2>Data Penerbit</h2>

<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
    <a href="../public/index.php?controller=penerbit&action=create">Tambah Penerbit</a>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?><th>Aksi</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_penerbit'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <td>
                        <a href="../public/index.php?controller=penerbit&action=edit&id=<?= $row['id_penerbit'] ?>">Edit</a> |
                        <a href="../public/index.php?controller=penerbit&action=delete&id=<?= $row['id_penerbit'] ?>"
                            onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>