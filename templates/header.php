<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?? "Sistem Pegawai"; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?? ""; ?>assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $baseUrl ?? ""; ?>dashboard.php">
            Sistem Pegawai
        </a>

        <?php if (isset($_SESSION["admin"])): ?>
            <div>
                <span class="text-white me-3">
                    Halo, <?= htmlspecialchars($_SESSION["admin"]["nama"]); ?>
                </span>
                <a href="<?= $baseUrl ?? ""; ?>logout.php" class="btn btn-light btn-sm">
                    Logout
                </a>
            </div>
        <?php endif; ?>
    </div>
</nav>