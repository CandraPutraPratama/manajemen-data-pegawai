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

$pageTitle = "Detail Pegawai - Sistem Pegawai";
$baseUrl = "../";

require_once "../../templates/header.php";
?>

<div class="container mt-4">
    <h3 class="page-title">Detail Pegawai</h3>
    <p class="text-muted">Informasi lengkap data pegawai.</p>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="220">NIP</th>
                    <td><?= htmlspecialchars($pegawai["nip"]); ?></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td><?= htmlspecialchars($pegawai["nama"]); ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= htmlspecialchars($pegawai["jenis_kelamin"]); ?></td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td><?= htmlspecialchars($pegawai["jabatan"]); ?></td>
                </tr>
                <tr>
                    <th>Departemen</th>
                    <td><?= htmlspecialchars($pegawai["departemen"]); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($pegawai["email"]); ?></td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td><?= htmlspecialchars($pegawai["no_hp"]); ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= htmlspecialchars($pegawai["alamat"]); ?></td>
                </tr>
                <tr>
                    <th>Tanggal Masuk</th>
                    <td><?= htmlspecialchars($pegawai["tanggal_masuk"]); ?></td>
                </tr>
                <tr>
                    <th>Dibuat Pada</th>
                    <td><?= htmlspecialchars($pegawai["created_at"]); ?></td>
                </tr>
            </table>

            <a href="edit.php?id=<?= $pegawai["id"]; ?>" class="btn btn-warning">
                Edit
            </a>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>

<?php require_once "../../templates/footer.php"; ?>
