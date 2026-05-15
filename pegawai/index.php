<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../public/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Data Pegawai</h3>
    <p>Halaman data pegawai berhasil dibuka.</p>

    <a href="../public/dashboard.php" class="btn btn-secondary btn-sm">
        Kembali ke Dashboard
    </a>
</div>

</body>
</html>