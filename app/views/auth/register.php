<?php include __DIR__ . '/../header.php'; ?>

<h2>Register</h2>

<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="../public/index.php?controller=auth&action=register">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Role</label><br>
    <select name="role">
        <option value="member">Member</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">Daftar</button>
</form>

<p>
    Sudah punya akun? <a href="../public/index.php?controller=auth&action=login">Login</a>
</p>

<?php include __DIR__ . '/../footer.php'; ?>