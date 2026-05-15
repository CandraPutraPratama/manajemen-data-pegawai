<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$pageTitle = "Dashboard - Sistem Pegawai";
$baseUrl = "";

$queryPegawai = $conn->query("SELECT COUNT(*) AS total FROM pegawai");
$totalPegawai = $queryPegawai->fetch(PDO::FETCH_ASSOC)["total"];

require_once "../templates/header.php";
?>

<div class="container mt-4">
    <h3 class="page-title">Dashboard</h3>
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

<?php require_once "../templates/footer.php"; ?>