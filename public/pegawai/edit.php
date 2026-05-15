<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

$query = "SELECT * FROM pegawai WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();

$pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pegawai) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../dashboard.php">
            Sistem Pegawai
        </a>

        <div>
            <span class="text-white me-3">
                Halo, <?= $_SESSION["admin"]["nama"]; ?>
            </span>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Edit Pegawai</h3>
    <p class="text-muted">Ubah data pegawai.</p>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "gagal"): ?>
        <div class="alert alert-danger">
            Data wajib tidak boleh kosong.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?= $pegawai["id"]; ?>">

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input 
                        type="text" 
                        name="nip" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["nip"]); ?>" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pegawai</label>
                    <input 
                        type="text" 
                        name="nama" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["nama"]); ?>" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" <?= $pegawai["jenis_kelamin"] == "Laki-laki" ? "selected" : ""; ?>>
                            Laki-laki
                        </option>
                        <option value="Perempuan" <?= $pegawai["jenis_kelamin"] == "Perempuan" ? "selected" : ""; ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input 
                        type="text" 
                        name="jabatan" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["jabatan"]); ?>" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Departemen</label>
                    <input 
                        type="text" 
                        name="departemen" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["departemen"]); ?>" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["email"]); ?>" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input 
                        type="text" 
                        name="no_hp" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["no_hp"]); ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($pegawai["alamat"]); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input 
                        type="date" 
                        name="tanggal_masuk" 
                        class="form-control" 
                        value="<?= htmlspecialchars($pegawai["tanggal_masuk"]); ?>" 
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>