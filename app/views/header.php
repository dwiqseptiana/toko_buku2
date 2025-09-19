<?php
// app/views/header.php
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Toko Buku</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 20px;
        }

        .nav a {
            margin-right: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <div class="nav">
        <a href="../public/index.php?controller=buku&action=index">Buku</a>
        <a href="../public/index.php?controller=penulis&action=index">Penulis</a>
        <a href="../public/index.php?controller=penerbit&action=index">Penerbit</a>
        <?php if (isset($_SESSION['user'])): ?>
            <span> | Hello, <?= htmlspecialchars($_SESSION['user']['username']) ?> (<?= $_SESSION['user']['role'] ?>)</span>
            <a href="../public/index.php?controller=auth&action=logout">Logout</a>
        <?php else: ?>
            <a href="../public/index.php?controller=auth&action=login">Login</a>
            <a href="../public/index.php?controller=auth&action=register">Register</a>
        <?php endif; ?>
    </div>
    <hr>