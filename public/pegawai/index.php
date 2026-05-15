<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/database.php";

$keyword = "";

if (isset($_GET["keyword"])) {
    $keyword = trim($_GET["keyword"]);

    $query = "SELECT * FROM pegawai 
              WHERE nama ILIKE :keyword 
              OR nip ILIKE :keyword 
              OR jabatan ILIKE :keyword 
              OR departemen ILIKE :keyword
              ORDER BY id DESC";

    $stmt = $conn->prepare($query);
    $search = "%" . $keyword . "%";
    $stmt->bindParam(":keyword", $search);
    $stmt->execute();
} else {
    $query = "SELECT * FROM pegawai ORDER BY id DESC";
    $stmt = $conn->query($query);
}

$pegawai = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai</title>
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3>Data Pegawai</h3>
            <p class="text-muted mb-0">Kelola data pegawai perusahaan.</p>
        </div>

        <a href="tambah.php" class="btn btn-primary">
            Tambah Pegawai
        </a>
        <a 
            href="hapus.php?id=<?= $row["id"]; ?>" 
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus data ini?')">
            Hapus
        </a>
    </div>

    <form method="GET" class="row mb-3">
        <div class="col-md-10">
            <input 
                type="text" 
                name="keyword" 
                class="form-control" 
                placeholder="Cari berdasarkan nama, NIP, jabatan, atau departemen..."
                value="<?= htmlspecialchars($keyword); ?>"
            >
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">
                Cari
            </button>
        </div>
    </form>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "sukses_tambah"): ?>
        <div class="alert alert-success">Data pegawai berhasil ditambahkan.</div>
    <?php endif; ?>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "sukses_update"): ?>
        <div class="alert alert-success">Data pegawai berhasil diperbarui.</div>
    <?php endif; ?>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "sukses_hapus"): ?>
        <div class="alert alert-success">Data pegawai berhasil dihapus.</div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th>Email</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pegawai) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($pegawai as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row["nip"]); ?></td>
                                    <td><?= htmlspecialchars($row["nama"]); ?></td>
                                    <td><?= htmlspecialchars($row["jenis_kelamin"]); ?></td>
                                    <td><?= htmlspecialchars($row["jabatan"]); ?></td>
                                    <td><?= htmlspecialchars($row["departemen"]); ?></td>
                                    <td><?= htmlspecialchars($row["email"]); ?></td>
                                    <td>
                                        <a href="detail.php?id=<?= $row["id"]; ?>" class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                        <a href="edit.php?id=<?= $row["id"]; ?>" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <a 
                                            href="hapus.php?id=<?= $row["id"]; ?>" 
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        >
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    Data pegawai tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="../dashboard.php" class="btn btn-secondary btn-sm">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

</body>
</html>