<?php include __DIR__ . '/../header.php'; ?>

<h2>Login</h2>

<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="../public/index.php?controller=auth&action=login">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p>
    Belum punya akun? <a href="../public/index.php?controller=auth&action=register">Daftar</a>
</p>

<?php include __DIR__ . '/../footer.php'; ?>