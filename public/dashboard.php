<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$queryPegawai = $conn->query("SELECT COUNT(*) AS total FROM pegawai");
$totalPegawai = $queryPegawai->fetch(PDO::FETCH_ASSOC)["total"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Sistem Pegawai
        </a>

        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                Halo, <?= $_SESSION["admin"]["nama"]; ?>
            </span>
            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Dashboard</h3>
    <p class="text-muted">Selamat datang di Sistem Manajemen Data Pegawai.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Total Pegawai</h5>
                    <h2><?= $totalPegawai; ?></h2>
                    <a href="pegawai/index.php" class="btn btn-primary btn-sm">
                        Lihat Data Pegawai
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>